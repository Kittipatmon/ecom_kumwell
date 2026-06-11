<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certifications</title>
    {{-- <meta name="description" content="JONIX Non-Thermal Plasma technology independently tested and certified. Proven effective against COVID-19, bacteria, viruses, and indoor air contaminants."> --}}
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css'>
    
    <style>
        :root {
            --font-sans: 'Outfit', 'Kanit', sans-serif;
        }
        body {
            font-family: 'Outfit', 'Kanit', sans-serif;
        }
    </style>
</head>

<body class="bg-brand-bg text-brand-ink min-h-screen selection:bg-brand-primary/20 selection:text-brand-ink overflow-x-hidden">

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- HEADER & NAVIGATION -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    @include('layouts.navigation', ['theme' => 'dark'])

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- HERO SECTION -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    <section class="relative min-h-[400px] flex items-center justify-center overflow-hidden bg-brand-ink z-10 pt-20">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-black/20 to-black/45"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-8 w-full text-center space-y-6">
            <span data-translate="hero_tag" class="text-xs font-bold text-brand-primary tracking-widest uppercase">JONIX CERTIFICATIONS</span>
            <h1 class="text-white font-extrabold leading-tight tracking-normal uppercase break-words">
                <span data-translate="hero_title" class="text-4xl sm:text-5xl md:text-6xl block">Test & Certifications</span>
            </h1>
            <p data-translate="hero_desc" class="text-white/90 text-sm sm:text-base font-light max-w-2xl mx-auto px-2 sm:px-0">
                Verified laboratory results proving JONIX Non-Thermal Plasma technology effectiveness against viruses, bacteria, and indoor air contaminants
            </p>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- MAIN CONTENT -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-8 space-y-16">
            
            <!-- Overview Section -->
            <div class="space-y-6">
                <h3 data-translate="cert_main_title" class="text-3xl font-bold text-brand-ink">Test and Certifications</h3>
                <h2 data-translate="cert_sub_title" class="text-3xl  text-brand-ink">Indoor air quality</h2>
                <div class="space-y-4 text-brand-muted text-lg leading-relaxed">
                    <p data-translate="cert_desc_1">
                        Air pollution in confined spaces is an important public health issue, with significant social and economic implications. The high concentration of contaminants in such environments has a negative - albeit not acute - impact on the health and wellbeing of people, especially in case of long periods of exposure.  The European commissions have established guideline values for the main indoors pollutants.
                    </p>
                    <p data-translate="cert_desc_2">
                        Germany, France, Holland, Finland, Belgium and Italy have started monitoring and sampling the key indoor pollutants. On the matter of Indoor Air Quality, the World Health Organisation (WHO), the Italian National Health Institute, the American Society of Heating, Refrigerating and Air-Conditioning Engineers (ASHRAE), the Scientific Committee on Health and Environmental Risks (SCHER), and the European Commission for Science and Technology have concluded that it is necessary to reduce the sources of contaminations as well as the concentrations of the pollutants included in the shared European list.
                    </p>
                    <p data-translate="cert_desc_3">
                        <strong>*Reductions in bacteria-moulds-VOC-viruses may vary from those indicated based on the characteristics of the environment and its use (size, presence density, ventilation and basic hygienic conditions).</strong>
                    </p>
                </div>
                <div class="pt-4">
                    <a href="https://sanificazionearia.jonixair.com/wp-content/uploads/2024/03/Jonix-Non-Thermal-Plasma-Dossier-Scientifico-ENG.pdf" 
                       target="_blank" 
                       rel="noopener"
                       data-translate="download_btn"
                       class="inline-block px-6 py-3 bg-brand-primary text-white font-semibold rounded hover:bg-brand-primary/90 transition-colors">
                        ดาวน์โหลดเอกสารทางวิทยาศาสตร์ (PDF)
                    </a>
                </div>
                {{-- <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg">
                    <p class="text-sm text-amber-900 italic">
                        *การลดแบคทีเรีย เชื้อรา ไวรัส และ VOC อาจแตกต่างจากที่ระบุไว้ตามลักษณะของสภาพแวดล้อมและการใช้งาน 
                        (ขนาด ความหนาแน่นของการมีอยู่ การระบายอากาศ และสภาวะสุขอนามัยขั้นพื้นฐาน)
                    </p>
                </div> --}}
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200"></div>

            <!-- Certifications Grid -->
            <div class="space-y-12">
                <h2 data-translate="verified_title" class="text-3xl font-bold text-brand-ink">Verified Certifications</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    
                    <!-- COVID-19 Test -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://cms.bconsole.com/image/0/0/1664188824-pagesimmagini sito jonix pag certif(2).png/jonix-air" 
                                 alt="COVID-19 University Testing" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 data-translate="galileo_title" class="text-xl font-semibold text-brand-ink">Galileo Research</h3>
                        <p data-translate="galileo_desc" class="text-brand-muted">
                            <strong>Galileo Research</strong>, a research center created in 2011, and part of the Abiogen Pharma’s R&D division, has carried out research to verify potential adverse effects proving the absence of side effects when using Jonix devices, including overdosage.
                        </p>
                        
                    </div>

                    <!-- Multidrug-Resistant Bacteria -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://cms.bconsole.com/image/0/0/1641891310-pagesJonix_Tested against Multidrug-resistant Bacteria- EN.png/jonix-air" 
                                 alt="Bacteria Resistance Testing" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 data-translate="bacteria_title" class="text-xl font-semibold text-brand-ink">
Multidrug-resistant Bacteria Test- Molecular Medicine Department – Padua University</h3>
                        <p class="text-brand-muted">
                            <span data-translate="bacteria_desc_1">The Department of Molecular Medicine, directed by prof. Andrea Crisanti, has tested the Non Thermal Plasma technology adopted in Jonix devices in laboratory to verify its virucidal activity.</span><br>
                            <br>
                            <span data-translate="bacteria_desc_2">The results obtained show that the tested device NonThermal Plasma technology has an effective bactericidal activity against <strong>Escherichia coli, Klebsiella pneumoniae, Acinetobacter baumannii, and Pseudomonas aeruginosa</strong> with a reduction of bacterial load up to 5 logarithmic units.</span><br>
                            <span data-translate="bacteria_desc_3">To ensure maximum precision and accuracy, the test was performed in compliance with the <strong>UNI EN 17272 2020</strong> standard “Method for disinfecting indoor air by automated processes Determination of bactericidal mycobactericidal sporicidal fungicidal yeasticidal virucidal and phagocytic activity”.</span>
                        </p>
                        <p data-translate="bacteria_std" class="text-sm text-brand-muted italic">Standard: UNI EN 17272 2020</p>
                    </div>

                    <!-- CE Certification -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://cms.bconsole.com/image/0/0/1568017161-pages1.png/jonix-air" 
                                 alt="CE Certification Mark" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 data-translate="tuv_title" class="text-xl font-semibold text-brand-ink">TÜV PROFiCERT - Product</h3>
                        <div class="text-brand-muted">
                           <p data-translate="tuv_desc_1"><strong>Constantly-monitored and validated Products</strong><br> The TÜV logo certifies the truthfulness of the data and performances declared in the scientific dossiers and in the product catalogs.</p>
                        </div>
                        <p data-translate="tuv_desc_3">The TÜV logo on products guarantees that:</p>
                    </div>

                    <!-- ISO 9001 -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://jonixair.com/images/certificazioni/iso-9001.png" 
                                 alt="ISO 9001 Quality Management" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 data-translate="iso_title" class="text-xl font-semibold text-brand-ink">UNI EN ISO 9001:2015</h3>
                        <p data-translate="iso_desc" class="text-brand-muted">
                            <strong>ISO 9001</strong> is an international standard for product quality management and service excellence developed by the International Organisation for Standardisation (ISO). ISO 9001 certification represents our constant commitment to achieving excellence in all in-house and external processes by implementing procedures and policies which ensure customer satisfaction, error reduction and continuous improvement towards all stakeholders.
                        </p>
                    </div>

                    <!-- Biosafe -->
                    <div class="space-y-4">
                        <div class="h-24 flex items-center">
                            <img src="https://jonixair.com/images/certificazioni/jonix-certificazione-biosafe.png" 
                                 alt="Biosafe Certification" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 data-translate="biosafe_title" class="text-xl font-semibold text-brand-ink">Biosafe International</h3>
                        <p data-translate="biosafe_desc" class="text-brand-muted">
                            Independent international verification of air disinfection effectiveness and safety.
                        </p>
                    </div>

                    <!-- Ongreening -->
                    <div class="space-y-4">
                        <div class="h-24 flex items-center">
                            <img src="https://jonixair.com/images/certificazioni/3-en.png" 
                                 alt="Ongreening Registry" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 data-translate="ongreening_title" class="text-xl font-semibold text-brand-ink">Ongreening Registry</h3>
                        <p data-translate="ongreening_desc" class="text-brand-muted">
                            Listed registry of manufacturers of environmentally responsible air treatment solutions.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            {{-- <div class="border-t border-gray-200"></div> --}}

            {{-- <!-- Technical Specifications -->
            <div class="space-y-12">
                <h2 class="text-3xl font-bold text-brand-ink">Technical Specifications</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    
                    <!-- Technology -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-brand-ink">Non-Thermal Plasma (NTP)</h3>
                        <ul class="space-y-3 text-brand-muted">
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">✓</span>
                                <span>Effective against bacteria, viruses, molds, and VOCs</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">✓</span>
                                <span>No ozone production (verified safe)</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">✓</span>
                                <span>Continuous operation without high maintenance</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">✓</span>
                                <span>Energy efficient operation</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Results -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-brand-ink">Test Results Summary</h3>
                        <ul class="space-y-3 text-brand-muted">
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">•</span>
                                <span><strong>Bacterial reduction:</strong> Up to 5 logarithmic units (99.999%)</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">•</span>
                                <span><strong>Virus effectiveness:</strong> Verified against COVID-19 & resistant pathogens</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">•</span>
                                <span><strong>Coverage area:</strong> Up to 85 m² per unit</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="text-brand-primary font-bold flex-shrink-0">•</span>
                                <span><strong>Safety standard:</strong> UNI EN 17272 2020 compliant</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Disclaimer -->
                <div class="mt-8 p-6 bg-brand-primary/10 rounded-lg border border-brand-primary/20">
                    <p class="text-sm text-brand-muted italic">
                        <strong>Laboratory Testing Note:</strong> Reductions in bacteria, moulds, VOCs, and viruses may vary based on environment 
                        characteristics (size, occupancy, ventilation, and baseline hygiene conditions). All results based on independent laboratory 
                        testing under controlled conditions.
                    </p>
                </div>
            </div> --}}

            <!-- Divider -->
            <div class="border-t border-gray-200"></div>

            <!-- CTA Section -->
            <div class="text-center space-y-6">
                <h3 data-translate="cta_title" class="text-2xl font-bold text-brand-ink">Ready to Improve Your Air Quality?</h3>
                <p data-translate="cta_desc" class="text-brand-muted max-w-2xl mx-auto">
                    Discover how JONIX certified air purification systems can protect your office, facility, or home.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                    <a href="{{ route('products.show', 1) }}" 
                       data-translate="cta_btn_1"
                       class="inline-block px-8 py-3 bg-brand-primary text-white font-semibold rounded hover:bg-brand-primary/90 transition-colors">
                        Explore JONIX Products
                    </a>
                    <a href="{{ route('contact') }}" 
                       data-translate="cta_btn_2"
                       class="inline-block px-8 py-3 border-2 border-brand-primary text-brand-primary font-semibold rounded hover:bg-brand-primary/10 transition-colors">
                        Get In Touch
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- FOOTER -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    @include('layouts.footer')

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- SCRIPTS -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    <script>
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

        // Language and translation functionality
        const translations = {
            th: {
                nav_home: 'หน้าแรก',
                nav_products: 'สินค้าทั้งหมด',
                nav_contact: 'ติดต่อเรา',
                nav_login: 'เข้าสู่ระบบ',
                hero_tag: 'การทดสอบและการรับรองมาตรฐาน',
                hero_title: 'ผลการทดสอบ & ใบรับรอง',
                hero_desc: 'ผลการทดสอบจากห้องปฏิบัติการที่ได้รับการรับรอง พิสูจน์ประสิทธิภาพของเทคโนโลยี JONIX Non-Thermal Plasma ในการกำจัดไวรัส แบคทีเรีย และมลพิษในอากาศภายในอาคาร',
                cert_main_title: 'การทดสอบและการรับรอง',
                cert_sub_title: 'คุณภาพอากาศภายในอาคาร',
                cert_desc_1: 'มลพิษทางอากาศในพื้นที่ปิดเป็นปัญหาสาธารณสุขที่สำคัญ ซึ่งส่งผลกระทบทั้งทางสังคมและเศรษฐกิจ การมีความเข้มข้นของมลพิษในสภาพแวดล้อมดังกล่าวส่งผลเสียต่อสุขภาพและความเป็นอยู่ที่ดีของผู้คน โดยเฉพาะในกรณีที่ต้องสัมผัสเป็นเวลานาน คณะกรรมาธิการยุโรปได้กำหนดค่ามาตรฐานสำหรับมลพิษในอาคารที่สำคัญไว้แล้ว',
                cert_desc_2: 'เยอรมนี ฝรั่งเศส เนเธอร์แลนด์ ฟินแลนด์ เบลเยียม และอิตาลี ได้เริ่มตรวจสอบและสุ่มตัวอย่างมลพิษในอาคารที่สำคัญ เกี่ยวกับปัญหาคุณภาพอากาศภายในอาคาร องค์การอนามัยโลก (WHO), สถาบันสุขภาพแห่งชาติอิตาลี, สมาคมวิศวกรการทำความร้อน ความเย็น และการปรับอากาศแห่งอเมริกา (ASHRAE), คณะกรรมการวิทยาศาสตร์ด้านสุขภาพและความเสี่ยงด้านสิ่งแวดล้อม (SCHER) และคณะกรรมาธิการยุโรปด้านวิทยาศาสตร์และเทคโนโลยี สรุปว่าจำเป็นต้องลดแหล่งกำเนิดการปนเปื้อน รวมถึงความเข้มข้นของมลพิษตามรายการที่ยุโรปกำหนดร่วมกัน',
                cert_desc_3: '<strong>*การลดลงของแบคทีเรีย-เชื้อรา-VOCs-ไวรัส อาจแตกต่างจากที่ระบุไว้ ขึ้นอยู่กับลักษณะของสภาพแวดล้อมและการใช้งาน (ขนาด ความหนาแน่นของผู้คน การระบายอากาศ และสภาวะสุขอนามัยขั้นพื้นฐาน)</strong>',
                download_btn: 'ดาวน์โหลดเอกสารทางวิทยาศาสตร์ (PDF)',
                verified_title: 'ใบรับรองมาตรฐาน',
                galileo_title: 'สถาบันวิจัย Galileo',
                galileo_desc: '<strong>สถาบันวิจัย Galileo</strong> ซึ่งเป็นศูนย์วิจัยที่ก่อตั้งขึ้นในปี 2011 และเป็นส่วนหนึ่งของฝ่ายวิจัยและพัฒนาของ Abiogen Pharma ได้ทำการวิจัยเพื่อตรวจสอบผลข้างเคียงที่อาจเกิดขึ้น โดยพิสูจน์แล้วว่าไม่มีผลข้างเคียงเมื่อใช้อุปกรณ์ Jonix แม้จะใช้งานเกินขนาดก็ตาม',
                bacteria_title: 'การทดสอบแบคทีเรียดื้อยาหลายขนาน - ภาควิชาเวชศาสตร์ระดับโมเลกุล – มหาวิทยาลัยปาดัว (Padua University)',
                bacteria_desc_1: 'ภาควิชาเวชศาสตร์ระดับโมเลกุล ภายใต้การดูแลของ ศ. Andrea Crisanti ได้ทำการทดสอบเทคโนโลยี Non-Thermal Plasma ที่ใช้ในอุปกรณ์ Jonix ในห้องปฏิบัติการเพื่อตรวจสอบประสิทธิภาพในการฆ่าเชื้อไวรัส',
                bacteria_desc_2: 'ผลที่ได้รับแสดงให้เห็นว่าเทคโนโลยี Non-Thermal Plasma ของอุปกรณ์ที่ทดสอบมีประสิทธิภาพในการฆ่าเชื้อแบคทีเรียได้อย่างดีเยี่ยมต่อเชื้อ <strong>Escherichia coli, Klebsiella pneumoniae, Acinetobacter baumannii และ Pseudomonas aeruginosa</strong> โดยสามารถลดปริมาณแบคทีเรียลงได้ถึง 5 Log',
                bacteria_desc_3: 'เพื่อให้เกิดความแม่นยำสูงสุด การทดสอบได้ดำเนินการตามมาตรฐาน <strong>UNI EN 17272 2020</strong> "วิธีการฆ่าเชื้อในอากาศภายในอาคารด้วยกระบวนการอัตโนมัติ การหาค่าประสิทธิภาพการฆ่าเชื้อแบคทีเรีย สปอร์ เชื้อรา ไวรัส และกิจกรรมฟาโกไซติก"',
                bacteria_std: 'มาตรฐาน: UNI EN 17272 2020',
                tuv_title: 'การรับรองผลิตภัณฑ์ TÜV PROFiCERT',
                tuv_desc_1: '<strong>ผลิตภัณฑ์ที่ผ่านการตรวจสอบและรับรองอย่างต่อเนื่อง</strong><br> โลโก้ TÜV รับรองความถูกต้องของข้อมูลและประสิทธิภาพที่ระบุไว้ในเอกสารทางวิทยาศาสตร์และแคตตาล็อกสินค้า',
                tuv_desc_3: 'โลโก้ TÜV บนผลิตภัณฑ์รับประกันว่า:',
                iso_title: 'UNI EN ISO 9001:2015',
                iso_desc: '<strong>ISO 9001</strong> เป็นมาตรฐานสากลสำหรับการจัดการคุณภาพผลิตภัณฑ์และความเป็นเลิศด้านบริการที่พัฒนาโดยองค์การมาตรฐานสากล (ISO) การได้รับการรับรอง ISO 9001 แสดงให้เห็นถึงความมุ่งมั่นอย่างต่อเนื่องของเราในการบรรลุความเป็นเลิศในทุกกระบวนการทั้งภายในและภายนอก โดยการนำขั้นตอนและนโยบายมาใช้เพื่อให้แน่ใจว่าลูกค้าจะได้รับความพึงพอใจ ลดข้อผิดพลาด และปรับปรุงอย่างต่อเนื่องสำหรับผู้มีส่วนได้ส่วนเสียทั้งหมด',
                biosafe_title: 'Biosafe International',
                biosafe_desc: 'การตรวจสอบอิสระระดับนานาชาติ ด้านประสิทธิภาพและความปลอดภัยของการฆ่าเชื้อในอากาศ',
                ongreening_title: 'การขึ้นทะเบียน Ongreening',
                ongreening_desc: 'รายชื่อผู้ผลิตที่ได้รับการขึ้นทะเบียน ในด้านโซลูชันการบำบัดอากาศที่รับผิดชอบต่อสิ่งแวดล้อม',
                cta_title: 'พร้อมที่จะยกระดับคุณภาพอากาศของคุณหรือยัง?',
                cta_desc: 'ค้นพบว่าระบบฟอกอากาศ JONIX ที่ได้รับการรับรองสามารถปกป้องสำนักงาน อาคาร หรือบ้านของคุณได้อย่างไร',
                cta_btn_1: 'เลือกดูสินค้า JONIX',
                cta_btn_2: 'ติดต่อเรา'
            },
            en: {
                nav_home: 'Home',
                nav_products: 'All Products',
                nav_contact: 'Contact',
                nav_login: 'Login',
                hero_tag: 'JONIX CERTIFICATIONS',
                hero_title: 'Test & Certifications',
                hero_desc: 'Verified laboratory results proving JONIX Non-Thermal Plasma technology effectiveness against viruses, bacteria, and indoor air contaminants',
                cert_main_title: 'Test and Certifications',
                cert_sub_title: 'Indoor air quality',
                cert_desc_1: 'Air pollution in confined spaces is an important public health issue, with significant social and economic implications. The high concentration of contaminants in such environments has a negative - albeit not acute - impact on the health and wellbeing of people, especially in case of long periods of exposure. The European commissions have established guideline values for the main indoors pollutants.',
                cert_desc_2: 'Germany, France, Holland, Finland, Belgium and Italy have started monitoring and sampling the key indoor pollutants. On the matter of Indoor Air Quality, the World Health Organisation (WHO), the Italian National Health Institute, the American Society of Heating, Refrigerating and Air-Conditioning Engineers (ASHRAE), the Scientific Committee on Health and Environmental Risks (SCHER), and the European Commission for Science and Technology have concluded that it is necessary to reduce the sources of contaminations as well as the concentrations of the pollutants included in the shared European list.',
                cert_desc_3: '<strong>*Reductions in bacteria-moulds-VOC-viruses may vary from those indicated based on the characteristics of the environment and its use (size, presence density, ventilation and basic hygienic conditions).</strong>',
                download_btn: 'Download Scientific Dossier (PDF)',
                verified_title: 'Verified Certifications',
                galileo_title: 'Galileo Research',
                galileo_desc: '<strong>Galileo Research</strong>, a research center created in 2011, and part of the Abiogen Pharma’s R&D division, has carried out research to verify potential adverse effects proving the absence of side effects when using Jonix devices, including overdosage.',
                bacteria_title: 'Multidrug-resistant Bacteria Test- Molecular Medicine Department – Padua University',
                bacteria_desc_1: 'The Department of Molecular Medicine, directed by prof. Andrea Crisanti, has tested the Non Thermal Plasma technology adopted in Jonix devices in laboratory to verify its virucidal activity.',
                bacteria_desc_2: 'The results obtained show that the tested device NonThermal Plasma technology has an effective bactericidal activity against <strong>Escherichia coli, Klebsiella pneumoniae, Acinetobacter baumannii, and Pseudomonas aeruginosa</strong> with a reduction of bacterial load up to 5 logarithmic units.',
                bacteria_desc_3: 'To ensure maximum precision and accuracy, the test was performed in compliance with the <strong>UNI EN 17272 2020</strong> standard “Method for disinfecting indoor air by automated processes Determination of bactericidal mycobactericidal sporicidal fungicidal yeasticidal virucidal and phagocytic activity”.',
                bacteria_std: 'Standard: UNI EN 17272 2020',
                tuv_title: 'TÜV PROFiCERT - Product',
                tuv_desc_1: '<strong>Constantly-monitored and validated Products</strong><br> The TÜV logo certifies the truthfulness of the data and performances declared in the scientific dossiers and in the product catalogs.',
                tuv_desc_3: 'The TÜV logo on products guarantees that:',
                iso_title: 'UNI EN ISO 9001:2015',
                iso_desc: '<strong>ISO 9001</strong> is an international standard for product quality management and service excellence developed by the International Organisation for Standardisation (ISO). ISO 9001 certification represents our constant commitment to achieving excellence in all in-house and external processes by implementing procedures and policies which ensure customer satisfaction, error reduction and continuous improvement towards all stakeholders.',
                biosafe_title: 'Biosafe International',
                biosafe_desc: 'Independent international verification of air disinfection effectiveness and safety.',
                ongreening_title: 'Ongreening Registry',
                ongreening_desc: 'Listed registry of manufacturers of environmentally responsible air treatment solutions.',
                cta_title: 'Ready to Improve Your Air Quality?',
                cta_desc: 'Discover how JONIX certified air purification systems can protect your office, facility, or home.',
                cta_btn_1: 'Explore JONIX Products',
                cta_btn_2: 'Get In Touch'
            }
        };

        let currentLang = 'th';

        function applyLanguage(lang) {
            currentLang = lang;
            localStorage.setItem('preferredLang', currentLang);
            document.documentElement.lang = currentLang;
            
            // Update all language indicators (the TH/EN button text)
            document.querySelectorAll('.lang-indicator-val').forEach(el => {
                el.textContent = currentLang.toUpperCase();
            });
            
            // Translate all elements with data-translate attribute
            document.querySelectorAll('[data-translate]').forEach(el => {
                const key = el.getAttribute('data-translate');
                if (translations[currentLang] && translations[currentLang][key]) {
                    el.innerHTML = translations[currentLang][key]; // Using innerHTML to preserve bold/br tags
                }
            });
        }

        function toggleLanguage() {
            const nextLang = currentLang === 'th' ? 'en' : 'th';
            applyLanguage(nextLang);
        }

        // Apply saved language on page load
        document.addEventListener('DOMContentLoaded', () => {
            const savedLang = localStorage.getItem('preferredLang') || 'th';
            applyLanguage(savedLang);
        });

        // Sticky header on scroll
        (function () {
            const header = document.getElementById('site-header');
            if (!header) return;

            window.addEventListener('scroll', function () {
                if (window.scrollY > 60) {
                    header.classList.add('bg-brand-ink/95', 'backdrop-blur-md', 'shadow-lg');
                    header.classList.remove('bg-transparent');
                } else {
                    header.classList.remove('bg-brand-ink/95', 'backdrop-blur-md', 'shadow-lg');
                    header.classList.add('bg-transparent');
                }
            }, { passive: true });
        })();
    </script>

</body>
</html>
