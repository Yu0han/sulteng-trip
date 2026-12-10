<?php

namespace Tests\Feature;

use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\TourPackage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private TourPackage $package;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config(['services.midtrans.server_key' => null, 'services.midtrans.client_key' => null]);
        $this->package = TourPackage::where('slug', 'jelajah-kepulauan-togean')->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    private function bookingData(array $overrides = []): array
    {
        return array_merge([
            'schedule_id' => $this->package->schedules()->first()->id,
            'participants' => 2,
            'customer_name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
        ], $overrides);
    }

    public function test_booking_holds_seats_and_redirects_to_payment_page(): void
    {
        $response = $this->post("/paket/{$this->package->slug}/pesan", $this->bookingData());

        $booking = Booking::firstOrFail();
        $response->assertRedirect("/booking/{$booking->code}");
        $this->assertSame(7000000, $booking->total_amount);
        $this->assertSame(Booking::STATUS_PENDING, $booking->status);
        $this->assertSame(2, $booking->schedule->fresh()->booked);

        $this->get("/booking/{$booking->code}")->assertOk()->assertSee('Simulasikan pembayaran berhasil');
    }

    public function test_booking_cannot_exceed_remaining_quota(): void
    {
        $schedule = $this->package->schedules()->first();
        $schedule->update(['booked' => 11]);

        $this->post("/paket/{$this->package->slug}/pesan", $this->bookingData(['participants' => 2]))
            ->assertSessionHasErrors('participants');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_booking_rejects_schedule_from_another_package(): void
    {
        $otherSchedule = TourPackage::where('slug', '!=', $this->package->slug)->firstOrFail()->schedules()->first();

        $this->post("/paket/{$this->package->slug}/pesan", $this->bookingData(['schedule_id' => $otherSchedule->id]))
            ->assertSessionHasErrors('schedule_id');
    }

    public function test_demo_payment_marks_booking_paid_and_sends_confirmation(): void
    {
        Mail::fake();
        $this->post("/paket/{$this->package->slug}/pesan", $this->bookingData());
        $booking = Booking::firstOrFail();

        $this->post("/booking/{$booking->code}/simulasi-bayar")->assertRedirect("/booking/{$booking->code}");

        $this->assertSame(Booking::STATUS_PAID, $booking->fresh()->status);
        Mail::assertQueued(BookingConfirmed::class, fn (BookingConfirmed $mail) => $mail->hasTo('budi@example.com'));
        $this->get("/booking/{$booking->code}")->assertSee('Pemesanan berhasil');
    }

    public function test_midtrans_notification_with_valid_signature_settles_booking(): void
    {
        Mail::fake();
        config(['services.midtrans.server_key' => 'SB-server-test', 'services.midtrans.client_key' => 'SB-client-test']);
        $this->post("/paket/{$this->package->slug}/pesan", $this->bookingData());
        $booking = Booking::firstOrFail();

        $payload = [
            'order_id' => $booking->code,
            'status_code' => '200',
            'gross_amount' => '7000000.00',
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-1',
            'payment_type' => 'qris',
        ];
        $payload['signature_key'] = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'SB-server-test');

        $this->postJson('/api/midtrans/notification', $payload)->assertOk();

        $this->assertSame(Booking::STATUS_PAID, $booking->fresh()->status);
        $this->assertSame('qris', $booking->payment->method);
    }

    public function test_midtrans_notification_with_bad_signature_is_rejected(): void
    {
        config(['services.midtrans.server_key' => 'SB-server-test', 'services.midtrans.client_key' => 'SB-client-test']);
        $this->post("/paket/{$this->package->slug}/pesan", $this->bookingData());
        $booking = Booking::firstOrFail();

        $this->postJson('/api/midtrans/notification', [
            'order_id' => $booking->code,
            'status_code' => '200',
            'gross_amount' => '7000000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'palsu',
        ])->assertForbidden();

        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_expired_payment_releases_the_seats(): void
    {
        config(['services.midtrans.server_key' => 'SB-server-test', 'services.midtrans.client_key' => 'SB-client-test']);
        $this->post("/paket/{$this->package->slug}/pesan", $this->bookingData());
        $booking = Booking::firstOrFail();

        $payload = ['order_id' => $booking->code, 'status_code' => '407', 'gross_amount' => '7000000.00', 'transaction_status' => 'expire'];
        $payload['signature_key'] = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'SB-server-test');

        $this->postJson('/api/midtrans/notification', $payload)->assertOk();

        $this->assertSame(Booking::STATUS_EXPIRED, $booking->fresh()->status);
        $this->assertSame(0, $booking->schedule->fresh()->booked);
    }
}
