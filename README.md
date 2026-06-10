# Kumwell e-Commerce System

ระบบ e-Commerce แพลตฟอร์มพรีเมียม (Premium Showcase Landing Page & Catalog) ที่พัฒนาขึ้นโดยเน้นการแสดงผลเทคโนโลยีการทำความสะอาดอากาศอัจฉริยะ (Air Sanitation) เฟอร์นิเจอร์หรูหรา และสเปคสินค้าแบบลึกซึ้ง โดยออกแบบสถาปัตยกรรมด้านในอย่างสะอาดและเป็นระบบด้วยแนวคิด **Action-Service-Repository Pattern** บนระบบ Laravel

---

## 🚀 เอกสารการทำงานทั้งหมดของระบบ (Complete System Documentation)

เราได้จัดเตรียมคู่มือระบบและเอกสารหน้ารายการเว็บไว้เรียบร้อยแล้ว:

👉 **[อ่านคู่มือการทำงานระบบแบบละเอียดทั้งหมดได้ที่ SYSTEM.md](file:///c:/xampp/htdocs/kumwell_ecommerce/SYSTEM.md)**

👉 **[อ่านสรุปหน้าเว็บทั้งหมดได้ที่ PAGES.md](file:///c:/xampp/htdocs/kumwell_ecommerce/PAGES.md)**

---

## 🌟 ฟีเจอร์หลักของระบบ (Key Features)

1. **Premium Responsive User Interface** - ออกแบบโครงสร้างสไตล์โชว์รูมสินค้าเกรดพรีเมียม หน้าจอรองรับทุกขนาดอุปกรณ์พร้อมเอฟเฟกต์ Glassmorphism หรูหรา
2. **Action-Service-Repository Architecture** - แบ่งแยกความรับผิดชอบของโค้ดอย่างชัดเจนเพื่อการเขียนเทสและต่อเติมในอนาคตได้อย่างสมบูรณ์แบบ
3. **Smart Checkout & Stock Control** - ระบบคำนวณเงินและตรวจสอบสต็อกสินค้าด้วยความปลอดภัยสูงผ่านการใช้ Database Transactions เพื่อหลีกเลี่ยงสินค้าติดลบหรือตัดยอดซ้ำซ้อน
4. **Product Specification & Promotion Integration** - ระบบจับคู่โปรโมชันแบบสัมพันธ์หลายกลุ่มสินค้า (Many-to-Many) และระบบบันทึกสเปคเทคนิคแบบไม่จำกัดหัวข้อ

---

## 🛠️ โครงสร้างเทคโนโลยีหลัก (Technology Stack)

- **Backend Framework**: Laravel 11.x (PHP 8.2+)
- **Frontend Engine**: Blade Templates + Vanilla JS
- **Styling**: Tailwind CSS v4 + OKLCH Design Tokens
- **Database**: MySQL / MariaDB (ระบบจัดการความสัมพันธ์แบบ Eloquent ORM)

---

## 📖 วิธีการเริ่มต้นใช้งานด่วน (Quick Start)

หากต้องการรันเซิร์ฟเวอร์จำลองในเครื่องของคุณ:

```bash
# 1. คัดลอก Environment config
copy .env.example .env

# 2. ติดตั้ง Dependencies
composer install
npm install

# 3. สร้างคีย์และเคลียร์โครงสร้างพร้อมสร้างข้อมูลตัวอย่าง
php artisan key:generate
php artisan migrate:fresh --seed

# 4. สตาร์ทเซิร์ฟเวอร์รันระบบ
php artisan serve
npm run dev
```

รายละเอียดและผังการไหลของข้อมูล (Sequence Diagrams) เพิ่มเติม สามารถเข้าชมได้ที่เอกสารหลัก: [SYSTEM.md](file:///c:/xampp/htdocs/kumwell_ecommerce/SYSTEM.md)
