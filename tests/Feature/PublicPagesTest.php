<?php

namespace Tests\Feature;

use App\Models\Destination;
use App\Models\TourPackage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_shows_featured_destinations_and_packages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Liburan ke Sulteng, dibuat gampang.')
            ->assertSee('Kepulauan Togean')
            ->assertSee('Jelajah Kepulauan Togean');
    }

    public function test_english_home_page_uses_english_copy_and_content(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('Central Sulawesi trips, made easy.')
            ->assertSee('Togean Islands');
    }

    public function test_destinations_can_be_filtered_by_category_and_region(): void
    {
        $this->get('/destinasi?kategori=budaya')
            ->assertOk()
            ->assertSee('Megalit Lembah Bada')
            ->assertDontSee('Pantai Tanjung Karang');

        $this->get('/destinasi?wilayah[]=sigi')
            ->assertOk()
            ->assertSee('Pemandian Air Panas Bora')
            ->assertDontSee('Kepulauan Togean');
    }

    public function test_destinations_can_be_searched_by_name(): void
    {
        $this->get('/destinasi?q=poso')
            ->assertOk()
            ->assertSee('Danau Poso')
            ->assertDontSee('Kepulauan Togean');
    }

    public function test_destination_detail_lists_its_packages(): void
    {
        $destination = Destination::where('slug', 'kepulauan-togean')->firstOrFail();

        $this->get("/destinasi/{$destination->slug}")
            ->assertOk()
            ->assertSee('Jelajah Kepulauan Togean');
    }

    public function test_package_detail_shows_itinerary_and_upcoming_schedules(): void
    {
        $package = TourPackage::where('slug', 'jelajah-kepulauan-togean')->firstOrFail();

        $this->get("/paket/{$package->slug}")
            ->assertOk()
            ->assertSee('Palu ke Ampana')
            ->assertSee('Rp 3.500.000')
            ->assertSee('name="schedule_id"', false);
    }

    public function test_inactive_package_is_not_found(): void
    {
        $package = TourPackage::firstOrFail();
        $package->update(['is_active' => false]);

        $this->get("/paket/{$package->slug}")->assertNotFound();
    }

    public function test_guides_page_renders_without_articles(): void
    {
        $this->get('/panduan')->assertOk()->assertSee('Artikel panduan segera hadir.');
    }
}
