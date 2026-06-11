<?php

namespace App\Repositories\Mock;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductSpecification;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as EloquentPaginator;

class MockProductRepository implements ProductRepositoryInterface
{
    private function getMockProducts(): array
    {
        // Category Mocks
        $bathroom = new Category(['name' => 'Ventilation Systems', 'slug' => 'bathroom']);
        $bathroom->id = 1;
        $bathroom->exists = true;

        $kitchen = new Category(['name' => 'Air Exhaust Solutions', 'slug' => 'kitchen']);
        $kitchen->id = 2;
        $kitchen->exists = true;

        $furniture = new Category(['name' => 'Smart AC Unit', 'slug' => 'furniture']);
        $furniture->id = 3;
        $furniture->exists = true;

        $floorWall = new Category(['name' => 'Ducted & Ceiling HVAC', 'slug' => 'floor-and-wall']);
        $floorWall->id = 4;
        $floorWall->exists = true;

        // Product Mocks
        $p1 = new Product([
            'name' => 'Kumwell Smart Air Purifier 3in1',
            'description' => 'นวัตกรรมเครื่องฟอกอากาศอัจฉริยะ 3 ขั้นตอน กรองฝุ่น PM2.5 ยับยั้งเชื้อไวรัส และขจัดกลิ่นไม่พึงประสงค์ได้ถึง 99.9%',
            'price' => 15900.00,
            'stock' => 50,
            'category_id' => 3,
            'is_popular' => true,
            'is_best_seller' => true,
            'image_path' => '/images/3in1.png',
        ]);
        $p1->id = 1;
        $p1->exists = true;
        $p1->setRelation('category', $furniture);

        $spec1_1 = new ProductSpecification(['product_id' => 1, 'name' => 'ระบบฟอกอากาศ', 'value' => 'HEPA H13 Filter']);
        $spec1_1->id = 1;
        $spec1_1->exists = true;
        $spec1_2 = new ProductSpecification(['product_id' => 1, 'name' => 'พื้นที่ครอบคลุม', 'value' => '40-60 ตร.ม.']);
        $spec1_2->id = 2;
        $spec1_2->exists = true;
        $spec1_3 = new ProductSpecification(['product_id' => 1, 'name' => 'ระดับเสียง', 'value' => 'เงียบเพียง 22dB']);
        $spec1_3->id = 3;
        $spec1_3->exists = true;

        $p1->setRelation('specifications', new Collection([$spec1_1, $spec1_2, $spec1_3]));

        $p2 = new Product([
            'name' => 'Kumwell Ultra Clean Air Humidifier',
            'description' => 'เครื่องเพิ่มความชื้นระดับพรีเมียม ช่วยรักษาสมดุลความชื้นในอากาศ ป้องกันผิวแห้งและระบบทางเดินหายใจ ทำงานอัจฉริยะร่วมกับเครื่องปรับอากาศ',
            'price' => 8900.00,
            'stock' => 30,
            'category_id' => 3,
            'is_popular' => true,
            'is_best_seller' => true,
            'image_path' => '/images/image-removebg-preview.png',
        ]);
        $p2->id = 2;
        $p2->exists = true;
        $p2->setRelation('category', $furniture);

        $spec2_1 = new ProductSpecification(['product_id' => 2, 'name' => 'ความจุถังน้ำ', 'value' => '4.5 ลิตร']);
        $spec2_1->id = 4;
        $spec2_1->exists = true;
        $spec2_2 = new ProductSpecification(['product_id' => 2, 'name' => 'การควบคุม', 'value' => 'Smart App Control']);
        $spec2_2->id = 5;
        $spec2_2->exists = true;
        $spec2_3 = new ProductSpecification(['product_id' => 2, 'name' => 'ปรับระดับหมอก', 'value' => '3 ระดับ']);
        $spec2_3->id = 6;
        $spec2_3->exists = true;

        $p2->setRelation('specifications', new Collection([$spec2_1, $spec2_2, $spec2_3]));

        $p3 = new Product([
            'name' => 'Kumwell Pro Air Conditioner 12000 BTU',
            'description' => 'เครื่องปรับอากาศประหยัดไฟเบอร์ 5 ระดับ 3 ดาว เย็นเร็วทันใจด้วยระบบ Inverter เสียงเงียบสนิท พร้อมกรองอากาศฟอกฝุ่นในตัวเดียว',
            'price' => 25900.00,
            'stock' => 15,
            'category_id' => 3,
            'is_popular' => true,
            'is_best_seller' => true,
            'image_path' => '/images/image-removebg-preview (1).png',
        ]);
        $p3->id = 3;
        $p3->exists = true;
        $p3->setRelation('category', $furniture);

        $spec3_1 = new ProductSpecification(['product_id' => 3, 'name' => 'ขนาดความเย็น', 'value' => '12,000 BTU']);
        $spec3_1->id = 7;
        $spec3_1->exists = true;
        $spec3_2 = new ProductSpecification(['product_id' => 3, 'name' => 'ค่า SEER', 'value' => '22.5 (ประหยัดพลังงานขั้นสูง)']);
        $spec3_2->id = 8;
        $spec3_2->exists = true;
        $spec3_3 = new ProductSpecification(['product_id' => 3, 'name' => 'การรับประกัน', 'value' => 'คอมเพรสเซอร์ 10 ปี']);
        $spec3_3->id = 9;
        $spec3_3->exists = true;

        $p3->setRelation('specifications', new Collection([$spec3_1, $spec3_2, $spec3_3]));

        $p4 = new Product([
            'name' => 'Kumwell Smart Duct Air Exhauster',
            'description' => 'ระบบระบายอากาศแรงดันสูงสำหรับพื้นที่อับชื้นและห้องครัว ช่วยถ่ายเทอากาศและขจัดกลิ่นสะสมได้อย่างรวดเร็ว ไร้เสียงรบกวน',
            'price' => 12500.00,
            'stock' => 20,
            'category_id' => 2,
            'is_popular' => true,
            'is_best_seller' => false,
            'image_path' => '/images/category_kitchen.png',
        ]);
        $p4->id = 4;
        $p4->exists = true;
        $p4->setRelation('category', $kitchen);

        $spec4_1 = new ProductSpecification(['product_id' => 4, 'name' => 'แรงลม', 'value' => '350 CFM']);
        $spec4_1->id = 10;
        $spec4_1->exists = true;
        $spec4_2 = new ProductSpecification(['product_id' => 4, 'name' => 'ขนาดท่อ', 'value' => '6 นิ้ว']);
        $spec4_2->id = 11;
        $spec4_2->exists = true;

        $p4->setRelation('specifications', new Collection([$spec4_1, $spec4_2]));

        return [$p1, $p2, $p3, $p4];
    }

    public function all(): Collection
    {
        return new Collection($this->getMockProducts());
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        $products = $this->all();
        return new EloquentPaginator(
            $products->forPage(1, $perPage),
            $products->count(),
            $perPage,
            1,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    public function find(int $id): ?Product
    {
        $products = $this->all();
        return $products->firstWhere('id', $id);
    }

    public function findByCategory(string $category): Collection
    {
        $products = $this->all();
        return $products->filter(function ($product) use ($category) {
            return $product->category->slug === $category;
        });
    }

    public function create(array $data): Product
    {
        $product = new Product($data);
        $product->id = 999;
        $product->exists = true;
        return $product;
    }

    public function update(int $id, array $data): bool
    {
        return true;
    }

    public function delete(int $id): bool
    {
        return true;
    }

    public function decreaseStock(int $id, int $quantity): bool
    {
        return true;
    }

    public function getBestSellers(): Collection
    {
        $products = $this->all();
        return $products->where('is_best_seller', true);
    }

    public function getPopularProducts(): Collection
    {
        $products = $this->all();
        return $products->where('is_popular', true);
    }
}
