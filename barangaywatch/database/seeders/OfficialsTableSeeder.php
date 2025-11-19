<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Official;

class OfficialsTableSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            ['position' => 'Mayor',            'name' => 'ATTY. ROBERTO C. CAJES'],
            ['position' => 'Vice Mayor',       'name' => 'JOAN CAJES'],
            ['position' => 'Barangay Captain', 'name' => 'HON. JOSE ALLAN N. NAMOC'],
            ['position' => 'Barangay Kagawad', 'name' => 'HON. ALAN T. CHAVEZ'],
            ['position' => 'Barangay Kagawad', 'name' => 'HON. CHRISTIAN ANTHONY C. AUXILIO'],
            ['position' => 'Barangay Kagawad', 'name' => 'HON. CARMILO N. TABADA'],
            ['position' => 'Barangay Kagawad', 'name' => 'HON. MARITES P. SIASON'],
            ['position' => 'Barangay Kagawad', 'name' => 'HON. FLORECER T. GONCALES, JR.'],
            ['position' => 'Barangay Kagawad', 'name' => 'HON. REYNALDO R. LUMACAD'],
            ['position' => 'Barangay Kagawad', 'name' => 'HON. LAURENCE L. GONZALES'],
            ['position' => 'SK Chairman',      'name' => 'HON. MARX FRED FROILAN T. VILLAMOR'],
        ];

        foreach ($officials as $official) {
            Official::create($official);
        }
    }
}
