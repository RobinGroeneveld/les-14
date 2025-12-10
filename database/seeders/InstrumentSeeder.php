<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstrumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('instruments')->insert([
            'name' => 'guitar',
            'model' => 'model x',
            'type' => 'string',
        ]);

        DB::table('instruments')->insert([
            'name' => 'electric-guitar',
            'model' => 'model xc',
            'type' => 'electronic',
        ]);

        DB::table('instruments')->insert([
            'name' => 'drum-kit-electronic',
            'model' => 'model d',
            'type' => 'electronic',
        ]);

        DB::table('instruments')->insert([
            'name' => 'drum-kit',
            'model' => 'model dc',
            'type' => 'percussion',
        ]);

        DB::table('instruments')->insert([
            'name' => 'keyboard',
            'model' => 'model 09',
            'type' => 'electronic',
        ]);
    }
}
