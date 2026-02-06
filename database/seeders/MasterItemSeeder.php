<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $items = [
            ['Paracetamol 500mg', 'Obat', 5000, 30, 'Tokopaedi'],
            ['Masker Medis 3-ply', 'Alkes', 15000, 50, 'Bukulapak'],
            ['Termometer Digital', 'Alkes', 35000, 40, 'TokoBagas'],
            ['Kapas Steril 100g', 'Matkes', 8000, 45, 'E Commurz'],
            ['Sarung Tangan Lateks', 'Alkes', 25000, 35, 'Blublu'],
            ['Betadine 30ml', 'Obat', 12000, 40, 'Tokopaedi'],
            ['Vitamin C 1000mg', 'Obat', 45000, 35, 'Bukulapak'],
            ['Tensimeter Digital', 'Alkes', 150000, 25, 'TokoBagas'],
            ['Kursi Roda Standard', 'Alkes', 850000, 20, 'E Commurz'],
            ['Alkohol 70% 500ml', 'Matkes', 18000, 50, 'Blublu'],
        ];

        foreach ($items as $index => $item) {
            $id = $index + 1;
            $kode = str_pad($id, 5, '0', STR_PAD_LEFT);

            \DB::table('master_items')->insert([
                'kode' => $kode,
                'nama' => $item[0],
                'jenis' => $item[1],
                'harga_beli' => $item[2],
                'laba' => $item[3],
                'supplier' => $item[4],
                'foto' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
