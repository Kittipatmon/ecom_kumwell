<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $product->name }} - Premium Product Details</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css'>
        
        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            :root {
                --font-sans: 'Outfit', 'Kanit', sans-serif;
            }
            body {
                font-family: 'Outfit', 'Kanit', sans-serif;
            }
        </style>
    </head>
    <body class="bg-white text-slate-800 min-h-screen selection:bg-brand-primary/20 selection:text-slate-900 overflow-x-hidden">

        <!-- 1. Full-Width Promotion Carousel Banner -->
        <div id="promo-carousel" class="w-full h-[280px] sm:h-[360px] relative overflow-hidden bg-black group/carousel">
            <!-- Slides Container -->
            <div id="promo-slides" class="flex transition-transform duration-700 ease-in-out h-full w-full">
                @if(isset($promotions) && $promotions->count() > 0)
                    @foreach($promotions as $index => $promo)
                        @php
                            // Distinct backgrounds for slides for enhanced premium aesthetics
                            $bgs = ['/images/promo_banner.png', '/images/category_furniture.png', '/images/category_kitchen.png'];
                            $bg = $bgs[$index % count($bgs)];
                        @endphp
                        <div class="w-full h-full flex-shrink-0 relative flex items-center justify-center select-none">
                            <!-- Background Scenic Image -->
                            <img src="{{ $bg }}" alt="{{ $promo->name }}" class="absolute inset-0 w-full h-full object-cover opacity-60">
                            <!-- Dark gradient overlay for modern look and text readability -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-slate-950/70 pointer-events-none"></div>
                            
                            <!-- Dynamic Promotion Details -->
                            <div class="relative z-10 text-center space-y-3 px-12 max-w-3xl">
                                <span class="text-[10px] font-bold text-brand-primary tracking-[0.3em] uppercase block">Special Promotion</span>
                                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-light text-white tracking-[0.15em] uppercase leading-tight">
                                    {{ $promo->name }}
                                </h2>
                                <p class="text-white/80 text-xs sm:text-sm font-light tracking-wide max-w-xl mx-auto leading-relaxed">
                                    {{ $promo->description }}
                                </p>
                                <div class="pt-2">
                                    <span class="inline-block px-4 py-1 rounded-full text-[10px] font-bold tracking-wider text-black bg-brand-primary uppercase shadow-sm">
                                        @if($promo->discount_type === 'percentage')
                                            Save {{ number_format($promo->discount_value, 0) }}% Off
                                        @else
                                            Save ฿{{ number_format($promo->discount_value, 0) }} Off
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="w-full h-full flex-shrink-0 relative flex items-center justify-center select-none">
                        <img src="/images/promo_banner.png" alt="Special Promotion" class="absolute inset-0 w-full h-full object-cover opacity-70">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-slate-950/70 pointer-events-none"></div>
                        <div class="relative z-10 text-center space-y-3 px-8 max-w-3xl">
                            <span class="text-[10px] font-bold text-brand-primary tracking-[0.3em] uppercase block">Special Promotion</span>
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-light text-white tracking-[0.15em] uppercase leading-tight">
                                Exclusive Offer
                            </h2>
                            <p class="text-white/80 text-xs sm:text-sm font-light tracking-wide max-w-xl mx-auto leading-relaxed">
                                Upgrade your spaces with our premium air sanitation systems. Enquire today for custom architectural integrations.
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Carousel Controls -->
            <button id="promo-prev" class="absolute left-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white border border-white/5 opacity-0 group-hover/carousel:opacity-100 transition-all duration-300 z-20 cursor-pointer focus:outline-none" aria-label="Previous Slide">
                <i class="fi fi-rr-angle-small-left text-lg flex items-center"></i>
            </button>
            <button id="promo-next" class="absolute right-6 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white border border-white/5 opacity-0 group-hover/carousel:opacity-100 transition-all duration-300 z-20 cursor-pointer focus:outline-none" aria-label="Next Slide">
                <i class="fi fi-rr-angle-small-right text-lg flex items-center"></i>
            </button>

            <!-- Slide Indicator Dots -->
            <div id="promo-dots" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20"></div>
        </div>

        <!-- 2. Sticky Premium Navigation -->
        <header class="sticky top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all duration-300">
            <div class="max-w-7xl mx-auto px-8 py-4.5 flex items-center justify-between">
                <!-- Brand Logo (Kumwell Logo) -->
                <a href="/" class="flex items-center group">
                    <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="h-10 object-contain w-auto brightness-0">
                </a>

                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center gap-8 text-sm">
                    <a href="/" id="nav-home" data-translate="nav_home" class="text-slate-600 hover:text-brand-primary transition-colors tracking-wide font-medium">หน้าแรก</a>
                    <a href="/#products" id="nav-products" data-translate="nav_products" class="text-slate-600 hover:text-brand-primary transition-colors tracking-wide font-medium">สินค้าทั้งหมด</a>
                    <a href="{{ route('contact') }}" id="nav-contact" data-translate="nav_contact" class="text-slate-600 hover:text-brand-primary transition-colors tracking-wide font-medium">ติดต่อเรา</a>
                    
                    <!-- Language Toggle Button -->
                    <button onclick="toggleLanguage()" class="flex items-center gap-1.5 px-3 py-1 text-xs font-bold text-slate-800 border border-slate-200 hover:border-brand-primary rounded transition-all duration-300">
                        <span id="lang-indicator">TH</span>
                    </button>

                    <a href="{{ route('login') }}" id="nav-login" data-translate="nav_login" class="px-5 py-2 text-xs font-bold tracking-wider text-slate-800 border border-slate-200 hover:border-brand-primary hover:text-brand-primary rounded transition-all duration-300">เข้าสู่ระบบ</a>
                </nav>
            </div>
        </header>

        <!-- Main Product Section -->
        <main class="py-12">
            <div class="max-w-7xl mx-auto px-8">
                <!-- Breadcrumbs -->
                <nav class="flex items-center gap-2 text-xs font-light text-slate-400 mb-8" aria-label="Breadcrumb">
                    <a href="/" data-translate="bread_home" class="hover:text-brand-primary transition-colors">Home</a>
                    <i class="fi fi-rr-angle-small-right flex items-center text-sm"></i>
                    <a href="/#products" data-translate="bread_products" class="hover:text-brand-primary transition-colors">Products</a>
                    <i class="fi fi-rr-angle-small-right flex items-center text-sm"></i>
                    <span class="text-slate-900 font-medium">{{ $product->name }}</span>
                </nav>

                <!-- Product Showcase & Specs Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
                    <!-- Left Column: Premium Floating Image Showcase -->
                    <div class="lg:col-span-6 space-y-6">
                        <div class="relative w-full aspect-square bg-slate-50/70 rounded-3xl overflow-hidden flex items-center justify-center p-12 group transition-all duration-500 hover:shadow-xl">
                            <!-- Shine effect -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/20 to-white/40 opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                            
                            <!-- Main product image -->
                            <img src="{{ $product->image_path }}" alt="{{ $product->name }}" class="max-h-[380px] object-contain scale-95 group-hover:scale-100 transition-transform duration-700 ease-out-quint drop-shadow-[0_15px_30px_rgba(0,0,0,0.08)]">
                            
                            <!-- Category and Popular badges -->
                            <span class="absolute top-6 left-6 z-20 text-[10px] font-bold text-brand-primary tracking-[0.2em] uppercase">{{ $product->category->name ?? 'Air Sanitation' }}</span>
                            @if($product->is_popular)
                            <span data-translate="prod_popular" class="absolute top-6 right-6 z-20 text-[10px] font-bold text-white bg-brand-primary px-3.5 py-1 rounded-full tracking-[0.15em] uppercase shadow-sm">Popular</span>
                            @endif
                        </div>
                    </div>

                    <!-- Right Column: Organized Product Info details -->
                    <div class="lg:col-span-6 space-y-8 text-left">
                        <div class="space-y-4">
                            <span data-translate="prod_class" class="text-xs font-bold text-brand-primary tracking-[0.25em] uppercase block">Premium Class Product</span>
                            <h1 class="text-4xl lg:text-5xl font-semibold text-slate-900 tracking-tight leading-tight uppercase">{{ $product->name }}</h1>
                            <div class="flex items-center gap-4 pt-1">
                                <span class="text-3xl font-bold text-slate-900">฿{{ number_format($product->price) }}</span>
                                <span data-translate="prod_stock" class="text-xs text-emerald-600 bg-emerald-50 px-3 py-1 rounded-md font-semibold tracking-wider uppercase">In Stock</span>
                            </div>
                        </div>

                        <!-- Product Overview -->
                        <div class="border-t border-slate-100 pt-6">
                            <h3 data-translate="prod_overview" class="text-xs font-bold text-slate-900 tracking-widest uppercase mb-3">Product Overview</h3>
                            <p class="text-slate-600 text-sm sm:text-base font-light leading-relaxed">
                                {{ $product->description }}
                            </p>
                        </div>

                        <!-- Technical Specifications in Clean Divider Layout -->
                        @if($product->specifications && $product->specifications->count() > 0)
                        <div class="border-t border-slate-100 pt-6">
                            <h3 data-translate="prod_specs" class="text-xs font-bold text-slate-900 tracking-widest uppercase mb-4">Technical Specifications</h3>
                            <div class="divide-y divide-slate-100">
                                @foreach($product->specifications as $spec)
                                <div class="flex items-center justify-between py-3.5 text-xs sm:text-sm">
                                    <span class="text-slate-500 font-medium">{{ $spec->name }}</span>
                                    <span class="text-slate-900 font-light text-right">{{ $spec->value }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Main Actions CTA -->
                        <div class="border-t border-slate-100 pt-8 flex flex-col sm:flex-row gap-4">
                            <a href="#inquiry" data-translate="btn_inquire" class="flex-1 bg-slate-950 hover:bg-brand-primary text-white hover:text-white text-center py-4.5 rounded-xl text-xs font-bold tracking-widest uppercase transition-all duration-300 shadow-md">
                                Inquire / Request Quote
                            </a>
                            <a href="/" data-translate="btn_back" class="px-8 py-4.5 border border-slate-200 hover:border-brand-primary text-slate-700 hover:text-brand-primary text-center rounded-xl text-xs font-bold tracking-widest uppercase transition-all duration-300">
                                Back to Shop
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Section: Inquiry Form (Inside soft tinted section for depth) -->
                <section id="inquiry" class="mt-28 pt-20 border-t border-slate-100">
                    <div class="max-w-3xl mx-auto text-center space-y-12">
                        <div class="space-y-3">
                            <span data-translate="inquiry_tag" class="text-[10px] font-bold text-brand-primary tracking-[0.3em] uppercase block">Get In Touch</span>
                            <h2 data-translate="inquiry_title" class="text-3xl font-light tracking-[0.15em] text-slate-900 uppercase">Product Inquiry</h2>
                            <p data-translate="inquiry_desc" class="text-slate-500 text-xs sm:text-sm max-w-md mx-auto leading-relaxed font-light">
                                Fill out the form below to receive a personalized quote or technical advice regarding the product.
                            </p>
                        </div>

                        <!-- Inquiry Form -->
                        <form action="{{ route('orders.store') }}" method="POST" class="bg-slate-50 border border-slate-100 p-8 sm:p-12 rounded-3xl shadow-sm text-left space-y-6">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="customer_name" data-translate="form_label_name" class="text-[10px] font-bold text-slate-700 tracking-wider uppercase">Full Name</label>
                                    <input type="text" id="customer_name" name="customer_name" required data-translate="form_placeholder_name" placeholder="John Doe" class="w-full bg-white border border-slate-250/60 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-primary transition-colors text-slate-900">
                                </div>
                                <div class="space-y-2">
                                    <label for="customer_email" data-translate="form_label_email" class="text-[10px] font-bold text-slate-700 tracking-wider uppercase">Email Address</label>
                                    <input type="email" id="customer_email" name="customer_email" required data-translate="form_placeholder_email" placeholder="john@example.com" class="w-full bg-white border border-slate-250/60 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-primary transition-colors text-slate-900">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="shipping_address" data-translate="form_label_addr" class="text-[10px] font-bold text-slate-700 tracking-wider uppercase">Delivery Address / Company</label>
                                <textarea id="shipping_address" name="shipping_address" required rows="3" data-translate="form_placeholder_addr" placeholder="Specify your company name, installation site, or shipping address..." class="w-full bg-white border border-slate-250/60 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-primary transition-colors text-slate-900"></textarea>
                            </div>

                            <div class="pt-4">
                                <button type="submit" data-translate="btn_submit_inquiry" class="w-full bg-brand-primary hover:bg-brand-primary/95 text-white py-4.5 rounded-xl text-xs font-bold tracking-widest uppercase shadow-lg shadow-brand-primary/10 transition-all duration-300">
                                    Submit Inquiry Details
                                </button>
                            </div>
                        </form>
                    </div>
                </section>

                <!-- Section: Related Products -->
                @if(isset($relatedProducts) && $relatedProducts->count() > 0)
                <section class="mt-28 pt-20 border-t border-slate-100">
                    <div class="text-center space-y-3 mb-16">
                        <span data-translate="related_sub" class="text-[10px] font-bold text-brand-primary tracking-[0.3em] uppercase block">Exploration</span>
                        <h2 data-translate="related_title" class="text-2xl sm:text-3xl font-light tracking-[0.15em] text-slate-900 uppercase">Related Products</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                        @foreach($relatedProducts as $related)
                        <div class="group flex flex-col relative rounded-2xl overflow-hidden bg-white border border-slate-100 p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-500">
                            <!-- Image Container -->
                            <div class="relative aspect-square w-full bg-slate-50/50 rounded-xl overflow-hidden flex items-center justify-center p-6 transition-colors duration-500 group-hover:bg-slate-50/80">
                                <img src="{{ $related->image_path }}" alt="{{ $related->name }}" class="max-h-[160px] object-contain scale-95 group-hover:scale-100 transition-transform duration-700 ease-out-quint">
                            </div>
                            
                            <!-- Info -->
                            <div class="pt-5 flex-1 flex flex-col justify-between space-y-4 text-left">
                                <div class="space-y-1">
                                    <span class="text-[9px] font-semibold text-brand-primary tracking-[0.15em] uppercase block">{{ $related->category->name ?? 'Air Sanitation' }}</span>
                                    <h4 class="font-medium text-slate-900 text-base group-hover:text-brand-primary transition-colors duration-300 leading-snug tracking-tight">
                                        {{ $related->name }}
                                    </h4>
                                    <p class="text-slate-500 text-xs font-light leading-relaxed line-clamp-2">
                                        {{ $related->description }}
                                    </p>
                                </div>
                                <div class="flex items-center justify-between pt-3 border-t border-slate-50">
                                    <span class="text-sm font-semibold text-slate-900">฿{{ number_format($related->price) }}</span>
                                    <a href="{{ route('products.show', $related->id) }}" class="inline-flex items-center gap-1.5 text-[9px] font-bold tracking-[0.15em] uppercase text-slate-900 group-hover:text-brand-primary border-b border-transparent group-hover:border-brand-primary pb-0.5 transition-all duration-300">
                                        <span data-translate="btn_view">View</span>
                                        <i class="fi fi-rr-arrow-small-right flex items-center text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif
            </div>
        </main>

        <!-- Footer -->
        @include('layouts.footer')

        <!-- Carousel / Slider Javascript -->
        <script>
            (function () {
                const slides = document.getElementById('promo-slides');
                const prevBtn = document.getElementById('promo-prev');
                const nextBtn = document.getElementById('promo-next');
                const dotsContainer = document.getElementById('promo-dots');
                if (!slides) return;

                const slideCount = slides.children.length;
                if (slideCount <= 1) {
                    if (prevBtn) prevBtn.style.display = 'none';
                    if (nextBtn) nextBtn.style.display = 'none';
                    return;
                }

                let currentIndex = 0;
                let autoSlideInterval;

                // Create Dots
                for (let i = 0; i < slideCount; i++) {
                    const dot = document.createElement('button');
                    dot.className = `w-2 h-2 rounded-full transition-all duration-300 focus:outline-none cursor-pointer ${i === 0 ? 'bg-brand-primary w-4' : 'bg-white/40'}`;
                    dot.setAttribute('aria-label', `Go to slide ${i + 1}`);
                    dot.addEventListener('click', () => {
                        goToSlide(i);
                        resetAutoSlide();
                    });
                    dotsContainer.appendChild(dot);
                }

                const dots = dotsContainer.children;

                function updateSlides() {
                    slides.style.transform = `translateX(-${currentIndex * 100}%)`;
                    // Update dots
                    for (let i = 0; i < dots.length; i++) {
                        if (i === currentIndex) {
                            dots[i].classList.add('bg-brand-primary', 'w-4');
                            dots[i].classList.remove('bg-white/40');
                        } else {
                            dots[i].classList.remove('bg-brand-primary', 'w-4');
                            dots[i].classList.add('bg-white/40');
                        }
                    }
                }

                // Make sure carousel navigation translates properly
                function goToSlide(index) {
                    currentIndex = (index + slideCount) % slideCount;
                    updateSlides();
                }

                function nextSlide() {
                    goToSlide(currentIndex + 1);
                }

                function prevSlide() {
                    goToSlide(currentIndex - 1);
                }

                if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); resetAutoSlide(); });
                if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); resetAutoSlide(); });

                function startAutoSlide() {
                    autoSlideInterval = setInterval(nextSlide, 5000);
                }

                function resetAutoSlide() {
                    clearInterval(autoSlideInterval);
                    startAutoSlide();
                }

                startAutoSlide();
            })();

            // ── Client-Side Localization ─────────────────────────────────────
            const translations = {
                th: {
                    nav_home: 'หน้าแรก',
                    nav_products: 'สินค้าทั้งหมด',
                    nav_contact: 'ติดต่อเรา',
                    nav_login: 'เข้าสู่ระบบ',
                    bread_home: 'หน้าแรก',
                    bread_products: 'สินค้า',
                    prod_popular: 'สินค้ายอดนิยม',
                    prod_class: 'สินค้าเกรดพรีเมียม',
                    prod_stock: 'มีสินค้าในสต็อก',
                    prod_overview: 'ภาพรวมสินค้า',
                    prod_specs: 'ข้อมูลจำเพาะทางเทคนิค',
                    btn_inquire: 'สอบถามข้อมูล / ขอใบเสนอราคา',
                    btn_back: 'กลับไปที่ร้านค้า',
                    inquiry_tag: 'ติดต่อสอบถาม',
                    inquiry_title: 'สอบถามรายละเอียดสินค้า',
                    inquiry_desc: 'กรอกข้อมูลในแบบฟอร์มด้านล่างเพื่อรับใบเสนอราคาหรือคำแนะนำด้านเทคนิคเกี่ยวกับสินค้าชิ้นนี้',
                    form_label_name: 'ชื่อ-นามสกุล',
                    form_placeholder_name: 'สมชาย รักดี',
                    form_label_email: 'ที่อยู่อีเมล',
                    form_placeholder_email: 'somchai@example.com',
                    form_label_addr: 'ที่อยู่ในการจัดส่ง / บริษัท',
                    form_placeholder_addr: 'ระบุชื่อบริษัท, สถานที่ติดตั้ง หรือที่อยู่สำหรับจัดส่งสินค้า...',
                    btn_submit_inquiry: 'ส่งข้อมูลการสอบถาม',
                    related_sub: 'การค้นหาเพิ่มเติม',
                    related_title: 'สินค้าที่เกี่ยวข้อง',
                    btn_view: 'ดูรายละเอียด'
                },
                en: {
                    nav_home: 'Home',
                    nav_products: 'All Products',
                    nav_contact: 'Contact',
                    nav_login: 'Login',
                    bread_home: 'Home',
                    bread_products: 'Products',
                    prod_popular: 'Popular',
                    prod_class: 'Premium Class Product',
                    prod_stock: 'In Stock',
                    prod_overview: 'Product Overview',
                    prod_specs: 'Technical Specifications',
                    btn_inquire: 'Inquire / Request Quote',
                    btn_back: 'Back to Shop',
                    inquiry_tag: 'Get In Touch',
                    inquiry_title: 'Product Inquiry',
                    inquiry_desc: 'Fill out the form below to receive a personalized quote or technical advice regarding the product.',
                    form_label_name: 'Full Name',
                    form_placeholder_name: 'John Doe',
                    form_label_email: 'Email Address',
                    form_placeholder_email: 'john@example.com',
                    form_label_addr: 'Delivery Address / Company',
                    form_placeholder_addr: 'Specify your company name, installation site, or shipping address...',
                    btn_submit_inquiry: 'Submit Inquiry Details',
                    related_sub: 'Exploration',
                    related_title: 'Related Products',
                    btn_view: 'View'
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
