<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $news = [
            [
                'title' => 'Asing Masih Lanjut Jualan, Saham-saham Ini Jadi Sasaran',
                'category' => 'sorotan',
                'source' => 'Warta Ekonomi',
                'image' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=400&h=400&fit=crop',
                'ticker' => null,
                'ticker_change' => null,
                'published_at' => Carbon::now()->subHour(1),
                'content' => 'Investor asing masih melanjutkan aksi jual di pasar saham Indonesia...',
            ],
            [
                'title' => 'Bursa Telisik Volatilitas Transaksi BREN, Ini Respons Manajemen',
                'category' => 'sorotan',
                'source' => 'Warta Ekonomi',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400&h=400&fit=crop',
                'ticker' => 'BREN',
                'ticker_change' => '+0,26%',
                'published_at' => Carbon::now()->subHour(1),
                'content' => 'Bursa Efek Indonesia meminta klarifikasi terkait volatilitas saham BREN...',
            ],
            [
                'title' => 'Diserbu Negara Berkembang, Pembekuan Aset Rusia Bikin Meroket Harga Emas',
                'category' => 'sorotan',
                'source' => 'Warta Ekonomi',
                'image' => 'https://images.unsplash.com/photo-1610375461246-83df859d849d?w=400&h=400&fit=crop',
                'ticker' => 'XAU/USD',
                'ticker_change' => '+0,74%',
                'published_at' => Carbon::now()->subHours(5),
                'content' => 'Harga emas terus mengalami kenaikan signifikan...',
            ],
            [
                'title' => 'Indeks Harga Saham Gabungan Ditutup Menguat 0,8 Persen',
                'category' => 'breaking',
                'source' => 'Bisnis Indonesia',
                'image' => 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?w=400&h=400&fit=crop',
                'ticker' => 'IHSG',
                'ticker_change' => '+0,80%',
                'published_at' => Carbon::now()->subMinutes(30),
                'content' => 'IHSG ditutup menguat di level 7.245...',
            ],
            [
                'title' => 'Bank Indonesia Tahan Suku Bunga Acuan di 5,75%',
                'category' => 'breaking',
                'source' => 'Kontan',
                'image' => 'https://images.unsplash.com/photo-1541354329998-f4d9a9f9297f?w=400&h=400&fit=crop',
                'ticker' => null,
                'ticker_change' => null,
                'published_at' => Carbon::now()->subMinutes(45),
                'content' => 'Bank Indonesia memutuskan untuk mempertahankan suku bunga acuan...',
            ],
            [
                'title' => 'Rupiah Menguat Tajam ke Level Rp 15.450 per Dolar AS',
                'category' => 'mata_uang',
                'source' => 'CNBC Indonesia',
                'image' => 'https://images.unsplash.com/photo-1580519542036-c47de6196ba5?w=400&h=400&fit=crop',
                'ticker' => 'USD/IDR',
                'ticker_change' => '-0,45%',
                'published_at' => Carbon::now()->subHours(2),
                'content' => 'Nilai tukar rupiah terhadap dolar AS menguat signifikan...',
            ],
            [
                'title' => 'Saham Teknologi Kompak Menguat, Ini Rekomendasi Analis',
                'category' => 'terpopuler',
                'source' => 'IDX Channel',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400&h=400&fit=crop',
                'ticker' => 'GOTO',
                'ticker_change' => '+2,15%',
                'published_at' => Carbon::now()->subHours(3),
                'content' => 'Sektor teknologi mencatatkan kinerja positif...',
            ],
            [
                'title' => 'Harga Minyak Dunia Naik 3% Dipicu Ketegangan Timur Tengah',
                'category' => 'terpopuler',
                'source' => 'Reuters',
                'image' => 'https://images.unsplash.com/photo-1498496294664-d9372eb521f3?w=400&h=400&fit=crop',
                'ticker' => 'BRENT',
                'ticker_change' => '+3,12%',
                'published_at' => Carbon::now()->subHours(4),
                'content' => 'Harga minyak mentah dunia melonjak...',
            ],
        ];

        foreach ($news as $item) {
            News::create($item);
        }
    }
}
