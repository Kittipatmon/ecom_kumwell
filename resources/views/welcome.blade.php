<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kumwell Premium Cooling - สัมผัสอนาคตแห่งเทคโนโลยีความเย็นอัจฉริยะ</title>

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
            .text-balance {
                text-wrap: balance;
            }
            .text-pretty {
                text-wrap: pretty;
            }

            /* ────────────────────────────────────────────────────────────────
               ANIMATION KEYFRAMES
               ────────────────────────────────────────────────────────────────────────── */

            @keyframes fade-in-up {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @keyframes fade-in-scale {
                from {
                    opacity: 0;
                    transform: scale(0.95);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            @keyframes slide-in-left {
                from {
                    opacity: 0;
                    transform: translateX(-30px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            @keyframes slide-in-right {
                from {
                    opacity: 0;
                    transform: translateX(30px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            @keyframes float-subtle {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-8px);
                }
            }

            /* ────────────────────────────────────────────────────────────────
               HERO SECTION ANIMATIONS
               ────────────────────────────────────────────────────────────────────────── */

            .hero-text {
                animation: slide-in-left 700ms cubic-bezier(0.23, 1, 0.32, 1);
            }

            .hero-image {
                animation: slide-in-right 700ms cubic-bezier(0.23, 1, 0.32, 1);
            }

            /* ────────────────────────────────────────────────────────────────
               SECTION REVEAL ANIMATIONS
               ────────────────────────────────────────────────────────────────────────── */

            .reveal-fade-up {
                opacity: 0;
                transform: translateY(40px);
                transition: opacity 600ms cubic-bezier(0.23, 1, 0.32, 1), transform 600ms cubic-bezier(0.23, 1, 0.32, 1);
            }

            .reveal-fade-up.revealed {
                opacity: 1;
                transform: translateY(0);
            }

            /* Stagger for grid items */
            .reveal-fade-up.stagger {
                transition-delay: calc(var(--i, 0) * 100ms);
            }

            /* ────────────────────────────────────────────────────────────────
               PRODUCT CARDS
               ────────────────────────────────────────────────────────────────────────── */

            .product-card {
                animation: fade-in-scale 500ms cubic-bezier(0.23, 1, 0.32, 1) both;
            }

            .product-card:nth-child(1) { animation-delay: 0ms; }
            .product-card:nth-child(2) { animation-delay: 100ms; }
            .product-card:nth-child(3) { animation-delay: 200ms; }

            /* ────────────────────────────────────────────────────────────────
               CATEGORY CARDS
               ────────────────────────────────────────────────────────────────────────── */

            .category-card {
                animation: fade-in-up 600ms cubic-bezier(0.23, 1, 0.32, 1) both;
            }

            .category-card:nth-child(1) { animation-delay: 0ms; }
            .category-card:nth-child(2) { animation-delay: 100ms; }
            .category-card:nth-child(3) { animation-delay: 200ms; }
            .category-card:nth-child(4) { animation-delay: 300ms; }

            /* ────────────────────────────────────────────────────────────────
               FLOATING ACCENT ANIMATIONS (decorative)
               ────────────────────────────────────────────────────────────────────────── */

            .float-animation {
                animation: float-subtle 4s ease-in-out infinite;
            }

            /* ────────────────────────────────────────────────────────────────
               REDUCED MOTION ACCESSIBILITY
               ────────────────────────────────────────────────────────────────────────── */

            @media (prefers-reduced-motion: reduce) {
                *,
                *::before,
                *::after {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                    scroll-behavior: auto !important;
                }
            }
        </style>
    </head>
    <body class="bg-brand-bg text-brand-ink min-h-screen selection:bg-brand-primary/20 selection:text-brand-ink overflow-x-hidden">

        <!-- ════════════════════════════════════════════════════════════════ -->
        <!-- HEADER & NAVIGATION -->
        <!-- ════════════════════════════════════════════════════════════════ -->
        @include('layouts.navigation', ['theme' => 'dark'])

        <!-- Hero Section -->
        <section id="hero" class="relative min-h-screen flex items-center overflow-hidden bg-brand-ink z-10 py-20 lg:py-0">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 z-0 overflow-hidden">
                <img id="hero-bg" src="/images/bg_living_room.png" alt="Luxury Living Room Smart AC Background" class="w-full h-[120%] object-cover will-change-transform" style="transform: translateY(0px); top: -10%;">
                <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/35 to-black/55"></div>
            </div>

            <!-- Content Container -->
            <div class="relative z-10 w-full max-w-8xl mx-auto px-6 sm:px-12 md:px-16 lg:px-24 xl:px-40 flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-8">

                <!-- LEFT: Hero Text -->
                <div class="hero-text w-full lg:w-1/2 space-y-6 text-center lg:text-left">
                    <h1 class="text-white font-extrabold leading-[0.95] tracking-normal uppercase select-none">
                        <span data-translate="hero_title_1" class="text-4xl sm:text-6xl md:text-7xl lg:text-[5.5rem] xl:text-[6.5rem] block">ระบบความเย็น</span>
                        <span data-translate="hero_title_2" class="text-4xl sm:text-6xl md:text-7xl lg:text-[5.5rem] xl:text-[6.5rem] block mt-1">อัจฉริยะ</span>
                    </h1>
                    <p data-translate="hero_subtitle" class="text-white/90 text-xs sm:text-sm lg:text-base font-normal tracking-[0.15em] uppercase leading-relaxed text-pretty max-w-xl mx-auto lg:mx-0">
                        เครื่องปรับอากาศ • ระบบฟอกอากาศสะอาด • ควบคุมสภาพแวดล้อมสมบูรณ์แบบ
                    </p>
                </div>

                <!-- RIGHT: Product Image -->
                <div class="hero-image w-full lg:w-1/2 flex items-center justify-center lg:justify-end mt-8 lg:mt-0">
                    <div class="relative w-[80%] sm:w-[85%] lg:w-[115%] xl:w-[125%] max-w-[18rem] sm:max-w-lg lg:max-w-2xl xl:max-w-4xl transform lg:translate-x-8 xl:translate-x-16 scale-100 lg:scale-125">
                        <!-- Soft Mist / Glow Effect -->
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[160%] h-[160%] pointer-events-none z-0 mix-blend-screen" style="background: radial-gradient(circle at center, rgba(255, 255, 255, 0.7) 0%, rgba(186, 230, 253, 0.4) 30%, transparent 65%);"></div>
                        <!-- Product Image (Enlarged) -->
                        <img src="/images/3in1.png" alt="Smart Cooling Products" class="relative z-10 w-full object-contain drop-shadow-2xl">
                    </div>
                </div>

            </div>
        </section>

        <!-- Category Grid Section — Full-Width Luxury Layout -->
        <section id="categories" class="pt-20 pb-16 bg-white relative">
           <!-- Floating Decorative Plant (Left) -->
            <div class="absolute -left-65 -bottom-24 w-120 h-auto pointer-events-none mix-blend-multiply opacity-[0.85] z-0 hidden lg:block select-none rotate-10" style="transform: rotate(12deg);" aria-hidden="true">
                <img src="/images/plant_monstera.png" alt="Monstera plant accent" class="w-full h-auto object-contain">
            </div>
            <div class="absolute -right-65 -bottom-20 w-120 h-auto pointer-events-none mix-blend-multiply opacity-[0.85] z-0 hidden lg:block select-none" style="transform: rotate(-25deg);" aria-hidden="true">
                <img src="/images/plant_monstera.png" alt="Monstera plant accent" class="w-full h-auto object-contain">
            </div>
            <!-- Floating Decorative Plant (Right) -->
            {{-- <div class="absolute -right-16 -top-2 w-56 h-auto pointer-events-none mix-blend-multiply opacity-[0.85] z-0 hidden lg:block select-none" aria-hidden="true">
                <img src="/images/plant_olive.png" alt="Olive plant accent" class="w-full h-auto object-contain">
            </div> --}}
            <div class="max-w-7xl mx-auto px-8 text-center space-y-3">
                <span data-translate="cat_sub" class="text-[10px] font-bold text-brand-primary tracking-[0.2em] sm:tracking-[0.3em] uppercase block">ความเชี่ยวชาญเฉพาะทาง</span>
                <h3 data-translate="cat_title" class="text-3xl sm:text-4xl font-light tracking-widest sm:tracking-[0.15em] text-brand-ink uppercase leading-tight text-balance mx-auto max-w-4xl">
                    นวัตกรรมควบคุมสภาพอากาศและบำบัดอากาศสะอาด
                </h3>
                <div class="w-8 h-[1px] bg-brand-ink/20 mx-auto mt-6" aria-hidden="true"></div>
            </div>
        </section>

        <!-- Category Grid Images — Black Background -->
        <section class="bg-black pb-20 w-full relative">
            <!-- Full-Width 4-Column Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-0 w-full">
                @foreach($categories as $category)
                @if($category->slug !== 'air-sanitation')
                @php
                    // Map generic categories to HVAC / Air conditioning specific context
                    $mappedName = $category->name;
                    $mappedDesc = $category->description;
                    if ($category->slug === 'bathroom') {
                        $mappedName = 'Ventilation Systems';
                        $mappedDesc = 'ระบบระบายอากาศอัจฉริยะสำหรับห้องน้ำและพื้นที่อับชื้น ช่วยลดกลิ่นอับ ความชื้นสะสม และยับยั้งเชื้อราเพื่อสุขอนามัยที่ดี';
                    } elseif ($category->slug === 'kitchen') {
                        $mappedName = 'Air Exhaust Solutions';
                        $mappedDesc = 'ระบบดูดอากาศและขจัดกลิ่นสำหรับห้องครัวประสิทธิภาพสูง ป้องกันกลิ่นอาหารรบกวนส่วนอื่นๆ ของบ้าน';
                    } elseif ($category->slug === 'furniture') {
                        $mappedName = 'Smart AC Unit';
                        $mappedDesc = 'เครื่องปรับอากาศอัจฉริยะ เทคโนโลยีประหยัดพลังงานระดับพรีเมียม ปรับทิศทางลม อุณหภูมิ และความชื้นอัตโนมัติ';
                    } elseif ($category->slug === 'floor-and-wall') {
                        $mappedName = 'Ducted & Ceiling HVAC';
                        $mappedDesc = 'ระบบปรับอากาศแบบฝังฝ้าและท่อดักท์ลมขนาดใหญ่ สำหรับบ้านพักอาศัยระดับลักชัวรี คอนโดมิเนียม และอาคารพาณิชย์';
                    }
                @endphp
                <!-- Card: {{ $mappedName }} -->
                <div class="category-card relative h-[480px] sm:h-[600px] w-full overflow-hidden group">
                    <img src="{{ $category->image_path }}" alt="{{ $mappedName }} Solutions" class="absolute inset-0 w-full h-full object-cover scale-100 group-hover:scale-105 transition-transform duration-[1200ms] ease-out">
                    <!-- Luxury Gradient Overlay: Dark gradient from bottom for readability -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-black/10 group-hover:from-black/95 group-hover:via-black/50 transition-colors duration-700 flex flex-col justify-end p-8 sm:p-12 text-left">
                        <div class="space-y-4 translate-y-6 group-hover:translate-y-0 transition-transform duration-500 ease-out">
                            <h4 data-translate="cat_name_{{ $category->slug }}" class="text-white text-2xl sm:text-3xl font-light tracking-[0.2em] uppercase select-none">{{ $mappedName }}</h4>
                            <p data-translate="cat_desc_{{ $category->slug }}" class="text-white/80 text-xs sm:text-sm font-light leading-relaxed max-w-xs transition-opacity duration-500 opacity-0 group-hover:opacity-100 delay-75">
                                {{ $mappedDesc }}
                            </p>
                            <div class="pt-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                <a href="#products" class="inline-flex items-center gap-2 text-xs font-bold tracking-widest text-white uppercase group/link">
                                    <span class="border-b border-white/40 pb-1 group-hover/link:border-white transition-colors">Shop now</span>
                                    <i class="fi fi-rr-arrow-small-right flex items-center text-sm transform group-hover/link:translate-x-1 transition-transform" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </section>

        <!-- Promotions Section -->
        @if(isset($promotions) && $promotions->count() > 0)
        <section id="promotions" class="py-20 relative overflow-hidden border-t border-gray-100">
            <!-- Background Image -->
            <div class="absolute inset-0 z-0">
                <img src="/images/zone_4_BG_2x.webp" alt="" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-b from-white/80 via-white/60 to-white/80"></div>
            </div>
            <div class="max-w-7xl mx-auto px-8 relative z-10 space-y-16">
                
                <!-- Promo Banners Carousel -->
                <div class="relative w-[calc(100%+4rem)] -mx-8 sm:w-full sm:mx-auto max-w-[1280px] overflow-hidden sm:rounded-2xl sm:shadow-md sm:border sm:border-slate-100/50 bg-white group">
                    <!-- Slides Container -->
                    <div id="promo-slider" class="flex transition-transform duration-700 ease-out will-change-transform" style="transform: translateX(0%);">
                        <!-- Slide 1 -->
                        <div class="w-full shrink-0 relative aspect-[1280/360] sm:aspect-[1280/200] bg-white">
                            <img src="/images/1 (2).png" alt="Promotion 1" class="w-full h-full object-cover block">
                        </div>
                        <!-- Slide 2 -->
                        <div class="w-full shrink-0 relative aspect-[1280/360] sm:aspect-[1280/200] bg-white">
                            <img src="/images/1 (1).png" alt="Promotion 2" class="w-full h-full object-cover block">
                        </div>
                        <!-- Slide 3 -->
                        <div class="w-full shrink-0 relative aspect-[1280/360] sm:aspect-[1280/200] bg-white">
                            <img src="/images/1 (3).png" alt="Promotion 3" class="w-full h-full object-cover block">
                        </div>
                    </div>

                    <!-- Navigation Arrows -->
                    <button id="promo-prev-btn" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button id="promo-next-btn" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-slate-800 flex items-center justify-center shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <!-- Indicators -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2 z-10">
                        <button class="promo-dot w-8 h-1.5 rounded-full bg-white transition-all duration-300" data-index="0"></button>
                        <button class="promo-dot w-2 h-1.5 rounded-full bg-white/50 transition-all duration-300" data-index="1"></button>
                        <button class="promo-dot w-2 h-1.5 rounded-full bg-white/50 transition-all duration-300" data-index="2"></button>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const slider = document.getElementById('promo-slider');
                        const dots = document.querySelectorAll('.promo-dot');
                        const prevBtn = document.getElementById('promo-prev-btn');
                        const nextBtn = document.getElementById('promo-next-btn');
                        let currentIndex = 0;
                        const totalSlides = 3;
                        let autoPlayTimer;

                        function updateSlider() {
                            slider.style.transform = `translateX(-${currentIndex * 100}%)`;
                            dots.forEach((dot, index) => {
                                if (index === currentIndex) {
                                    dot.classList.replace('w-2', 'w-8');
                                    dot.classList.replace('bg-white/50', 'bg-white');
                                } else {
                                    dot.classList.replace('w-8', 'w-2');
                                    dot.classList.replace('bg-white', 'bg-white/50');
                                }
                            });
                        }

                        function nextSlide() {
                            currentIndex = (currentIndex + 1) % totalSlides;
                            updateSlider();
                        }

                        function prevSlide() {
                            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
                            updateSlider();
                        }

                        function startAutoPlay() {
                            stopAutoPlay();
                            autoPlayTimer = setInterval(nextSlide, 5000);
                        }

                        function stopAutoPlay() {
                            if (autoPlayTimer) clearInterval(autoPlayTimer);
                        }

                        nextBtn.addEventListener('click', () => {
                            nextSlide();
                            startAutoPlay();
                        });

                        prevBtn.addEventListener('click', () => {
                            prevSlide();
                            startAutoPlay();
                        });

                        dots.forEach((dot, index) => {
                            dot.addEventListener('click', () => {
                                currentIndex = index;
                                updateSlider();
                                startAutoPlay();
                            });
                        });

                        // Touch gestures support for mobile
                        let touchStartX = 0;
                        let touchEndX = 0;
                        
                        slider.addEventListener('touchstart', e => {
                            touchStartX = e.changedTouches[0].screenX;
                            stopAutoPlay();
                        }, { passive: true });

                        slider.addEventListener('touchend', e => {
                            touchEndX = e.changedTouches[0].screenX;
                            if (touchStartX - touchEndX > 50) {
                                nextSlide();
                            } else if (touchEndX - touchStartX > 50) {
                                prevSlide();
                            }
                            startAutoPlay();
                        }, { passive: true });

                        startAutoPlay();
                    });
                </script>

                <!-- FILTER HEADER -->
                <div class="flex flex-col gap-6 pt-4 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <h4 data-translate="filter_title" class="text-lg font-bold text-brand-ink tracking-tight">ดีลดีที่สุดเพื่อทางเลือกที่ประหยัดกว่า!</h4>
                        
                        <a href="#products" data-translate="View_All_Promotions" class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold tracking-widest text-brand-ink hover:text-brand-primary border border-slate-200 hover:border-brand-primary rounded-full transition-all duration-300 uppercase shadow-sm bg-white/95">
                            ดูโปรโมชั่นทั้งหมด <i class="fi fi-rr-arrow-small-right flex items-center text-sm"></i>
                        </a>
                    </div>
                    
                    <!-- Categories pills/tabs for filtering -->
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                        <button data-translate="tab_air_sanitation" class="px-4 py-1.5 text-xs font-medium rounded-full bg-white/80 text-brand-muted hover:text-brand-primary hover:bg-white hover:border-brand-primary/30 border border-slate-200/50 shadow-sm transition-all duration-300">
                            เครื่องฟอกอากาศ
                        </button>
                        <button data-translate="tab_bathroom" class="px-4 py-1.5 text-xs font-medium rounded-full bg-white/80 text-brand-muted hover:text-brand-primary hover:bg-white hover:border-brand-primary/30 border border-slate-200/50 shadow-sm transition-all duration-300">
                            ห้องน้ำ
                        </button>
                        <button data-translate="tab_kitchen" class="px-4 py-1.5 text-xs font-medium rounded-full bg-white/80 text-brand-muted hover:text-brand-primary hover:bg-white hover:border-brand-primary/30 border border-slate-200/50 shadow-sm transition-all duration-300">
                            ห้องครัว
                        </button>
                        <button data-translate="tab_floor_wall" class="px-4 py-1.5 text-xs font-medium rounded-full bg-white/80 text-brand-muted hover:text-brand-primary hover:bg-white hover:border-brand-primary/30 border border-slate-200/50 shadow-sm transition-all duration-300">
                            พื้นและผนัง
                        </button>
                    </div>
                </div>

                <!-- HORIZONTAL CARDS CAROUSEL -->
                <div class="relative max-w-6xl mx-auto px-4 md:px-0 group/carousel-wrapper">
                    <!-- Navigation Buttons -->
                    <button id="card-prev-btn" class="absolute -left-5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 text-slate-800 flex items-center justify-center shadow-lg border border-slate-100 hover:bg-white active:scale-95 transition-all duration-300 z-20 focus:outline-none opacity-0 pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button id="card-next-btn" class="absolute -right-5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 text-slate-800 flex items-center justify-center shadow-lg border border-slate-100 hover:bg-white active:scale-95 transition-all duration-300 z-20 focus:outline-none shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <!-- Scrollable Row -->
                    <div id="cards-carousel" class="flex gap-4 sm:gap-6 overflow-x-auto scroll-smooth snap-x snap-mandatory py-4 scrollbar-none [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none] -mx-4 px-4 md:-mx-0 md:px-1">
                        @foreach($promotions as $promo)
                            @if(Str::contains(Str::lower($promo->name), 'grand'))
                                <!-- Card 1: Orange/Grand Opening -->
                                <div class="snap-start shrink-0 w-[85vw] max-w-[280px] sm:max-w-none sm:w-[calc(50%-12px)] md:w-[calc(33.333%-16px)] h-[180px] p-5 flex flex-col justify-between relative rounded-2xl overflow-hidden text-white shadow-sm hover:shadow-lg transition-all duration-300 group">
                                    <!-- Background Image & Overlay -->
                                    <div class="absolute inset-0 z-0 overflow-hidden">
                                        <img src="/images/category_furniture.png" alt="Grand Opening" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                        <div class="absolute inset-0 bg-gradient-to-tr from-orange-950/85 via-orange-900/50 to-amber-600/20"></div>
                                    </div>

                                    <div class="relative z-10 space-y-1 text-left">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-bold tracking-widest text-orange-100 bg-white/20 uppercase">
                                            SPECIAL DEAL
                                        </span>
                                        <h4 class="text-lg font-black tracking-tight leading-tight">
                                            GRAND OPENING
                                        </h4>
                                        <p class="text-orange-50/80 text-[11px] font-normal leading-relaxed line-clamp-2">
                                            {{ $promo->description }}
                                        </p>
                                    </div>
                                    
                                    <div class="relative z-10 flex items-center justify-between pt-3 border-t border-white/20">
                                        <div class="flex flex-col text-left">
                                            <span class="text-[8px] font-medium text-orange-200/60 uppercase tracking-widest">ส่วนลดสูงสุด</span>
                                            <span class="text-lg font-black">
                                                @if($promo->discount_type === 'percentage')
                                                    {{ number_format($promo->discount_value, 0) }}% OFF
                                                @else
                                                    ฿{{ number_format($promo->discount_value, 0) }} OFF
                                                @endif
                                            </span>
                                        </div>
                                        <button class="px-3.5 py-1.5 text-[11px] font-bold text-orange-600 bg-white rounded-lg hover:bg-orange-50 shadow-sm active:scale-95 transition-all duration-200">
                                            เก็บคูปอง
                                        </button>
                                    </div>
                                </div>
                            @else
                                <!-- Card 2: Deep Plum/Mid-Year -->
                                <div class="snap-start shrink-0 w-[85vw] max-w-[280px] sm:max-w-none sm:w-[calc(50%-12px)] md:w-[calc(33.333%-16px)] h-[180px] p-5 flex flex-col justify-between relative rounded-2xl overflow-hidden text-white shadow-sm hover:shadow-lg transition-all duration-300 group">
                                    <!-- Background Image & Overlay -->
                                    <div class="absolute inset-0 z-0 overflow-hidden">
                                        <img src="/images/bg_bathroom.png" alt="Mid-Year Super" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                        <div class="absolute inset-0 bg-gradient-to-tr from-rose-950/85 via-rose-900/50 to-purple-950/20"></div>
                                    </div>

                                    <div class="relative z-10 space-y-1 text-left">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-bold tracking-widest text-rose-100 bg-white/20 uppercase">
                                            FLASH SALE
                                        </span>
                                        <h4 class="text-lg font-black tracking-tight leading-tight">
                                            MID-YEAR SUPER
                                        </h4>
                                        <p class="text-rose-50/80 text-[11px] font-normal leading-relaxed line-clamp-2">
                                            {{ $promo->description }}
                                        </p>
                                    </div>
                                    
                                    <div class="relative z-10 flex items-center justify-between pt-3 border-t border-white/20">
                                        <div class="flex flex-col text-left">
                                            <span class="text-[8px] font-medium text-rose-200/60 uppercase tracking-widest">ส่วนลดทันที</span>
                                            <span class="text-lg font-black">
                                                @if($promo->discount_type === 'percentage')
                                                    {{ number_format($promo->discount_value, 0) }}%
                                                @else
                                                    ฿{{ number_format($promo->discount_value, 0) }}
                                                @endif
                                            </span>
                                        </div>
                                        <button class="px-3.5 py-1.5 text-[11px] font-bold text-rose-800 bg-white rounded-lg hover:bg-rose-50 shadow-sm active:scale-95 transition-all duration-200">
                                            เก็บคูปอง
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @endforeach

                        <!-- Card 3: VIP Service (Static Feature Card) -->
                        <div class="snap-start shrink-0 w-[85vw] max-w-[280px] sm:max-w-none sm:w-[calc(50%-12px)] md:w-[calc(33.333%-16px)] h-[180px] p-5 flex flex-col justify-between relative rounded-2xl overflow-hidden text-white shadow-sm hover:shadow-lg transition-all duration-300 group">
                            <!-- Background Image & Overlay -->
                            <div class="absolute inset-0 z-0 overflow-hidden">
                                <img src="/images/category_floor_wall.png" alt="VIP Service" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-tr from-zinc-950/85 via-zinc-900/50 to-slate-800/20"></div>
                            </div>

                            <div class="relative z-10 space-y-1 text-left">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-bold tracking-widest text-zinc-300 bg-white/10 uppercase">
                                    VIP SERVICE
                                </span>
                                <h4 class="text-lg font-black tracking-tight leading-tight">
                                    24HR ASSIST
                                </h4>
                                <p class="text-zinc-400 text-[11px] font-normal leading-relaxed line-clamp-2">
                                    ดูแลคุณตลอด 24 ชั่วโมง ด้วยบริการหลังการขายระดับพรีเมียมจากช่างผู้เชี่ยวชาญ
                                </p>
                            </div>
                            
                            <div class="relative z-10 flex items-center justify-between pt-3 border-t border-white/10">
                                <div class="flex flex-col text-left">
                                    <span class="text-[8px] font-medium text-zinc-500 uppercase tracking-widest">บริการพิเศษ</span>
                                    <span class="text-base font-black text-emerald-400">
                                        ฟรีไม่มีค่าใช้จ่าย
                                    </span>
                                </div>
                                <button class="px-3.5 py-1.5 text-[11px] font-bold text-zinc-900 bg-white hover:bg-zinc-200 rounded-lg shadow-sm active:scale-95 transition-all duration-200">
                                    ติดต่อเรา
                                </button>
                            </div>
                        </div>

                        <!-- Card 4: VIP Installation / Member Benefits (Static Feature Card) -->
                        <div class="snap-start shrink-0 w-[85vw] max-w-[280px] sm:max-w-none sm:w-[calc(50%-12px)] md:w-[calc(33.333%-16px)] h-[180px] p-5 flex flex-col justify-between relative rounded-2xl overflow-hidden text-white shadow-sm hover:shadow-lg transition-all duration-300 group">
                            <!-- Background Image & Overlay -->
                            <div class="absolute inset-0 z-0 overflow-hidden">
                                <img src="/images/category_kitchen.png" alt="Kumwell Club" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-tr from-teal-950/85 via-teal-900/50 to-emerald-800/20"></div>
                            </div>

                            <div class="relative z-10 space-y-1 text-left">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[9px] font-bold tracking-widest text-teal-100 bg-white/20 uppercase">
                                    MEMBER BENEFITS
                                </span>
                                <h4 class="text-lg font-black tracking-tight leading-tight">
                                    KUMWELL CLUB
                                </h4>
                                <p class="text-teal-50/85 text-[11px] font-normal leading-relaxed line-clamp-2">
                                    สมัครสมาชิกวันนี้ รับคะแนนสะสมคูณสอง คูปองส่วนลดพิเศษเฉพาะคุณ และดีลพรีเมียมก่อนใคร
                                </p>
                            </div>
                            
                            <div class="relative z-10 flex items-center justify-between pt-3 border-t border-white/20">
                                <div class="flex flex-col text-left">
                                    <span class="text-[8px] font-medium text-teal-200/60 uppercase tracking-widest">สิทธิพิเศษ</span>
                                    <span class="text-base font-black text-amber-300">
                                        สะสมคะแนน X2
                                    </span>
                                </div>
                                <button class="px-3.5 py-1.5 text-[11px] font-bold text-teal-900 bg-white hover:bg-teal-50 rounded-lg shadow-sm active:scale-95 transition-all duration-200">
                                    สมัครสมาชิก
                                </button>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Carousel Controls Script -->
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        const carousel = document.getElementById('cards-carousel');
                        const prevBtn = document.getElementById('card-prev-btn');
                        const nextBtn = document.getElementById('card-next-btn');
                        
                        if (carousel && prevBtn && nextBtn) {
                            const getScrollAmount = () => {
                                const firstCard = carousel.querySelector('.snap-start');
                                if (firstCard) {
                                    return firstCard.clientWidth + 24; // Card width + gap
                                }
                                return 360;
                            };

                            prevBtn.addEventListener('click', () => {
                                carousel.scrollBy({ left: -getScrollAmount(), behavior: 'smooth' });
                            });

                            nextBtn.addEventListener('click', () => {
                                carousel.scrollBy({ left: getScrollAmount(), behavior: 'smooth' });
                            });

                            const toggleButtons = () => {
                                // Toggle Prev Button
                                if (carousel.scrollLeft <= 10) {
                                    prevBtn.classList.add('opacity-0', 'pointer-events-none');
                                } else {
                                    prevBtn.classList.remove('opacity-0', 'pointer-events-none');
                                }
                                
                                // Toggle Next Button
                                const maxScroll = carousel.scrollWidth - carousel.clientWidth;
                                if (carousel.scrollLeft >= maxScroll - 10) {
                                    nextBtn.classList.add('opacity-0', 'pointer-events-none');
                                } else {
                                    nextBtn.classList.remove('opacity-0', 'pointer-events-none');
                                }
                            };

                            carousel.addEventListener('scroll', toggleButtons);
                            window.addEventListener('resize', toggleButtons);
                            // Initial check with delay to ensure rendering is completed
                            setTimeout(toggleButtons, 300);
                        }
                    });
                </script>

            </div>
        </section>
        @endif

        <!-- Product Showcase Section -->
        <section id="products" class="py-24 bg-gradient-to-b from-brand-bg/40 to-brand-bg/10 border-t border-brand-bg/60 relative overflow-hidden">
            
            <div class="max-w-7xl mx-auto px-8 relative z-10">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto mb-20 space-y-3">
                    <span data-translate="products_sub" class="text-[10px] font-bold text-brand-primary tracking-[0.3em] uppercase block">สินค้ายอดนิยม</span>
                    <h3 data-translate="products_title" class="text-3xl sm:text-4xl font-light tracking-[0.15em] text-brand-ink uppercase leading-tight">
                        คัดสรรระดับมาสเตอร์พีซ
                    </h3>
                    <p data-translate="products_desc" class="text-brand-muted text-xs sm:text-sm max-w-md mx-auto leading-relaxed font-light">
                        ระบบระบายอากาศและฆ่าเชื้อโรคอัจฉริยะที่ออกแบบมาเพื่อปกป้องสภาพแวดล้อมของคุณ พร้อมส่งมอบอากาศบริสุทธิ์ที่ดีที่สุดในทุกๆ วัน
                    </p>
                    <div class="w-8 h-[1px] bg-brand-ink/20 mx-auto mt-6" aria-hidden="true"></div>
                </div>

                <!-- Products Grid (Centered 3-column layout for the 3 premium products) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    @foreach($bestSellers as $product)
                    <!-- Product: {{ $product->name }} -->
                    <div class="product-card group flex flex-col relative rounded-2xl overflow-hidden bg-white border border-slate-100 p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 hover:border-brand-primary/25 transition-all duration-500 min-h-[540px]">
                        <!-- Image Container with soft tint background & scale -->
                        <div class="relative aspect-square w-full bg-slate-50/50 rounded-xl overflow-hidden flex items-center justify-center p-6 transition-colors duration-500 group-hover:bg-slate-50/80">
                            <!-- Subtle shine reflection effect -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/5 to-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                            <img src="{{ $product->image_path }}" alt="{{ $product->name }}" class="max-h-[190px] object-contain scale-95 group-hover:scale-100 transition-transform duration-1000 ease-out-quint">
                            <span class="absolute top-4 left-4 z-20 text-[9px] font-bold text-brand-primary tracking-[0.15em] uppercase">{{ $product->category->name ?? 'Air Sanitation' }}</span>
                        </div>
                        
                        <!-- Info Content -->
                        <div class="pt-5 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2 text-left">
                                <h4 class="font-medium text-brand-ink text-lg group-hover:text-brand-primary transition-colors duration-300 leading-snug tracking-tight">
                                    {{ $product->name }}
                                </h4>
                                <p class="text-brand-muted/80 text-xs font-light leading-relaxed line-clamp-3">
                                    {{ $product->description }}
                                </p>
                                
                                <!-- Product Specifications -->
                                @if($product->specifications && $product->specifications->count() > 0)
                                <div class="mt-4 pt-4 border-t border-slate-100 space-y-1.5">
                                    @foreach($product->specifications as $spec)
                                    <div class="flex justify-between text-[10px] font-light text-brand-muted">
                                        <span class="font-medium text-brand-ink/75">{{ $spec->name }}:</span>
                                        <span>{{ $spec->value }}</span>
                                    </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                            
                            <div class="flex items-baseline justify-between pt-2 border-t border-slate-50">
                                <span class="text-base font-semibold text-brand-ink">฿{{ number_format($product->price) }}</span>
                                <a href="{{ route('products.show', $product->id) }}" class="inline-flex items-center gap-1.5 text-[10px] font-bold tracking-[0.15em] uppercase text-brand-ink group-hover:text-brand-primary border-b border-transparent group-hover:border-brand-primary pb-0.5 transition-all duration-300">
                                    Discover
                                    <i class="fi fi-rr-arrow-small-right flex items-center text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Air Sanitation Technology Showcase (Alternating Full-Bleed 50/50 Split Layout) -->
        
        <!-- 1. JONIX Cube Section (Pure Pitch Black #000000) -->
        <section id="cube-showcase" class="relative overflow-hidden border-t border-white/[0.06] bg-black w-full min-h-[600px] flex flex-col lg:flex-row">
            <!-- Left Side: Image (Full Bleed with product overlaid) -->
            <div class="w-full lg:w-1/2 relative min-h-[450px] lg:min-h-[650px] flex items-center justify-center overflow-hidden">
                <!-- Background Environment Image -->
                <img src="/images/bg_living_room.png" alt="Luxury Living Room Environment" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <!-- Gradient overlays to blend it into the black text side and give a premium mood -->
                <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-black/10 via-black/40 to-black pointer-events-none"></div>
                <!-- Ambient glow behind product -->
                <div class="absolute w-[300px] h-[300px] rounded-full bg-cyan-500/[0.15] blur-[80px]" aria-hidden="true"></div>
                <!-- Product Image -->
                <img src="/images/Screenshot_2026-06-09_092608-removebg-preview.png" alt="JONIX Cube" class="relative max-h-[360px] object-contain scale-95 hover:scale-100 transition-transform duration-1000 ease-out-quint z-10 drop-shadow-[0_20px_50px_rgba(0,0,0,0.8)]">
            </div>

            <!-- Right Side: Text & Info -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center p-8 sm:p-16 lg:p-24 bg-[#000000] relative overflow-hidden text-left">
                <!-- Dotted tech grid pattern -->
                <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #06b6d4 1px, transparent 0); background-size: 24px 24px;" aria-hidden="true"></div>
                <!-- Decorative atmospheric cyan glow -->
                <div class="absolute top-1/2 left-1/3 -translate-y-1/2 w-[600px] h-[600px] rounded-full bg-cyan-500/[0.12] blur-[150px] pointer-events-none" aria-hidden="true"></div>
                
                <div class="relative z-10 space-y-6 max-w-lg">
                    <span class="text-xs font-bold text-cyan-400 tracking-widest uppercase font-mono">Smart Air Purifier</span>
                    <h3 class="text-4xl lg:text-5xl font-semibold text-white tracking-tight leading-tight">JONIX CUBE</h3>
                    <p class="text-white/70 text-sm sm:text-base leading-relaxed font-light">
                        เครื่องฟอกอากาศและกำจัดเชื้อโรคอัจฉริยะ ดีไซน์กะทัดรัด เหมาะสำหรับสำนักงาน โรงพยาบาล โรงแรม และพื้นที่สาธารณะ ช่วยยกระดับคุณภาพอากาศให้สะอาดและปลอดภัยยิ่งขึ้น
                    </p>
                    
                    <!-- Technical Specs Grid -->
                    <div class="grid grid-cols-2 gap-6 pt-6 border-t border-white/[0.08]">
                        <div>
                            <h5 class="text-[10px] font-bold text-cyan-400 tracking-wider uppercase mb-1">Coverage Area</h5>
                            <p class="text-white/95 text-sm font-medium">Up to 85 m²</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-cyan-400 tracking-wider uppercase mb-1">Technology</h5>
                            <p class="text-white/95 text-sm font-medium">Non-Thermal Plasma (NTP)</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-cyan-400 tracking-wider uppercase mb-1">Dimensions</h5>
                            <p class="text-white/95 text-sm font-medium">238 x 238 x 256 mm</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-cyan-400 tracking-wider uppercase mb-1">Applications</h5>
                            <p class="text-white/95 text-sm font-medium">Offices, Hotels, Public Spaces</p>
                        </div>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                        <a href="{{ route('products.show', 1) }}" class="inline-block w-full sm:w-auto text-center px-8 sm:px-10 py-3.5 text-xs font-bold tracking-widest text-white border border-white/20 hover:border-white hover:bg-white hover:text-black rounded transition-all duration-300 uppercase">
                            Inquire Now
                        </a>
                        <a href="{{ route('certifications.index') }}" class="inline-block w-full sm:w-auto text-center px-8 sm:px-10 py-3.5 text-xs font-bold tracking-widest text-cyan-400 border border-cyan-400/40 hover:border-cyan-400 hover:bg-cyan-400/10 rounded transition-all duration-300 uppercase">
                            View Certifications
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. MATE Line Section (Pitch Black #000000 with Purple/Indigo Glow) -->
        <section id="mate-showcase" class="relative overflow-hidden border-t border-white/[0.04] bg-black w-full min-h-[600px] flex flex-col lg:flex-row-reverse">
            <!-- Right Side: Image (Full Bleed with product overlaid) -->
            <div class="w-full lg:w-1/2 relative min-h-[450px] lg:min-h-[650px] flex items-center justify-center overflow-hidden">
                <!-- Background Environment Image -->
                <img src="/images/category_furniture.png" alt="Luxury Commercial Environment" class="absolute inset-0 w-full h-full object-cover opacity-50">
                <!-- Gradient overlays to blend it into the black text side and give a premium mood -->
                <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-l from-black/10 via-black/40 to-black pointer-events-none"></div>
                <!-- Ambient glow behind product -->
                <div class="absolute w-[300px] h-[300px] rounded-full bg-purple-500/[0.15] blur-[80px]" aria-hidden="true"></div>
                <!-- Product Image -->
                <img src="/images/image-removebg-preview (1).png" alt="Mate Line" class="relative max-h-[360px] object-contain scale-95 hover:scale-100 transition-transform duration-1000 ease-out-quint z-10 drop-shadow-[0_20px_50px_rgba(0,0,0,0.8)]">
            </div>

            <!-- Left Side: Text & Info -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center p-8 sm:p-16 lg:p-24 bg-[#000000] relative overflow-hidden text-left">
                <!-- Diagonal fine lines pattern -->
                <div class="absolute inset-0 opacity-[0.02] pointer-events-none" style="background: repeating-linear-gradient(45deg, #a855f7, #a855f7 1px, transparent 1px, transparent 16px);" aria-hidden="true"></div>
                <!-- Decorative atmospheric purple/blue glow -->
                <div class="absolute top-1/2 right-1/4 -translate-y-1/2 w-[600px] h-[600px] rounded-full bg-purple-500/[0.12] blur-[150px] pointer-events-none" aria-hidden="true"></div>
                
                <div class="relative z-10 space-y-6 max-w-lg">
                    <span class="text-xs font-bold text-purple-400 tracking-widest uppercase font-mono">Advanced Commercial Sanitation</span>
                    <h3 class="text-4xl lg:text-5xl font-semibold text-white tracking-tight leading-tight">MATE LINE</h3>
                    <p class="text-white/70 text-sm sm:text-base leading-relaxed font-light">
                        Advanced Air Sanitation System สำหรับอาคารและพื้นที่เชิงพาณิชย์ ช่วยกำจัดเชื้อโรค ลดกลิ่น และยกระดับคุณภาพอากาศภายในอาคาร
                    </p>
                    
                    <!-- Technical Specs Grid -->
                    <div class="grid grid-cols-2 gap-6 pt-6 border-t border-white/[0.08]">
                        <div>
                            <h5 class="text-[10px] font-bold text-purple-400 tracking-wider uppercase mb-1">Purification Rate</h5>
                            <p class="text-white/95 text-sm font-medium">99.9% Bacteria & Odor Removal</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-purple-400 tracking-wider uppercase mb-1">Installation</h5>
                            <p class="text-white/95 text-sm font-medium">Wall Mounted / Ceiling Integrated</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-purple-400 tracking-wider uppercase mb-1">Ideal Spaces</h5>
                            <p class="text-white/95 text-sm font-medium">Commercial Buildings, Large Halls</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-purple-400 tracking-wider uppercase mb-1">Control Interface</h5>
                            <p class="text-white/95 text-sm font-medium">Smart Connected / Automation</p>
                        </div>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                        <a href="{{ route('products.show', 2) }}" class="inline-block w-full sm:w-auto text-center px-8 sm:px-10 py-3.5 text-xs font-bold tracking-widest text-white border border-white/20 hover:border-white hover:bg-white hover:text-black rounded transition-all duration-300 uppercase">
                            Inquire Now
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. STEEL Series Section (Pitch Black #000000 with Amber/Gold Glow) -->
        <section id="steel-showcase" class="relative overflow-hidden border-t border-white/[0.04] bg-black w-full min-h-[600px] flex flex-col lg:flex-row">
            <!-- Left Side: Image (Full Bleed with product overlaid) -->
            <div class="w-full lg:w-1/2 relative min-h-[450px] lg:min-h-[650px] flex items-center justify-center overflow-hidden">
                <!-- Background Environment Image -->
                <img src="/images/bg_industrial_hygiene.png" alt="Luxury Industrial Clean Environment" class="absolute inset-0 w-full h-full object-cover opacity-45">
                <!-- Gradient overlays to blend it into the black text side and give a premium mood -->
                <div class="absolute inset-0 bg-gradient-to-t lg:bg-gradient-to-r from-black/10 via-black/40 to-black pointer-events-none"></div>
                <!-- Ambient glow behind product -->
                <div class="absolute w-[300px] h-[300px] rounded-full bg-amber-500/[0.15] blur-[80px]" aria-hidden="true"></div>
                <!-- Product Image -->
                <img src="/images/image-removebg-preview.png" alt="Steel Series" class="relative max-h-[360px] object-contain scale-95 hover:scale-100 transition-transform duration-1000 ease-out-quint z-10 drop-shadow-[0_20px_50px_rgba(0,0,0,0.8)]">
            </div>

            <!-- Right Side: Text & Info -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center p-8 sm:p-16 lg:p-24 bg-[#000000] relative overflow-hidden text-left">
                <!-- Industrial mesh pattern -->
                <div class="absolute inset-0 opacity-[0.04] pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #f59e0b 1.5px, transparent 0); background-size: 16px 16px;" aria-hidden="true"></div>
                <!-- Decorative atmospheric cold amber/gold glow -->
                <div class="absolute top-1/2 left-1/3 -translate-y-1/2 w-[600px] h-[600px] rounded-full bg-amber-500/[0.12] blur-[150px] pointer-events-none" aria-hidden="true"></div>
                
                <div class="relative z-10 space-y-6 max-w-lg">
                    <span class="text-xs font-bold text-amber-400 tracking-widest uppercase font-mono">Industrial Air Sterilization</span>
                    <h3 class="text-4xl lg:text-5xl font-semibold text-white tracking-tight leading-tight">STEEL SERIES</h3>
                    <p class="text-white/70 text-sm sm:text-base leading-relaxed font-light">
                        Industrial Air Sterilization Unit ผลิตจากสแตนเลสคุณภาพสูง รองรับงาน HVAC และอุตสาหกรรมที่ต้องการมาตรฐานด้านสุขอนามัยสูง
                    </p>
                    
                    <!-- Technical Specs Grid -->
                    <div class="grid grid-cols-2 gap-6 pt-6 border-t border-white/[0.08]">
                        <div>
                            <h5 class="text-[10px] font-bold text-amber-400 tracking-wider uppercase mb-1">Chassis Material</h5>
                            <p class="text-white/95 text-sm font-medium">AISI 304 Stainless Steel</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-amber-400 tracking-wider uppercase mb-1">HVAC Integration</h5>
                            <p class="text-white/95 text-sm font-medium">Compatible with heavy ducting</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-amber-400 tracking-wider uppercase mb-1">Airflow Capacity</h5>
                            <p class="text-white/95 text-sm font-medium">Heavy Duty High-Flow</p>
                        </div>
                        <div>
                            <h5 class="text-[10px] font-bold text-amber-400 tracking-wider uppercase mb-1">Standard</h5>
                            <p class="text-white/95 text-sm font-medium">High Hygiene Grade Certification</p>
                        </div>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto">
                        <a href="{{ route('products.show', 3) }}" class="inline-block w-full sm:w-auto text-center px-8 sm:px-10 py-3.5 text-xs font-bold tracking-widest text-white border border-white/20 hover:border-white hover:bg-white hover:text-black rounded transition-all duration-300 uppercase">
                            Inquire Now
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brand Story Section -->
        <section id="lifestyle" class="py-24 bg-gradient-to-b from-white via-brand-bg/10 to-white relative overflow-hidden">
            <!-- Background Decorative Grid & Path Lines -->
            <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden opacity-[0.03] sm:opacity-[0.05]" aria-hidden="true">
                <!-- Breeze/Airflow flowing paths -->
                <svg class="absolute w-[180%] lg:w-[120%] h-full -left-1/4 top-0 text-brand-primary" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M-100,100 C300,300 600,100 1000,500 C1400,900 1100,200 1600,400" stroke="currentColor" stroke-width="1.5" />
                    <path d="M-100,150 C350,380 550,150 950,550 C1350,950 1250,250 1700,480" stroke="currentColor" stroke-width="1" stroke-dasharray="6 6" />
                </svg>
                <!-- Dotted Grid Pattern -->
                <svg class="absolute inset-0 w-full h-full text-brand-primary/45" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="lifestyle-grid-pattern" width="48" height="48" patternUnits="userSpaceOnUse">
                            <path d="M 48 0 L 0 0 0 48" fill="none" stroke="currentColor" stroke-width="0.5" />
                            <circle cx="0" cy="0" r="1" fill="currentColor" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#lifestyle-grid-pattern)" />
                </svg>
            </div>
            
            <div class="max-w-7xl mx-auto px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <!-- Left Story Text -->
                    <div class="space-y-8 text-left">
                        <h2 data-translate="brand_story_sub" class="text-xs font-bold text-brand-primary tracking-widest uppercase">เรื่องราวของแบรนด์</h2>
                        <blockquote data-translate="brand_story_quote" class="text-3xl font-medium tracking-tight text-brand-ink leading-snug text-balance">
                            เรามุ่งมั่นนำเสนอนวัตกรรมควบคุมสภาพอากาศและระบบบำบัดอากาศสะอาดที่ดีที่สุดเพื่อคุณ
                        </blockquote>
                        <p data-translate="brand_story_desc" class="text-brand-muted text-sm leading-relaxed text-pretty">
                            จุดเริ่มต้นการเดินทางของเราเกิดจากความมุ่งมั่นที่จะส่งมอบอากาศบริสุทธิ์และความเย็นสบายที่อัจฉริยะที่สุดให้กับทุกอาคารบ้านเรือน ไม่ว่าจะเป็นระบบฟอกอากาศอัจฉริยะประสิทธิภาพสูง เครื่องปรับอากาศประหยัดพลังงานระดับนวัตกรรม หรือระบบระบายอากาศสำหรับที่พักอาศัยและเชิงพาณิชย์ เพื่อยกระดับสุขอนามัย ความปลอดภัย และคุณภาพชีวิตที่ดีขึ้นอย่างยั่งยืน
                        </p>
                        <div>
                            <a href="#products" data-translate="brand_story_btn" class="inline-block px-8 py-3 text-sm font-semibold tracking-wider text-white bg-brand-ink hover:bg-brand-ink/90 rounded transition-all duration-300 shadow-md">
                                ดูเพิ่มเติม
                            </a>
                        </div>
                    </div>

                    <!-- Right Images Display -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="rounded-xl overflow-hidden shadow-sm">
                                <img src="/images/bg_living_room.png" alt="Pure Air Living Room" class="w-full h-48 object-cover">
                            </div>
                            <div class="p-6 rounded-xl bg-brand-bg border border-gray-100 space-y-2">
                                <h5 data-translate="brand_feat_1_title" class="font-bold text-brand-ink text-sm">อากาศสะอาดสดชื่น</h5>
                                <p data-translate="brand_feat_1_desc" class="text-brand-muted text-xs">สร้างบรรยากาศอากาศที่สดชื่น ปราศจากเชื้อแบคทีเรีย ฝุ่น PM2.5 และไวรัสในทุกตารางนิ้วของบ้านคุณ</p>
                            </div>
                        </div>
                        <div class="space-y-4 pt-8">
                            <div class="p-6 rounded-xl bg-brand-primary text-white space-y-2 shadow-lg shadow-brand-primary/10">
                                <h5 data-translate="brand_feat_2_title" class="font-bold text-sm">เย็นสบายสม่ำเสมอ</h5>
                                <p data-translate="brand_feat_2_desc" class="text-white/80 text-xs">ระบบปรับอากาศระดับสากล ปรับอุณหภูมิได้อย่างรวดเร็ว แม่นยำ และประหยัดพลังงานอย่างเหนือชั้น</p>
                            </div>
                            <div class="rounded-xl overflow-hidden border border-slate-100 bg-white h-48 shadow-sm">
                                <img src="/images/ko.png" alt="Sleek AC Cassette Unit" class="w-full h-full object-cover block">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Service Features Section -->
        <section id="services" class="py-20 bg-white border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 text-center">
                    <!-- Feature 1: Free Delivery -->
                    <div class="space-y-4 group">
                        <div class="h-16 flex items-center justify-center">
                            <img src="/images/express-delivery.png" alt="Free delivery" class="w-14 h-14 object-contain group-hover:scale-108 transition-transform duration-300 ease-out-quint">
                        </div>
                        <div class="space-y-2">
                            <h4 data-translate="service_1_title" class="font-bold text-brand-ink text-sm sm:text-base">ส่งฟรีไม่มีขั้นต่ำ</h4>
                            <p data-translate="service_1_desc" class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                สะดวกสบายสูงสุดด้วยบริการจัดส่งสินค้าฟรีถึงมือคุณอย่างไร้กังวล
                            </p>
                        </div>
                    </div>

                    <!-- Feature 2: How to order -->
                    <div class="space-y-4 group">
                        <div class="h-16 flex items-center justify-center">
                            <img src="/images/box.png" alt="How to order" class="w-14 h-14 object-contain group-hover:scale-108 transition-transform duration-300 ease-out-quint">
                        </div>
                        <div class="space-y-2">
                            <h4 data-translate="service_2_title" class="font-bold text-brand-ink text-sm sm:text-base">วิธีการสั่งซื้อ</h4>
                            <p data-translate="service_2_desc" class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                เลือกสินค้าที่ต้องการลงในรถเข็น และเข้าสู่หน้าการชำระเงินตามขั้นตอนที่แสนสะดวก
                            </p>
                        </div>
                    </div>

                    <!-- Feature 3: How to payment -->
                    <div class="space-y-4 group">
                        <div class="h-16 flex items-center justify-center">
                            <img src="/images/card.png" alt="How to payment" class="w-14 h-14 object-contain group-hover:scale-108 transition-transform duration-300 ease-out-quint">
                        </div>
                        <div class="space-y-2">
                            <h4 data-translate="service_3_title" class="font-bold text-brand-ink text-sm sm:text-base">วิธีการชำระเงิน</h4>
                            <p data-translate="service_3_desc" class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                รองรับการชำระเงินหลายรูปแบบ ทั้งโอนเงินผ่านธนาคาร, ชำระเงินปลายทาง หรือบัตรเครดิต/เดบิต
                            </p>
                        </div>
                    </div>

                    <!-- Feature 4: Order tracking -->
                    <div class="space-y-4 group">
                        <div class="h-16 flex items-center justify-center">
                            <img src="/images/delivery.png" alt="Order tracking" class="w-14 h-14 object-contain group-hover:scale-108 transition-transform duration-300 ease-out-quint">
                        </div>
                        <div class="space-y-2">
                            <h4 data-translate="service_4_title" class="font-bold text-brand-ink text-sm sm:text-base">ติดตามสถานะ</h4>
                            <p data-translate="service_4_desc" class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                ตรวจสอบสถานะและตำแหน่งการจัดส่งของคำสั่งซื้อผ่านระบบออนไลน์ได้ตลอด 24 ชั่วโมง
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="py-20 bg-white border-t border-gray-100">
            <div class="max-w-3xl mx-auto px-8">
                <h2 class="text-2xl font-bold text-brand-ink mb-8">คำถามที่พบบ่อย</h2>
                <div class="divide-y divide-gray-200">

                    @php
                    $faqs = [
                        [1, 'เครื่อง Jonix รุ่น Cube สามารถช่วยแก้ปัญหาในบ้านได้อย่างไร?', 'สามารถกำจัดสารปนเปื้อนจากเฟอร์นิเจอร์ วัสดุก่อสร้าง กำจัดกลิ่นอาหารในห้องครัว และช่วยลดการเกิดเชื้อราและกลิ่นในห้องใต้ดินหรือโรงรถ'],
                        [2, 'รุ่น Cube มีประโยชน์ต่อร่างกายและการพักผ่อนอย่างไร?', 'เมื่อตั้งในห้องนอนจะช่วยปรับปรุงคุณภาพการนอนหลับ ลดอาการนอนกรนและภาวะหยุดหายใจขณะหลับ หากตั้งในห้องนั่งเล่นจะช่วยส่งเสริมความผ่อนคลาย รวมถึงช่วยปรับปรุงระบบทางเดินหายใจ และลดการแพร่กระจายของโรคติดเชื้อ'],
                        [3, 'รุ่น Steel Line มีคุณสมบัติเด่นในการบำรุงรักษาอย่างไร?', 'ตัวเครื่องทำจากสเตนเลสสตีล ใช้เทคโนโลยีการปล่อยไอออน (Ionizing source) ที่ไม่ต้องใช้แผ่นกรองเพิ่มเติม (No additional filtering) ทำให้ต้นทุนการจัดการและการบำรุงรักษาต่ำมาก'],
                        [4, 'เครื่องรุ่น Steel Line ปลอดภัยต่อผู้ใช้งานในพื้นที่หรือไม่?', 'เครื่องสามารถทำงานและฆ่าเชื้อได้อย่างต่อเนื่อง แม้ในขณะที่ผู้คนกำลังทำกิจกรรมต่างๆ ในพื้นที่ (Continuous sanitisation) โดยจะช่วยป้องกันการแพร่กระจายของแบคทีเรียที่เกิดขึ้นระหว่างทำกิจกรรม'],
                        [5, 'รุ่น Steel Line เหมาะสำหรับการติดตั้งในสถานที่ประเภทใด?', 'เหมาะสำหรับพื้นที่ขนาดเล็กที่ต้องการมาตรฐานสุขอนามัยสูง เช่น โรงอาหาร (เพื่อลดกลิ่นและสิ่งปนเปื้อนจากคน) ทางเดิน (เพื่อสุขอนามัยของพนักงานและนักเรียน) และห้องสมุด (เพื่อให้ปลอดภัยต่อคนและเอกสาร)'],
                        [6, 'ประสิทธิภาพของเทคโนโลยีในรุ่น Steel Line ใช้เวลาแสดงผลนานแค่ไหน?', 'การออกฤทธิ์ฆ่าเชื้อทางชีวภาพและการทำให้สารพิษเป็นกลาง สามารถวัดผลประสิทธิภาพได้หลังจากเปิดใช้งานเครื่องไปแล้วเพียงไม่กี่ชั่วโมงแรก'],
                        [7, 'ผลิตภัณฑ์กลุ่มนี้อ้างอิงหรือสอดคล้องกับมาตรฐานอาคารใดบ้าง?', 'จากข้อมูล ผลิตภัณฑ์สอดคล้องกับมาตรฐานระดับสากล 5 มาตรฐาน ได้แก่ LEED, BREEAM, WELL, HK Beam และ Estidama'],
                    ];
                    @endphp

                    @foreach($faqs as [$id, $question, $answer])
                    <div class="py-5 faq-item">
                        <button
                            class="faq-button w-full flex items-center justify-between text-left text-sm font-semibold text-brand-ink focus:outline-none hover:text-brand-primary transition-colors duration-200"
                            data-faq-id="{{ $id }}"
                        >
                            <span>{{ $question }}</span>
                            <!-- Chevron icon: rotates when open -->
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="faq-chevron ml-4 flex-shrink-0 w-4 h-4 text-brand-ink transition-transform duration-200"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-answer mt-3 text-sm text-brand-muted leading-relaxed pr-8 hidden max-h-0 overflow-hidden transition-all duration-300">
                            {{ $answer }}
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const faqButtons = document.querySelectorAll('.faq-button');
                    
                    faqButtons.forEach(button => {
                        button.addEventListener('click', () => {
                            const faqItem = button.parentElement;
                            const answer = faqItem.querySelector('.faq-answer');
                            const chevron = button.querySelector('.faq-chevron');
                            const isOpen = !answer.classList.contains('hidden');
                            
                            // Close all other FAQs
                            document.querySelectorAll('.faq-item').forEach(item => {
                                if (item !== faqItem) {
                                    const otherAnswer = item.querySelector('.faq-answer');
                                    const otherChevron = item.querySelector('.faq-chevron');
                                    otherAnswer.classList.add('hidden');
                                    otherAnswer.style.maxHeight = '0px';
                                    otherChevron.style.transform = 'rotate(0deg)';
                                }
                            });
                            
                            // Toggle current FAQ
                            if (isOpen) {
                                answer.classList.add('hidden');
                                answer.style.maxHeight = '0px';
                                chevron.style.transform = 'rotate(0deg)';
                            } else {
                                answer.classList.remove('hidden');
                                answer.style.maxHeight = answer.scrollHeight + 'px';
                                chevron.style.transform = 'rotate(180deg)';
                            }
                        });
                    });
                });
            </script>
        </section>

        @include('layouts.footer')
    <script>
        // ── Scroll Restoration + Hash-Jump Prevention ─────────────────────
        // 1. Tell browser not to restore scroll position on back/forward
        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        // 2. Strip any hash from URL immediately (before browser can jump to it)
        //    This runs synchronously before DOMContentLoaded so the browser
        //    never gets a chance to auto-scroll to #products / #trust / etc.
        if (window.location.hash) {
            history.replaceState(null, '', window.location.pathname + window.location.search);
        }

        // 3. Force top on DOMContentLoaded (catches late browser scroll attempts)
        document.addEventListener('DOMContentLoaded', function () {
            window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
        });

        // 4. Intercept all in-page anchor clicks — use smooth JS scroll,
        //    then replace state so the hash never sticks in the URL
        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href^="#"]');
            if (!link) return;
            const hash = link.getAttribute('href');
            if (hash === '#' || hash === '') return;
            const target = document.querySelector(hash);
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            // Keep URL clean — no hash persists to trigger a scroll on next reload
            history.replaceState(null, '', window.location.pathname + window.location.search);
        });

        // ── Hero Parallax Effect ──────────────────────────────────────────
        (function () {
            const heroBg = document.getElementById('hero-bg');
            const heroSection = document.getElementById('hero');
            if (!heroBg || !heroSection) return;

            let ticking = false;

            function updateParallax() {
                const scrollY = window.scrollY;
                const heroHeight = heroSection.offsetHeight;

                // Only apply while hero is visible
                if (scrollY <= heroHeight) {
                    // Move image at 40% of scroll speed (slower = deeper parallax)
                    heroBg.style.transform = 'translateY(' + (scrollY * 0.4) + 'px)';
                }
                ticking = false;
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    window.requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            }, { passive: true });
        })();

        // ── Scroll-Triggered Reveals (Intersection Observer) ──────────────────────
        (function () {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        // Unobserve after reveal to avoid re-triggering
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            // Observe all elements with reveal-fade-up class
            document.querySelectorAll('.reveal-fade-up').forEach(el => {
                observer.observe(el);
            });
        })();

        // ── Sticky Nav on Scroll ──────────────────────────────────────────
        (function () {
            const header = document.querySelector('header');
            if (!header) return;

            window.addEventListener('scroll', function () {
                if (window.scrollY > 60) {
                    header.classList.add('bg-brand-ink/95', 'backdrop-blur-md', 'shadow-lg', 'py-0');
                    header.classList.remove('bg-transparent');
                } else {
                    header.classList.remove('bg-brand-ink/95', 'backdrop-blur-md', 'shadow-lg', 'py-0');
                    header.classList.add('bg-transparent');
                }
            }, { passive: true });
        })();

        // ── Client-Side Localization ─────────────────────────────────────
        const translations = {
            th: {
                nav_home: 'หน้าแรก',
                nav_products: 'สินค้าทั้งหมด',
                nav_contact: 'ติดต่อเรา',
                nav_login: 'เข้าสู่ระบบ',
                hero_title_1: 'ระบบความเย็น',
                hero_title_2: 'อัจฉริยะ',
                hero_subtitle: 'เครื่องปรับอากาศ • ระบบฟอกอากาศสะอาด • ควบคุมสภาพแวดล้อมสมบูรณ์แบบ',
                cat_sub: 'ความเชี่ยวชาญเฉพาะทาง',
                cat_title: 'นวัตกรรมควบคุมสภาพอากาศและบำบัดอากาศสะอาด',
                cat_name_bathroom: 'ระบบระบายอากาศ',
                cat_desc_bathroom: 'ระบบระบายอากาศอัจฉริยะสำหรับห้องน้ำและพื้นที่อับชื้น ช่วยลดกลิ่นอับ ความชื้นสะสม และยับยั้งเชื้อราเพื่อสุขอนามัยที่ดี',
                cat_name_kitchen: 'ระบบดูดอากาศและขจัดกลิ่น',
                cat_desc_kitchen: 'ระบบดูดอากาศและขจัดกลิ่นสำหรับห้องครัวประสิทธิภาพสูง ป้องกันกลิ่นอาหารรบกวนส่วนอื่นๆ ของบ้าน',
                cat_name_furniture: 'เครื่องปรับอากาศอัจฉริยะ',
                cat_desc_furniture: 'เครื่องปรับอากาศอัจฉริยะ เทคโนโลยีประหยัดพลังงานระดับพรีเมียม ปรับทิศทางลม อุณหภูมิ และความชื้นอัตโนมัติ',
                cat_name_floor_wall: 'ระบบปรับอากาศฝังฝ้าและท่อดักท์',
                cat_desc_floor_wall: 'ระบบปรับอากาศแบบฝังฝ้าและท่อดักท์ลมขนาดใหญ่ สำหรับบ้านพักอาศัยระดับลักชัวรี คอนโดมิเนียม และอาคารพาณิชย์',
                View_All_Promotions: 'ดูโปรโมชั่นทั้งหมด',
                brand_story_sub: 'เรื่องราวของแบรนด์',
                brand_story_quote: 'เรามุ่งมั่นนำเสนอนวัตกรรมควบคุมสภาพอากาศและระบบบำบัดอากาศสะอาดที่ดีที่สุดเพื่อคุณ',
                brand_story_desc: 'จุดเริ่มต้นการเดินทางของเราเกิดจากความมุ่งมั่นที่จะส่งมอบอากาศบริสุทธิ์และความเย็นสบายที่อัจฉริยะที่สุดให้กับทุกอาคารบ้านเรือน ไม่ว่าจะเป็นระบบฟอกอากาศอัจฉริยะประสิทธิภาพสูง เครื่องปรับอากาศประหยัดพลังงานระดับนวัตกรรม หรือระบบระบายอากาศสำหรับที่พักอาศัยและเชิงพาณิชย์ เพื่อยกระดับสุขอนามัย ความปลอดภัย และคุณภาพชีวิตที่ดีขึ้นอย่างยั่งยืน',
                brand_story_btn: 'ดูเพิ่มเติม',
                brand_feat_1_title: 'อากาศสะอาดสดชื่น',
                brand_feat_1_desc: 'สร้างบรรยากาศอากาศที่สดชื่น ปราศจากเชื้อแบคทีเรีย ฝุ่น PM2.5 และไวรัสในทุกตารางนิ้วของบ้านคุณ',
                brand_feat_2_title: 'เย็นสบายสม่ำเสมอ',
                brand_feat_2_desc: 'ระบบปรับอากาศระดับสากล ปรับอุณหภูมิได้อย่างรวดเร็ว แม่นยำ และประหยัดพลังงานอย่างเหนือชั้น',
                products_sub: 'สินค้ายอดนิยม',
                products_title: 'คัดสรรระดับมาสเตอร์พีซ',
                products_desc: 'ระบบระบายอากาศและฆ่าเชื้อโรคอัจฉริยะที่ออกแบบมาเพื่อปกป้องสภาพแวดล้อมของคุณ พร้อมส่งมอบอากาศบริสุทธิ์ที่ดีที่สุดในทุกๆ วัน',
                service_1_title: 'ส่งฟรีไม่มีขั้นต่ำ',
                service_1_desc: 'สะดวกสบายสูงสุดด้วยบริการจัดส่งสินค้าฟรีถึงมือคุณอย่างไร้กังวล',
                service_2_title: 'วิธีการสั่งซื้อ',
                service_2_desc: 'เลือกสินค้าที่ต้องการลงในรถเข็น และเข้าสู่หน้าการชำระเงินตามขั้นตอนที่แสนสะดวก',
                service_3_title: 'วิธีการชำระเงิน',
                service_3_desc: 'รองรับการชำระเงินหลายรูปแบบ ทั้งโอนเงินผ่านธนาคาร, ชำระเงินปลายทาง หรือบัตรเครดิต/เดบิต',
                service_4_title: 'ติดตามสถานะ',
                service_4_desc: 'ตรวจสอบสถานะและตำแหน่งการจัดส่งของคำสั่งซื้อผ่านระบบออนไลน์ได้ตลอด 24 ชั่วโมง',
                filter_title: 'ดีลดีที่สุดเพื่อทางเลือกที่ประหยัดกว่า!',
                tab_all_promotions: 'โปรโมชั่นทั้งหมด',
                tab_air_sanitation: 'เครื่องฟอกอากาศ',
                tab_bathroom: 'ห้องน้ำ',
                tab_kitchen: 'ห้องครัว',
                tab_floor_wall: 'พื้นและผนัง'
            },
            en: {
                nav_home: 'Home',
                nav_products: 'All Product',
                nav_contact: 'Contact',
                nav_login: 'Login',
                hero_title_1: 'SMART',
                hero_title_2: 'COOLING',
                hero_subtitle: 'AIR CONDITIONING • AIR SANITATION • CLEAN CLIMATE SOLUTIONS',
                cat_sub: 'Our Specializations',
                cat_title: 'Advanced Climate & Clean Air Solutions',
                cat_name_bathroom: 'Ventilation Systems',
                cat_desc_bathroom: 'Smart ventilation systems for bathrooms and damp areas. Reduces odor, humidity, and prevents mold.',
                cat_name_kitchen: 'Air Exhaust Solutions',
                cat_desc_kitchen: 'High-performance kitchen hoods and air exhaust systems. Prevents cooking odors from spreading.',
                cat_name_furniture: 'Smart AC Unit',
                cat_desc_furniture: 'Smart air conditioner with premium energy-saving technology. Auto-adjusts airflow and humidity.',
                cat_name_floor_wall: 'Ducted & Ceiling HVAC',
                cat_desc_floor_wall: 'Ducted and ceiling cassette HVAC systems. Designed for luxury homes and commercial buildings.',
                View_All_Promotions: 'View All Promotions',
                brand_story_sub: 'Brand Story',
                brand_story_quote: 'We are passionate about delivering state-of-the-art climate control and pristine air sanitation systems.',
                brand_story_desc: 'Our journey began with a commitment to deliver the smartest, cleanest air and comfortable temperatures to every home. From advanced air purification and innovative air conditioners to ducted HVAC systems, we ensure premium hygiene, safety, and sustainable living.',
                brand_story_btn: 'View More',
                brand_feat_1_title: 'Pure Air Comfort',
                brand_feat_1_desc: 'Create fresh and clean indoor air, free from PM2.5, bacteria, and viruses in every corner of your home.',
                brand_feat_2_title: 'Optimal Cooling',
                brand_feat_2_desc: 'Premium global standard AC systems. Cools rapidly and precisely with advanced energy savings.',
                products_sub: 'Best Sellers',
                products_title: 'Curated Masterpieces',
                products_desc: 'Advanced air sanitation systems and smart sterilization technologies engineered to protect your spaces and deliver pristine air quality.',
                service_1_title: 'Free delivery',
                service_1_desc: 'Enjoy the convenience of free delivery on all your purchases.',
                service_2_title: 'How to order',
                service_2_desc: 'Add the product to your shopping cart and proceed to checkout.',
                service_3_title: 'How to payment',
                service_3_desc: 'Payment types include bank transfer, COD, and credit/debit cards.',
                service_4_title: 'Order tracking',
                service_4_desc: 'Monitor the status of your online purchase from the moment it ships.',
                filter_title: 'Best deals for more economical options!',
                tab_all_promotions: 'All Promotions',
                tab_air_sanitation: 'Air Purifiers',
                tab_bathroom: 'Bathroom',
                tab_kitchen: 'Kitchen',
                tab_floor_wall: 'Floor & Wall'
            }
        };

        let currentLang = 'th';

        // Toggle mobile drawer menu state and body overflow
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const path = document.getElementById('menu-icon-path');
            if (!menu) return;
            const isClosed = menu.classList.contains('translate-x-full');
            
            if (isClosed) {
                menu.classList.remove('translate-x-full');
                menu.classList.add('translate-x-0');
                document.body.classList.add('overflow-hidden');
                if (path) path.setAttribute('d', 'M6 18L18 6M6 6l12 12'); // Transition to X close icon
            } else {
                menu.classList.remove('translate-x-0');
                menu.classList.add('translate-x-full');
                document.body.classList.remove('overflow-hidden');
                if (path) path.setAttribute('d', 'M4 6h16M4 12h16M4 18h16'); // Transition to hamburger icon
            }
        }

        function applyLanguage(lang) {
            currentLang = lang;
            localStorage.setItem('preferredLang', currentLang);
            document.documentElement.lang = currentLang;
            
            // Update all elements with the language indicator class
            document.querySelectorAll('.lang-indicator-val').forEach(el => {
                el.textContent = currentLang.toUpperCase();
            });
            
            document.querySelectorAll('[data-translate]').forEach(el => {
                const key = el.getAttribute('data-translate');
                if (translations[currentLang] && translations[currentLang][key]) {
                    el.textContent = translations[currentLang][key];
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