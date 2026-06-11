<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Authentication — Kumwell</title>
        <meta name="description" content="Log in or register your Kumwell account to purchase premium products.">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.min.css'>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --font-sans: 'Outfit', 'Kanit', sans-serif;
            }
            body { 
                font-family: 'Outfit', 'Kanit', sans-serif; 
                background-color: #fafbfc;
            }

            /* ── Auth input field ────────────────────────────────────────── */
            .auth-input {
                width: 100%;
                padding: 0.7rem 0.9rem;
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                color: oklch(0.150 0.020 252.0);
                font-size: 0.85rem;
                font-family: 'Outfit', 'Sarabun', sans-serif;
                outline: none;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
                -webkit-appearance: none;
                appearance: none;
            }
            .auth-input::placeholder { color: #a0aec0; }
            .auth-input:focus {
                border-color: oklch(0.704 0.159 252.0);
                box-shadow: 0 0 0 3px rgba(75, 163, 255, 0.12);
            }
            /* Error state */
            .auth-input.is-error {
                border-color: #fc8181;
                box-shadow: 0 0 0 3px rgba(252, 129, 129, 0.10);
            }

            /* ── Tab panel animation ─────────────────────────────────────── */
            .tab-panel { display: none; }
            .tab-panel[aria-hidden="false"] { display: block; }

            @keyframes panel-in {
                from { opacity: 0; transform: translateY(6px); }
                to   { opacity: 1; transform: translateY(0); }
            }
            .tab-panel[aria-hidden="false"] { animation: panel-in 0.22s cubic-bezier(0.23, 1, 0.32, 1) both; }

            /* ── Tab button active state ─────────────────────────────────── */
            .tab-btn[aria-selected="true"] {
                background: #ffffff;
                color: oklch(0.150 0.020 252.0);
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            }
            .tab-btn[aria-selected="false"] {
                background: transparent;
                color: oklch(0.400 0.020 252.0);
            }
            .tab-btn[aria-selected="false"]:hover { color: oklch(0.150 0.020 252.0); }

            /* ── Background noise texture ────────────────────────────────── */
            body::before {
                content: '';
                position: fixed;
                inset: 0;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.015'/%3E%3C/svg%3E");
                pointer-events: none;
                z-index: 0;
            }

            /* ── Reduced motion ──────────────────────────────────────────── */
            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after {
                    transition-duration: 0.01ms !important;
                    animation-duration: 0.01ms !important;
                }
            }
        </style>
    </head>
    <body class="min-h-screen overflow-x-hidden selection:bg-brand-primary/20">

        <div class="flex h-screen w-full relative z-10 overflow-hidden">
            <!-- Left Pane: Image (hidden on mobile, visible on md:flex) -->
            <div class="hidden md:flex md:w-1/2 relative overflow-hidden bg-brand-ink h-full">
                <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80" 
                     alt="Luxury Architectural Material Showcase" 
                     class="absolute inset-0 w-full h-full object-cover opacity-90 scale-100 hover:scale-105 transition-transform duration-[4000ms] ease-out">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-black/30"></div>
                
                <!-- Branding & Copy Overlay -->
                <div class="absolute inset-0 p-16 flex flex-col justify-between z-10">
                    <a href="{{ route('home') }}" class="flex items-center group" aria-label="Kumwell — Home">
                        <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="h-10 object-contain w-auto brightness-0 invert">
                    </a>
                    
                    <div class="space-y-4 max-w-md text-left">
                        <h2 data-translate="left_brand_title" class="text-white text-3xl lg:text-4xl font-light tracking-wide text-pretty leading-snug uppercase">
                            Refined Aesthetics <br>for Modern Living
                        </h2>
                        <p data-translate="left_brand_desc" class="text-white/70 text-xs lg:text-sm font-light leading-relaxed">
                            Sign in to access your premium catalog, saved architectural materials, dynamic quote builder, and project history.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Pane: Auth Forms (No scroll on desktop, perfectly centered) -->
            <div class="w-full md:w-1/2 flex flex-col justify-between px-6 pt-16 pb-8 sm:p-12 sm:pt-16 bg-[#fafbfc] h-full overflow-y-auto">
                
                <!-- Top bar -->
                <div class="flex items-center justify-between mb-8 sm:mb-6 shrink-0">
                    <!-- Brand logo for mobile -->
                    <a href="{{ route('home') }}" class="flex items-center group md:hidden" aria-label="Kumwell — Home">
                        <img src="/images/footer_logo_2x.webp" alt="Kumwell Logo" class="h-8 object-contain w-auto brightness-0">
                    </a>
                    <div class="hidden md:block"></div>
                    
                    <div class="flex items-center gap-3 sm:gap-4">
                        <!-- Language Toggle Button -->
                        <button onclick="toggleLanguage()" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-slate-800 border border-slate-200 hover:border-brand-primary rounded transition-all duration-300">
                            <span id="lang-indicator">TH</span>
                        </button>

                        <!-- Prominent Back to Home Button -->
                        <a href="{{ route('home') }}" id="nav-back-home" class="px-4 py-1.5 text-xs font-bold tracking-wide text-slate-800 border border-slate-200 hover:border-brand-primary hover:text-brand-primary rounded transition-all duration-300 flex items-center gap-2 shadow-sm bg-white">
                            <i class="fi fi-rr-arrow-left text-xs flex items-center mt-[1px]" aria-hidden="true"></i>
                            <span data-translate="nav_back_home">Back to Home</span>
                        </a>
                    </div>
                </div>

                <!-- Main content wrapper (Flex centered with no extra margins) -->
                <div class="w-full max-w-sm mx-auto my-auto shrink-0">
                    
                    <!-- Tab switcher (Luxury light styling) -->
                    <div class="flex rounded-xl border border-gray-200/60 bg-gray-50/50 p-1 mb-6" role="tablist" aria-label="Select Mode">
                        <button id="tab-login-btn"
                            role="tab"
                            aria-selected="true"
                            aria-controls="panel-login"
                            data-translate="tab_signin"
                            class="tab-btn flex-1 py-2 text-xs font-bold tracking-widest uppercase rounded-lg transition-all duration-200"
                            onclick="switchTab('login')">
                            Sign In
                        </button>
                        <button id="tab-register-btn"
                            role="tab"
                            aria-selected="false"
                            aria-controls="panel-register"
                            data-translate="tab_register"
                            class="tab-btn flex-1 py-2 text-xs font-bold tracking-widest uppercase rounded-lg transition-all duration-200"
                            onclick="switchTab('register')">
                            Register
                        </button>
                    </div>

                    <!-- ─── LOGIN PANEL ─── -->
                    <section id="panel-login" role="tabpanel" aria-labelledby="tab-login-btn" aria-hidden="false" class="tab-panel">
                        <header class="mb-5 text-left">
                            <h1 data-translate="login_title" class="text-xl lg:text-2xl font-bold tracking-tight text-brand-ink mb-1">Welcome Back</h1>
                            <p data-translate="login_subtitle" class="text-brand-muted text-xs font-light">Sign in to manage your orders and account.</p>
                        </header>

                        <form id="login-form" class="space-y-4" action="{{ route('login.post') }}" method="POST" novalidate>
                            @csrf

                            <!-- Session / global error -->
                            @if (session('error'))
                                <div class="py-2.5 px-3.5 rounded-lg bg-red-50 border border-red-200 text-red-500 text-xs" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="space-y-1.5 text-left">
                                <label for="login-email" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">
                                    <span data-translate="form_label_email_full">Email Address</span> <span class="text-brand-primary" aria-hidden="true">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fi fi-rr-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 flex items-center pointer-events-none" aria-hidden="true"></i>
                                    <input id="login-email" type="email" name="email"
                                        class="auth-input {{ $errors->has('email') ? 'is-error' : '' }}"
                                        style="padding-left:2.5rem;"
                                        data-translate="form_placeholder_email"
                                        placeholder="email@example.com"
                                        value="{{ old('email') }}"
                                        required autocomplete="email">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-1.5 text-left">
                                <div class="flex items-center justify-between">
                                    <label for="login-password" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">
                                        <span data-translate="form_label_password">Password</span> <span class="text-brand-primary" aria-hidden="true">*</span>
                                    </label>
                                    <a href="{{ route('password.request') }}" data-translate="login_forgot" class="text-brand-primary text-[9px] font-semibold hover:underline">Forgot Password?</a>
                                </div>
                                <div class="relative">
                                    <i class="fi fi-rr-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 flex items-center pointer-events-none" aria-hidden="true"></i>
                                    <input id="login-password" type="password" name="password"
                                        class="auth-input {{ $errors->has('password') ? 'is-error' : '' }}"
                                        style="padding-left:2.5rem; padding-right:3rem;"
                                        data-translate="form_placeholder_pw"
                                        placeholder="••••••••"
                                        required autocomplete="current-password">
                                    <button type="button"
                                        aria-label="Toggle password visibility"
                                        onclick="togglePw('login-password', 'login-pw-icon')"
                                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 hover:text-brand-ink/60 transition-colors focus-visible:outline-none focus-visible:text-brand-ink/60">
                                        <i id="login-pw-icon" class="fi fi-rr-eye flex items-center" aria-hidden="true"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center gap-2.5">
                                <input id="login-remember" type="checkbox" name="remember"
                                    class="w-3.5 h-3.5 rounded border border-gray-300 accent-brand-primary cursor-pointer">
                                <label for="login-remember" data-translate="login_remember" class="text-brand-muted text-xs cursor-pointer select-none">Remember Me</label>
                            </div>

                            <button id="login-submit" data-translate="btn_signin" type="submit"
                                class="w-full py-3 text-xs font-bold tracking-widest text-white bg-brand-primary hover:bg-brand-primary/90 rounded-lg transition-all duration-300 hover:shadow-[0_8px_24px_rgba(75,163,255,0.2)] active:scale-[0.98] uppercase">
                                Sign In
                            </button>
                        </form>

                        <p class="mt-4 text-center text-brand-muted text-xs font-light">
                            <span data-translate="login_no_acc">Don't have an account?</span>
                            <button onclick="switchTab('register')" data-translate="login_signup_now" class="text-brand-primary hover:underline font-semibold ml-1">Sign Up Now</button>
                        </p>
                    </section>

                    <!-- ─── REGISTER PANEL ─── -->
                    <section id="panel-register" role="tabpanel" aria-labelledby="tab-register-btn" aria-hidden="true" class="tab-panel">
                        <header class="mb-5 text-left">
                            <h1 data-translate="reg_title" class="text-xl lg:text-2xl font-bold tracking-tight text-brand-ink mb-1">Create Account</h1>
                            <p data-translate="reg_subtitle" class="text-brand-muted text-xs font-light">Get started in just a few steps to shop premium materials.</p>
                        </header>

                        <form id="register-form" class="space-y-3.5" action="{{ route('register.post') }}" method="POST" novalidate>
                            @csrf

                            <div class="grid grid-cols-2 gap-4 text-left">
                                <div class="space-y-1.5">
                                    <label for="reg-firstname" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">
                                        <span data-translate="reg_fname">First Name</span> <span class="text-brand-primary" aria-hidden="true">*</span>
                                    </label>
                                    <input id="reg-firstname" type="text" name="first_name"
                                        class="auth-input" data-translate="reg_fname_placeholder" placeholder="First Name"
                                        required autocomplete="given-name"
                                        value="{{ old('first_name') }}">
                                </div>
                                <div class="space-y-1.5">
                                    <label for="reg-lastname" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">
                                        <span data-translate="reg_lname">Last Name</span> <span class="text-brand-primary" aria-hidden="true">*</span>
                                    </label>
                                    <input id="reg-lastname" type="text" name="last_name"
                                        class="auth-input" data-translate="reg_lname_placeholder" placeholder="Last Name"
                                        required autocomplete="family-name"
                                        value="{{ old('last_name') }}">
                                </div>
                            </div>

                            <div class="space-y-1.5 text-left">
                                <label for="reg-email" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">
                                    <span data-translate="form_label_email_full">Email Address</span> <span class="text-brand-primary" aria-hidden="true">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fi fi-rr-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 flex items-center pointer-events-none" aria-hidden="true"></i>
                                    <input id="reg-email" type="email" name="email"
                                        class="auth-input" style="padding-left:2.5rem;"
                                        data-translate="form_placeholder_email"
                                        placeholder="email@example.com"
                                        required autocomplete="email"
                                        value="{{ old('email') }}">
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-1.5 text-left">
                                <label for="reg-phone" data-translate="reg_phone" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">Phone Number</label>
                                <div class="relative">
                                    <i class="fi fi-rr-phone-call absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 flex items-center pointer-events-none" aria-hidden="true"></i>
                                    <input id="reg-phone" type="tel" name="phone"
                                        class="auth-input" style="padding-left:2.5rem;"
                                        data-translate="reg_phone_placeholder"
                                        placeholder="08x-xxx-xxxx" autocomplete="tel"
                                        value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="space-y-1.5 text-left">
                                <label for="reg-password" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">
                                    <span data-translate="form_label_password">Password</span> <span class="text-brand-primary" aria-hidden="true">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fi fi-rr-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 flex items-center pointer-events-none" aria-hidden="true"></i>
                                    <input id="reg-password" type="password" name="password"
                                        class="auth-input" style="padding-left:2.5rem; padding-right:3rem;"
                                        data-translate="reg_password_placeholder"
                                        placeholder="Min 8 characters"
                                        required autocomplete="new-password" minlength="8"
                                        aria-describedby="pw-strength-label">
                                    <button type="button"
                                        aria-label="Toggle password visibility"
                                        onclick="togglePw('reg-password', 'reg-pw-icon')"
                                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 hover:text-brand-ink/60 transition-colors focus-visible:outline-none focus-visible:text-brand-ink/60">
                                        <i id="reg-pw-icon" class="fi fi-rr-eye flex items-center" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <!-- Password strength meter -->
                                <div id="pw-strength" class="hidden mt-2 space-y-1" aria-live="polite">
                                    <div class="flex gap-1" role="progressbar" aria-valuemin="0" aria-valuemax="4" aria-valuenow="0" aria-label="Password Strength">
                                        <div id="ps-1" class="h-1 flex-1 rounded-full bg-gray-200 transition-colors duration-300"></div>
                                        <div id="ps-2" class="h-1 flex-1 rounded-full bg-gray-200 transition-colors duration-300"></div>
                                        <div id="ps-3" class="h-1 flex-1 rounded-full bg-gray-200 transition-colors duration-300"></div>
                                        <div id="ps-4" class="h-1 flex-1 rounded-full bg-gray-200 transition-colors duration-300"></div>
                                    </div>
                                    <p id="pw-strength-label" class="text-[9px] text-brand-muted"></p>
                                </div>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-1" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-1.5 text-left">
                                <label for="reg-password-confirm" class="text-brand-ink/60 text-[9px] font-bold tracking-[0.18em] uppercase">
                                    <span data-translate="reg_confirm_pw">Confirm Password</span> <span class="text-brand-primary" aria-hidden="true">*</span>
                                </label>
                                <div class="relative">
                                    <i class="fi fi-rr-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-brand-ink/30 flex items-center pointer-events-none" aria-hidden="true"></i>
                                    <input id="reg-password-confirm" type="password" name="password_confirmation"
                                        class="auth-input" style="padding-left:2.5rem;"
                                        data-translate="form_placeholder_pw"
                                        placeholder="••••••••"
                                        required autocomplete="new-password"
                                        aria-describedby="pw-match-hint">
                                </div>
                                <p id="pw-match-hint" data-translate="reg_pw_mismatch" class="hidden text-red-500 text-xs mt-1" role="alert">Passwords do not match</p>
                            </div>

                            <div class="flex items-start gap-2.5 pt-0.5 text-left">
                                <input id="reg-terms" type="checkbox" name="terms"
                                    class="w-3.5 h-3.5 mt-0.5 rounded border border-gray-300 accent-brand-primary cursor-pointer shrink-0"
                                    required aria-required="true">
                                <label for="reg-terms" class="text-brand-muted text-[11px] leading-relaxed cursor-pointer select-none">
                                    <span data-translate="reg_terms_1">I accept the</span>
                                    <a href="#" data-translate="reg_terms_2" class="text-brand-primary hover:underline font-medium">Terms of Service</a>
                                    <span data-translate="reg_terms_3">and</span>
                                    <a href="#" data-translate="reg_terms_4" class="text-brand-primary hover:underline font-medium">Privacy Policy</a>
                                </label>
                            </div>

                            <button id="register-submit" data-translate="btn_register" type="submit"
                                class="w-full py-3 text-xs font-bold tracking-widest text-white bg-brand-primary hover:bg-brand-primary/90 rounded-lg transition-all duration-300 hover:shadow-[0_8px_24px_rgba(75,163,255,0.2)] active:scale-[0.98] uppercase">
                                Register
                            </button>
                        </form>

                        <p class="mt-4 text-center text-brand-muted text-xs font-light">
                            <span data-translate="reg_already">Already have an account?</span>
                            <button onclick="switchTab('login')" data-translate="tab_signin" class="text-brand-primary hover:underline font-semibold ml-1">Sign In</button>
                        </p>
                    </section>
                </div>

                <!-- Footer of right pane -->
                <div class="pt-4 text-center border-t border-gray-100/80 shrink-0">
                    <p class="text-brand-ink/40 text-[9px] font-bold tracking-widest uppercase">
                        &copy; {{ date('Y') }} Kumwell. All Rights Reserved.
                    </p>
                </div>
            </div>
        </div>

        <script>
            // ── Tab switcher ──────────────────────────────────────────────
            function switchTab(name) {
                ['login', 'register'].forEach(function (t) {
                    const panel = document.getElementById('panel-' + t);
                    const btn   = document.getElementById('tab-' + t + '-btn');
                    const active = (t === name);
                    panel.setAttribute('aria-hidden', active ? 'false' : 'true');
                    btn.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                // Update URL without reload so the page is bookmarkable
                history.replaceState(null, '', name === 'register' ? '/register' : '/login');
            }

            // ── Password show/hide ────────────────────────────────────────
            function togglePw(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon  = document.getElementById(iconId);
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                icon.classList.toggle('fi-rr-eye', !isHidden);
                icon.classList.toggle('fi-rr-eye-crossed', isHidden);
            }

            // ── Password strength ─────────────────────────────────────────
            (function () {
                const pwInput  = document.getElementById('reg-password');
                const pwBar    = document.getElementById('pw-strength');
                const pwLabel  = document.getElementById('pw-strength-label');
                const pwMeter  = pwBar ? pwBar.querySelector('[role="progressbar"]') : null;

                if (!pwInput) return;

                pwInput.addEventListener('input', function () {
                    const val = this.value;
                    if (!val) { pwBar.classList.add('hidden'); return; }
                    pwBar.classList.remove('hidden');

                    let score = 0;
                    if (val.length >= 8)           score++;
                    if (/[A-Z]/.test(val))          score++;
                    if (/[0-9]/.test(val))          score++;
                    if (/[^A-Za-z0-9]/.test(val))  score++;

                    const colors = ['bg-red-500', 'bg-orange-400', 'bg-yellow-400', 'bg-green-500'];
                    const labels = ['Very Weak', 'Weak', 'Medium', 'Strong'];

                    for (let i = 1; i <= 4; i++) {
                        const bar = document.getElementById('ps-' + i);
                        bar.className = 'h-1 flex-1 rounded-full transition-colors duration-300 ' +
                            (i <= score ? colors[score - 1] : 'bg-gray-200');
                    }
                    if (pwMeter) pwMeter.setAttribute('aria-valuenow', score);
                    pwLabel.textContent = score > 0 ? ('Strength: ' + labels[score - 1]) : '';
                });
            })();

            // ── Password match check ─────────────────────────────────────
            (function () {
                const pw      = document.getElementById('reg-password');
                const confirm = document.getElementById('reg-password-confirm');
                const hint    = document.getElementById('pw-match-hint');
                if (!pw || !confirm || !hint) return;

                confirm.addEventListener('input', function () {
                    if (this.value && pw.value !== this.value) {
                        hint.classList.remove('hidden');
                        this.classList.add('is-error');
                    } else {
                        hint.classList.add('hidden');
                        this.classList.remove('is-error');
                    }
                });
            })();

            // ── Open correct tab on load ──────────────────────────────────
            (function () {
                const path = window.location.pathname;
                const qs   = new URLSearchParams(window.location.search).get('tab');
                if (path === '/register' || qs === 'register') {
                    switchTab('register');
                }
            })();

            // ── Client-Side Localization ─────────────────────────────────────
            const translations = {
                th: {
                    left_brand_title: 'สุนทรียศาสตร์ที่เหนือระดับ เพื่อการใช้ชีวิตที่ทันสมัย',
                    left_brand_desc: 'เข้าสู่ระบบเพื่อเข้าถึงแคตตาล็อกระดับพรีเมียม วัสดุสถาปัตยกรรมที่บันทึกไว้ เครื่องมือสร้างใบเสนอราคา และประวัติโครงการของคุณ',
                    nav_back_home: 'กลับหน้าแรก',
                    tab_signin: 'เข้าสู่ระบบ',
                    tab_register: 'ลงทะเบียน',
                    login_title: 'ยินดีต้อนรับกลับมา',
                    login_subtitle: 'ลงชื่อเข้าใช้เพื่อจัดการคำสั่งซื้อและบัญชีของคุณ',
                    form_label_email_full: 'ที่อยู่อีเมล',
                    form_placeholder_email: 'email@example.com',
                    form_label_password: 'รหัสผ่าน',
                    login_forgot: 'ลืมรหัสผ่าน?',
                    form_placeholder_pw: '••••••••',
                    login_remember: 'จดจำฉัน',
                    btn_signin: 'เข้าสู่ระบบ',
                    login_no_acc: 'ยังไม่มีบัญชีผู้ใช้?',
                    login_signup_now: 'สมัครสมาชิกใหม่',
                    reg_title: 'สร้างบัญชีใหม่',
                    reg_subtitle: 'เริ่มต้นใช้งานในไม่กี่ขั้นตอนเพื่อเลือกซื้อผลิตภัณฑ์ระดับพรีเมียม',
                    reg_fname: 'ชื่อจริง',
                    reg_fname_placeholder: 'ชื่อจริง',
                    reg_lname: 'นามสกุล',
                    reg_lname_placeholder: 'นามสกุล',
                    reg_phone: 'เบอร์โทรศัพท์',
                    reg_phone_placeholder: '08x-xxx-xxxx',
                    reg_password_placeholder: 'ขั้นต่ำ 8 ตัวอักษร',
                    reg_confirm_pw: 'ยืนยันรหัสผ่าน',
                    reg_pw_mismatch: 'รหัสผ่านไม่ตรงกัน',
                    reg_terms_1: 'ฉันยอมรับ',
                    reg_terms_2: 'ข้อกำหนดการให้บริการ',
                    reg_terms_3: 'และ',
                    reg_terms_4: 'นโยบายความเป็นส่วนตัว',
                    btn_register: 'สมัครสมาชิก',
                    reg_already: 'มีบัญชีผู้ใช้อยู่แล้ว?'
                },
                en: {
                    left_brand_title: 'Refined Aesthetics for Modern Living',
                    left_brand_desc: 'Sign in to access your premium catalog, saved architectural materials, dynamic quote builder, and project history.',
                    nav_back_home: 'Back to Home',
                    tab_signin: 'Sign In',
                    tab_register: 'Register',
                    login_title: 'Welcome Back',
                    login_subtitle: 'Sign in to manage your orders and account.',
                    form_label_email_full: 'Email Address',
                    form_placeholder_email: 'email@example.com',
                    form_label_password: 'Password',
                    login_forgot: 'Forgot Password?',
                    form_placeholder_pw: '••••••••',
                    login_remember: 'Remember Me',
                    btn_signin: 'Sign In',
                    login_no_acc: "Don't have an account?",
                    login_signup_now: 'Sign Up Now',
                    reg_title: 'Create Account',
                    reg_subtitle: 'Get started in just a few steps to shop premium materials.',
                    reg_fname: 'First Name',
                    reg_fname_placeholder: 'First Name',
                    reg_lname: 'Last Name',
                    reg_lname_placeholder: 'Last Name',
                    reg_phone: 'Phone Number',
                    reg_phone_placeholder: '08x-xxx-xxxx',
                    reg_password_placeholder: 'Min 8 characters',
                    reg_confirm_pw: 'Confirm Password',
                    reg_pw_mismatch: 'Passwords do not match',
                    reg_terms_1: 'I accept the',
                    reg_terms_2: 'Terms of Service',
                    reg_terms_3: 'and',
                    reg_terms_4: 'Privacy Policy',
                    btn_register: 'Register',
                    reg_already: 'Already have an account?'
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
