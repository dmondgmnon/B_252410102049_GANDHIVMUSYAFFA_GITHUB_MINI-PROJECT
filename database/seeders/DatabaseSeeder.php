<?php

namespace Database\Seeders;

use App\Models\Bahan;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator Gudang',
            'username' => 'admin',
            'email' => 'admin@gudang.test',
            'password' => Hash::make('123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staf Gudang',
            'username' => 'staf',
            'email' => 'staf@gudang.test',
            'password' => Hash::make('123'),
            'role' => 'user',
        ]);

        $sembako = Category::create([
            'nama_kategori' => 'Sembako',
            'keterangan' => 'Bahan pokok seperti beras dan minyak',
        ]);

        $protein = Category::create([
            'nama_kategori' => 'Protein',
            'keterangan' => 'Telur, daging, dan sumber protein lainnya',
        ]);

        $bumbu = Category::create([
            'nama_kategori' => 'Bumbu',
            'keterangan' => 'Rempah dan bumbu dapur',
        ]);

        Bahan::create([
            'category_id' => $sembako->id,
            'nama' => 'Beras',
            'jumlah' => 25,
            'satuan' => 'kg',
        ]);

        Bahan::create([
            'category_id' => $sembako->id,
            'nama' => 'Minyak Goreng',
            'jumlah' => 12,
            'satuan' => 'liter',
        ]);

        Bahan::create([
            'category_id' => $protein->id,
            'nama' => 'Telur Ayam',
            'jumlah' => 120,
            'satuan' => 'butir',
        ]);

        Bahan::create([
            'category_id' => $bumbu->id,
            'nama' => 'Bawang Merah',
            'jumlah' => 5,
            'satuan' => 'kg',
        ]);
    }
}
