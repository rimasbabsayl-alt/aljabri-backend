<?php

namespace Database\Seeders;

use App\Models\ServiceItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'مدير الفندق',
                'email' => 'admin@aljabri.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'department' => 'الاستقبال / الإدارة',
            ],
            [
                'name' => 'موظف المقهى',
                'email' => 'cafe@aljabri.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'department' => 'المقهى',
            ],
            [
                'name' => 'موظف المغسلة',
                'email' => 'laundry@aljabri.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'department' => 'المغسلة',
            ],
            [
                'name' => 'موظف خدمات الغرف',
                'email' => 'rooms@aljabri.com',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'department' => 'خدمات الغرف',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(['email' => $data['email']], $data);
        }

        if (ServiceItem::count() === 0) {
            $items = [
                ['name' => 'إسبريسو', 'department' => 'المقهى', 'price' => 12, 'is_active' => true],
                ['name' => 'كابتشينو', 'department' => 'المقهى', 'price' => 15, 'is_active' => true],
                ['name' => 'آيس لاتيه', 'department' => 'المقهى', 'price' => 19, 'is_active' => true],
                ['name' => 'غسيل عادي', 'department' => 'المغسلة', 'price' => 15, 'is_active' => true],
                ['name' => 'تنظيف جاف', 'department' => 'المغسلة', 'price' => 25, 'is_active' => true],
                ['name' => 'كي فقط', 'department' => 'المغسلة', 'price' => 10, 'is_active' => true],
                ['name' => 'مناشف إضافية', 'department' => 'خدمات الغرف', 'price' => 0, 'is_active' => true],
                ['name' => 'تنظيف الغرفة', 'department' => 'خدمات الغرف', 'price' => 0, 'is_active' => true],
            ];

            foreach ($items as $item) {
                ServiceItem::create($item);
            }
        }
    }
}
