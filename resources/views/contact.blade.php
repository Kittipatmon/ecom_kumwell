<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>ติดต่อเรา — Kumwell Premium Cooling</title>
        <meta name="description" content="ติดต่อทีมงาน Kumwell สำหรับข้อสอบถามเกี่ยวกับระบบสุขอนามัยอากาศและระบบวิศวกรรมไฟฟ้าความเย็นมาตรฐานสากล">

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css'>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --font-sans: 'Outfit', 'Kanit', sans-serif;
            }
            body { font-family: 'Outfit', 'Kanit', sans-serif; }
            .text-balance { text-wrap: balance; }
            .text-pretty  { text-wrap: pretty;  }

            /* ── Form field — light surface (matches welcome's white sections) ── */
            .field {
                width: 100%;
                padding: 0.875rem 1rem;
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                color: #0f172a;
                font-size: 0.875rem;
                font-family: 'Outfit', 'Sarabun', sans-serif;
                outline: none;
                transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
                -webkit-appearance: none;
                appearance: none;
            }
            .field::placeholder { color: #94a3b8; }
            .field:focus {
                border-color: oklch(0.704 0.159 252.0);
                background: #fff;
                box-shadow: 0 0 0 3px rgba(75, 163, 255, 0.10);
            }
            textarea.field { resize: vertical; min-height: 140px; }
            select.field {
                cursor: pointer;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='rgba(15,23,42,0.35)' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 1rem center;
                padding-right: 2.5rem;
            }
            select.field option { background: #fff; color: #0f172a; }

            /* Info card */
            .info-card {
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .info-card:hover {
                border-color: oklch(0.704 0.159 252.0 / 0.35);
                box-shadow: 0 4px 20px rgba(75,163,255,0.06);
            }

            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    transition-duration: 0.01ms !important;
                    animation-duration: 0.01ms !important;
                }
            }
        </style>
    </head>

    {{-- body: same light bg as welcome --}}
    <body class="bg-white text-slate-800 min-h-screen selection:bg-brand-primary/20 selection:text-slate-900 overflow-x-hidden">

        <!-- ═══════════════════════════════════════════════════════════════
             Top Navigation — identical to welcome.blade.php
             ═══════════════════════════════════════════════════════════════ -->
        <header id="site-header" class="absolute top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent">
            <div class="max-w-7xl mx-auto px-8 py-6 flex items-center justify-between">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center group" aria-label="Kumwell — หน้าแรก">
                    <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="h-10 object-contain w-auto brightness-0 invert">
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-8 text-sm" aria-label="เมนูหลัก">
                    <a href="{{ route('home') }}" id="nav-home" data-translate="nav_home" class="text-white/85 hover:text-white transition-colors tracking-wide font-medium">หน้าแรก</a>
                    <a href="{{ route('home') }}#products" id="nav-products" data-translate="nav_products" class="text-white/85 hover:text-white transition-colors tracking-wide font-medium">สินค้าทั้งหมด</a>
                    <a href="{{ route('contact') }}" id="nav-contact" data-translate="nav_contact" class="text-white border-b-2 border-white pb-1 font-semibold tracking-wide" aria-current="page">ติดต่อเรา</a>
                    
                    <!-- Language Toggle Button -->
                    <button onclick="toggleLanguage()" class="flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-white/90 border border-white/20 hover:border-white/40 rounded transition-all duration-300">
                        <span id="lang-indicator">TH</span>
                    </button>

                    <a href="{{ route('login') }}" id="nav-login" data-translate="nav_login" class="px-5 py-2 text-xs font-bold tracking-wider text-white border border-white/40 hover:border-brand-primary hover:text-brand-primary rounded transition-all duration-300">เข้าสู่ระบบ</a>
                </nav>
            </div>
        </header>

        <!-- ═══════════════════════════════════════════════════════════════
             Hero — full-bleed photo + overlay, identical pattern to welcome
             ═══════════════════════════════════════════════════════════════ -->
        <section class="relative h-[55vh] min-h-[420px] flex items-center overflow-hidden bg-brand-ink">
            <!-- Background photo -->
            <div class="absolute inset-0 z-0">
                <img src="/images/bg_living_room.png" alt="Premium living room interior" class="w-full h-full object-cover">
                <!-- Same gradient overlay as welcome hero -->
                <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/30 to-black/50"></div>
            </div>

            <!-- Hero text -->
            <div class="relative z-10 max-w-7xl mx-auto px-8 w-full">
                <div class="max-w-2xl space-y-5 text-left">
                    <p data-translate="hero_tag" class="text-white/70 text-xs font-bold tracking-[0.25em] uppercase">ช่องทางติดต่อ</p>
                    <h1 class="text-white font-extrabold leading-[0.95] tracking-normal uppercase select-none text-balance">
                        <span data-translate="hero_title_1" class="text-5xl sm:text-6xl lg:text-7xl block">ติดต่อเรา</span>
                        <span data-translate="hero_title_2" class="text-5xl sm:text-6xl lg:text-7xl block">ฝ่ายบริการลูกค้า</span>
                    </h1>
                    <p data-translate="hero_subtitle" class="text-white/80 text-xs sm:text-sm font-normal tracking-[0.12em] uppercase leading-relaxed text-pretty">
                        เครื่องปรับอากาศ • ระบบระบายอากาศ • ระบบฟอกอากาศสะอาด • ควบคุมสภาพแวดล้อมสมบูรณ์แบบ
                    </p>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════════════
             Contact Content — white section like brand-story / categories
             ═══════════════════════════════════════════════════════════════ -->
        <section class="py-20 bg-white" aria-label="ช่องทางติดต่อ">
            <div class="max-w-7xl mx-auto px-8">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 lg:gap-16">

                    <!-- ── LEFT: Info ── -->
                    <aside class="lg:col-span-2 space-y-10">

                        <!-- Section label (same style as welcome "OUR CATEGORIES") -->
                        <div class="space-y-3">
                            <h2 data-translate="info_sub" class="text-xs font-bold text-brand-primary tracking-widest uppercase">Contact Info</h2>
                            <p data-translate="info_title" class="text-3xl sm:text-4xl font-bold tracking-tight text-brand-ink uppercase text-balance">
                                ช่องทางติดต่อเรา
                            </p>
                            <div class="w-16 h-[2px] bg-brand-ink mt-2"></div>
                        </div>

                        <!-- Info cards -->
                        <div class="space-y-3">
                            <!-- Address -->
                            <div class="info-card flex gap-4 p-5 rounded-xl border border-slate-100 bg-slate-50/50 group">
                                <div class="w-10 h-10 rounded-lg bg-brand-primary/10 flex items-center justify-center shrink-0 group-hover:bg-brand-primary/20 transition-colors">
                                    <i class="fi fi-rr-marker text-brand-primary flex items-center" aria-hidden="true"></i>
                                </div>
                                <address class="space-y-1 not-italic">
                                    <h3 data-translate="info_addr_title" class="text-slate-800 text-sm font-semibold tracking-wide">ที่อยู่</h3>
                                    <p data-translate="info_addr_desc" class="text-slate-500 text-xs leading-relaxed whitespace-pre-line">บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)
เลขที่ 358 ถนนเลี่ยงเมืองนนทบุรี
ตำบลบางกระสอ อำเภอเมืองนนทบุรี จังหวัดนนทบุรี</p>
                                </address>
                            </div>

                            <!-- Phone -->
                            <div class="info-card flex gap-4 p-5 rounded-xl border border-slate-100 bg-slate-50/50 group">
                                <div class="w-10 h-10 rounded-lg bg-brand-primary/10 flex items-center justify-center shrink-0 group-hover:bg-brand-primary/20 transition-colors">
                                    <i class="fi fi-rr-phone-call text-brand-primary flex items-center" aria-hidden="true"></i>
                                </div>
                                <div class="space-y-1">
                                    <h3 data-translate="info_phone_title" class="text-slate-800 text-sm font-semibold tracking-wide">โทรศัพท์</h3>
                                    <p><a href="tel:02-954-3455" class="text-slate-500 text-xs hover:text-brand-primary transition-colors">02-954-3455</a></p>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="info-card flex gap-4 p-5 rounded-xl border border-slate-100 bg-slate-50/50 group">
                                <div class="w-10 h-10 rounded-lg bg-brand-primary/10 flex items-center justify-center shrink-0 group-hover:bg-brand-primary/20 transition-colors">
                                    <i class="fi fi-rr-envelope text-brand-primary flex items-center" aria-hidden="true"></i>
                                </div>
                                <div class="space-y-1">
                                    <h3 data-translate="info_email_title" class="text-slate-800 text-sm font-semibold tracking-wide">อีเมล</h3>
                                    <p><a href="mailto:info@kumwell.com" class="text-slate-500 text-xs hover:text-brand-primary transition-colors">info@kumwell.com</a></p>
                                </div>
                            </div>

                            <!-- Hours -->
                            <div class="info-card flex gap-4 p-5 rounded-xl border border-slate-100 bg-slate-50/50 group">
                                <div class="w-10 h-10 rounded-lg bg-brand-primary/10 flex items-center justify-center shrink-0 group-hover:bg-brand-primary/20 transition-colors">
                                    <i class="fi fi-rr-clock text-brand-primary flex items-center" aria-hidden="true"></i>
                                </div>
                                <div class="space-y-1">
                                    <h3 data-translate="info_hours_title" class="text-slate-800 text-sm font-semibold tracking-wide">เวลาทำการ</h3>
                                    <p data-translate="info_hours_desc_1" class="text-slate-500 text-xs">จันทร์ – เสาร์: 09:00 – 18:00</p>
                                    <p data-translate="info_hours_desc_2" class="text-slate-500 text-xs">อาทิตย์: 10:00 – 16:00</p>
                                </div>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <div class="space-y-3">
                            <p data-translate="info_social" class="text-brand-muted text-[10px] font-bold tracking-[0.2em] uppercase">ติดตามเรา</p>
                            <div class="flex gap-3">
                                <a href="#" aria-label="Facebook" class="w-10 h-10 rounded-lg border border-brand-ink/15 flex items-center justify-center text-brand-muted hover:text-brand-primary hover:border-brand-primary/40 transition-all duration-200">
                                    <i class="fi fi-brands-facebook flex items-center text-sm" aria-hidden="true"></i>
                                </a>
                                <a href="#" aria-label="Instagram" class="w-10 h-10 rounded-lg border border-brand-ink/15 flex items-center justify-center text-brand-muted hover:text-brand-primary hover:border-brand-primary/40 transition-all duration-200">
                                    <i class="fi fi-brands-instagram flex items-center text-sm" aria-hidden="true"></i>
                                </a>
                                <a href="#" aria-label="LINE" class="w-10 h-10 rounded-lg border border-brand-ink/15 flex items-center justify-center text-brand-muted hover:text-brand-primary hover:border-brand-primary/40 transition-all duration-200">
                                    <i class="fi fi-brands-line flex items-center text-sm" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </aside>

                    <!-- ── RIGHT: Form ── -->
                    <div class="lg:col-span-3">
                        <div class="p-8 sm:p-10 rounded-2xl border border-brand-ink/[0.07] bg-white shadow-sm">
                            <h2 data-translate="form_title" class="text-xl font-bold text-brand-ink mb-1.5 tracking-tight">ส่งข้อความหาเรา</h2>
                            <p data-translate="form_subtitle" class="text-brand-muted text-xs mb-8">กรอกข้อมูลด้านล่าง เราจะติดต่อกลับโดยเร็วที่สุด</p>
 
                            <form id="contact-form" class="space-y-5" action="#" method="POST" novalidate>
                                @csrf
 
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div class="space-y-1.5">
                                        <label for="contact-name" data-translate="form_label_name" class="text-brand-ink/60 text-[11px] font-bold tracking-[0.18em] uppercase">
                                            ชื่อ *
                                        </label>
                                        <input id="contact-name" type="text" name="name" class="field"
                                            data-translate="form_placeholder_name" placeholder="ชื่อ-นามสกุล" required autocomplete="name">
                                    </div>
                                    <div class="space-y-1.5">
                                        <label for="contact-phone" data-translate="form_label_phone" class="text-brand-ink/60 text-[11px] font-bold tracking-[0.18em] uppercase">เบอร์โทร</label>
                                        <input id="contact-phone" type="tel" name="phone" class="field"
                                            placeholder="08x-xxx-xxxx" autocomplete="tel">
                                    </div>
                                </div>
 
                                <div class="space-y-1.5">
                                    <label for="contact-email" data-translate="form_label_email" class="text-brand-ink/60 text-[11px] font-bold tracking-[0.18em] uppercase">
                                        อีเมล *
                                    </label>
                                    <input id="contact-email" type="email" name="email" class="field"
                                        placeholder="email@example.com" required autocomplete="email">
                                </div>
 
                                <div class="space-y-1.5">
                                    <label for="contact-subject" data-translate="form_label_subject" class="text-brand-ink/60 text-[11px] font-bold tracking-[0.18em] uppercase">หัวข้อ</label>
                                    <select id="contact-subject" name="subject" class="field">
                                        <option value="" data-translate="opt_choose">-- เลือกหัวข้อ --</option>
                                        <option value="product" data-translate="opt_product">สอบถามสินค้า</option>
                                        <option value="quote" data-translate="opt_quote">ขอใบเสนอราคา</option>
                                        <option value="visit" data-translate="opt_visit">นัดชมสินค้า</option>
                                        <option value="support" data-translate="opt_support">บริการหลังการขาย</option>
                                        <option value="other" data-translate="opt_other">อื่นๆ</option>
                                    </select>
                                </div>
 
                                <div class="space-y-1.5">
                                    <label for="contact-message" data-translate="form_label_msg" class="text-brand-ink/60 text-[11px] font-bold tracking-[0.18em] uppercase">
                                        ข้อความ *
                                    </label>
                                    <textarea id="contact-message" name="message" class="field"
                                        data-translate="form_placeholder_msg" placeholder="รายละเอียดที่ต้องการสอบถาม..." required
                                        aria-describedby="msg-hint"></textarea>
                                    <p id="msg-hint" data-translate="form_msg_hint" class="text-brand-muted/60 text-[10px]">อธิบายรายละเอียดให้ครบถ้วน เพื่อให้เราตอบกลับได้ถูกต้อง</p>
                                </div>
 
                                <!-- Error alert -->
                                <div id="contact-error" class="hidden py-3 px-4 rounded-lg bg-red-50 border border-red-200 text-red-600 text-xs" role="alert"></div>
 
                                <!-- Submit button — same as welcome's "Shop now" CTA style -->
                                <button id="contact-submit" data-translate="form_submit" type="submit"
                                    class="w-full py-3.5 text-sm font-bold tracking-widest text-white bg-brand-ink hover:bg-brand-primary rounded-lg transition-all duration-300 hover:shadow-[0_8px_24px_rgba(75,163,255,0.25)] active:scale-[0.98] uppercase disabled:opacity-50 disabled:cursor-not-allowed">
                                    ส่งข้อความ
                                </button>
 
                                <!-- Success state -->
                                <div id="contact-success" class="hidden text-center py-5 px-5 rounded-xl bg-green-50 border border-green-200" role="status" aria-live="polite">
                                    <p data-translate="form_success_title" class="text-green-700 font-semibold text-sm">✓ ส่งข้อความเรียบร้อยแล้ว</p>
                                    <p data-translate="form_success_desc" class="text-green-600/70 text-xs mt-1">เราจะติดต่อกลับภายใน 24 ชั่วโมง</p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════════════
             Map Section
             ═══════════════════════════════════════════════════════════════ -->
        <section class="w-full bg-white block" aria-label="แผนที่ที่ตั้ง">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3873.6434124883417!2d100.49308289999999!3d13.8604305!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e29c9301057693%3A0xf89f8553e77a61eb!2sKumwell%20Corporation%20PLC.%20(Head%20Office)!5e0!3m2!1sen!2sth!4v1780908454865!5m2!1sen!2sth" 
                width="100%" 
                height="450" 
                style="border:0; display:block;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="แผนที่ที่ตั้ง Kumwell Corporation PLC."
                class="w-full"
            ></iframe>
        </section>


        @include('layouts.footer')

        <script>
            // ── Sticky Nav — identical logic to welcome.blade.php ─────────────
            (function () {
                const header = document.getElementById('site-header');
                if (!header) return;
                const THRESHOLD_ADD    = 80;
                const THRESHOLD_REMOVE = 20;
                let isSolid = false;
                let ticking = false;

                function updateNav() {
                    const y = window.scrollY;
                    if (!isSolid && y > THRESHOLD_ADD) {
                        isSolid = true;
                        header.classList.add('bg-brand-ink/95', 'backdrop-blur-md', 'shadow-lg');
                        header.classList.remove('bg-transparent');
                    } else if (isSolid && y < THRESHOLD_REMOVE) {
                        isSolid = false;
                        header.classList.remove('bg-brand-ink/95', 'backdrop-blur-md', 'shadow-lg');
                        header.classList.add('bg-transparent');
                    }
                    ticking = false;
                }

                window.addEventListener('scroll', function () {
                    if (!ticking) { window.requestAnimationFrame(updateNav); ticking = true; }
                }, { passive: true });
            })();

            // ── Contact form ──────────────────────────────────────────────────
            (function () {
                const form    = document.getElementById('contact-form');
                const btn     = document.getElementById('contact-submit');
                const success = document.getElementById('contact-success');
                const errBox  = document.getElementById('contact-error');

                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    errBox.classList.add('hidden');

                    const name  = document.getElementById('contact-name').value.trim();
                    const email = document.getElementById('contact-email').value.trim();
                    const msg   = document.getElementById('contact-message').value.trim();

                    if (!name || !email || !msg) {
                        errBox.textContent = 'กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน (ชื่อ, อีเมล, ข้อความ)';
                        errBox.classList.remove('hidden');
                        return;
                    }

                    btn.textContent = 'กำลังส่ง...';
                    btn.disabled = true;

                    // Simulate API — replace with real fetch when backend is ready
                    setTimeout(function () {
                        form.classList.add('hidden');
                        success.classList.remove('hidden');
                    }, 900);
                });
            })();
            // ── Client-Side Localization ─────────────────────────────────────
            const translations = {
                th: {
                    nav_home: 'หน้าแรก',
                    nav_products: 'สินค้าทั้งหมด',
                    nav_contact: 'ติดต่อเรา',
                    nav_login: 'เข้าสู่ระบบ',
                    hero_tag: 'ช่องทางติดต่อ',
                    hero_title_1: 'ติดต่อเรา',
                    hero_title_2: 'ฝ่ายบริการลูกค้า',
                    hero_subtitle: 'เครื่องปรับอากาศ • ระบบระบายอากาศ • ระบบฟอกอากาศสะอาด • ควบคุมสภาพแวดล้อมสมบูรณ์แบบ',
                    info_sub: 'ข้อมูลการติดต่อ',
                    info_title: 'ช่องทางติดต่อเรา',
                    info_addr_title: 'ที่อยู่',
                    info_addr_desc: 'บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)\nเลขที่ 358 ถนนเลี่ยงเมืองนนทบุรี\nตำบลบางกระสอ อำเภอเมืองนนทบุรี จังหวัดนนทบุรี',
                    info_phone_title: 'โทรศัพท์',
                    info_email_title: 'อีเมล',
                    info_hours_title: 'เวลาทำการ',
                    info_hours_desc_1: 'จันทร์ – เสาร์: 09:00 – 18:00',
                    info_hours_desc_2: 'อาทิตย์: 10:00 – 16:00',
                    info_social: 'ติดตามเรา',
                    form_title: 'ส่งข้อความหาเรา',
                    form_subtitle: 'กรอกข้อมูลด้านล่าง เราจะติดต่อกลับโดยเร็วที่สุด',
                    form_label_name: 'ชื่อ *',
                    form_placeholder_name: 'ชื่อ-นามสกุล',
                    form_label_phone: 'เบอร์โทร',
                    form_label_email: 'อีเมล *',
                    form_label_subject: 'หัวข้อ',
                    form_label_msg: 'ข้อความ *',
                    form_placeholder_msg: 'รายละเอียดที่ต้องการสอบถาม...',
                    form_msg_hint: 'อธิบายรายละเอียดให้ครบถ้วน เพื่อให้เราตอบกลับได้ถูกต้อง',
                    form_submit: 'ส่งข้อความ',
                    form_success_title: '✓ ส่งข้อความเรียบร้อยแล้ว',
                    form_success_desc: 'เราจะติดต่อกลับภายใน 24 ชั่วโมง',
                    opt_choose: '-- เลือกหัวข้อ --',
                    opt_product: 'สอบถามสินค้า',
                    opt_quote: 'ขอใบเสนอราคา',
                    opt_visit: 'นัดชมสินค้า',
                    opt_support: 'บริการหลังการขาย',
                    opt_other: 'อื่นๆ'
                },
                en: {
                    nav_home: 'Home',
                    nav_products: 'All Product',
                    nav_contact: 'Contact',
                    nav_login: 'Login',
                    hero_tag: 'Get in Touch',
                    hero_title_1: 'Contact',
                    hero_title_2: 'Us',
                    hero_subtitle: 'AIR CONDITIONING • AIR VENTILATION • AIR SANITATION • CLEAN CLIMATE SOLUTIONS',
                    info_sub: 'Contact Info',
                    info_title: 'Contact Us',
                    info_addr_title: 'Address',
                    info_addr_desc: 'Kumwell Corporation PLC. (Head Office)\nNo. 358 Nonthaburi Bypass Road\nBang Kraso Sub-district, Mueang Nonthaburi District, Nonthaburi Province',
                    info_phone_title: 'Phone',
                    info_email_title: 'Email',
                    info_hours_title: 'Working Hours',
                    info_hours_desc_1: 'Mon – Sat: 09:00 – 18:00',
                    info_hours_desc_2: 'Sun: 10:00 – 16:00',
                    info_social: 'Follow Us',
                    form_title: 'Send Us a Message',
                    form_subtitle: 'Fill in the information below and we will contact you shortly.',
                    form_label_name: 'Name *',
                    form_placeholder_name: 'Your Name',
                    form_label_phone: 'Phone Number',
                    form_label_email: 'Email *',
                    form_label_subject: 'Subject',
                    form_label_msg: 'Message *',
                    form_placeholder_msg: 'Message details...',
                    form_msg_hint: 'Explain your inquiries in detail so we can reply correctly.',
                    form_submit: 'Send Message',
                    form_success_title: '✓ Message Sent Successfully',
                    form_success_desc: 'We will get back to you within 24 hours.',
                    opt_choose: '-- Select Subject --',
                    opt_product: 'Product Inquiry',
                    opt_quote: 'Request a Quote',
                    opt_visit: 'Schedule a Showroom Visit',
                    opt_support: 'After-sales Support',
                    opt_other: 'Other'
                }
            };

            let currentLang = 'th';

            function applyLanguage(lang) {
                currentLang = lang;
                localStorage.setItem('preferredLang', currentLang);
                document.documentElement.lang = currentLang;
                const indicator = document.getElementById('lang-indicator');
                if (indicator) indicator.textContent = currentLang.toUpperCase();
                
                document.querySelectorAll('[data-translate]').forEach(el => {
                    const key = el.getAttribute('data-translate');
                    if (translations[currentLang] && translations[currentLang][key]) {
                        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
                            el.placeholder = translations[currentLang][key];
                        } else {
                            el.textContent = translations[currentLang][key];
                        }
                    }
                });
            }

            function toggleLanguage() {
                const nextLang = currentLang === 'th' ? 'en' : 'th';
                applyLanguage(nextLang);
            }

            document.addEventListener('DOMContentLoaded', () => {
                const savedLang = localStorage.getItem('preferredLang') || 'th';
                applyLanguage(savedLang);
            });
        </script>
    </body>
</html>
