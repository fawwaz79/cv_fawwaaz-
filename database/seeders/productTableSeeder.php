<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Products;

class productTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $prd = new Products;
    $prd->insert(
        array(
            ['nama'=>'laptop', 'qty' => '10', 'harga'=>'5000000',],
            ['nama'=>'hp', 'qty' => '7', 'harga'=>'2000000',],
            ['nama'=>'keyboard', 'qty' => '5', 'harga'=>'3000000',]

        )
    );
    }
}