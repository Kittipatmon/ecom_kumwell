<?php

namespace Database\Seeders;

use App\Models\Promotion;
use App\Models\Product;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $openingSale = Promotion::updateOrCreate(
            ['name' => 'Grand Opening Sale'],
            [
                'description' => 'ส่วนลดฉลองเปิดร้านใหม่สำหรับหมวดตกแต่งครัวและวัสดุปูพื้น',
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(30),
                'is_active' => true,
                'image_path' => '/images/promo_grand_opening.png',
            ]
        );

        $superDeal = Promotion::updateOrCreate(
            ['name' => 'Mid-Year Super Deal'],
            [
                'description' => 'ดีลพิเศษกลางปี ลดทันทีสำหรับกระจกกั้นห้องและห้องน้ำ',
                'discount_type' => 'fixed',
                'discount_value' => 2000.00,
                'start_date' => now()->subDays(2),
                'end_date' => now()->addDays(15),
                'is_active' => true,
                'image_path' => '/images/promo_mid_year.png',
            ]
        );

        // Associate openingSale with faucet and flooring
        $faucet = Product::where('name', 'like', '%Faucet%')->first();
        $flooring = Product::where('name', 'like', '%Flooring%')->first();
        if ($faucet && $flooring) {
            $openingSale->products()->sync([$faucet->id, $flooring->id]);
        }

        // Associate superDeal with glass door
        $glassDoor = Product::where('name', 'like', '%Glass Door%')->first();
        if ($glassDoor) {
            $superDeal->products()->sync([$glassDoor->id]);
        }
    }
}
