<div class="fixed inset-0 z-[100] flex flex-col md:flex-row bg-[#f8faff] overflow-hidden text-[#1f2937] font-sans">
    
    {{-- Left Side: Form Area (60% on desktop) --}}
    <div class="flex-grow flex flex-col justify-center items-center p-8 md:p-16 z-10 md:w-[60%] h-full bg-white shadow-2xl md:shadow-none">
        
        <div class="w-full max-w-[400px]">
            {{-- Branding --}}
            <div class="mb-10">
                <div class="inline-flex items-center justify-center p-3 rounded-xl bg-primary-50 text-primary-600 mb-6">
                    <x-heroicon-s-bolt class="w-8 h-8" />
                </div>
                <h1 class="text-3xl font-extrabold text-[#111827] tracking-tight mb-2">
                    Sign In
                </h1>
                <p class="text-[#6b7280] text-sm">
                    Access your account and manage your team effectively.
                </p>
            </div>

            {{-- Modern Social Login --}}
            <div class="mb-8">
                <button type="button" class="w-full flex items-center justify-center gap-3 px-4 py-3 border border-[#e5e7eb] rounded-xl bg-white text-sm font-semibold text-[#374151] hover:bg-[#f9fafb] transition-all duration-200">
                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.29.81-.55z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Sign in with Google
                </button>
            </div>

            {{-- Divider --}}
            <div class="relative mb-8">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-[#e5e7eb]"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase tracking-widest font-bold">
                    <span class="bg-white px-4 text-[#9ca3af]">Or continue with email</span>
                </div>
            </div>

            {{-- Filament Native Form --}}
            <form wire:submit="authenticate" class="grid gap-y-6">
                {{ $this->form }}

                <label class="flex items-center gap-3 cursor-pointer group">
                    <input type="checkbox" class="w-5 h-5 rounded border-[#d1d5db] text-primary-600 focus:ring-primary-600 transition duration-200">
                    <span class="text-sm font-medium text-[#4b5563] group-hover:text-[#111827] transition duration-200">
                        I agree to the <a href="#" class="text-primary-600 hover:underline">Terms & Conditions</a>
                    </span>
                </label>

                <x-filament::actions
                    :actions="$this->getFormActions()"
                    :full-width="$this->hasFullWidthFormActions()"
                    class="fi-login-submit"
                />
            </form>

            <div class="mt-8 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-[#6b7280]">
                    Don't have an account? 
                    <a href="#" class="text-primary-600 font-bold hover:underline">Sign up</a>
                </p>
                <a href="{{ filament()->getRequestPasswordResetUrl() }}" class="text-sm text-primary-600 font-bold hover:underline">
                    Forgot password?
                </a>
            </div>

            <div class="mt-16 text-center md:text-left text-xs text-[#9ca3af]">
                &copy; {{ date('Y') }} <span class="font-bold text-[#4b5563]">Kuza Kizazi Kreative</span>. All rights reserved.
            </div>
        </div>
    </div>

    {{-- Right Side: Dynamic Carousel (40% on desktop) --}}
    <div class="hidden md:flex md:w-[40%] h-full relative overflow-hidden bg-primary-600" 
         x-data="{ 
            active: 0, 
            slides: [
                { 
                    title: 'Turn your ideas into reality.', 
                    desc: 'Consistent quality and experience across all platforms and devices.',
                    img: '{{ asset('images/carousel-dashboard.png') }}'
                },
                { 
                    title: 'Scale your workforce effortlessly.', 
                    desc: 'Management tools designed for modern, high-growth teams.',
                    img: '{{ asset('images/carousel-hr.png') }}'
                },
                { 
                    title: 'Empower your vision.', 
                    desc: 'Creative solutions at the intersection of HR and Technology.',
                    img: '{{ asset('images/carousel-collaboration.png') }}'
                }
            ],
            init() { setInterval(() => this.active = (this.active + 1) % this.slides.length, 5000) }
         }">
        
        {{-- Background Geometric Patterns --}}
        <div class="absolute inset-0 z-0">
            {{-- Triangle patterns (top right) --}}
            <svg class="absolute top-0 right-0 w-80 h-80 text-primary-500/30" fill="currentColor" viewBox="0 0 100 100">
                <polygon points="0,0 100,0 100,100" />
            </svg>
            <svg class="absolute top-20 right-20 w-40 h-40 text-primary-400/20" fill="currentColor" viewBox="0 0 100 100">
                <polygon points="0,0 100,0 100,100" />
            </svg>
            
            {{-- Step Pattern (bottom left) --}}
            <div class="absolute bottom-[-100px] left-[-100px] w-96 h-96 opacity-10">
                <div class="absolute bottom-0 left-0 w-80 h-40 bg-white transform -rotate-12"></div>
                <div class="absolute bottom-20 left-20 w-80 h-40 bg-white transform -rotate-12"></div>
                <div class="absolute bottom-40 left-40 w-80 h-40 bg-white transform -rotate-12"></div>
            </div>
        </div>

        {{-- Carousel Slides --}}
        <div class="relative flex flex-col items-center justify-center h-full w-full z-10 px-12 pb-16">
            
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="active === index" 
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0 translate-x-12"
                     x-transition:enter-end="opacity-100 translate-x-0"
                     x-transition:leave="transition ease-in duration-500 absolute"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 -translate-x-12"
                     class="w-full flex flex-col items-center text-center">
                    
                    {{-- Large Floating Image --}}
                    <div class="relative mb-16 w-full max-w-[450px]">
                        <div class="absolute inset-0 bg-primary-700/30 blur-3xl opacity-50 -z-10 rounded-full"></div>
                        <img :src="slide.img" class="w-full rounded-2xl shadow-[0_30px_60px_-15px_rgba(0,0,0,0.5)] transform hover:scale-[1.02] transition-transform duration-500" />
                    </div>

                    {{-- Text Content --}}
                    <h2 class="text-3xl font-extrabold text-white mb-6 leading-tight tracking-tight px-4" x-text="slide.title"></h2>
                    <p class="text-primary-100 text-lg max-w-[320px] mx-auto opacity-90 leading-relaxed font-medium" x-text="slide.desc"></p>
                </div>
            </template>

            {{-- Controls/Dots --}}
            <div class="absolute bottom-16 flex gap-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="active = index" 
                            class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                            :class="active === index ? 'bg-white w-8' : 'bg-primary-300 hover:bg-primary-100'"></button>
                </template>
            </div>
        </div>
    </div>

    <style>
        .fi-login-submit button {
            background: linear-gradient(135deg, #ff7e33 0%, #ff5f00 100%) !important;
            border-radius: 14px !important;
            height: 52px !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
            border: none !important;
            color: white !important;
            box-shadow: 0 10px 25px -5px rgba(255, 95, 0, 0.4) !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        .fi-login-submit button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(255, 95, 0, 0.5) !important;
            filter: brightness(1.1);
        }
        .fi-login-submit button:active {
            transform: translateY(0);
        }
        .fi-input-wrp {
            border-radius: 14px !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
            background-color: #ffffff !important;
            transition: all 0.2s ease !important;
        }
        .fi-input-wrp:focus-within {
            border-color: #ff5f00 !important;
            ring: 4px #ff5f001a !important;
            background-color: #ffffff !important;
        }
    </style>
</div>
