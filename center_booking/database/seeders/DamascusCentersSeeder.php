<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Center;

class DamascusCentersSeeder extends Seeder
{
    public function run(): void
    {
        $centers = [
            [
                'name' => 'مركز الياسمين',
                'description' => 'مركز مخصص للأنشطة والاجتماعات والدورات التدريبية.',
                'address' => 'شارع الحمرا، جانب ساحة عرنوس',
                'city' => 'Damascus',
                'country' => 'Syria',
                'contact_number' => '+963 11 0000001',
                'status' => 'Active',
            ],
            [
                'name' => 'مركز الشام الحديث',
                'description' => 'مساحات مجهزة للعمل والاجتماعات والفعاليات.',
                'address' => 'المزة، شارع الجلاء',
                'city' => 'Damascus',
                'country' => 'Syria',
                'contact_number' => '+963 11 0000002',
                'status' => 'Active',
            ],
            [
                'name' => 'مركز الروضة للأعمال',
                'description' => 'مركز يوفر قاعات ومساحات متعددة للاستخدام.',
                'address' => 'حي الروضة، شارع العابد',
                'city' => 'Damascus',
                'country' => 'Syria',
                'contact_number' => '+963 11 0000003',
                'status' => 'Active',
            ],
            [
                'name' => 'مركز قاسيون',
                'description' => 'مساحات مناسبة للورشات والاجتماعات والأنشطة.',
                'address' => 'ركن الدين، شارع أسد الدين',
                'city' => 'Damascus',
                'country' => 'Syria',
                'contact_number' => '+963 11 0000004',
                'status' => 'Active',
            ],
            [
                'name' => 'مركز الياسمينة',
                'description' => 'مركز متعدد الاستخدامات مع قاعات مختلفة.',
                'address' => 'أبو رمانة، شارع المهدي بن بركة',
                'city' => 'Damascus',
                'country' => 'Syria',
                'contact_number' => '+963 11 0000005',
                'status' => 'Active',
            ],
            [
                'name' => 'مركز بردى',
                'description' => 'مساحات مخصصة للعمل الجماعي واللقاءات.',
                'address' => 'شارع بغداد، جانب ساحة التحرير',
                'city' => 'Damascus',
                'country' => 'Syria',
                'contact_number' => '+963 11 0000006',
                'status' => 'Active',
            ],
        ];

        foreach ($centers as $center) {
            Center::firstOrCreate(
                ['name' => $center['name']],
                $center
            );
        }
    }
}
