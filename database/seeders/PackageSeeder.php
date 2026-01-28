<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        Package::insert([
            [
                'id'=>'kuta',
                'nama'=>'Paket Wisata Pantai Kuta',
                'lokasi'=>'Pantai Kuta, Bali',
                'kategori'=>'Pantai',
                'durasi'=>'3 Hari 2 Malam',
                'penginapan'=>'Kuta Beach Resort',
                'fasilitas'=>json_encode(['Transport AC','Makan 3x','Guide Lokal']),
                'harga_mulai'=>1500000,
                'rating'=>4.8,
                'image_url'=>null,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
            [
                'id'=>'bromo',
                'nama'=>'Paket Wisata Gunung Bromo',
                'lokasi'=>'Jawa Timur',
                'kategori'=>'Gunung',
                'durasi'=>'2 Hari 1 Malam',
                'penginapan'=>'Villa Bromo',
                'fasilitas'=>json_encode(['Jeep 4x4','Guide','Makan']),
                'harga_mulai'=>1800000,
                'rating'=>4.9,
                'image_url'=>null,
                'created_at'=>now(),
                'updated_at'=>now(),
            ],
        ]);
    }
}
