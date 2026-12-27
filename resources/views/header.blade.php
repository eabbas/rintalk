<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="{{asset('assets/tailwind.js')}}"></script>
    <script src="{{ asset('assets/jquery.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/wavesurfer.js@7"></script>
    <!-- <link rel="stylesheet" href="{{asset('assets/css/style.css')}}"> -->
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->
    <title>@yield('title', 'رینتاک')</title>
    <style>
        @import url({{asset('assets/css/fontiran.css')}});

        * {
            font-family: IRANSansXFaNum;
        }

        .profile-menu-container {
            position: relative;
        }

        #dropdownMenu {
            transform-origin: top right;
            animation: dropdownFade 0.2s ease-out;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body>

    <div class="fixed top-0 right-0 w-full h-dvh bg-black/50 blur-[10px] opacity-0 invisible transtion-all duration-300 z-99999999 lg:hidden"
        id="blackpage" onclick="menu('close')"></div>


    <div id="sidebar" class="fixed top-0 h-dvh w-[85%] max-w-[340px] bg-white translate-x-300 transtion-all duration-300 z-999999999 overflow-auto lg:hidden ">

        <!-- پروفایل کاربر -->
        <div id="menuList" class="w-full shadow-2xl flex flex-col">

            {{-- سربرگ --}}
            <div class="flex items-center justify-between px-2 py-5 border-b border-slate-100">
                <img src="{{ asset('assets/image/logo.webp') }}" alt="رینسو" class="w-[105px] h-11 object-contain"></img>

                <button type="button" onclick="menu('close')" class="size-10 rounded-xl flex items-center justify-center
                                bg-slate-50 hover:bg-orange-50
                                transition-colors" aria-label="بستن منو">

                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8"
                        stroke-linecap="round">
                        <path d="m18 6-12 12M6 6l12 12" />
                    </svg>

                </button>
            </div>


            {{-- محتوای منو --}}
            <div class="flex-1 overflow-y-auto px-2 py-6">



                <nav class="flex flex-col gap-2">

                    <a href="{{route('home')}}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ Route::is('home')? 'bg-orange-50 text-[#504591] font-bold': 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z" />
                        </svg>

                        <span class="text-sm">خانه</span>

                        @if(Route::is('home'))
                            <span class="mr-auto size-2 rounded-full bg-[#504591]"></span>
                        @endif
                    </a>

                    @if(Auth::check())

                        <a href="" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all
                                    {{ Route::is('user.profile')? 'bg-orange-50 text-[#FF9018] font-bold': 'text-[#142033] hover:bg-slate-50' }}">

                            <svg class="size-6 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M15 9h3m-3 3h3m-3 3h3m-6 1c-.306-.613-.933-1-1.618-1H7.618c-.685 0-1.312.387-1.618 1M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm7 5a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z" />
                            </svg>


                            <span class="text-sm">پروفایل</span>

                            @if(Route::is('user.profile'))
                                <span class="mr-auto size-2 rounded-full bg-[#504591]"></span>
                            @endif
                        </a>

                    @endif

                    <a href="" class="flex items-center gap-3 px-4 py-3.5rounded-2xl transition-all {{ Route::is('aboutUs.clientList')? 'bg-orange-50 text-[#342d64] font-bold': 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 11v5m0-8h.01" />
                        </svg>

                        <span class="text-sm">درباره ما</span>

                        @if(Route::is('aboutUs.clientList'))
                            <span class="mr-auto size-2 rounded-full bg-[#504591]"></span>
                        @endif
                    </a>

                    <a href="" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ Route::is('contactUs.create')? 'bg-orange-50 text-[#342d64] font-bold': 'text-[#142033] hover:bg-slate-50' }}">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="3" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>

                        <span class="text-sm">ارتباط با ما</span>

                        @if(Route::is('contactUs.create'))
                            <span class="mr-auto size-2 rounded-full bg-[#342d64]"></span>
                        @endif
                    </a>


                    @if(Auth::check())

                    @endif
                </nav>


                {{-- بخش حساب کاربری --}}
                <div class="mt-9">


                    @if(Auth::check())
                        <div class="px-4 py-2 lg:p-4 rounded-2xl bg-[#F5F7FA]">
                            <div class="flex flex-col gap-1">
                                <a href="" class="px-3 py-2.5 rounded-xl text-sm text-rose-500
                                                    hover:bg-white transition-colors">
                                    خروج از حساب کاربری
                                </a>
                            </div>
                        </div>
                    @else

                        <a href="{{route('login')}}" class="flex items-center justify-center gap-2 w-full py-3.5 rounded-2xl bg-[#142033] text-white hover:bg-[#504591] transition-all">

                            <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                            </svg>

                            <span class="text-sm font-bold">
                                ورود | ثبت نام
                            </span>

                        </a>

                    @endif

                </div>

            </div>

        </div>
    </div>







    <header dir="rtl" class="sticky top-0 z-[1000] w-full bg-white/95 backdrop-blur-xl border-b border-slate-100">

        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10">

            <div class="w-full min-h-16 flex items-center justify-between md:gap-4">

                {{-- سمت راست: لوگو و منو --}}
                <div class="max-md:w-2/3 flex items-center gap-3 lg:gap-9 shrink-0">

                    {{-- همبرگر موبایل --}}
                    <div class="max-md:w-1/2 lg:hidden">

                        <button type="button" onclick="menu('open')" id="menuBlockliet" aria-label="باز کردن منو" class="size-10 rounded-xl flex flex-col
                               items-center justify-center gap-[5px]
                               transition-all duration-200">
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                     transition-all duration-300"></span>
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                     transition-all duration-300"></span>
                            <span class="w-[19px] h-[2px] rounded-full bg-[#142033]
                                     transition-all duration-300"></span>
                        </button>
                    </div>

                    <!-- {{-- <a href="{{ route('home') }}" class="flex lg:hidden items-center shrink-0">
                    <img src="{{ asset('logo/rinso.png') }}" alt="رینسو"
                        class="w-[105px] sm:w-[120px] max-h-[55px] object-contain">
                </a> --}} -->

                    <a href="{{ route('home') }}" class="flex items-center shrink-0 max-md:w-1/2 max-md:justify-center">
                        <img src="{{ asset('assets/image/logo.webp') }}" alt="رینتاک"
                            class="w-[105px] sm:w-[120px] max-h-[55px] object-contain">
                    </a>

                    {{-- منوی دسکتاپ --}}

                </div>


                {{-- وسط: جستجوی دسکتاپ --}}



                {{-- سمت چپ: حساب کاربری و جستجوی موبایل --}}
                <div class="flex items-center gap-2 shrink-0 max-md:w-1/3 max-md:justify-end">

                    {{-- جستجوی موبایل --}}
                    <!-- <button type="button" onclick="searchPopup('open')" aria-label="جستجو"
                    class="md:hidden size-10 rounded-xl flex items-center
                        justify-center bg-slate-50 border border-slate-100
                        hover:border-orange-200 hover:bg-orange-50
                        transition-all duration-200">

                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="#142033" stroke-width="1.8"
                        stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m16 16 4 4" />
                    </svg>

                </button> -->


                    @if (Auth::check())

                        {{-- پروفایل کاربر --}}
                        <div class="relative group">

                            <button type="button" class="flex items-center gap-2 p-1.5
                                    rounded-xl border border-transparent
                                    hover:border-slate-200 hover:bg-slate-50
                                    transition-all duration-200">

                            <svg viewBox="0 0 24 24"
                                class="hidden sm:block size-4 text-slate-400
                                    transition-transform duration-200
                                    group-hover:rotate-180"
                                fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="m7 10 5 5 5-5" />
                            </svg>

                                <div class="hidden sm:block text-right">
                                    <span class="block text-xs font-bold text-[#142033]">
                                        {{ Auth::user()->name }}
                                        {{ Auth::user()?->family }}
                                    </span>
                                    <span class="block text-[10px] text-slate-400 mt-1">
                                        حساب کاربری من
                                    </span>
                                </div>

                                <svg class="lg:size-8 size-7 text-[#94A3B8]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                </svg>
                            </button>


                            {{-- منوی کشویی پروفایل --}}
                            <div class="invisible opacity-0 translate-y-2
                                pointer-events-none
                                group-hover:visible group-hover:opacity-100
                                group-hover:translate-y-0 group-hover:pointer-events-auto
                                group-focus-within:visible
                                group-focus-within:opacity-100
                                group-focus-within:translate-y-0
                                group-focus-within:pointer-events-auto
                                transition-all duration-200
                                absolute left-0 top-full pt-3
                                w-[250px] z-50">

                                <div class="bg-white rounded-2xl
                                    border border-slate-100
                                    shadow-[0_15px_45px_rgba(20,32,51,0.12)]
                                    p-3">

                                    <div class="px-3 py-3 border-b border-slate-100">
                                        <p class="text-sm font-bold text-[#142033]">

                                            {{ Auth::user()->name || Auth::user()->family ? Auth::user()?->name . ' ' . Auth::user()?->family : Auth::user()->phoneNumber }}

                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            خوش آمدی!
                                        </p>
                                    </div>

                                    <a href="{{route('user.profile' , Auth::id())}}" class="flex items-center gap-3 p-3 mt-2
                                            rounded-xl text-sm
                                            hover:bg-orange-50 hover:text-[#7064ba]
                                            transition-colors">
                                        پروفایل من
                                    </a>
                                    <a href="{{route('user.dashboard')}}" class="flex items-center gap-3 p-3 mt-2
                                            rounded-xl text-sm
                                            hover:bg-orange-50 hover:text-[#7064ba]
                                            transition-colors">
                                        داشبورد
                                    </a>

                                    <div class="border-t border-slate-100 mt-2 pt-2">
                                        <a href="{{ route('user.logout') }}" class="block p-3 rounded-xl text-sm
                                                text-rose-500 hover:bg-rose-50
                                                transition-colors">
                                            خروج از حساب کاربری
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>
                    @else
                        {{-- ورود و ثبت نام --}}
                        <a href="{{ route('login') }}"
                            class="size-10 bg-slate-50 focus:bg-slate-300 rounded-lg flex justify-center items-center gap-2 transition-colors">
                            <!-- <svg viewBox="0 0 24 24" class="size-5"
                            fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg> -->

                            <!-- <span class="text-sm font-bold">
                            ورود | ثبت نام
                        </span> -->
                        <svg class="lg:size-8 size-7 text-[#94A3B8]" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                        </svg>
                        </a>

                    @endif

                </div>

            </div>
        </div>


        {{-- پاپ آپ جستجوی موبایل؛ شناسه‌ها و توابع حفظ شده‌اند --}}



    </header>
    <script>
        let blackpage = document.getElementById('blackpage')
        let sidebar = document.getElementById('sidebar')
        let menuBlockliet = document.getElementById('menuBlockliet');
        function menu(dor) {
            if (dor == 'open') {
                blackpage.classList.remove('invisible')
                blackpage.classList.remove('opacity-0')
                sidebar.classList.remove('translate-x-300')
                sidebar.classList.add('translate-x-')
                menuBlockliet.children[0].classList.add('-translate-x-[30px]')
                menuBlockliet.children[0].classList.add('opacity-0')
                menuBlockliet.children[1].classList.add('translate-x-[30px]')
                menuBlockliet.children[1].classList.add('opacity-0')
                menuBlockliet.children[2].classList.add('-translate-x-[30px]')
                menuBlockliet.children[2].classList.add('opacity-0')
            }
            if (dor == "close") {
                blackpage.classList.add('invisible')
                blackpage.classList.add('opacity-0')
                sidebar.classList.remove('translate-x-0')
                sidebar.classList.add('translate-x-300')
                menuBlockliet.children[0].classList.remove('-translate-x-[30px]')
                menuBlockliet.children[0].classList.remove('opacity-0')
                menuBlockliet.children[1].classList.remove('translate-x-[30px]')
                menuBlockliet.children[1].classList.remove('opacity-0')
                menuBlockliet.children[2].classList.remove('-translate-x-[30px]')
                menuBlockliet.children[2].classList.remove('opacity-0')
            }
        }
        // منوی کشویی پروفایل
        // منوی کشویی پروفایل
        const profileButton = document.getElementById('profileButton');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const chevronIcon = document.getElementById('chevronIcon');

        // باز و بسته کردن منو
        profileButton.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdownMenu.classList.toggle('hidden');

            // تنظیم موقعیت منو بر اساس فضای موجود
            if (!dropdownMenu.classList.contains('hidden')) {
                const rect = profileButton.getBoundingClientRect();
                const menuRect = dropdownMenu.getBoundingClientRect();
                const viewportWidth = window.innerWidth;

                // اگر منو از راست صفحه خارج می‌شود
                if (rect.right + menuRect.width > viewportWidth) {
                    dropdownMenu.style.left = 'auto';
                    dropdownMenu.style.right = '0';
                } else {
                    dropdownMenu.style.left = '0';
                    dropdownMenu.style.right = 'auto';
                }

                // چرخش آیکون chevron
                if (chevronIcon) {
                    // chevronIcon.style.transform = 'rotate(180deg)';
                }
            } else {
                if (chevronIcon) {
                    chevronIcon.style.transform = 'rotate(0deg)';
                }
            }
        });

        // بستن منو با کلیک بیرون
        document.addEventListener('click', (e) => {
            if (!profileButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
                if (chevronIcon) {
                    chevronIcon.style.transform = 'rotate(0deg)';
                }
            }
        });

        // جلوگیری از بسته شدن منو هنگام کلیک روی خود منو
        dropdownMenu.addEventListener('click', (e) => {
            e.stopPropagation();
        });

        // تایید خروج
        const logoutForm = document.getElementById('logoutForm');
        if (logoutForm) {
            logoutForm.addEventListener('submit', (e) => {
                if (!confirm('آیا از خروج از حساب کاربری خود مطمئن هستید؟')) {
                    e.preventDefault();
                }
            });
        }

    </script>