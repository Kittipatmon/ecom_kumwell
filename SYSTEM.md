# คู่มือระบบ e-Commerce (Kumwell e-Commerce System Documentation)

เอกสารฉบับนี้อธิบายโครงสร้างระบบ สถาปัตยกรรมซอฟต์แวร์ การทำงานของหน้าเว็บบอร์ด/การสั่งซื้อ และฐานข้อมูลทั้งหมดของระบบ **Kumwell e-Commerce** ซึ่งพัฒนาด้วยเฟรมเวิร์ก Laravel พร้อมโครงสร้างสถาปัตยกรรมแบบ Action-Service-Repository Pattern เพื่อประสิทธิภาพในการขยายระบบและการทดสอบ

---

## 1. ภาพรวมสถาปัตยกรรมระบบ (System Architecture Overview)

ระบบใช้สถาปัตยกรรมแบบแยกเลเยอร์ (Layered Architecture) เพื่อให้การทำงานในแต่ละส่วนมีหน้าที่เดียวตามหลักการ Single Responsibility Principle (SRP):

```mermaid
graph TD
    Client[Browser / Client] -->|HTTP Request| Router[Routes/web.php]
    Router --> Controller[Controllers Layer]
    
    subgraph Action & Service Layer
        Controller --> Action[Actions Layer]
        Action --> Service[Services Layer]
    end
    
    subgraph Data Access Layer
        Service --> RepoInterface[Repository Interfaces]
        RepoInterface -->|Dependency Injection| EloquentRepo[Eloquent Repositories]
        EloquentRepo --> Model[Models Layer]
        Model --> DB[(Database)]
    end
```

### เลเยอร์และการทำหน้าที่ (System Layers)

| เลเยอร์ | ที่ตั้งในโปรเจกต์ | หน้าที่ความรับผิดชอบ |
| :--- | :--- | :--- |
| **HTTP Routing** | [routes/web.php](file:///c:/xampp/htdocs/kumwell_ecommerce/routes/web.php) | กำหนดเส้นทางการเรียกใช้งาน (Routes) และแมป URL ไปยัง Controller |
| **Controllers** | [app/Http/Controllers](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Http/Controllers) | ควบคุมรับข้อมูลเข้า (Request Validation ผ่าน FormRequests) และส่งผลลัพธ์ออก (Response) |
| **Actions** | [app/Actions](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Actions) | เป็นคลาสสำหรับจุดประสงค์เดียว (Single-Action Class) สำหรับเชื่อมโยง Service ต่างๆ มาทำงานร่วมกันตาม Use Case |
| **Services** | [app/Services](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Services) | จัดการตรรกะทางธุรกิจหลัก (Business Logic) เช่น การคำนวณราคาสั่งซื้อและการตรวจสอบสต็อกสินค้า |
| **Repositories** | [app/Repositories](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Repositories) | แยกตรรกะการเข้าถึงฐานข้อมูล (Data Access) ออกจากธุรกิจผ่านอินเตอร์เฟส เพื่อความยืดหยุ่นและการเขียน Unit Test |
| **Models** | [app/Models](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Models) | คลาสจำลองโครงสร้างและตารางฐานข้อมูล (Eloquent Models) พร้อมความสัมพันธ์ระหว่างตาราง (Relations) |

---

## 2. โครงสร้างโฟลเดอร์ของระบบ (Directory Structure Map)

โครงสร้างไดเรกทอรีสำคัญภายใต้โฟลเดอร์แอปพลิเคชัน:

```text
c:/xampp/htdocs/kumwell_ecommerce/
├── app/
│   ├── Actions/                       # คลาสการทำงานแบบ Single-action แยกตามระบบ
│   │   ├── Backend/                   # ระบบหลังบ้าน เช่น CreateProductAction
│   │   └── Frontend/                  # ระบบหน้าบ้าน เช่น PlaceOrderAction, GetLandingPageDataAction
│   ├── Http/
│   │   ├── Controllers/               # คอนโทรลเลอร์ควบคุม HTTP Requests
│   │   │   ├── Backend/               # ตัวจัดการสินค้าหลังบ้าน
│   │   │   └── Frontend/              # ตัวจัดการแสดงผลสินค้าและการสั่งซื้อ
│   │   └── Requests/                  # คลาสสำหรับตรวจสอบความถูกต้องของข้อมูล (Validation)
│   ├── Models/                        # Eloquent ORM Models (Product, Category, Order, ฯลฯ)
│   ├── Providers/                     # ตัวติดตั้งและเชื่อมต่อระบบ เช่น RepositoryServiceProvider
│   ├── Repositories/                  # เลเยอร์จัดการฐานข้อมูลเพื่อลดการเขียน Query ซ้ำซ้อน
│   │   ├── Contracts/                 # อินเตอร์เฟสระบุความต้องการฟังก์ชันของแต่ละโมดูล
│   │   └── Eloquent/                  # คลาสใช้งานจริงคู่กับ Laravel Eloquent
│   └── Services/                      # จัดการ Business Logic ทั้งหมดของระบบ
├── database/
│   ├── migrations/                    # ไฟล์โครงสร้างตารางฐานข้อมูล
│   └── seeders/                       # ไฟล์สร้างข้อมูลตัวอย่างสำหรับการทดสอบระบบ
├── resources/
│   ├── css/                           # ไฟล์ปรับแต่งหน้าตาเว็บหลัก (Tailwind CSS v4 + OKLCH Tokens)
│   └── views/                         # หน้าแสดงผลแบบ Blade templates
│       ├── auth/                      # หน้าเข้าระบบและสมัครสมาชิก
│       ├── layouts/                   # เลย์เอาต์ส่วนหัว/ท้ายของหน้าเว็บ
│       ├── products/                  # หน้ารายละเอียดสินค้า
│       └── welcome.blade.php          # หน้า Landing Page หลักของระบบ
└── routes/
    └── web.php                        # ไฟล์กำหนดหน้าและปลายทาง URL ของระบบทั้งหมด
```

---

## 3. ผังการทำงานหลัก (Core Workflows)

### 3.1 การเข้าชมและแสดงผลหน้าแรก (Landing Page Flow)
คลาส [ProductController](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Http/Controllers/Frontend/ProductController.php#L26-L30) จะเรียกใช้งาน [GetLandingPageDataAction](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Actions/Frontend/GetLandingPageDataAction.php) เพื่อรวบรวมข้อมูลทั้งหมดในคราวเดียว:

```mermaid
sequenceDiagram
    autonumber
    User->>ProductController: เข้าชมหน้าแรก (/)
    ProductController->>GetLandingPageDataAction: execute()
    par เรียกใช้บริการหมวดหมู่สินค้า
        GetLandingPageDataAction->>CategoryService: getCategories()
        CategoryService->>CategoryRepository: all()
    and เรียกใช้บริการสินค้าขายดี
        GetLandingPageDataAction->>ProductService: getBestSellers()
        ProductService->>ProductRepository: getBestSellers()
    and เรียกใช้บริการสินค้าเป็นที่นิยม
        GetLandingPageDataAction->>ProductService: getPopularProducts()
        ProductService->>ProductRepository: getPopularProducts()
    and เรียกใช้บริการโปรโมชันพิเศษ
        GetLandingPageDataAction->>PromotionService: getActivePromotions()
        PromotionService->>PromotionRepository: getActivePromotions()
    end
    GetLandingPageDataAction-->>ProductController: ส่งข้อมูลอาเรย์รวมกลับไป
    ProductController-->>User: แสดงผลหน้า welcome.blade.php พร้อมข้อมูล
```

### 3.2 การทำรายการสั่งซื้อสินค้า (Checkout & Order Placement Flow)
กระบวนการสั่งซื้อจากผู้ใช้หน้าบ้านจะถูกประมวลผลผ่านระบบความปลอดภัยด้วย Database Transactions เพื่อป้องกันข้อมูลตกหล่นและสต็อกสินค้าติดลบ:

```mermaid
flowchart TD
    A[ผู้ใช้ส่งคำสั่งซื้อผ่านฟอร์ม] --> B(ตรวจสอบข้อมูลด้วย PlaceOrderRequest)
    B -->|ผ่าน| C[เรียกใช้ PlaceOrderAction]
    B -->|ไม่ผ่าน| Error[ส่งข้อผิดพลาดกลับไปยังหน้าจอ]
    
    C --> D[เริ่มระบบ Database Transaction]
    
    D --> E[วนลูปเช็ครายการสินค้าทีละรายการ]
    E --> F{มีสินค้าและสต็อกเพียงพอหรือไม่?}
    
    F -->|ไม่มี/สต็อกไม่พอ| G[ยกเลิก Transaction & โยน Exception]
    F -->|มีสต็อกเพียงพอ| H[คำนวณยอดเงินรวมราคาสินค้า]
    
    H --> I[วนลูปครบทุกชิ้นแล้ว]
    I --> J[สร้าง Order ID และสร้างเลขที่ใบสั่งซื้อ ORD-XXXX]
    J --> K[บันทึกรายการสินค้าสั่งซื้อลงตาราง order_items]
    K --> L[ตัดสต็อกสินค้าในตาราง products]
    L --> M[ยืนยันบันทึกข้อมูลทั้งหมด Commit Transaction]
    M --> N[ส่งผลการสั่งซื้อสำเร็จกลับไปหาผู้ใช้]
    G --> O[Rollback การทำงานคืนสต็อกเดิม]
```

รายละเอียดซอร์สโค้ดที่ควบคุมตรรกะนี้:
- คอนโทรลเลอร์ปลายทาง: [OrderController.php](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Http/Controllers/Frontend/OrderController.php#L22-L30)
- ตัวประสานงาน: [PlaceOrderAction.php](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Actions/Frontend/PlaceOrderAction.php#L20-L32)
- หัวใจตรรกะธุรกิจและ Transaction: [OrderService.php](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Services/OrderService.php#L47-L98)

---

## 4. โครงสร้างฐานข้อมูล (Database Schema & Relationships)

โครงสร้างตารางข้อมูลรวมถึงสเปคของฐานข้อมูลถูกออกแบบมาเพื่อรองรับสินค้าที่ระบุสเปคเชิงลึกและระบบโปรโมชัน:

```mermaid
erDiagram
    categories ||--o{ products : "belongs to"
    products ||--o{ product_specifications : "has specifications"
    products }o--o{ promotions : "belongs to many (product_promotion)"
    orders ||--|{ order_items : "has many"
    products ||--o{ order_items : "contained in"

    categories {
        bigint id PK
        string name
        string slug
        text description
        string image_path
    }

    products {
        bigint id PK
        string name
        text description
        decimal price
        int stock
        bigint category_id FK
        boolean is_popular
        boolean is_best_seller
        string image_path
    }

    product_specifications {
        bigint id PK
        bigint product_id FK
        string name
        string value
    }

    promotions {
        bigint id PK
        string name
        text description
        string discount_type
        decimal discount_value
        datetime start_date
        datetime end_date
        boolean is_active
        string image_path
    }

    orders {
        bigint id PK
        string order_number
        string customer_name
        string customer_email
        string customer_phone
        text shipping_address
        decimal total_amount
        string status "pending, paid, shipping, completed, cancelled"
    }

    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        decimal price
    }
```

### รายละเอียดความสัมพันธ์ของ Eloquent Models

1. **[Product](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Models/Product.php)**
   - `belongsTo(Category::class)` - ลิงก์หมวดหมู่หลักของสินค้า
   - `hasMany(ProductSpecification::class)` - สเปคเทคนิคของสินค้านั้นๆ (เช่น ยี่ห้อ, ขนาด, กำลังไฟ, มาตรฐานรับรอง)
   - `belongsToMany(Promotion::class)` - สินค้าสามารถเข้าร่วมโปรโมชันได้หลายรายการผ่านตารางกลาง `product_promotion`
   - `hasMany(OrderItem::class)` - บันทึกประวัติการขายสินค้าในคำสั่งซื้อต่างๆ

2. **[Order](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Models/Order.php)**
   - `hasMany(OrderItem::class)` - รายการสินค้าปลีกย่อยในคำสั่งซื้อนี้
   - `belongsToMany(Product::class)->withPivot('quantity', 'price')` - รายการสินค้าที่ถูกซื้อผ่านคำสั่งซื้อนี้

3. **[Promotion](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Models/Promotion.php)**
   - `belongsToMany(Product::class)` - เชื่อมโยงกลุ่มสินค้าที่ได้ส่วนลดโปรโมชันเฉพาะตัว

---

## 5. การตั้งค่าการออกแบบของหน้าบ้าน (Design System & CSS)

หน้าตาเว็บแอปพลิเคชัน (Frontend) ถูกปรับแต่งให้ดูพรีเมียม สไตล์โชว์รูมหรูหรา (Premium Showcase) โดยมีการใช้งานระบบโทนสี OKLCH ในไฟล์สไตล์หลัก:

- **ไฟล์สไตล์**: [app.css](file:///c:/xampp/htdocs/kumwell_ecommerce/resources/css/app.css)

### ระบบสี OKLCH (Color Palette)
ใช้ระบบสี OKLCH เพื่อความสว่างที่ตรงกับสายตามนุษย์มากที่สุดตามที่กำหนดไว้ใน [DESIGN.md](file:///c:/xampp/htdocs/kumwell_ecommerce/DESIGN.md):

```css
--color-brand-bg: oklch(0.955 0.027 230.3);      /* สีพื้นหลังโทนเย็น Icy White */
--color-brand-surface: oklch(0.975 0.015 230.3); /* สีพื้นผิวการ์ดและเลเยอร์ย่อย */
--color-brand-ink: oklch(0.150 0.020 252.0);     /* สีตัวอักษรหลัก Deep Navy Slate */
--color-brand-primary: oklch(0.704 0.159 252.0); /* สีน้ำเงินหลักของแบรนด์ (#4BA3FF) */
```

### ดีไซน์เอฟเฟกต์เด่นในโปรเจกต์ (Special UI Utilities)
1. **Glassmorphism (`@utility glass`)**: สร้างแผงควบคุมลอยหลังกระจกฝ้าด้วย `backdrop-filter: blur(16px)` และเงาบางเบาหรูหรา
2. **Atmospheric Flow Animation (`@utility animate-pulse-flow`)**: แอนิเมชันลมหายใจแผ่วเบาเลียนแบบการทำงานของระบบแอร์และลมบริสุทธิ์
3. **Smooth Transitions (`@utility ease-out-quint`)**: ใช้เวลาเคลื่อนไหวของปุ่มและลิงก์ต่างๆ ด้วยความสมูทสูงสุด

---

## 6. คำแนะนำในการติดตั้งและเริ่มต้นใช้งาน (Installation & Commands)

หากต้องการรันระบบหรือทดสอบฐานข้อมูล:

### การจัดเตรียมสภาพแวดล้อม (Local Setup)
1. คัดลอกและสร้างไฟล์สิ่งแวดล้อม:
   ```bash
   copy .env.example .env
   ```
2. ติดตั้ง Composer Dependencies:
   ```bash
   composer install
   ```
3. ติดตั้ง Node Dependencies:
   ```bash
   npm install
   ```
4. สร้างคีย์ความปลอดภัย:
   ```bash
   php artisan key:generate
   ```

### จัดการโครงสร้างฐานข้อมูลและข้อมูลตัวอย่าง (Database Setup)
5. สร้างตารางพร้อมทดลองข้อมูลตัวอย่างจำลองสินค้าและระบบโปรโมชัน:
   ```bash
   php artisan migrate:fresh --seed
   ```

### การรันเซิร์ฟเวอร์โลคัล (Running Local Servers)
6. สตาร์ทเซิร์ฟเวอร์ backend:
   ```bash
   php artisan serve
   ```
7. สตาร์ทเซิร์ฟเวอร์สำหรับ frontend (รันสไตล์ Tailwind v4):
   ```bash
   npm run dev
   ```

---

*หมายเหตุ: ข้อมูลตัวอย่างสินค้าและการจับคู่แบรนด์ได้รับการกำหนดค่าผ่านระบบ [DatabaseSeeder](file:///c:/xampp/htdocs/kumwell_ecommerce/database/seeders/DatabaseSeeder.php) เรียบร้อยแล้ว ซึ่งประกอบไปด้วยสินค้ากลุ่มเครื่องกรองอากาศอัจฉริยะอย่าง JONIX Cube และแผงกรองอากาศอาคารขนาดใหญ่*


