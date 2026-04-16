<?php

namespace Database\Seeders;

use App\Models\CTA;
use App\Models\FeatureSection;
use App\Models\Gallery;
use App\Models\GeneralSettings;
use App\Models\HeroSection;
use App\Models\MenuSection;
use App\Models\Testimonial;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
        ]);


        HeroSection::create([
            'image' => 'hero/featured-dish.jpg',
            'title' => 'Rasakan Kelezatan Masakan Nusantara',
            'subtitle' => 'Nikmati hidangan autentik yang dibuat dengan resep turun temurun dan bahan-bahan berkualitas terbaik',
            'rating' => 4.8,
            'order' => 1,
            'feature_img' => 'menu/rendang-special.jpg',
            'menu' => 'Rendang Special',
            'price' => 45000
        ]);
        
        $menuItems = [
            // Nasi Category
            [
                'name' => 'Nasi Goreng Special',
                'price' => 35000,
                'description' => 'Nasi goreng dengan telur, ayam, udang, dan sayuran segar pilihan',
                'category' => 'Nasi',
                'image' => 'menu-items/nasi-goreng.jpg'
            ],
            [
                'name' => 'Nasi Uduk Komplit',
                'price' => 30000,
                'description' => 'Nasi uduk dengan ayam goreng, telur balado, tempe orek, dan lalapan',
                'category' => 'Nasi',
                'image' => 'menu-items/nasi-uduk.jpg'
            ],
            [
                'name' => 'Nasi Kuning',
                'price' => 28000,
                'description' => 'Nasi kuning dengan ayam goreng, telur, tempe, dan sambal',
                'category' => 'Nasi',
                'image' => 'menu-items/nasi-kuning.jpg'
            ],

            // Daging Category
            [
                'name' => 'Rendang Daging',
                'price' => 45000,
                'description' => 'Daging sapi pilihan dimasak dengan bumbu rendang khas resep turun-temurun',
                'category' => 'Daging',
                'image' => 'menu-items/rendang.jpg'
            ],
            [
                'name' => 'Sate Sapi',
                'price' => 40000,
                'description' => 'Sate daging sapi pilihan dengan bumbu kacang special',
                'category' => 'Daging',
                'image' => 'menu-items/sate-sapi.jpg'
            ],
            [
                'name' => 'Gulai Sapi',
                'price' => 42000,
                'description' => 'Daging sapi dimasak dengan kuah santan dan rempah pilihan',
                'category' => 'Daging',
                'image' => 'menu-items/gulai-sapi.jpg'
            ],

            // Ayam Category
            [
                'name' => 'Ayam Bakar Kecap',
                'price' => 38000,
                'description' => 'Ayam bakar dengan bumbu kecap manis special dan sambal',
                'category' => 'Ayam',
                'image' => 'menu-items/ayam-bakar.jpg'
            ],
            [
                'name' => 'Ayam Goreng Kremes',
                'price' => 36000,
                'description' => 'Ayam goreng dengan taburan kremes renyah dan sambal',
                'category' => 'Ayam',
                'image' => 'menu-items/ayam-kremes.jpg'
            ],
            [
                'name' => 'Ayam Pop',
                'price' => 35000,
                'description' => 'Ayam rebus bumbu special yang digoreng dengan minyak panas',
                'category' => 'Ayam',
                'image' => 'menu-items/ayam-pop.jpg'
            ],

            // Seafood Category
            [
                'name' => 'Ikan Bakar Kecap',
                'price' => 50000,
                'description' => 'Ikan gurame segar dibakar dengan bumbu kecap special',
                'category' => 'Seafood',
                'image' => 'menu-items/ikan-bakar.jpg'
            ],
            [
                'name' => 'Udang Goreng Tepung',
                'price' => 45000,
                'description' => 'Udang segar digoreng dengan tepung crispy special',
                'category' => 'Seafood',
                'image' => 'menu-items/udang-goreng.jpg'
            ],
            [
                'name' => 'Cumi Asam Manis',
                'price' => 40000,
                'description' => 'Cumi segar dimasak dengan saus asam manis special',
                'category' => 'Seafood',
                'image' => 'menu-items/cumi-asam-manis.jpg'
            ],

            // Sayuran Category
            [
                'name' => 'Plecing Kangkung',
                'price' => 20000,
                'description' => 'Kangkung rebus dengan sambal plecing khas',
                'category' => 'Sayuran',
                'image' => 'menu-items/plecing-kangkung.jpg'
            ],
            [
                'name' => 'Gado-gado',
                'price' => 25000,
                'description' => 'Aneka sayuran rebus dengan bumbu kacang special',
                'category' => 'Sayuran',
                'image' => 'menu-items/gado-gado.jpg'
            ],
            [
                'name' => 'Capcay',
                'price' => 28000,
                'description' => 'Aneka sayuran segar ditumis dengan bumbu special',
                'category' => 'Sayuran',
                'image' => 'menu-items/capcay.jpg'
            ],
        ];

        foreach ($menuItems as $item) {
            // If using placeholder images instead of real ones
            $item['image'] = 'menu-items/placeholder.jpg';
            MenuSection::create($item);
        }
        
        $features = [
            [
                'title' => 'Bahan Berkualitas',
                'description' => 'Menggunakan bahan-bahan segar dan berkualitas terbaik',
                'icon' => 'fa-star'
            ],
            [
                'title' => 'Resep Autentik',
                'description' => 'Resep turun temurun yang terjaga keasliannya',
                'icon' => 'fa-shield'
            ],
            [
                'title' => 'Pengiriman Cepat',
                'description' => 'Layanan pengiriman cepat ke seluruh area',
                'icon' => 'fa-truck'
            ],
        ];

        foreach ($features as $feature) {
            FeatureSection::create($feature);
        }



        $testimonials = [
            [
                'name' => 'Budi Santoso',
                'rating' => 5,
                'testimonial' => 'Rendangnya enak banget, empuk dan bumbunya meresap. Pasti bakal order lagi!',
                'created_at' => now()->subDays(2),
            ],
            [
                'name' => 'Siti Rahayu',
                'rating' => 5,
                'testimonial' => 'Pelayanannya ramah, pengiriman cepat dan makanannya enak. Recommended!',
                'created_at' => now()->subWeek(),
            ],
            [
                'name' => 'Ahmad Hidayat',
                'rating' => 5,
                'testimonial' => 'Rasanya autentik seperti masakan rumah. Porsinya juga pas.',
                'created_at' => now()->subWeeks(2),
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }


        

        CTA::create([
            'title' => 'Pesan Sekarang dan Nikmati Kelezatan Masakan Kami',
            'description' => 'Pilih cara pemesanan yang paling nyaman untuk Anda',
            'is_active' => true
        ]);

        Gallery::insert([
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?q=80&w=1964&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D',
            ],
        ]);

        GeneralSettings::create([
            'logo' => 'logo/default.jpg',
            'brand_name' => 'Dapur Nusantara',
            'slogan' => 'Menyajikan kelezatan masakan Nusantara dengan cita rasa autentik sejak 2018.',
            'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!...',
            'alamat' => 'Jl. Nusantara No. 123, Jakarta Selatan',
            'jam_operasional' => 'Setiap Hari: 10:00 - 21:00 WIB',
            'no_whatsapp' => '81234567890',
            'email' => 'info@dapurnusantara.com',
            'instagram' => 'https://instagram.com/dapurnusantara',
            'facebook' => 'https://facebook.com/dapurnusantara',
            'youtube' => 'https://youtube.com/dapurnusantara',
            'tiktok' => 'https://tiktok.com/@dapurnusantara',
            'is_gofood' => true,
            'is_grabfood' => true,
            'is_shopeefood' => false,
            'is_qris' => true,
            'is_ovo' => true,
            'is_gopay' => true,
            'is_dana' => true,
            'is_shopeepay' => true,
            'is_transfer_bank' => false,
            'theme_color' => 'orange'
        ]);
        
        
    }
}
