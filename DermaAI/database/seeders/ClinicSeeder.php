<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Clinic;

class ClinicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clinics = [
            [
                'name' => 'Bs. Nguyễn Thị Diệu Ly',
                'hotline' => '0987344385',
                'address' => 'Lô 14 khu B2.40, khu đô thị FPT, P.Hoà Hải, NHS, Đà Nẵng',
                'city' => 'Đà Nẵng',
                'district' => null,
                'is_active' => true
            ],
            [
                'name' => 'Bs. Võ Doãn Tuấn',
                'hotline' => '0905834628',
                'address' => '66 Nguyễn Phước Lan, Hoà Xuân, Cẩm Lệ, Đà Nẵng',
                'city' => 'Đà Nẵng',
                'district' => 'Cẩm Lệ',
                'is_active' => true
            ],
            [
                'name' => 'Bs. Thư',
                'hotline' => '0935656488',
                'address' => '191 Nguyễn Văn Linh, Đà Nẵng',
                'city' => 'Đà Nẵng',
                'district' => null,
                'is_active' => true
            ],
            [
                'name' => 'Phòng khám da liễu Ân Đức',
                'hotline' => '',
                'address' => '',
                'city' => 'Đà Nẵng',
                'district' => null,
                'is_active' => true
            ],
        ];

        foreach ($clinics as $clinic) {
            Clinic::create($clinic);
        }
    }
}
