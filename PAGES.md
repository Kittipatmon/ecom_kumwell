# รายชื่อหน้าจอในระบบ (System Pages & Routes)

สรุปย่อหน้าเว็บหลักทั้งหมดที่มีในระบบ Kumwell e-Commerce รวมถึงไฟล์ควบคุมและเส้นทาง Route ในโค้ด

---

## 🖥️ หน้าเว็บหลัก (User Interface Pages)

### 1. หน้าแรก (Home / Landing Page)
* **URL**: `/` (Route Name: `home`)
* **Controller**: [ProductController@index](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Http/Controllers/Frontend/ProductController.php#L26)
* **View**: [welcome.blade.php](file:///c:/xampp/htdocs/kumwell_ecommerce/resources/views/welcome.blade.php)
* **การทำงาน**: แสดงแบนเนอร์โปรโมชัน, หมวดหมู่สินค้าทั้งหมด, รายการสินค้าขายดี (Best Sellers) และสินค้าที่ได้รับความนิยม (Popular Products)

### 2. หน้ารายละเอียดสินค้า (Product Detail Page)
* **URL**: `/products/{id}` (Route Name: `products.show`)
* **Controller**: [ProductController@show](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Http/Controllers/Frontend/ProductController.php#L32)
* **View**: [show.blade.php](file:///c:/xampp/htdocs/kumwell_ecommerce/resources/views/products/show.blade.php)
* **การทำงาน**: แสดงรายละเอียดสินค้าเดี่ยว, ข้อมูลสเปคเทคนิคด้านวิศวกรรม, ป้ายส่วนลดราคาสินค้า, ระบบฟอร์มสั่งซื้อด่วน (Quick Checkout) และแสดงสินค้าที่เกี่ยวข้องตามหมวดหมู่เดียวกัน

### 3. หน้าติดต่อเรา (Contact Page)
* **URL**: `/contact` (Route Name: `contact`)
* **View**: [contact.blade.php](file:///c:/xampp/htdocs/kumwell_ecommerce/resources/views/contact.blade.php)
* **การทำงาน**: แสดงแผนที่ที่ตั้งบริษัท ช่องทางการติดต่อ อีเมล และข้อมูลที่จำเป็นสำหรับติดต่อฝ่ายสนับสนุนของ Kumwell

### 4. หน้าเข้าสู่ระบบ / สมัครสมาชิก (Login & Register Page)
* **URL**:
  * เข้าสู่ระบบ: `/login` (Route Name: `login`)
  * สมัครสมาชิก: `/register` (Route Name: `register`)
* **View**: [login.blade.php](file:///c:/xampp/htdocs/kumwell_ecommerce/resources/views/auth/login.blade.php)
* **การทำงาน**: หน้าแสดงฟอร์มสำหรับการพิสูจน์ตัวตน โดยมีฟังก์ชันแท็บสำหรับสลับระหว่างหน้า Login และ Register (ปัจจุบันเขียนระบบควบคุมด้วย JavaScript สลับฝั่งหน้าบ้าน)

---

## ⚡ เส้นทางรับส่งข้อมูลและ API (Data Handling Routes)

| เส้นทาง (URL) | วิธี (Method) | Route Name | คลาสที่ทำหน้าที่ควบคุม (Handler) |
| :--- | :--- | :--- | :--- |
| `/orders` | `POST` | `orders.store` | [OrderController@store](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Http/Controllers/Frontend/OrderController.php#L22) (สร้างคำสั่งซื้อใหม่และตัดสต็อก) |
| `/admin/products` | `POST` | `admin.products.store` | [BackendProductController@store](file:///c:/xampp/htdocs/kumwell_ecommerce/app/Http/Controllers/Backend/ProductController.php#L22) (ฟังก์ชัน Admin เพิ่มข้อมูลสินค้าใหม่พร้อมอัปโหลดรูปภาพ) |
| `/login` | `POST` | `login.post` | คอนโทรลเลอร์จำลองใน [web.php](file:///c:/xampp/htdocs/kumwell_ecommerce/routes/web.php#L32) (รอการเชื่อมต่อเข้ากับระบบหลัก) |
| `/register` | `POST` | `register.post` | คอนโทรลเลอร์จำลองใน [web.php](file:///c:/xampp/htdocs/kumwell_ecommerce/routes/web.php#L37) (รอการเชื่อมต่อเข้ากับระบบหลัก) |

---

*หมายเหตุ: สามารถดูโครงสร้าง Route ทั้งหมดในโค้ดต้นฉบับได้ที่ไฟล์ [web.php](file:///c:/xampp/htdocs/kumwell_ecommerce/routes/web.php)*
