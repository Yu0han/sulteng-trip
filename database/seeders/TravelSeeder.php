<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Region;
use App\Models\TourPackage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Data contoh untuk pengembangan. Deskripsi, harga, dan jadwal
 * adalah contoh dan perlu diganti sebelum situs dipublikasikan.
 */
class TravelSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['Kota Palu', 'kota'], ['Banggai', 'kabupaten'], ['Banggai Kepulauan', 'kabupaten'],
            ['Banggai Laut', 'kabupaten'], ['Buol', 'kabupaten'], ['Donggala', 'kabupaten'],
            ['Morowali', 'kabupaten'], ['Morowali Utara', 'kabupaten'], ['Parigi Moutong', 'kabupaten'],
            ['Poso', 'kabupaten'], ['Sigi', 'kabupaten'], ['Tojo Una-Una', 'kabupaten'], ['Tolitoli', 'kabupaten'],
        ];
        foreach ($regions as [$name, $type]) {
            Region::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'type' => $type]);
        }

        $categories = [
            'pantai' => ['id' => 'Pantai & pulau', 'en' => 'Beaches & islands', 'icon' => 'waves'],
            'alam' => ['id' => 'Alam', 'en' => 'Nature', 'icon' => 'mountain'],
            'budaya' => ['id' => 'Budaya', 'en' => 'Culture', 'icon' => 'landmark'],
        ];
        foreach ($categories as $slug => $c) {
            Category::updateOrCreate(['slug' => $slug], ['name' => ['id' => $c['id'], 'en' => $c['en']], 'icon' => $c['icon']]);
        }

        $destinations = [
            ['Kepulauan Togean', 'Togean Islands', 'tojo-una-una', 'pantai', true],
            ['Pantai Tanjung Karang', 'Tanjung Karang Beach', 'donggala', 'pantai', true],
            ['Danau Paisupok', 'Lake Paisupok', 'banggai-kepulauan', 'pantai', false],
            ['Pulau Sombori', 'Sombori Island', 'morowali', 'pantai', false],
            ['Danau Poso', 'Lake Poso', 'poso', 'alam', true],
            ['Air Terjun Saluopa', 'Saluopa Waterfall', 'poso', 'alam', false],
            ['Taman Nasional Lore Lindu', 'Lore Lindu National Park', 'sigi', 'alam', true],
            ['Pemandian Air Panas Bora', 'Bora Hot Springs', 'sigi', 'alam', false],
            ['Megalit Lembah Bada', 'Bada Valley Megaliths', 'poso', 'budaya', true],
        ];
        foreach ($destinations as [$id, $en, $region, $cat, $featured]) {
            Destination::updateOrCreate(['slug' => Str::slug($id)], [
                'name' => ['id' => $id, 'en' => $en],
                'region_id' => Region::where('slug', $region)->value('id'),
                'category_id' => Category::where('slug', $cat)->value('id'),
                'description' => ['id' => "[Deskripsi {$id}]", 'en' => "[Description of {$en}]"],
                'is_featured' => $featured,
            ]);
        }

        $packages = [
            [
                'slug' => 'jelajah-kepulauan-togean',
                'title' => ['id' => 'Jelajah Kepulauan Togean', 'en' => 'Togean Islands Explorer'],
                'summary' => ['id' => 'Island hopping, snorkeling, dan danau ubur-ubur.', 'en' => 'Island hopping, snorkeling and the jellyfish lake.'],
                'duration_days' => 4, 'price_per_person' => 3500000, 'destinations' => ['kepulauan-togean'],
                'itinerary' => [
                    ['Palu ke Ampana', 'Palu to Ampana'],
                    ['Menyeberang ke Togean', 'Crossing to Togean'],
                    ['Island hopping dan snorkeling', 'Island hopping and snorkeling'],
                    ['Kembali ke Palu', 'Back to Palu'],
                ],
            ],
            [
                'slug' => 'danau-poso-dan-lembah-bada',
                'title' => ['id' => 'Danau Poso dan Lembah Bada', 'en' => 'Lake Poso and Bada Valley'],
                'summary' => ['id' => 'Tepian Danau Poso, Air Terjun Saluopa, dan megalit Bada.', 'en' => 'Lake Poso, Saluopa Waterfall and the Bada megaliths.'],
                'duration_days' => 3, 'price_per_person' => 2750000, 'destinations' => ['danau-poso', 'air-terjun-saluopa', 'megalit-lembah-bada'],
                'itinerary' => [
                    ['Palu ke Tentena', 'Palu to Tentena'],
                    ['Saluopa dan Lembah Bada', 'Saluopa and Bada Valley'],
                    ['Kembali ke Palu', 'Back to Palu'],
                ],
            ],
            [
                'slug' => 'palu-dan-pantai-tanjung-karang',
                'title' => ['id' => 'Palu dan Pantai Tanjung Karang', 'en' => 'Palu and Tanjung Karang Beach'],
                'summary' => ['id' => 'Kuliner khas Palu lalu pantai pasir putih Donggala.', 'en' => 'Palu food tour then white sand beach in Donggala.'],
                'duration_days' => 2, 'price_per_person' => 1250000, 'destinations' => ['pantai-tanjung-karang'],
                'itinerary' => [
                    ['Wisata kuliner Palu', 'Palu food tour'],
                    ['Pantai Tanjung Karang', 'Tanjung Karang Beach'],
                ],
            ],
        ];

        foreach ($packages as $p) {
            $package = TourPackage::updateOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'],
                'summary' => $p['summary'],
                'duration_days' => $p['duration_days'],
                'price_per_person' => $p['price_per_person'],
                'max_participants' => 12,
                'includes' => ['id' => 'Transportasi, penginapan, makan sesuai jadwal, pemandu lokal', 'en' => 'Transport, lodging, scheduled meals, local guide'],
                'excludes' => ['id' => 'Tiket pesawat ke Palu, pengeluaran pribadi', 'en' => 'Flights to Palu, personal expenses'],
                'terms' => ['id' => '[Kebijakan pembatalan]', 'en' => '[Cancellation policy]'],
            ]);

            $package->destinations()->sync(Destination::whereIn('slug', $p['destinations'])->pluck('id'));

            $package->itineraryItems()->delete();
            foreach ($p['itinerary'] as $i => [$id, $en]) {
                $package->itineraryItems()->create(['day' => $i + 1, 'title' => ['id' => $id, 'en' => $en]]);
            }

            if ($package->schedules()->count() === 0) {
                foreach ([21, 35, 49] as $days) {
                    $package->schedules()->create(['departure_date' => now()->addDays($days)->toDateString(), 'quota' => 12]);
                }
            }
        }
    }
}
