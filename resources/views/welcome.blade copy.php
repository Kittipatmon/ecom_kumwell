<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kumwell Premium Cooling - สัมผัสอนาคตแห่งเทคโนโลยีความเย็นอัจฉริยะ</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css'>
        
        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Outfit', 'Sarabun', sans-serif;
            }
            .text-balance {
                text-wrap: balance;
            }
            .text-pretty {
                text-wrap: pretty;
            }
        </style>
    </head>
    <body class="bg-brand-bg text-brand-ink min-h-screen selection:bg-brand-primary/20 selection:text-brand-ink overflow-x-hidden">

        <!-- Top Navigation -->
        <header class="absolute top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent">
            {{-- <header class="fixed top-0 left-0 right-0 z-50 transition-[background-color,backdrop-filter,box-shadow] duration-300 bg-transparent will-change-auto"></header> --}}
            <div class="max-w-7xl mx-auto px-8 py-6 flex items-center justify-between">
                <!-- Brand Logo (IDEAS SPACE & DESIGN) -->
                <a href="#" class="flex flex-col text-left group">
                    <span class="text-white text-base lg:text-lg font-semibold tracking-widest leading-tight">IDEAS SPACE</span>
                    <span class="text-white/80 text-sm lg:text-base font-light tracking-widest leading-none">&amp;DESIGN</span>
                    <div class="w-8 h-[2px] bg-white mt-1 transition-all duration-300 group-hover:w-12"></div>
                </a>

                <!-- Desktop Nav Links (Home, All Product, Order Tracking, Contact) -->
                <nav class="hidden md:flex items-center gap-8 text-sm">
                    <a href="#hero" class="text-white border-b-2 border-white pb-1 font-semibold tracking-wide">Home</a>
                    <a href="#products" class="text-white/85 hover:text-white transition-colors tracking-wide font-medium">All Product</a>
                    <a href="{{ route('contact') }}" class="text-white/85 hover:text-white transition-colors tracking-wide font-medium">Contact</a>
                    <a href="{{ route('login') }}" class="px-5 py-2 text-xs font-bold tracking-wider text-white border border-white/40 hover:border-brand-primary hover:text-brand-primary rounded transition-all duration-300">Login</a>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <section id="hero" class="relative min-h-screen flex items-center overflow-hidden bg-brand-ink">
            <!-- Background Image with Overlay -->
            <div class="absolute inset-0 z-0 overflow-hidden">
                <img id="hero-bg" src="/images/bg_bathroom.png" alt="Luxury Bathroom Material Background" class="w-full h-[120%] object-cover will-change-transform" style="transform: translateY(0px); top: -10%;">
                <!-- Dark vignette overlay for luxury feel and reading contrast -->
                <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-black/20 to-black/45"></div>
            </div>

            <!-- Content Container -->
            <div class="relative z-10 max-w-7xl mx-auto px-8 w-full">
                <!-- Hero Text Info -->
                <div class="max-w-3xl space-y-6 text-left">
                    <h1 class="text-white font-extrabold leading-[0.95] tracking-normal uppercase select-none">
                        <span class="text-6xl sm:text-7xl lg:text-[7.5rem] block">HOME</span>
                        <span class="text-6xl sm:text-7xl lg:text-[7.5rem] block">MATERIAL</span>
                    </h1>

                    <p class="text-white/95 text-xs sm:text-sm lg:text-base font-normal tracking-[0.15em] uppercase leading-relaxed text-pretty">
                        FLOOR AND WALL BATHROOM , KITCHEN ,<br class="hidden sm:block">
                        FURNITURE , LIFESTYLE
                    </p>
                </div>
            </div>
        </section>

        <!-- Category Grid Section -->
        <section id="categories" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-8 space-y-16">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-4">
                    <h2 class="text-xs font-bold text-brand-primary tracking-widest uppercase">OUR CATEGORIES</h2>
                    <h3 class="text-3xl sm:text-4xl font-bold tracking-tight text-brand-ink uppercase">
                        ดีไซน์สำหรับทุกพื้นที่การใช้ชีวิต
                    </h3>
                </div>

                <!-- 2x2 Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Card 1: BATHROOM -->
                    <div class="relative h-[320px] sm:h-[380px] rounded-xl overflow-hidden group shadow-md border border-white/20">
                        <img src="/images/bg_bathroom.png" alt="Bathroom Interior Design" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center p-8 text-center space-y-4">
                            <h4 class="text-white text-3xl font-extrabold tracking-widest uppercase select-none">BATHROOM</h4>
                            <p class="text-white/90 text-sm max-w-sm font-light leading-relaxed">
                                Bathrooms often include a sink, toilet, bathtub or shower, and storage for toiletries.
                            </p>
                            <a href="#products" class="px-7 py-2.5 text-xs font-bold tracking-widest text-white border border-white/60 hover:bg-white hover:text-black rounded-full transition-all duration-300 uppercase">
                                Shop now
                            </a>
                        </div>
                    </div>

                    <!-- Card 2: KITCHEN -->
                    <div class="relative h-[320px] sm:h-[380px] rounded-xl overflow-hidden group shadow-md border border-white/20">
                        <img src="/images/category_kitchen.png" alt="Kitchen Interior Design" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center p-8 text-center space-y-4">
                            <h4 class="text-white text-3xl font-extrabold tracking-widest uppercase select-none">KITCHEN</h4>
                            <p class="text-white/90 text-sm max-w-sm font-light leading-relaxed">
                                It is typically equipped with appliances, countertops, and storage space for cooking utensils and ingredients.
                            </p>
                            <a href="#products" class="px-7 py-2.5 text-xs font-bold tracking-widest text-white border border-white/60 hover:bg-white hover:text-black rounded-full transition-all duration-300 uppercase">
                                Shop now
                            </a>
                        </div>
                    </div>

                    <!-- Card 3: FURNITURE -->
                    <div class="relative h-[320px] sm:h-[380px] rounded-xl overflow-hidden group shadow-md border border-white/20">
                        <img src="/images/category_furniture.png" alt="Furniture Design" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center p-8 text-center space-y-4">
                            <h4 class="text-white text-3xl font-extrabold tracking-widest uppercase select-none">FURNITURE</h4>
                            <p class="text-white/90 text-sm max-w-sm font-light leading-relaxed">
                                Its purpose is to provide comfort, functionality, and aesthetic appeal to a living or working space.
                            </p>
                            <a href="#products" class="px-7 py-2.5 text-xs font-bold tracking-widest text-white border border-white/60 hover:bg-white hover:text-black rounded-full transition-all duration-300 uppercase">
                                Shop now
                            </a>
                        </div>
                    </div>

                    <!-- Card 4: FLOOR AND WALL -->
                    <div class="relative h-[320px] sm:h-[380px] rounded-xl overflow-hidden group shadow-md border border-white/20">
                        <img src="/images/category_floor_wall.png" alt="Floor and Wall Design" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/45 flex flex-col items-center justify-center p-8 text-center space-y-4">
                            <h4 class="text-white text-3xl font-extrabold tracking-widest uppercase select-none">FLOOR AND WALL</h4>
                            <p class="text-white/90 text-sm max-w-sm font-light leading-relaxed">
                                floor and wall are two essential components of a room's structure and design.
                            </p>
                            <a href="#products" class="px-7 py-2.5 text-xs font-bold tracking-widest text-white border border-white/60 hover:bg-white hover:text-black rounded-full transition-all duration-300 uppercase">
                                Shop now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Product Showcase Section -->
        <section id="products" class="py-24 bg-gradient-to-b from-brand-bg/40 to-brand-bg/10 border-t border-brand-bg/60">
            <div class="max-w-7xl mx-auto px-8">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-brand-ink uppercase">
                        Best Seller <span class="font-light text-brand-muted">/ ผลิตภัณฑ์ยอดนิยม</span>
                    </h2>
                    <p class="text-brand-muted text-xs sm:text-sm max-w-md mx-auto leading-relaxed">
                        วัสดุตกแต่งและอุปกรณ์ที่ได้รับความนิยมสูงสุดจากผู้ออกแบบและเจ้าของโครงการระดับลักชัวรี
                    </p>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Product 1 -->
                    <div class="group bg-white rounded-2xl overflow-hidden border border-brand-ink/5 shadow-[0_4px_24px_-10px_rgba(15,23,42,0.03)] hover:shadow-[0_24px_48px_-12px_rgba(75,163,255,0.12)] hover:border-brand-primary/25 hover:-translate-y-1.5 transition-all duration-500 ease-out-quint flex flex-col relative">
                        <!-- Image Container with Shine & Scale -->
                        <div class="p-6 bg-gradient-to-b from-brand-bg/15 to-brand-bg/5 flex items-center justify-center relative overflow-hidden aspect-square border-b border-brand-bg/40">
                            <!-- Shine reflection effects -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/20 to-white/45 opacity-0 group-hover:opacity-100 transition-opacity duration-700 z-10 pointer-events-none"></div>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/35 to-transparent -translate-x-full group-hover:animate-shine z-10 pointer-events-none"></div>
                            
                            <img src="/images/prod_faucet.png" alt="Modern Kitchen Mixer Faucet" class="max-h-[180px] object-contain group-hover:scale-106 transition-transform duration-700 ease-out-quint z-0">
                            <span class="absolute top-4 left-4 z-20 px-3 py-1 text-[9px] font-extrabold text-brand-ink tracking-widest rounded-full glass shadow-sm uppercase border border-white/60">Kitchen</span>
                        </div>
                        <!-- Info Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-1.5 text-[9px] font-bold text-brand-primary tracking-widest uppercase">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-primary animate-pulse"></span>
                                    Premium Grade
                                </div>
                                <h4 class="font-bold text-brand-ink text-sm group-hover:text-brand-primary transition-colors duration-300 leading-snug tracking-tight text-wrap: pretty">
                                    Modern Matte Black Kitchen Mixer Faucet
                                </h4>
                                <p class="text-brand-muted text-xs leading-relaxed text-pretty font-light">
                                    ก๊อกน้ำคู่ผสมอ่างล้างจาน สีดำด้านสไตล์ลักชัวรี ปรับทิศทางง่าย
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <div class="text-base font-bold text-brand-ink tracking-tight">฿7,500</div>
                                <a href="#" class="px-5 py-2 text-xs font-bold tracking-wider text-white bg-brand-ink hover:bg-brand-primary rounded-lg border border-transparent hover:-translate-y-0.5 hover:shadow-[0_8px_16px_rgba(75,163,255,0.25)] transition-all duration-300 ease-out-quint uppercase">
                                    Shop
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="group bg-white rounded-2xl overflow-hidden border border-brand-ink/5 shadow-[0_4px_24px_-10px_rgba(15,23,42,0.03)] hover:shadow-[0_24px_48px_-12px_rgba(75,163,255,0.12)] hover:border-brand-primary/25 hover:-translate-y-1.5 transition-all duration-500 ease-out-quint flex flex-col relative">
                        <!-- Image Container with Shine & Scale -->
                        <div class="p-6 bg-gradient-to-b from-brand-bg/15 to-brand-bg/5 flex items-center justify-center relative overflow-hidden aspect-square border-b border-brand-bg/40">
                            <!-- Shine reflection effects -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/20 to-white/45 opacity-0 group-hover:opacity-100 transition-opacity duration-700 z-10 pointer-events-none"></div>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/35 to-transparent -translate-x-full group-hover:animate-shine z-10 pointer-events-none"></div>
                            
                            <img src="/images/prod_flooring.png" alt="Premium Oak Flooring Planks" class="max-h-[180px] object-contain group-hover:scale-106 transition-transform duration-700 ease-out-quint z-0">
                            <span class="absolute top-4 left-4 z-20 px-3 py-1 text-[9px] font-extrabold text-brand-ink tracking-widest rounded-full glass shadow-sm uppercase border border-white/60">Floor</span>
                        </div>
                        <!-- Info Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-1.5 text-[9px] font-bold text-brand-primary tracking-widest uppercase">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-primary animate-pulse"></span>
                                    Imported Source
                                </div>
                                <h4 class="font-bold text-brand-ink text-sm group-hover:text-brand-primary transition-colors duration-300 leading-snug tracking-tight text-wrap: pretty">
                                    Premium Oak Hardwood Flooring Planks
                                </h4>
                                <p class="text-brand-muted text-xs leading-relaxed text-pretty font-light">
                                    พื้นไม้โอ๊คแท้นำเข้า ผิวสัมผัสธรรมชาติ ทนทาน รักษาง่าย
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <div class="text-base font-bold text-brand-ink tracking-tight">฿2,490 / ตร.ม.</div>
                                <a href="#" class="px-5 py-2 text-xs font-bold tracking-wider text-white bg-brand-ink hover:bg-brand-primary rounded-lg border border-transparent hover:-translate-y-0.5 hover:shadow-[0_8px_16px_rgba(75,163,255,0.25)] transition-all duration-300 ease-out-quint uppercase">
                                    Shop
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="group bg-white rounded-2xl overflow-hidden border border-brand-ink/5 shadow-[0_4px_24px_-10px_rgba(15,23,42,0.03)] hover:shadow-[0_24px_48px_-12px_rgba(75,163,255,0.12)] hover:border-brand-primary/25 hover:-translate-y-1.5 transition-all duration-500 ease-out-quint flex flex-col relative">
                        <!-- Image Container with Shine & Scale -->
                        <div class="p-6 bg-gradient-to-b from-brand-bg/15 to-brand-bg/5 flex items-center justify-center relative overflow-hidden aspect-square border-b border-brand-bg/40">
                            <!-- Shine reflection effects -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/20 to-white/45 opacity-0 group-hover:opacity-100 transition-opacity duration-700 z-10 pointer-events-none"></div>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/35 to-transparent -translate-x-full group-hover:animate-shine z-10 pointer-events-none"></div>
                            
                            <img src="/images/prod_glass_door.png" alt="Frosted Glass Sliding Door" class="max-h-[180px] object-contain group-hover:scale-106 transition-transform duration-700 ease-out-quint z-0">
                            <span class="absolute top-4 left-4 z-20 px-3 py-1 text-[9px] font-extrabold text-brand-ink tracking-widest rounded-full glass shadow-sm uppercase border border-white/60">Bathroom</span>
                        </div>
                        <!-- Info Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-1.5 text-[9px] font-bold text-brand-primary tracking-widest uppercase">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-primary animate-pulse"></span>
                                    Custom Fit
                                </div>
                                <h4 class="font-bold text-brand-ink text-sm group-hover:text-brand-primary transition-colors duration-300 leading-snug tracking-tight text-wrap: pretty">
                                    Frosted Glass Sliding Door with Black Frame
                                </h4>
                                <p class="text-brand-muted text-xs leading-relaxed text-pretty font-light">
                                    ประตูกระจกบานเลื่อนขอบเหล็กสีดำด้าน แข็งแรงหรูหรามีระดับ
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <div class="text-base font-bold text-brand-ink tracking-tight">฿18,900</div>
                                <a href="#" class="px-5 py-2 text-xs font-bold tracking-wider text-white bg-brand-ink hover:bg-brand-primary rounded-lg border border-transparent hover:-translate-y-0.5 hover:shadow-[0_8px_16px_rgba(75,163,255,0.25)] transition-all duration-300 ease-out-quint uppercase">
                                    Shop
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="group bg-white rounded-2xl overflow-hidden border border-brand-ink/5 shadow-[0_4px_24px_-10px_rgba(15,23,42,0.03)] hover:shadow-[0_24px_48px_-12px_rgba(75,163,255,0.12)] hover:border-brand-primary/25 hover:-translate-y-1.5 transition-all duration-500 ease-out-quint flex flex-col relative">
                        <!-- Image Container with Shine & Scale -->
                        <div class="p-6 bg-gradient-to-b from-brand-bg/15 to-brand-bg/5 flex items-center justify-center relative overflow-hidden aspect-square border-b border-brand-bg/40">
                            <!-- Shine reflection effects -->
                            <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/20 to-white/45 opacity-0 group-hover:opacity-100 transition-opacity duration-700 z-10 pointer-events-none"></div>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/35 to-transparent -translate-x-full group-hover:animate-shine z-10 pointer-events-none"></div>
                            
                            <img src="/images/prod_tiles.png" alt="Textured Grey Ceramic Wall Tiles" class="max-h-[180px] object-contain group-hover:scale-106 transition-transform duration-700 ease-out-quint z-0">
                            <span class="absolute top-4 left-4 z-20 px-3 py-1 text-[9px] font-extrabold text-brand-ink tracking-widest rounded-full glass shadow-sm uppercase border border-white/60">Wall</span>
                        </div>
                        <!-- Info Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <div class="flex items-center gap-1.5 text-[9px] font-bold text-brand-primary tracking-widest uppercase">
                                    <span class="w-1.5 h-1.5 rounded-full bg-brand-primary animate-pulse"></span>
                                    Luxury Finish
                                </div>
                                <h4 class="font-bold text-brand-ink text-sm group-hover:text-brand-primary transition-colors duration-300 leading-snug tracking-tight text-wrap: pretty">
                                    Luxury Textured Grey Ceramic Wall Tiles
                                </h4>
                                <p class="text-brand-muted text-xs leading-relaxed text-pretty font-light">
                                    กระเบื้องปูผนังเนื้อเซรามิก ลวดลายหินสเลตหรูสไตล์ยุโรป
                                </p>
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <div class="text-base font-bold text-brand-ink tracking-tight">฿1,290 / กล่อง</div>
                                <a href="#" class="px-5 py-2 text-xs font-bold tracking-wider text-white bg-brand-ink hover:bg-brand-primary rounded-lg border border-transparent hover:-translate-y-0.5 hover:shadow-[0_8px_16px_rgba(75,163,255,0.25)] transition-all duration-300 ease-out-quint uppercase">
                                    Shop
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Brand Story Section -->
        <section id="lifestyle" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <!-- Left Story Text -->
                    <div class="space-y-8 text-left">
                        <h2 class="text-xs font-bold text-brand-primary tracking-widest uppercase">Brand Story</h2>
                        <blockquote class="text-3xl font-medium tracking-tight text-brand-ink leading-snug text-balance">
                            Were passionate about bringing you the finest, handpicked materials directly from the premium sources worldwide.
                        </blockquote>
                        <p class="text-brand-muted text-sm leading-relaxed text-pretty">
                            จุดเริ่มต้นการเดินทางของเราเกิดจากความรักในวัสดุตกแต่งที่มีผิวสัมผัสอันโดดเด่นอย่างธรรมชาติ ไม่ว่าจะเป็นลายไม้พรีเมียมโอ๊ค เส้นสายความเรียบง่ายโมเดิร์นของกระจกฝ้ากรอบอลูมิเนียม หรือลวดลายกระเบื้องที่สวยงามทนทานข้ามกาลเวลา เพื่อให้ทุกรายละเอียดในโครงการบ้านของคุณสะท้อนความหรูหรา สงบเงียบ และประณีตที่สุดในทุกมุมมอง
                        </p>
                        <div>
                            <a href="#products" class="inline-block px-8 py-3 text-sm font-semibold tracking-wider text-white bg-brand-ink hover:bg-brand-ink/90 rounded transition-all duration-300 shadow-md">
                                View More
                            </a>
                        </div>
                    </div>

                    <!-- Right Images Display -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="rounded-xl overflow-hidden shadow-sm">
                                <img src="/images/bg_bathroom.png" alt="Luxury Bathroom Detail" class="w-full h-48 object-cover">
                            </div>
                            <div class="p-6 rounded-xl bg-brand-bg border border-gray-100 space-y-2">
                                <h5 class="font-bold text-brand-ink text-sm">Perfect Bathrooms</h5>
                                <p class="text-brand-muted text-xs">ยกระดับสุขภัณฑ์ห้องน้ำและผิวสัมผัสหินธรรมชาติเพื่อให้ความรู้สึกเหมือนอยู่ในรีสอร์ตหรูระดับหกดาว</p>
                            </div>
                        </div>
                        <div class="space-y-4 pt-8">
                            <div class="p-6 rounded-xl bg-brand-primary text-white space-y-2 shadow-lg shadow-brand-primary/10">
                                <h5 class="font-bold text-sm">Sleek Kitchens</h5>
                                <p class="text-white/80 text-xs">ผสมผสานดีไซน์เคาน์เตอร์ครัวเกรดสากลและระบบเครื่องครัวลักชัวรี ตอบโจทย์คนรักอาหารและการตกแต่ง</p>
                            </div>
                            <div class="rounded-xl overflow-hidden shadow-sm">
                                <img src="/images/category_kitchen.png" alt="Luxury Kitchen Detail" class="w-full h-48 object-cover">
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
                            <h4 class="font-bold text-brand-ink text-sm sm:text-base">Free delivery</h4>
                            <p class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                Enjoy the convenience of free delivery on all your purchases.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 2: How to order -->
                    <div class="space-y-4 group">
                        <div class="h-16 flex items-center justify-center">
                            <img src="/images/box.png" alt="How to order" class="w-14 h-14 object-contain group-hover:scale-108 transition-transform duration-300 ease-out-quint">
                        </div>
                        <div class="space-y-2">
                            <h4 class="font-bold text-brand-ink text-sm sm:text-base">How to order</h4>
                            <p class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                Add the product to your shopping cart and proceed to checkout.
                            </p>
                        </div>
                    </div>

                    <!-- Feature 3: How to payment -->
                    <div class="space-y-4 group">
                        <div class="h-16 flex items-center justify-center">
                            <img src="/images/card.png" alt="How to payment" class="w-14 h-14 object-contain group-hover:scale-108 transition-transform duration-300 ease-out-quint">
                        </div>
                        <div class="space-y-2">
                            <h4 class="font-bold text-brand-ink text-sm sm:text-base">How to payment</h4>
                            <p class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                Payment types include cash, COD, credit/debit cards
                            </p>
                        </div>
                    </div>

                    <!-- Feature 4: Order tracking -->
                    <div class="space-y-4 group">
                        <div class="h-16 flex items-center justify-center">
                            <img src="/images/delivery.png" alt="Order tracking" class="w-14 h-14 object-contain group-hover:scale-108 transition-transform duration-300 ease-out-quint">
                        </div>
                        <div class="space-y-2">
                            <h4 class="font-bold text-brand-ink text-sm sm:text-base">Order tracking</h4>
                            <p class="text-brand-muted text-xs leading-relaxed max-w-[28ch] mx-auto">
                                Monitor the status of their online purchase from the moment
                            </p>
                        </div>
                    </div>
                </div>
            </div>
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
    </script>
    </body>
</html>

