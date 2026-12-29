<?php

namespace Database\Seeders;

use App\Models\CalendarSchedule;
use App\Models\Customer;
use App\Models\DiningPackage;
use App\Models\EventPackage;
use App\Models\GalleryEvent;
use App\Models\MenuItem;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\TableReservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@helios.com'],
            [
                'name' => 'Doni Pratama (Admin Sales & Banquet)',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Event Packages
        $packagesData = [
            [
                'name' => 'Imperial Gold Wedding Package',
                'slug' => 'imperial-gold-wedding-package',
                'price_per_pax' => 385000,
                'min_pax' => 300,
                'description' => 'Paket pernikahan mewah aristokrat bintang lima dengan dekorasi tematik emas, jamuan fine-dining 6 menu, dan fasilitas bridal suite privat.',
                'facilities_included' => [
                    'Penggunaan Grand Banquet Hall selama 6 Jam',
                    'LED Wall P2.5 Ultra-HD ukuran 10x4 Meter',
                    'Line Array Sound System 20.000 Watt & Intelligent Moving Heads',
                    'Bridal Suite Privat & 2 VIP Holding Room',
                    'Food Tasting untuk 8 Orang sebelum hari H',
                    'Free Flow Infused Water & Helios Signature Welcome Drink',
                    'Valet Parking Eksklusif untuk seluruh tamu VIP',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Grand Royale Banquet Package',
                'slug' => 'grand-royale-banquet-package',
                'price_per_pax' => 295000,
                'min_pax' => 150,
                'description' => 'Solusi ideal untuk resepsi pertunangan, perayaan keluarga besar, dan anniversary megah dengan sajian buffet internasional premium.',
                'facilities_included' => [
                    'Penggunaan Hall selama 4 Jam',
                    'LED Wall P2.5 ukuran 8x4 Meter',
                    'Standard Concert Audio System 12.000 Watt',
                    '1 Ruang Rias / VIP Holding Room',
                    'Dekorasi Meja Buffet & Round Table Eksklusif',
                    'Pilihan 5 Menu Utama Buffet & 3 Varian Dessert',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Executive Corporate Gala & Summit',
                'slug' => 'executive-corporate-gala-summit',
                'price_per_pax' => 220000,
                'min_pax' => 80,
                'description' => 'Didesain untuk seminar korporat, peluncuran produk, rapat pemegang saham, dan gala dinner perusahaan bertaraf internasional.',
                'facilities_included' => [
                    'Penggunaan Hall hingga 8 Jam (Full Day Session)',
                    'Screen Projector Dual & LED Display Stage',
                    'High-Speed Wi-Fi Dedicated 300 Mbps',
                    'Podium Pidato dengan Wireless Mic Shure UHF',
                    '2x Coffee Break dengan Barista Station & 1x Fine Dining Buffet',
                    'Ruang Sekretariat Panitia Acara',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Crown Birthday & Private Anniversary',
                'slug' => 'crown-birthday-private-anniversary',
                'price_per_pax' => 245000,
                'min_pax' => 50,
                'description' => 'Perayaan ulang tahun manis (Sweet 17 / Milestone Birthday) atau private party dengan nuansa hangat, DJ sound setup, dan sajian mocktail bar.',
                'facilities_included' => [
                    'Penggunaan Hall selama 4 Jam',
                    'Stage Lighting & Acoustic Party Audio System',
                    'DJ Booth Ready & Ambient Mood Illumination',
                    'Kue Ulang Tahun Custom bertingkat dari Pastry Chef Helios',
                    'Buffet Party Selection & Free Flow Mocktail Bar',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($packagesData as $pkg) {
            EventPackage::firstOrCreate(['slug' => $pkg['slug']], $pkg);
        }

        // 3. Menu Items (Restoran & Banquet Culinary)
        $menuItemsData = [
            [
                'name' => 'Wagyu Beef Tenderloin with Truffle Glaze',
                'category' => 'SIGNATURE',
                'price' => 385000,
                'description' => 'MBS 8+ Australian Wagyu, roasted baby carrots, pomme puree, dan saus truffle perigord hitam harum.',
                'image_path' => '/storage/menu/wagyu-beef-tenderloin-with-truffle-glaze_1793105539_6fa679.webp',
                'is_available' => true,
            ],
            [
                'name' => 'Pan-Seared Chilean Sea Bass',
                'category' => 'MAIN_COURSE',
                'price' => 295000,
                'description' => 'Sea bass segar dengan kulit renyah keemasan disajikan di atas saffron risotto dan beurre blanc citrus lemon.',
                'image_path' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=800&q=80',
                'is_available' => true,
            ],
            [
                'name' => 'Helios Imperial Golden Lobster Thermidor',
                'category' => 'SIGNATURE',
                'price' => 450000,
                'description' => 'Lobster laut utuh dipanggang dengan saus keju gruyere cognac kaya rempah dan taburan edible gold leaf 24k.',
                'image_path' => 'https://images.unsplash.com/photo-1559847844-5315695dadae?auto=format&fit=crop&w=800&q=80',
                'is_available' => true,
            ],
            [
                'name' => 'Foie Gras Poêlé aux Figues',
                'category' => 'APPETIZER',
                'price' => 240000,
                'description' => 'Pan-seared French duck foie gras dengan kompot buah ara caramel, brioche hangat, dan balsamic reduction.',
                'image_path' => '/storage/menu/foie-gras-poele-aux-figues_1793105542_cd68d3.webp',
                'is_available' => true,
            ],
            [
                'name' => 'Valrhona Dark Chocolate Sphere',
                'category' => 'DESSERT',
                'price' => 125000,
                'description' => 'Bola cokelat hitam Valrhona 70% yang meleleh saat dituangi saus salted caramel hangat, berisi hazelnut praline gelato.',
                'image_path' => 'https://images.unsplash.com/photo-1579372786545-d24232daf58c?auto=format&fit=crop&w=800&q=80',
                'is_available' => true,
            ],
            [
                'name' => 'Golden Lion Royale Elixir',
                'category' => 'BEVERAGE',
                'price' => 95000,
                'description' => 'Mocktail aromatik sari markisa segar, peach puree, madu akasia, sparkling soda, dan kilau edible gold dust.',
                'image_path' => 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=800&q=80',
                'is_available' => true,
            ],
            [
                'name' => 'Smoked Salmon Carpaccio',
                'category' => 'APPETIZER',
                'price' => 165000,
                'description' => 'Irisan tipis salmon Norwegia asap dengan capers liar, dill segar, virgin olive oil, dan parmesan shavings.',
                'image_path' => 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?auto=format&fit=crop&w=800&q=80',
                'is_available' => true,
            ],
            [
                'name' => 'Classic Pistachio Opera Cake',
                'category' => 'DESSERT',
                'price' => 110000,
                'description' => 'Kue lapis almond sponge dengan ganache cokelat gelap, buttercream pistachio Sisilia, dan cermin glaze emas.',
                'image_path' => 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=800&q=80',
                'is_available' => true,
            ],
        ];

        foreach ($menuItemsData as $item) {
            MenuItem::firstOrCreate(['name' => $item['name']], $item);
        }

        $this->call(HeliosOfficialMenuSeeder::class);

        // 4. Gallery Events (Showcase Portofolio)
        $galleryEventsData = [
            [
                'title' => 'The Royal Celestial Wedding of Kevin & Cindy',
                'category' => 'WEDDING',
                'event_date' => Carbon::now()->subDays(18)->format('Y-m-d'),
                'pax_count' => 650,
                'image_path' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1200&q=80',
                'caption' => 'Resepsi pernikahan agung berkonsep Enchanted Golden Forest dengan penerangan chandelier megah dan jamuan fine dining 6 course.',
                'is_featured' => true,
            ],
            [
                'title' => 'Astra Tech Annual Global Partner Summit & Gala',
                'category' => 'CORPORATE',
                'event_date' => Carbon::now()->subDays(32)->format('Y-m-d'),
                'pax_count' => 280,
                'image_path' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1200&q=80',
                'caption' => 'Pertemuan pimpinan puncak dan mitra global dengan presentasi panggung multimedia LED Wall dan jamuan gala dinner eksekutif.',
                'is_featured' => true,
            ],
            [
                'title' => 'Golden Jubilee: 50th Anniversary of Mr. & Mrs. Hartanto',
                'category' => 'WEDDING',
                'event_date' => Carbon::now()->subDays(45)->format('Y-m-d'),
                'pax_count' => 180,
                'image_path' => 'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1200&q=80',
                'caption' => 'Perayaan ulang tahun pernikahan emas penuh kehangatan keluarga diiringi alunan orkestra kamar akustik.',
                'is_featured' => true,
            ],
            [
                'title' => 'Gala Charity Night: Hope for Children Foundation',
                'category' => 'GALA_DINNER',
                'event_date' => Carbon::now()->subDays(12)->format('Y-m-d'),
                'pax_count' => 400,
                'image_path' => 'https://images.unsplash.com/photo-1527529482837-4698179dc6ce?auto=format&fit=crop&w=1200&q=80',
                'caption' => 'Malam penggalangan dana bertema Black Tie & Gold Elegance bersama para filantropis dan tokoh masyarakat terkemuka.',
                'is_featured' => true,
            ],
            [
                'title' => 'Princess Aurelia Sweet Seventeen Masquerade Ball',
                'category' => 'BIRTHDAY',
                'event_date' => Carbon::now()->subDays(8)->format('Y-m-d'),
                'pax_count' => 150,
                'image_path' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80',
                'caption' => 'Pesta topeng modern glamor dengan panggung dance floor interaktif, mocktail bar, dan DJ live performance.',
                'is_featured' => false,
            ],
            [
                'title' => 'Bank Mandiri Private Wealth Dinner Experience',
                'category' => 'CORPORATE',
                'event_date' => Carbon::now()->subDays(25)->format('Y-m-d'),
                'pax_count' => 90,
                'image_path' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1200&q=80',
                'caption' => 'Apresiasi eksklusif nasabah prioritas dengan hidangan degustasi wine pairing bersama Executive Chef Helios.',
                'is_featured' => false,
            ],
        ];

        foreach ($galleryEventsData as $event) {
            GalleryEvent::firstOrCreate(['title' => $event['title']], $event);
        }

        // 5. Sample Customers & Reservations & Calendar Schedules
        $pkgWedding = EventPackage::where('slug', 'imperial-gold-wedding-package')->first();
        $pkgCorp = EventPackage::where('slug', 'executive-corporate-gala-summit')->first();
        $pkgBirthday = EventPackage::where('slug', 'crown-birthday-private-anniversary')->first();

        // Sample Customer 1: Siska Amelia (Pending Lock Date for next month)
        $c1 = Customer::firstOrCreate(
            ['email' => 'siska.amelia@example.com'],
            [
                'name' => 'Siska Amelia',
                'phone_number' => '081289001122',
                'address' => 'Menteng, Jakarta Pusat',
            ]
        );

        $date1 = Carbon::now()->addDays(20)->format('Y-m-d');
        $res1 = Reservation::firstOrCreate(
            ['reservation_code' => 'HL-2026-001'],
            [
                'customer_id' => $c1->id,
                'package_id' => $pkgWedding?->id,
                'event_date' => $date1,
                'session' => 'EVENING',
                'estimated_pax' => 350,
                'reservation_type' => 'LOCK_DATE',
                'status' => 'PENDING',
                'special_requests' => 'Membutuhkan standing lighting tambahan di area foyer dan ruangan khusus gaun pengantin cadangan.',
                'total_amount' => 350 * ($pkgWedding?->price_per_pax ?? 385000),
            ]
        );

        CalendarSchedule::firstOrCreate(
            ['schedule_date' => $date1, 'session' => 'EVENING'],
            [
                'reservation_id' => $res1->id,
                'status' => 'PENDING_HOLD',
                'blocked_reason' => 'Lock date hold 24 jam untuk inkuiri Siska Amelia',
            ]
        );

        // Sample Customer 2: PT Telkom Nusantara (Confirmed Booking)
        $c2 = Customer::firstOrCreate(
            ['email' => 'corporate.events@telkom.co.id'],
            [
                'name' => 'Bambang Sudiro (PT Telkom)',
                'phone_number' => '081399887766',
                'address' => 'SCBD Sudirman, Jakarta Selatan',
            ]
        );

        $date2 = Carbon::now()->addDays(12)->format('Y-m-d');
        $res2 = Reservation::firstOrCreate(
            ['reservation_code' => 'HL-2026-002'],
            [
                'customer_id' => $c2->id,
                'package_id' => $pkgCorp?->id,
                'event_date' => $date2,
                'session' => 'FULL_DAY',
                'estimated_pax' => 120,
                'reservation_type' => 'LOCK_DATE',
                'status' => 'CONFIRMED',
                'special_requests' => 'Sertakan 4 mic wireless dan koneksi live streaming dedicated LAN.',
                'total_amount' => 120 * ($pkgCorp?->price_per_pax ?? 220000),
            ]
        );

        CalendarSchedule::firstOrCreate(
            ['schedule_date' => $date2, 'session' => 'FULL_DAY'],
            [
                'reservation_id' => $res2->id,
                'status' => 'BOOKED',
                'blocked_reason' => 'Confirmed Event Telkom Summit',
            ]
        );

        // Sample Payment for Reservation 2
        Payment::firstOrCreate(
            ['reservation_id' => $res2->id],
            [
                'payment_type' => 'DOWN_PAYMENT',
                'amount' => 10000000,
                'proof_file' => 'sample_transfer_proof.jpg',
                'status' => 'VERIFIED',
                'verified_at' => Carbon::now()->subDays(2),
                'verified_by' => $admin->id,
            ]
        );

        // Sample Customer 3: Natasha Wijaya (Inquiry for Birthday)
        $c3 = Customer::firstOrCreate(
            ['email' => 'natasha.w@example.com'],
            [
                'name' => 'Natasha Wijaya',
                'phone_number' => '081765432100',
                'address' => 'Kelapa Gading, Jakarta Utara',
            ]
        );

        $date3 = Carbon::now()->addDays(28)->format('Y-m-d');
        $res3 = Reservation::firstOrCreate(
            ['reservation_code' => 'HL-2026-003'],
            [
                'customer_id' => $c3->id,
                'package_id' => $pkgBirthday?->id,
                'event_date' => $date3,
                'session' => 'EVENING',
                'estimated_pax' => 60,
                'reservation_type' => 'INQUIRY',
                'status' => 'PENDING',
                'special_requests' => 'Ingin konsultasi pemilihan mocktail signature dan tema warna dekorasi.',
                'total_amount' => 60 * ($pkgBirthday?->price_per_pax ?? 245000),
            ]
        );

        CalendarSchedule::firstOrCreate(
            ['schedule_date' => $date3, 'session' => 'EVENING'],
            [
                'reservation_id' => $res3->id,
                'status' => 'AVAILABLE',
                'blocked_reason' => null,
            ]
        );

        // Manual Blocked Date (Maintenance / Owner Event)
        $blockedDate = Carbon::now()->addDays(5)->format('Y-m-d');
        CalendarSchedule::firstOrCreate(
            ['schedule_date' => $blockedDate, 'session' => 'FULL_DAY'],
            [
                'reservation_id' => null,
                'status' => 'BLOCKED_MANUAL',
                'blocked_reason' => 'Perawatan rutin sound system & dekorasi berkala',
            ]
        );

        // 5. Dining Packages (Model B - Table Booking & Set Jamuan Restoran)
        $diningPackagesData = [
            [
                'name' => 'Romantic Candlelight Dinner for Two',
                'slug' => 'romantic-candlelight-dinner-for-two',
                'price' => 1750000,
                'min_pax' => 2,
                'max_pax' => 2,
                'description' => 'Makan malam romantis privat bertabur bunga segar dan lilin aromaterapi, menyajikan 4-course gourmet dining mewah untuk momen istimewa Anda berdua.',
                'menu_inclusions' => [
                    'Welcome Signature: 2x Golden Lion Royale Elixir',
                    'Amuse-Bouche: Pan-Seared Duck Foie Gras aux Figues',
                    'Soup: Velvety Wild Truffle Mushroom Soup with Garlic Brioche',
                    'Main Course: 2x Australian Wagyu Beef Tenderloin MBS 8+ with Truffle Glaze',
                    'Dessert: Valrhona Dark Chocolate Sphere with Warm Salted Caramel',
                    'Fasilitas: Dekorasi Meja Romantis Spesial, Kartu Ucapan Custom, & Window View',
                ],
                'image_path' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'Imperial Family & Social Feast',
                'slug' => 'imperial-family-social-feast',
                'price' => 3200000,
                'min_pax' => 4,
                'max_pax' => 6,
                'description' => 'Paket santap keluarga besar atau kumpul sahabat karib dengan hidangan berbagi (sharing feast) istimewa dari racikan Executive Chef Helios.',
                'menu_inclusions' => [
                    'Sharing Appetizer: Smoked Salmon Carpaccio & Truffle Arancini Croquettes',
                    'Soup: Clam Chowder in Sourdough Bread Bowls',
                    'Main Feast: 2x Char-Grilled Wagyu Ribeye & 2x Pan-Seared Chilean Sea Bass',
                    'Sides: Roasted Garlic Pomme Purée & Sautéed Organic Baby Vegetables',
                    'Dessert: Pistachio Opera Cake & Valrhona Chocolate Platter',
                    'Beverages: Free Flow Artisanal Infused Water & 4x Helios Mocktail Selections',
                ],
                'image_path' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'VIP Executive Private Room Dining',
                'slug' => 'vip-executive-private-room-dining',
                'price' => 5500000,
                'min_pax' => 6,
                'max_pax' => 10,
                'description' => 'Pengalaman bersantap prestisius di ruang privat VIP kedap suara dengan layanan personal butler service, ideal untuk negosiasi bisnis penting atau perayaan intim.',
                'menu_inclusions' => [
                    'Privilege: Penggunaan VIP Room Privat selama 3 Jam dengan Dedicated Butler',
                    'Appetizer: Royal Siberian Caviar Canapés & Golden Lobster Thermidor Platter',
                    'Main: Prime Dry-Aged Tomahawk 1.2kg & Chilean Sea Bass Saffron Risotto',
                    'Dessert: Chef\'s Haute Pâtisserie Tasting Tower',
                    'Beverage: Premium Sparkling Champagne Mocktail Toast & Unlimited TWG Grand Tea Selection',
                ],
                'image_path' => 'https://images.unsplash.com/photo-1578474846511-04ba529f0b88?auto=format&fit=crop&w=1200&q=80',
                'is_active' => true,
            ],
            [
                'name' => 'Chef’s Signature 5-Course Tasting Experience',
                'slug' => 'chefs-signature-5-course-tasting-experience',
                'price' => 950000,
                'min_pax' => 2,
                'max_pax' => 8,
                'description' => 'Petualangan kuliner avant-garde 5 hidangan karya Head Chef, mengeksplorasi perpaduan teknik klasik Prancis dan bahan eksotis maritim Indonesia.',
                'menu_inclusions' => [
                    'Course 1: Hokkaido Scallop Ceviche with Yuzu Pearls',
                    'Course 2: Pan-Seared French Foie Gras with Balsamic Fig Glaze',
                    'Course 3: Pan-Seared Chilean Sea Bass with Saffron Lemongrass Velouté',
                    'Course 4: Australian Wagyu Tenderloin MBS 9 with Morel Jus',
                    'Course 5: Valrhona Chocolate Sphere with Madagascar Vanilla Gelato',
                ],
                'image_path' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80',
                'is_active' => true,
            ],
        ];

        foreach ($diningPackagesData as $dp) {
            DiningPackage::firstOrCreate(['slug' => $dp['slug']], $dp);
        }

        // 6. Sample Table Reservations
        $pkgRomantic = DiningPackage::where('slug', 'romantic-candlelight-dinner-for-two')->first();
        $pkgFamily = DiningPackage::where('slug', 'imperial-family-social-feast')->first();

        if ($pkgRomantic && $c1) {
            TableReservation::firstOrCreate(
                ['reservation_code' => 'TBL-2610-001'],
                [
                    'customer_id' => $c1->id,
                    'dining_package_id' => $pkgRomantic->id,
                    'reservation_date' => Carbon::now()->addDays(2)->format('Y-m-d'),
                    'reservation_time' => '19:30',
                    'pax' => 2,
                    'table_area' => 'ROMANTIC_WINDOW',
                    'table_number' => 'Table W-01',
                    'status' => 'CONFIRMED',
                    'special_requests' => 'Mohon sediakan buket bunga mawar merah kecil di meja untuk perayaan anniversary kami.',
                    'total_price' => $pkgRomantic->price,
                ]
            );
        }

        if ($pkgFamily && $c2) {
            TableReservation::firstOrCreate(
                ['reservation_code' => 'TBL-2610-002'],
                [
                    'customer_id' => $c2->id,
                    'dining_package_id' => $pkgFamily->id,
                    'reservation_date' => Carbon::now()->addDays(1)->format('Y-m-d'),
                    'reservation_time' => '18:30',
                    'pax' => 5,
                    'table_area' => 'INDOOR_MAIN',
                    'table_number' => 'Table M-04',
                    'status' => 'PENDING',
                    'special_requests' => 'Ada 1 orang yang alergi kacang (peanut allergy). Tolong saus kacang dipisahkan.',
                    'total_price' => $pkgFamily->price,
                ]
            );
        }
    }
}
