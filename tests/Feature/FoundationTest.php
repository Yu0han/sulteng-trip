<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\TourPackage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeder_fills_regions_destinations_and_packages(): void
    {
        $this->assertDatabaseCount('regions', 13);
        $this->assertDatabaseCount('destinations', 9);
        $this->assertSame(3, TourPackage::count());
        $this->assertSame(3, TourPackage::first()->schedules()->count());
    }

    public function test_destination_names_are_available_in_both_languages(): void
    {
        $togean = Destination::where('slug', 'kepulauan-togean')->firstOrFail();

        $this->assertSame('Kepulauan Togean', $togean->getTranslation('name', 'id'));
        $this->assertSame('Togean Islands', $togean->getTranslation('name', 'en'));
        $this->assertSame('Tojo Una-Una', $togean->region->name);
    }

    public function test_admin_can_open_the_admin_panel(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/destinations')->assertOk();
        $this->actingAs($admin)->get('/admin/tour-packages')->assertOk();
        $this->actingAs($admin)->get('/admin/bookings')->assertOk();
    }

    public function test_admin_can_open_edit_form_with_both_languages(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $togean = Destination::where('slug', 'kepulauan-togean')->firstOrFail();

        $this->actingAs($admin)
            ->get("/admin/destinations/{$togean->id}/edit")
            ->assertOk()
            ->assertSee('Togean Islands');
    }

    public function test_customer_cannot_open_the_admin_panel(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }
}
