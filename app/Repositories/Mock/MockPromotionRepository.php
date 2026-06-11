<?php

namespace App\Repositories\Mock;

use App\Models\Promotion;
use App\Repositories\Contracts\PromotionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MockPromotionRepository implements PromotionRepositoryInterface
{
    private function getMockPromotions(): array
    {
        $promo1 = new Promotion([
            'id' => 1,
            'name' => 'GRAND OPENING',
            'description' => 'ฉลองเปิดตัวหน้าเว็บใหม่ รับส่วนลดพิเศษสูงสุด 10% สำหรับเครื่องปรับอากาศและระบบฟอกอากาศอัจฉริยะ',
            'discount_type' => 'percentage',
            'discount_value' => 10.00,
            'is_active' => true,
        ]);
        $promo1->exists = true;
        $promo1->setRelation('products', new Collection());

        $promo2 = new Promotion([
            'id' => 2,
            'name' => 'MID-YEAR SUPER SALE',
            'description' => 'ดีลเดือดกลางปี มอบส่วนลดพิเศษสูงสุด 2,000 บาท ทันทีสำหรับลูกค้า VIP คลับสะสมแต้มคูณสอง',
            'discount_type' => 'amount',
            'discount_value' => 2000.00,
            'is_active' => true,
        ]);
        $promo2->exists = true;
        $promo2->setRelation('products', new Collection());

        return [$promo1, $promo2];
    }

    public function getActivePromotions(): Collection
    {
        return new Collection($this->getMockPromotions());
    }
}
