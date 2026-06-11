<?php

namespace App\Repositories\Mock;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MockCategoryRepository implements CategoryRepositoryInterface
{
    private function getMockCategories(): array
    {
        return [
            new Category([
                'id' => 1,
                'name' => 'Ventilation Systems',
                'slug' => 'bathroom',
                'description' => 'ระบบระบายอากาศอัจฉริยะสำหรับห้องน้ำและพื้นที่อับชื้น ช่วยลดกลิ่นอับ ความชื้นสะสม และยับยั้งเชื้อราเพื่อสุขอนามัยที่ดี',
                'image_path' => '/images/bg_bathroom.png',
            ]),
            new Category([
                'id' => 2,
                'name' => 'Air Exhaust Solutions',
                'slug' => 'kitchen',
                'description' => 'ระบบดูดอากาศและขจัดกลิ่นสำหรับห้องครัวประสิทธิภาพสูง ป้องกันกลิ่นอาหารรบกวนส่วนอื่นๆ ของบ้าน',
                'image_path' => '/images/category_kitchen.png',
            ]),
            new Category([
                'id' => 3,
                'name' => 'Smart AC Unit',
                'slug' => 'furniture',
                'description' => 'เครื่องปรับอากาศอัจฉริยะ เทคโนโลยีประหยัดพลังงานระดับพรีเมียม ปรับทิศทางลม อุณหภูมิ และความชื้นอัตโนมัติ',
                'image_path' => '/images/category_furniture.png',
            ]),
            new Category([
                'id' => 4,
                'name' => 'Ducted & Ceiling HVAC',
                'slug' => 'floor-and-wall',
                'description' => 'ระบบปรับอากาศแบบฝังฝ้าและท่อดักท์ลมขนาดใหญ่ สำหรับบ้านพักอาศัยระดับลักชัวรี คอนโดมิเนียม และอาคารพาณิชย์',
                'image_path' => '/images/category_floor_wall.png',
            ]),
        ];
    }

    public function all(): Collection
    {
        $categories = $this->getMockCategories();
        
        // Ensure ids are set on the models (without saving them)
        foreach ($categories as $index => $category) {
            $category->exists = true; // Pretend it exists in database
            $category->id = $index + 1;
        }

        return new Collection($categories);
    }
}
