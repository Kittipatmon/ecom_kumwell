<footer class="bg-brand-ink text-white py-16">
    <div class="max-w-7xl mx-auto px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 border-b border-white/10 pb-12">
        <!-- Column 1: Info -->
        <div class="lg:col-span-2 space-y-6">
            <a href="{{ route('home') }}" class="flex items-center group">
                <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="h-10 object-contain w-auto brightness-0 invert">
            </a>
            <p class="text-white/60 text-xs leading-relaxed max-w-[40ch]">
                บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน) ผู้นำนวัตกรรมระบบสุขอนามัยอากาศและระบบวิศวกรรมไฟฟ้าความเย็นมาตรฐานสากลเพื่อความปลอดภัยสูงสุด
            </p>
        </div>

        <!-- Column 2 -->
        <div class="space-y-4">
            <h5 class="text-xs font-bold tracking-widest text-brand-accent uppercase">หมวดหมู่สินค้า</h5>
            <ul class="space-y-2 text-xs text-white/70">
                <li><a href="{{ request()->routeIs('home') ? '#categories' : route('home').'#categories' }}" class="hover:text-white transition-colors">Bathroom</a></li>
                <li><a href="{{ request()->routeIs('home') ? '#categories' : route('home').'#categories' }}" class="hover:text-white transition-colors">Kitchen</a></li>
                <li><a href="{{ request()->routeIs('home') ? '#categories' : route('home').'#categories' }}" class="hover:text-white transition-colors">Furniture</a></li>
                <li><a href="{{ request()->routeIs('home') ? '#categories' : route('home').'#categories' }}" class="hover:text-white transition-colors">Floor &amp; Wall</a></li>
            </ul>
        </div>

        <!-- Column 3 -->
        <div class="space-y-4">
            <h5 class="text-xs font-bold tracking-widest text-brand-accent uppercase">สินค้าเด่น</h5>
            <ul class="space-y-2 text-xs text-white/70">
                <li><a href="/products/1" class="hover:text-white transition-colors">JONIX Cube</a></li>
                <li><a href="/products/2" class="hover:text-white transition-colors">MATE LINE</a></li>
                <li><a href="/products/3" class="hover:text-white transition-colors">STEEL SERIES</a></li>
            </ul>
        </div>

        <!-- Column 4 -->
        <div class="space-y-4">
            <h5 class="text-xs font-bold tracking-widest text-brand-accent uppercase">ติดต่อเรา</h5>
            <ul class="space-y-2 text-xs text-white/70 leading-relaxed">
                <li><a href="mailto:info@kumwell.com" class="hover:text-white transition-colors">info@kumwell.com</a></li>
                <li><a href="tel:02-954-3455" class="hover:text-white transition-colors">02-954-3455</a></li>
                <li>บริษัท คัมเวล คอร์ปอเรชั่น จำกัด (มหาชน)<br>เลขที่ 358 ถนนเลี่ยงเมืองนนทบุรี ตำบลบางกระสอ อำเภอเมืองนนทบุรี จังหวัดนนทบุรี</li>
            </ul>
        </div>
    </div>

    <!-- Copyright -->
    <div class="max-w-7xl mx-auto px-8 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-white/50 gap-4">
        <div>© 2026 Kumwell Corporation Public Company Limited. All rights reserved.</div>
        <div class="flex gap-6">
            <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
            <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
        </div>
    </div>
</footer>
