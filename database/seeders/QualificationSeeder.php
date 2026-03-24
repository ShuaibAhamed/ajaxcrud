<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Qualification;

class QualificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run(): void
{
    Qualification::insert([
        ['name'=>'BSc'],
        ['name'=>'MSc'],
        ['name'=>'MBA'],
        ['name'=>'BCA']
    ]);
}
}
