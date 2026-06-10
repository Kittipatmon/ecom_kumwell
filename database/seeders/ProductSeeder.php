<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductSpecification;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $airSanitation = Category::where('slug', 'air-sanitation')->first();
        $bathroom = Category::where('slug', 'bathroom')->first();
        $kitchen = Category::where('slug', 'kitchen')->first();
        $furniture = Category::where('slug', 'furniture')->first();
        $floorWall = Category::where('slug', 'floor-and-wall')->first();

        $products = [
            [
                'name' => 'JONIX Cube',
                'description' => 'เครื่องฟอกอากาศและกำจัดเชื้อโรคอัจฉริยะ ดีไซน์กะทัดรัด เหมาะสำหรับสำนักงาน โรงพยาบาล โรงแรม และพื้นที่สาธารณะ ช่วยยกระดับคุณภาพอากาศให้สะอาดและปลอดภัยยิ่งขึ้น',
                'price' => 18500.00,
                'stock' => 50,
                'category_id' => $airSanitation->id,
                'is_popular' => true,
                'is_best_seller' => true,
                'image_path' => '/images/Screenshot_2026-06-09_092608-removebg-preview.png',
                'specs' => [
                    'Coverage Area' => 'Up to 85 m²',
                    'Technology' => 'Non-Thermal Plasma (NTP)',
                    'Dimensions' => '238 x 238 x 256 mm',
                    'Applications' => 'Offices, Hotels, Public Spaces',
                ]
            ],
            [
                'name' => 'MATE LINE',
                'description' => 'Advanced Air Sanitation System สำหรับอาคารและพื้นที่เชิงพาณิชย์ ช่วยกำจัดเชื้อโรค ลดกลิ่น และยกระดับคุณภาพอากาศภายในอาคาร',
                'price' => 45000.00,
                'stock' => 20,
                'category_id' => $airSanitation->id,
                'is_popular' => true,
                'is_best_seller' => true,
                'image_path' => '/images/image-removebg-preview (1).png',
                'specs' => [
                    'Purification Rate' => '99.9% Bacteria & Odor Removal',
                    'Installation' => 'Wall Mounted / Ceiling Integrated',
                    'Ideal Spaces' => 'Commercial Buildings, Large Halls',
                    'Control Interface' => 'Smart Connected / Automation',
                ]
            ],
            [
                'name' => 'STEEL SERIES',
                'description' => 'Industrial Air Sterilization Unit ผลิตจากสแตนเลสคุณภาพสูง รองรับงาน HVAC และอุตสาหกรรมที่ต้องการมาตรฐานด้านสุขอนามัยสูง',
                'price' => 95000.00,
                'stock' => 10,
                'category_id' => $airSanitation->id,
                'is_popular' => true,
                'is_best_seller' => true,
                'image_path' => '/images/image-removebg-preview.png',
                'specs' => [
                    'Chassis Material' => 'AISI 304 Stainless Steel',
                    'HVAC Integration' => 'Compatible with heavy ducting',
                    'Airflow Capacity' => 'Heavy Duty High-Flow',
                    'Standard' => 'High Hygiene Grade Certification',
                ]
            ],
            [
                'name' => 'Modern Matte Black Kitchen Mixer Faucet',
                'description' => 'ก๊อกน้ำคู่ผสมอ่างล้างจาน สีดำด้านสไตล์ลักชัวรี ปรับทิศทางง่าย',
                'price' => 7500.00,
                'stock' => 10,
                'category_id' => $kitchen->id,
                'is_popular' => false,
                'is_best_seller' => false,
                'image_path' => '/images/prod_faucet.png',
                'specs' => [
                    'Material' => 'Solid Brass',
                    'Finish' => 'Matte Black Electroplated',
                    'Installation Type' => 'Deck Mounted',
                ]
            ],
            [
                'name' => 'Premium Oak Hardwood Flooring Planks',
                'description' => 'พื้นไม้โอ๊คแท้นำเข้า ผิวสัมผัสธรรมชาติ ทนทาน รักษาง่าย',
                'price' => 2490.00,
                'stock' => 150,
                'category_id' => $floorWall->id,
                'is_popular' => true,
                'is_best_seller' => false,
                'image_path' => '/images/prod_flooring.png',
                'specs' => [
                    'Wood Type' => 'Genuine Oak Wood',
                    'Thickness' => '14 mm',
                    'Country of Origin' => 'Germany',
                ]
            ],
            [
                'name' => 'Frosted Glass Sliding Door with Black Frame',
                'description' => 'ประตูกระจกบานเลื่อนขอบเหล็กสีดำด้าน แข็งแรงหรูหรามีระดับ',
                'price' => 18900.00,
                'stock' => 5,
                'category_id' => $bathroom->id,
                'is_popular' => true,
                'is_best_seller' => false,
                'image_path' => '/images/prod_glass_door.png',
                'specs' => [
                    'Glass Type' => 'Tempered Frosted Glass (8 mm)',
                    'Frame Material' => 'Powder-Coated Aluminum (Black)',
                    'Sliding Mechanism' => 'Heavy Duty Soft-Close Roller',
                ]
            ],
            [
                'name' => 'Luxury Textured Grey Ceramic Wall Tiles',
                'description' => 'กระเบื้องปูผนังเนื้อเซรามิก ลวดลายหินสเลตหรูสไตล์ยุโรป',
                'price' => 1290.00,
                'stock' => 200,
                'category_id' => $floorWall->id,
                'is_popular' => true,
                'is_best_seller' => false,
                'image_path' => '/images/prod_tiles.png',
                'specs' => [
                    'Material' => 'Ceramic',
                    'Texture' => 'Textured Slate Finish',
                    'Size' => '60x60 cm',
                ]
            ],
        ];

        foreach ($products as $productData) {
            $specs = $productData['specs'];
            unset($productData['specs']);

            $product = Product::updateOrCreate(
                ['name' => $productData['name']],
                $productData
            );

            // Create or update specifications
            foreach ($specs as $name => $value) {
                ProductSpecification::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'name' => $name,
                    ],
                    [
                        'value' => $value,
                    ]
                );
            }
        }
    }
}
