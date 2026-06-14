<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TblNamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Andi', 'Anton',
            'Budi', 'Bambang',
            'Citra', 'Candra',
            'Dedi', 'Dini',
            'Eko', 'Eli',
            'Fahri', 'Fitri',
            'Gibran', 'Gita',
            'Hadi', 'Hani',
            'Indah', 'Irfan',
            'Joko', 'Julia',
            'Kevin', 'Kartika',
            'Laras', 'Lukman',
            'Maulana', 'Mega',
            'Nabila', 'Nova',
            'Olivia', 'Oscar',
            'Putu', 'Putri',
            'Qori', 'Qais',
            'Rian', 'Rina',
            'Surya', 'Siti',
            'Taufik', 'Tika',
            'Umar', 'Ulfa',
            'Vina', 'Victor',
            'Wawan', 'Wulan',
            'Xavier', 'Xena',
            'Yusuf', 'Yani',
            'Zacky', 'Zara'
        ];

        foreach ($names as $name) {
            \App\Models\TblNama::create([
                'nama' => $name,
            ]);
        }
    }
}
