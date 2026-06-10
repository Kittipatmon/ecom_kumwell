<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JONIX Certifications | Kumwell Air Quality Innovation</title>
    <meta name="description" content="JONIX Non-Thermal Plasma technology independently tested and certified. Proven effective against COVID-19, bacteria, viruses, and indoor air contaminants.">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css'>
</head>

<body class="bg-brand-bg text-brand-ink min-h-screen selection:bg-brand-primary/20 selection:text-brand-ink overflow-x-hidden">

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- HEADER -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    <header class="absolute top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent">
        <div class="max-w-7xl mx-auto px-8 py-6 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center group">
                <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="h-10 object-contain w-auto brightness-0 invert">
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm">
                <a href="{{ route('home') }}" class="text-white/85 hover:text-white transition-colors tracking-wide font-medium">Home</a>
                <a href="{{ route('home') }}#products" class="text-white/85 hover:text-white transition-colors tracking-wide font-medium">Products</a>
                <a href="{{ route('certifications.index') }}" class="text-white border-b-2 border-white pb-1 font-semibold tracking-wide">Certifications</a>
                <a href="{{ route('contact') }}" class="text-white/85 hover:text-white transition-colors tracking-wide font-medium">Contact</a>
            </nav>
        </div>
    </header>

    <!-- ════════════════════════════════════════════════════════════════ -->
    <!-- HERO SECTION -->
    <!-- ════════════════════════════════════════════════════════════════ -->
    <section class="relative min-h-[400px] flex items-center justify-center overflow-hidden bg-brand-ink z-10 pt-20">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-black/20 to-black/45"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto px-8 w-full text-center space-y-6">
            <span class="text-xs font-bold text-brand-primary tracking-widest uppercase">JONIX CERTIFICATIONS</span>
            <h1 class="text-white font-extrabold leading-tight tracking-normal uppercase">
                <span class="text-5xl sm:text-6xl block">Test & Certifications</span>
            </h1>
            <p class="text-white/90 text-base font-light max-w-2xl mx-auto">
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
                <h2 class="text-3xl font-bold text-brand-ink">Indoor Air Quality Innovation</h2>
                <div class="space-y-4 text-brand-muted text-lg leading-relaxed">
                    <p>
                        Air pollution in confined spaces is an important public health issue, with significant social and economic implications. 
                        The high concentration of contaminants in such environments has a negative – albeit not acute – impact on health and wellbeing, 
                        especially during long exposure periods.
                    </p>
                    <p>
                        The World Health Organisation (WHO), European Commission, and leading health institutions have concluded that reducing 
                        contamination sources and pollutant concentrations in indoor environments is essential. JONIX Non-Thermal Plasma technology 
                        has been independently tested and verified to meet these standards.
                    </p>
                </div>
                <div class="pt-4">
                    <a href="https://sanificazionearia.jonixair.com/wp-content/uploads/2024/03/Jonix-Non-Thermal-Plasma-Dossier-Scientifico-ENG.pdf" 
                       target="_blank" 
                       rel="noopener"
                       class="inline-block px-6 py-3 bg-brand-primary text-white font-semibold rounded hover:bg-brand-primary/90 transition-colors">
                        Download Scientific Dossier (PDF)
                    </a>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200"></div>

            <!-- Certifications Grid -->
            <div class="space-y-12">
                <h2 class="text-3xl font-bold text-brand-ink">Verified Certifications</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                    
                    <!-- COVID-19 Test -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://jonixair.com/images/certificazioni/covid-unipd-logo.png" 
                                 alt="COVID-19 University Testing" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-brand-ink">COVID-19 Effectiveness Test</h3>
                        <p class="text-brand-muted">
                            <strong>Padua University – Molecular Medicine Department</strong><br>
                            Non-Thermal Plasma technology tested and verified as effective against SARS-CoV-2 in laboratory conditions.
                        </p>
                        <p class="text-sm text-brand-muted italic">Standard: ISO 18115 Disinfection Method</p>
                    </div>

                    <!-- Multidrug-Resistant Bacteria -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://cms.bconsole.com/image/0/0/1641891310-pagesJonix_Tested against Multidrug-resistant Bacteria- EN.png/jonix-air" 
                                 alt="Bacteria Resistance Testing" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-brand-ink">Multidrug-Resistant Bacteria</h3>
                        <p class="text-brand-muted">
                            <strong>Padua University – Molecular Medicine Department</strong><br>
                            Effective against resistant strains: E. coli, Klebsiella pneumoniae, Acinetobacter baumannii, Pseudomonas aeruginosa.
                        </p>
                        <p class="text-sm text-brand-muted italic">Standard: UNI EN 17272 2020</p>
                    </div>

                    <!-- CE Certification -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://jonixair.com/images/certificazioni/jonix-certificazione-ce.png" 
                                 alt="CE Certification Mark" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-brand-ink">CE Certification</h3>
                        <p class="text-brand-muted">
                            European Union compliance certification confirming all devices meet safety and performance standards for the European market.
                        </p>
                    </div>

                    <!-- ISO 9001 -->
                    <div class="space-y-4 pb-8 border-b md:border-b-0 md:pb-0">
                        <div class="h-24 flex items-center">
                            <img src="https://jonixair.com/images/certificazioni/iso-9001.png" 
                                 alt="ISO 9001 Quality Management" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-brand-ink">ISO 9001:2015 Quality</h3>
                        <p class="text-brand-muted">
                            International standard certifying manufacturing and quality control processes meet the highest industry standards.
                        </p>
                    </div>

                    <!-- Biosafe -->
                    <div class="space-y-4">
                        <div class="h-24 flex items-center">
                            <img src="https://jonixair.com/images/certificazioni/jonix-certificazione-biosafe.png" 
                                 alt="Biosafe Certification" 
                                 class="max-h-full object-contain">
                        </div>
                        <h3 class="text-xl font-semibold text-brand-ink">Biosafe International</h3>
                        <p class="text-brand-muted">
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
                        <h3 class="text-xl font-semibold text-brand-ink">Ongreening Registry</h3>
                        <p class="text-brand-muted">
                            Listed registry of manufacturers of environmentally responsible air treatment solutions.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200"></div>

            <!-- Technical Specifications -->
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
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-200"></div>

            <!-- CTA Section -->
            <div class="text-center space-y-6">
                <h3 class="text-2xl font-bold text-brand-ink">Ready to Improve Your Air Quality?</h3>
                <p class="text-brand-muted max-w-2xl mx-auto">
                    Discover how JONIX certified air purification systems can protect your office, facility, or home.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center pt-4">
                    <a href="{{ route('products.show', 1) }}" 
                       class="inline-block px-8 py-3 bg-brand-primary text-white font-semibold rounded hover:bg-brand-primary/90 transition-colors">
                        Explore JONIX Products
                    </a>
                    <a href="{{ route('contact') }}" 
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
        // Sticky header on scroll
        (function () {
            const header = document.querySelector('header');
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
