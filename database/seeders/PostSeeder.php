<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define Categories
        $categoriesData = [
            ['name' => 'Teknologi', 'slug' => 'teknologi'],
            ['name' => 'Kuliner', 'slug' => 'kuliner'],
            ['name' => 'Wisata', 'slug' => 'wisata'],
            ['name' => 'Gaya Hidup', 'slug' => 'gaya-hidup'],
            ['name' => 'Kesehatan', 'slug' => 'kesehatan'],
        ];

        $categories = collect($categoriesData)->map(function ($cat) {
            return \App\Models\Category::create(['name' => $cat['name']]);
        });

        // Ensure we have a user
        $user = \App\Models\User::first() ?? \App\Models\User::factory()->create([
            'name' => 'Admin Blog',
            'email' => 'admin@blog.id',
            'password' => bcrypt('password'),
        ]);

        $postsData = [
            [
                'category' => 'Teknologi',
                'title' => 'Masa Depan Kecerdasan Buatan di Indonesia',
                'content' => 'Kecerdasan Buatan (AI) bukan lagi sekadar impian masa depan. Di Indonesia, implementasi AI mulai merambah berbagai sektor, mulai dari layanan kesehatan hingga transportasi digital. Tantangan utamanya adalah kesiapan talenta digital dan infrastruktur data yang mumpuni.',
                'image_keyword' => 'artificial-intelligence',
            ],
            [
                'category' => 'Kuliner',
                'title' => '5 Destinasi Kuliner Legendaris di Yogyakarta',
                'content' => 'Yogyakarta tidak hanya tentang Malioboro. Bagi pecinta kuliner, kota ini menawarkan berbagai hidangan legendaris mulai dari Gudeg Yu Djum yang manis hingga Sate Klatak Pak Bari yang gurih. Jangan lewatkan kesempatan untuk mencicipi Bakpia Pathok langsung dari pabriknya.',
                'image_keyword' => 'indonesian-food',
            ],
            [
                'category' => 'Wisata',
                'title' => 'Eksotisme Tersembunyi di Pulau Komodo',
                'content' => 'Pulau Komodo menawarkan pemandangan alam yang tak tertandingi. Selain melihat reptil purba Komodo, pengunjung juga bisa menikmati keindahan Pink Beach dan trekking di Pulau Padar untuk melihat panorama tiga warna teluk yang memukau.',
                'image_keyword' => 'komodo-island',
            ],
            [
                'category' => 'Gaya Hidup',
                'title' => 'Tips Memulai Hidup Minimalis untuk Kebahagiaan',
                'content' => 'Hidup minimalis bukan berarti hidup serba kekurangan. Ini adalah tentang menghilangkan hal-hal yang tidak perlu agar kita bisa fokus pada apa yang benar-benar penting. Mulailah dengan merapikan barang-barang yang sudah tidak terpakai selama satu tahun terakhir.',
                'image_keyword' => 'minimalist-room',
            ],
            [
                'category' => 'Kesehatan',
                'title' => 'Pentingnya Menjaga Kesehatan Mental di Era Digital',
                'content' => 'Kesehatan mental sama pentingnya dengan kesehatan fisik. Di tengah gempuran media sosial, sangat penting untuk mengambil waktu istirahat sejenak dari layar gadget. Praktikkan mindfulness dan jangan ragu untuk berkonsultasi dengan profesional jika merasa terbebani.',
                'image_keyword' => 'mental-health',
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Review Laptop Gaming Terbaru Tahun 2026',
                'content' => 'Tahun 2026 membawa revolusi baru dalam dunia perangkat keras. Chipset terbaru menawarkan performa dua kali lipat dengan konsumsi daya yang lebih efisien. Laptop gaming kini tidak lagi berat dan panas, memungkinkan mobilitas tinggi tanpa mengorbankan performa.',
                'image_keyword' => 'gaming-laptop',
            ],
            [
                'category' => 'Kuliner',
                'title' => 'Resep Rahasia Rendang Daging Empuk dan Gurih',
                'content' => 'Membuat rendang yang sempurna membutuhkan kesabaran. Kuncinya ada pada pemilihan santan kental yang segar dan proses memasak perlahan dengan api kecil. Rempah-rempah yang meresap sempurna akan menciptakan cita rasa yang kaya dan tekstur daging yang lumer di mulut.',
                'image_keyword' => 'rendang',
            ],
            [
                'category' => 'Wisata',
                'title' => 'Panduan Mendaki Gunung Rinjani untuk Pemula',
                'content' => 'Mendaki Rinjani adalah impian banyak pendaki. Persiapan fisik adalah hal mutlak sebelum memulai perjalanan. Pastikan Anda membawa perlengkapan yang sesuai dan mematuhi aturan pelestarian alam yang berlaku di Taman Nasional Gunung Rinjani.',
                'image_keyword' => 'mountain-climbing',
            ],
            [
                'category' => 'Teknologi',
                'title' => 'Perkembangan Startup di Indonesia Tahun 2026',
                'content' => 'Ekosistem startup di Indonesia terus menunjukkan pertumbuhan positif. Fokus pada solusi keberlanjutan dan ekonomi hijau menjadi tren utama bagi para pendiri perusahaan rintisan tahun ini.',
                'image_keyword' => 'startup-business',
            ],
            [
                'category' => 'Kuliner',
                'title' => 'Menikmati Kopi Luwak Asli dari Pegunungan Jawa',
                'content' => 'Kopi Luwak tetap menjadi primadona bagi pecinta kopi dunia. Proses fermentasi alami menghasilkan cita rasa unik yang halus dan rendah tingkat keasamannya.',
                'image_keyword' => 'coffee-beans',
            ],
            [
                'category' => 'Gaya Hidup',
                'title' => 'Manfaat Bangun Pagi bagi Produktivitas Kerja',
                'content' => 'Bangun pagi memberikan waktu tambahan untuk mempersiapkan diri sebelum memulai rutinitas. Udara segar dan ketenangan pagi hari sangat baik untuk menjernihkan pikiran.',
                'image_keyword' => 'early-morning',
            ],
        ];

        foreach ($postsData as $p) {
            $category = $categories->firstWhere('name', $p['category']);
            
            $post = \App\Models\Post::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $p['title'],
                'content' => $p['content'],
                'thumbnail' => 'https://loremflickr.com/800/600/' . $p['image_keyword'],
            ]);

            // Add additional gallery images
            for ($i = 1; $i <= 3; $i++) {
                $post->images()->create([
                    'path' => 'https://loremflickr.com/800/600/' . $p['image_keyword'] . '?random=' . $i
                ]);
            }
        }

        // Generate the remaining to reach 50 posts
        $faker = \Faker\Factory::create('id_ID');
        $remaining = 50 - count($postsData);

        for ($i = 0; $i < $remaining; $i++) {
            $category = $categories->random();
            $imageKeywords = ['nature', 'city', 'technology', 'food', 'travel', 'people'];
            $keyword = $imageKeywords[array_rand($imageKeywords)];

            $post = \App\Models\Post::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $faker->sentence(6),
                'content' => $faker->paragraphs(4, true),
                'thumbnail' => 'https://loremflickr.com/800/600/' . $keyword . '?lock=' . rand(1, 1000),
            ]);

            for ($j = 1; $j <= 2; $j++) {
                $post->images()->create([
                    'path' => 'https://loremflickr.com/800/600/' . $keyword . '?lock=' . rand(1001, 2000)
                ]);
            }
        }
    }
}
