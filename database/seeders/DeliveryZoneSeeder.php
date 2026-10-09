<?php
namespace App\Models;
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryZone;

class DeliveryZoneSeeder extends Seeder
{
    public function run(): void
    {
        // مسح القديم لتجنب التكرار
        DeliveryZone::truncate();

        // سعر التاكسي الموحد لكل مناطق المدينة (عدليه حسب الرقم المطلوب عندك)
        $unifiedTaxiPriceForCity = 70; 

        // 1. مناطق المدينة (أسعار الموتوسيكل من الشيت، والتاكسي موحد)
        $cityZones = [
            ['name' => 'الأولى', 'motorcycle_price' => 25],
            ['name' => 'الثانية', 'motorcycle_price' => 25],
            ['name' => 'الثالثة', 'motorcycle_price' => 25],
            ['name' => 'الرابعة', 'motorcycle_price' => 25],
            ['name' => 'الخامسة', 'motorcycle_price' => 30],
            ['name' => 'السادسة', 'motorcycle_price' => 30],
            ['name' => 'السابعة', 'motorcycle_price' => 30],
            ['name' => 'الثامنة', 'motorcycle_price' => 30],
            ['name' => 'التاسعة', 'motorcycle_price' => 30],
            ['name' => 'العاشرة', 'motorcycle_price' => 30],
            ['name' => 'الحادي عشر', 'motorcycle_price' => 30],
            ['name' => 'الثاني عشر', 'motorcycle_price' => 30],
            ['name' => 'الثالث عشر', 'motorcycle_price' => 30],
            ['name' => 'الرابع عشر', 'motorcycle_price' => 35],
            ['name' => 'الخامس عشر', 'motorcycle_price' => 30],
            ['name' => 'السابع عشر', 'motorcycle_price' => 30],
            ['name' => 'الثامن عشر', 'motorcycle_price' => 40],
            ['name' => 'العشرون', 'motorcycle_price' => 40],
            ['name' => 'الحادي والعشرون', 'motorcycle_price' => 40],
            ['name' => 'الثاني والعشرون', 'motorcycle_price' => 44],
            ['name' => 'الثالث والعشرون', 'motorcycle_price' => 43],
            ['name' => 'الرابع والعشرون', 'motorcycle_price' => 40],
            ['name' => 'الخامس والعشرون', 'motorcycle_price' => 43],
            ['name' => 'السادس والعشرون', 'motorcycle_price' => 43],
            ['name' => 'السابع والعشرون', 'motorcycle_price' => 43],
            ['name' => 'الثامن والعشرون', 'motorcycle_price' => 45],
            ['name' => 'التاسع والعشرون', 'motorcycle_price' => 45],
            ['name' => 'الثلاثون', 'motorcycle_price' => 48],
            ['name' => 'الواحد والثلاثون', 'motorcycle_price' => 48],
            ['name' => 'الثاني والثلاثون', 'motorcycle_price' => 48],
            ['name' => 'الثالث والثلاثون', 'motorcycle_price' => 48],
            ['name' => 'الرابع والثلاثون', 'motorcycle_price' => 48],
            ['name' => 'الخامس والثلاثون', 'motorcycle_price' => 48],
            ['name' => 'السادس والثلاثون', 'motorcycle_price' => 48],
            ['name' => 'السابع والثلاثون', 'motorcycle_price' => 48],
            ['name' => 'ابني بيتك (1.2)', 'motorcycle_price' => 30], 
            ['name' => 'ابني بيتك (3)', 'motorcycle_price' => 35], 
            ['name' => 'حي الزيتون', 'motorcycle_price' => 70],
            ['name' => 'الفردوس', 'motorcycle_price' => 85],
            ['name' => 'النرگس', 'motorcycle_price' => 85],
            ['name' => 'النور', 'motorcycle_price' => 90],
            ['name' => 'الحي المميز', 'motorcycle_price' => 40],
            ['name' => 'الحي الروضة', 'motorcycle_price' => 50],
        ];

        foreach ($cityZones as $zone) {
            DeliveryZone::create([
                'name' => $zone['name'],
                'type' => 'city',
                'motorcycle_price' => $zone['motorcycle_price'],
                'taxi_price' => $unifiedTaxiPriceForCity,
            ]);
        }

        // 2. منطقة المصانع والجهات الخارجية (بأسعارها الخاصة)
        $factoriesZones = [
            ['name' => 'منطقة المصانع: الأول', 'motorcycle_price' => 35, 'taxi_price' => 100],
            ['name' => 'منطقة المصانع: الثاني', 'motorcycle_price' => 40, 'taxi_price' => 110],
            ['name' => 'منطقة المصانع: الثالث', 'motorcycle_price' => 45, 'taxi_price' => 120],
            ['name' => 'منطقة المصانع: الرابع', 'motorcycle_price' => 50, 'taxi_price' => 130],
            ['name' => 'منطقة المصانع: الخامس', 'motorcycle_price' => 60, 'taxi_price' => 140],
            ['name' => 'منطقة المصانع: السادس', 'motorcycle_price' => 70, 'taxi_price' => 150],
            ['name' => 'منطقة المصانع: السابع', 'motorcycle_price' => 85, 'taxi_price' => 170],
            ['name' => 'منطقة المصانع: الثامن', 'motorcycle_price' => 95, 'taxi_price' => null],
            ['name' => 'المطورين', 'motorcycle_price' => 85, 'taxi_price' => null],
            ['name' => 'الانتاج الحيواني', 'motorcycle_price' => 150, 'taxi_price' => null],
            ['name' => 'القرية التكنولوجية', 'motorcycle_price' => 75, 'taxi_price' => null],
           
        ];

        foreach ($factoriesZones as $zone) {
            DeliveryZone::create([
                'name' => $zone['name'],
                'type' => 'factories',
                'motorcycle_price' => $zone['motorcycle_price'],
                'taxi_price' => $zone['taxi_price'],
            ]);
        }
    }
}