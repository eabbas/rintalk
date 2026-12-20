<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="{{asset('assets/tailwind.js')}}"></script>
</head>
<body
    class="min-h-screen overflow-x-hidden bg-[linear-gradient(180deg,#e9edfd_0%,#f4f5fe_28%,#eaeffd_62%,#f1f3fe_100%)] font-[family-name:Vazirmatn,Tahoma,sans-serif] text-[#1d2757] antialiased selection:bg-[#1f6bff]/20">

    <main class="relative mx-auto w-full max-w-[460px] overflow-hidden md:max-w-[700px]">

        <!-- ===================== Header ===================== -->
        @include('header')

        <!-- ===================== Hero ===================== -->
        <!-- <section data-reveal
            class="relative -mt-[6px] h-[160px] translate-y-4 opacity-0 transition-all duration-700 ease-out md:h-[290px]">
            <img src="{{asset('assets/image/gole.webp')}}" alt="" draggable="false"
                class="pointer-events-none absolute -top-[16px] left-[0%] w-[58%] max-w-none select-none [-webkit-mask-image:radial-gradient(ellipse_at_center,#000_58%,transparent_74%)] [mask-image:radial-gradient(ellipse_at_center,#000_58%,transparent_74%)] md:-top-[22px] md:w-[56%]" />

            <div class="absolute right-5 top-[22px] z-10 flex flex-col items-start text-right md:right-9 md:top-[46px]">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-[#E2E2FB] px-3 py-[6px] text-[11px] font-semibold text-[#3d4676]  backdrop-blur-md md:px-5 md:py-2 md:text-[15px]">
                    <svg class="h-[18px] w-[18px] text-[#283068] md:h-6 md:w-6" viewBox="0 0 24 24" fill="currentColor"
                        aria-hidden="true">
                        <path d="M12 3 1 9l11 6 9-4.9V17h2V9L12 3z" />
                        <path d="M5 13.2V17c0 1.7 3.1 3 7 3s7-1.3 7-3v-3.8l-7 3.8-7-3.8z" />
                    </svg>
                    دوره جامع زبان انگلیسی
                </span>

                <h1 class="mt-3 text-[26px] font-black leading-[1.25] text-[#1d2757] md:mt-5 md:text-[50px]">
                    مسیر یادگیری <span class="text-[#f58a1f]">من</span>
                </h1>

                <p class="mt-2 text-[13px] font-medium leading-[1.9] text-[#2c3562] md:mt-4 md:text-[19px]">
                    ، هر روز کمی تمرین کن،<br />هر روز یک قدم جلوتر برو.
                </p>

                
            </div>
        </section> -->
        <!-- ===================== Today's activities ===================== -->
        <section data-reveal aria-labelledby="today-title"
            class="relative mx-4 mt-2 translate-y-4 rounded-[28px] bg-white/90 p-3 pb-3 opacity-0 shadow-[0_14px_44px_rgba(90,100,200,.14)] ring-1 ring-white transition-all duration-700 ease-out md:mx-9 md:rounded-[38px] md:p-7 md:pb-5">

            <!-- Clipboard illustration -->
            <div
                class="pointer-events-none absolute bottom-[40px] left-3 top-[50px] flex w-[30%] items-center justify-center md:bottom-[60px] md:top-[80px]">
                <div class="absolute bottom-3 left-2 h-[60%] w-[70%] rounded-[50%] bg-[#e4e6fb] blur-[2px]"></div>
                <svg class="relative h-full w-full max-w-[130px] drop-shadow-[0_10px_14px_rgba(79,85,201,.28)] md:max-w-[190px]"
                    viewBox="0 0 130 150" fill="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="boardG" x1="20" y1="10" x2="100" y2="140" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#7f84ee" />
                            <stop offset="1" stop-color="#4d52c4" />
                        </linearGradient>
                        <linearGradient id="starG" x1="90" y1="95" x2="125" y2="140" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#ffd54a" />
                            <stop offset="1" stop-color="#ffa51f" />
                        </linearGradient>
                    </defs>
                    <rect x="16" y="20" width="84" height="118" rx="14" fill="url(#boardG)"
                        transform="rotate(-6 58 79)" />
                    <rect x="26" y="34" width="64" height="94" rx="8" fill="#fff" transform="rotate(-6 58 79)" />
                    <g transform="rotate(-6 58 79)">
                        <rect x="40" y="10" width="36" height="18" rx="7" fill="#3b3fa6" />
                        <rect x="50" y="5" width="16" height="12" rx="6" fill="#5459cc" />
                        <circle cx="38" cy="54" r="7.5" fill="#2fbf5b" />
                        <path d="m34.4 54 2.6 2.6 4.6-5" stroke="#fff" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <rect x="50" y="50" width="30" height="6" rx="3" fill="#d9dcee" />
                        <circle cx="38" cy="78" r="7.5" fill="#2fbf5b" />
                        <path d="m34.4 78 2.6 2.6 4.6-5" stroke="#fff" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <rect x="50" y="74" width="30" height="6" rx="3" fill="#d9dcee" />
                        <circle cx="38" cy="102" r="7.5" fill="#2fbf5b" />
                        <path d="m34.4 102 2.6 2.6 4.6-5" stroke="#fff" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <rect x="50" y="98" width="24" height="6" rx="3" fill="#d9dcee" />
                    </g>
                    <path d="m104 92 7.4 15 16.6 2.4-12 11.7 2.8 16.5-14.8-7.8-14.8 7.8 2.8-16.5-12-11.7 16.6-2.4z"
                        fill="url(#starG)" stroke="#ffe08a" stroke-width="2" stroke-linejoin="round" />
                </svg>
            </div>

            <!-- Title row -->
{{--             <div class="w-full flex justify-end items-center mb-1">--}}
{{--                 <span--}}
{{--                       class="inline-flex items-center gap-2 rounded-full bg-[#E2E2FB] px-3 py-[6px] text-[14px] font-semibold text-[#3d4676]  backdrop-blur-md md:px-5 md:py-2 md:text-[15px]">--}}
{{--                       <svg class="h-[18px] w-[18px] text-[#283068] md:h-6 md:w-6" viewBox="0 0 24 24" fill="currentColor"--}}
{{--                           aria-hidden="true">--}}
{{--                           <path d="M12 3 1 9l11 6 9-4.9V17h2V9L12 3z" />--}}
{{--                           <path d="M5 13.2V17c0 1.7 3.1 3 7 3s7-1.3 7-3v-3.8l-7 3.8-7-3.8z" />--}}
{{--                       </svg>--}}
{{--                       دوره جامع زبان انگلیسی--}}
{{--                   </span>--}}
{{--             </div>--}}
            <div class="w-70/100 flex items-center gap-3">
                <div
                    class="grid size-10 shrink-0 place-items-center rounded-xl bg-[#fff1e0] text-[#f58a1f] shadow-[inset_0_0_0_1px_rgba(245,138,31,.08)] md:h-[64px] md:w-[64px] md:rounded-3xl">
                    <svg class="size-9/12 " viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="3.5" fill="currentColor" />
                        <path d="M8 3v4M16 3v4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" />
                        <g fill="#fff">
                            <circle cx="8" cy="11.5" r="1.2" />
                            <circle cx="12" cy="11.5" r="1.2" />
                            <circle cx="16" cy="11.5" r="1.2" />
                            <circle cx="8" cy="16" r="1.2" />
                            <circle cx="12" cy="16" r="1.2" />
                            <circle cx="16" cy="16" r="1.2" />
                        </g>
                    </svg>
                </div>
                <div class=" flex-1 pt-[2px] md:pt-1">
                    <h2 id="today-title"
                        class="whitespace-nowrap text-[15px] font-bold text-[#1d2757] md:text-[26px]">فعالیت‌های
                        امروز / <span class="font-medium">دوره جامع زبان انگلیسی</span>
                    </h2>
                    <div class="mt-2 h-[7px] w-full overflow-hidden rounded-full bg-[#e6e8f0] md:mt-4 md:h-[10px]"
                        role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="32" id="taskBarWrap">
                        <div id="taskBar"
                            class="h-full w-[32%] rounded-full bg-[#22c55e] transition-all duration-700 ease-out"></div>
                    </div>
                </div>
            </div>

            <!-- Tasks -->
            <ul id="taskList" class="w-68/100 mt-3 space-y-[5px] md:mt-6 md:space-y-4">
                <li>
                    <button type="button" data-task aria-pressed="true"
                        class="group flex w-full items-center gap-2 text-right transition duration-300 active:scale-[.98] md:gap-4">
                        <span data-circle
                            class="grid size-5 shrink-0 place-items-center rounded-full border-2 text-white transition-all duration-300 md:h-8 md:w-8 border-[#22c55e] bg-[#22c55e]">
                            <svg data-check
                                class="h-3.5 w-3.5 transition-all duration-300 md:h-4 md:w-4 scale-100 opacity-100"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.6"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12.5 4.5 4.5L19 7.5" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-bold leading-6 text-[#2c3562] md:text-[17px]">گوش دادن به
                            مکالمه امروز (۱۰ دقیقه)</span>
                    </button>
                </li>
                <li>
                    <button type="button" data-task aria-pressed="true"
                        class="group flex w-full items-center gap-2 text-right transition duration-300 active:scale-[.98] md:gap-4">
                        <span data-circle
                            class="grid size-5 shrink-0 place-items-center rounded-full border-2 text-white transition-all duration-300 md:h-8 md:w-8 border-[#22c55e] bg-[#22c55e]">
                            <svg data-check
                                class="h-3.5 w-3.5 transition-all duration-300 md:h-4 md:w-4 scale-100 opacity-100"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.6"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12.5 4.5 4.5L19 7.5" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-bold leading-6 text-[#2c3562] md:text-[17px]">یادگیری
                            عبارت‌های جدید (۵ دقیقه)</span>
                    </button>
                </li>
                <li>
                    <button type="button" data-task aria-pressed="false"
                        class="group flex w-full items-center gap-2 text-right transition duration-300 active:scale-[.98] md:gap-4">
                        <span data-circle
                            class="grid size-5 shrink-0 place-items-center rounded-full border-2 text-white transition-all duration-300 md:h-8 md:w-8 border-[#cfd4e6] bg-white group-hover:border-[#22c55e]/60">
                            <svg data-check
                                class="h-3.5 w-3.5 transition-all duration-300 md:h-4 md:w-4 scale-50 opacity-0"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.6"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12.5 4.5 4.5L19 7.5" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-bold leading-6 text-[#2c3562] md:text-[17px]">تمرین مکالمه و
                            تکرار جملات (۱۰ دقیقه)</span>
                    </button>
                </li>
                <li>
                    <button type="button" data-task aria-pressed="false"
                        class="group flex w-full items-center gap-2 text-right transition duration-300 active:scale-[.98] md:gap-4">
                        <span data-circle
                            class="grid size-5 shrink-0 place-items-center rounded-full border-2 text-white transition-all duration-300 md:h-8 md:w-8 border-[#cfd4e6] bg-white group-hover:border-[#22c55e]/60">
                            <svg data-check
                                class="h-3.5 w-3.5 transition-all duration-300 md:h-4 md:w-4 scale-50 opacity-0"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.6"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="m5 12.5 4.5 4.5L19 7.5" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-bold leading-6 text-[#2c3562] md:text-[17px]">مرور مطالب قبلی
                            (۵ دقیقه)</span>
                    </button>
                </li>
            </ul>

            <!-- Footer -->
            <div class="mt-2 flex items-center justify-between md:mt-5">
                <span id="taskRemain"
                    class="inline-flex items-center gap-1 rounded-2xl bg-[#fdebd8] px-3 py-1.5 text-[10px] font-bold text-[#3a3347] transition-all duration-300 md:px-5 md:py-2.5 md:text-[16px]">
                    <svg class="size-5 text-[#f58a1f] md:h-6 md:w-6" viewBox="0 0 24 24" fill="currentColor"
                        aria-hidden="true">
                        <path d="M13.5 2 5 13.5h6L10 22l9-12h-6z" />
                    </svg>
                    <span id="taskRemainText">۲ فعالیت باقی مانده</span>
                </span>
{{--                <span--}}
{{--                    class="inline-flex items-center gap-1.5 text-[10px] text-[#4d5580] md:gap-2 md:text-[16px] font-bold">--}}
{{--                    حدود ۳۰ دقیقه--}}
{{--                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"--}}
{{--                        stroke-width="2" stroke-linecap="round" aria-hidden="true">--}}
{{--                        <circle cx="12" cy="12" r="9" />--}}
{{--                        <path d="M12 7v5l3 2" />--}}
{{--                    </svg>--}}
{{--                </span>--}}
            </div>
        </section>

        <!-- ===================== Learning map ===================== -->
        <section data-reveal aria-label="مراحل یادگیری"
            class="relative mt-2 translate-y-4 opacity-0 transition-all duration-700 ease-out md:mt-8">

            <div class="absolute left-4 top-1 z-30 md:left-9 md:top-1">
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-white/70 px-3 py-1 text-[10px] font-bold text-[#1d2757] shadow-[0_6px_20px_rgba(90,100,200,.14)] ring-1 ring-white backdrop-blur-md md:px-6 md:py-3 md:text-[22px]">
                    <svg class="h-[20px] w-[20px] text-[#1f6bff] md:h-7 md:w-7" viewBox="0 0 24 24" fill="currentColor"
                        aria-hidden="true">
                        <path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z" />
                        <circle cx="12" cy="10" r="2.8" fill="#fff" />
                    </svg>
                    6 مرحله یادگیری
                </span>
            </div>

            <div class="relative -ml-[10%] aspect-[1305/1205] w-[120%] pt-0">
                <img src="{{asset('assets/image/map3.webp')}}" alt="" draggable="false"
                    class="pointer-events-none absolute inset-0 h-full w-full select-none saturate-[.8] [-webkit-mask-image:linear-gradient(to_bottom,transparent_0%,#000_14%,#000_88%,transparent_100%)] [mask-image:linear-gradient(to_bottom,transparent_0%,#000_14%,#000_88%,transparent_100%)]" />
                <!-- <div
                    class="pointer-events-none absolute inset-0 bg-[linear-gradient(180deg,rgba(236,239,253,.75)_0%,rgba(236,239,253,.38)_40%,rgba(236,239,253,.5)_100%)]">
                </div> -->

                <div class="absolute inset-0">
                    <!-- مرحله 1 -->
                    <div class="absolute z-10 -translate-x-1/2 -translate-y-1/2 left-[58.6%] top-[83%]">
                        <button type="button" data-open="1" aria-controls="modal-1" aria-label="مرحله ۱: شروع مکالمه"
                            class="relative grid place-items-center rounded-full text-white transition duration-300 hover:scale-110 active:scale-90 h-7 w-7 md:h-10 md:w-10 bg-[#2fbf5b] shadow-[0_0_0_4px_rgba(255,255,255,.75),0_6px_14px_rgba(34,197,94,.38)]">
                            <span class="relative grid h-full w-full place-items-center"><svg class="h-[60%] w-[60%]"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12.5 4.5 4.5L19 7.5" />
                                </svg></span>
                        </button>
                        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-3 md:ml-4">
                            <button type="button" data-open="1" aria-controls="modal-1"
                                class="block rounded-2xl bg-white/75 px-3 py-1.5 text-right shadow-[0_8px_22px_rgba(80,90,180,.13)] ring-1 ring-white/80 backdrop-blur-md transition duration-300 hover:scale-105 hover:bg-white/95 active:scale-95 md:rounded-3xl md:px-5 md:py-2.5">
                                <span
                                    class="block whitespace-nowrap text-[13px] font-bold leading-tight text-[#1d2757] md:text-[19px]">مرحله ۱</span>
                                <span
                                    class="block whitespace-nowrap text-[11px] font-medium text-[#5b6485] md:text-[15px]">شروع</span>
                            </button>
                        </div>
                    </div>
                    <!-- مرحله 2 -->
                    <div class="absolute z-10 -translate-x-1/2 -translate-y-1/2 left-[29%] top-[61%]">
                        <button type="button" data-open="2" aria-controls="modal-2" aria-label="مرحله ۲: معرفی خود"
                            class="relative grid place-items-center rounded-full text-white transition duration-300 hover:scale-110 active:scale-90 h-7 w-7 md:h-10 md:w-10 bg-[#2fbf5b] shadow-[0_0_0_4px_rgba(255,255,255,.75),0_6px_14px_rgba(34,197,94,.38)]">
                            <span class="relative grid h-full w-full place-items-center"><svg class="h-[60%] w-[60%]"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m5 12.5 4.5 4.5L19 7.5" />
                                </svg></span>
                        </button>
                        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-3 md:ml-4">
                            <button type="button" data-open="2" aria-controls="modal-2"
                                class="block rounded-2xl bg-white/75 px-3 py-1.5 text-right shadow-[0_8px_22px_rgba(80,90,180,.13)] ring-1 ring-white/80 backdrop-blur-md transition duration-300 hover:scale-105 hover:bg-white/95 active:scale-95 md:rounded-3xl md:px-5 md:py-2.5">
                                <span
                                    class="block whitespace-nowrap text-[13px] font-bold leading-tight text-[#1d2757] md:text-[19px]">مرحله ۲</span>
                                <span
                                    class="block whitespace-nowrap text-[11px] font-medium text-[#5b6485] md:text-[15px]">بادگیری</span>
                            </button>
                        </div>
                    </div>
                    <!-- مرحله 3 -->
                    <div class="absolute z-20 -translate-x-1/2 -translate-y-1/2 left-[62.7%] top-[51.9%]">
                        <button type="button" data-open="3" aria-controls="modal-3"
                            aria-label="مرحله ۳: ارتباط با دیگران"
                            class="relative grid place-items-center rounded-full text-white transition duration-300 hover:scale-110 active:scale-90 h-10 w-10 md:h-[60px] md:w-[60px] bg-[#1f6bff] shadow-[0_0_0_6px_rgba(255,255,255,.9),0_12px_26px_rgba(31,107,255,.55)]">
                            <span class="absolute inset-0 animate-ping rounded-full bg-[#1f6bff]/35"></span><span
                                class="relative grid h-full w-full place-items-center"><svg
                                    class="h-[50%] w-[50%] translate-x-[6%]" viewBox="0 0 24 24" fill="currentColor"
                                    aria-hidden="true">
                                    <path
                                        d="M7.5 4.6v14.8a1 1 0 0 0 1.5.86l12-7.4a1 1 0 0 0 0-1.72l-12-7.4a1 1 0 0 0-1.5.86z" />
                                </svg></span>
                        </button>
                        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-4 md:ml-6">
                            <button type="button" data-open="3" aria-controls="modal-3"
                                class="block rounded-[18px] bg-[linear-gradient(160deg,#2f7bff,#1558ec)] px-3.5 py-2.5 text-center text-white shadow-[0_14px_30px_rgba(31,107,255,.45)] ring-1 ring-white/40 transition duration-300 hover:scale-105 active:scale-95 md:rounded-3xl md:px-5 md:py-4">
                                <span
                                    class="block whitespace-nowrap text-[15px] font-black leading-tight md:text-[22px]">مرحله ۳</span>
                                <span
                                    class="mt-0.5 block whitespace-nowrap text-[11px] font-medium text-white/90 md:text-[15px]">تمرین</span>
                                <span
                                    class="mt-1.5 block whitespace-nowrap rounded-full bg-white/20 px-2.5 py-[3px] text-[10px] font-semibold md:text-[13px]">در
                                    حال یادگیری</span>
                            </button>
                        </div>
                    </div>
                    <!-- مرحله 4 -->
                    <div class="absolute z-10 -translate-x-1/2 -translate-y-1/2 left-[61.5%] top-[28.5%]">
                        <button type="button" data-open="4" aria-controls="modal-4" aria-label="مرحله ۴: زندگی روزمره"
                            class="relative grid place-items-center rounded-full text-white transition duration-300 hover:scale-110 active:scale-90 h-6 w-6 md:h-9 md:w-9 bg-[#8e97ae] shadow-[0_0_0_3px_rgba(255,255,255,.75),0_6px_12px_rgba(90,100,150,.25)]">
                            <span class="relative grid h-full w-full place-items-center"><svg class="h-[56%] w-[56%]"
                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                                </svg></span>
                        </button>
                        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-3 md:ml-4">
                            <button type="button" data-open="4" aria-controls="modal-4"
                                class="block rounded-2xl bg-white/75 px-3 py-1.5 text-right shadow-[0_8px_22px_rgba(80,90,180,.13)] ring-1 ring-white/80 backdrop-blur-md transition duration-300 hover:scale-105 hover:bg-white/95 active:scale-95 md:rounded-3xl md:px-5 md:py-2.5">
                                <span
                                    class="block whitespace-nowrap text-[13px] font-bold leading-tight text-[#1d2757] md:text-[19px]">مرحله ۴</span>
                                <span
                                    class="block whitespace-nowrap text-[11px] font-medium text-[#5b6485] md:text-[15px]">پیشرفت</span>
                            </button>
                        </div>
                    </div>
                    <!-- مرحله 5 -->
                    <div class="absolute z-10 -translate-x-1/2 -translate-y-1/2 left-[37.3%] top-[17.7%]">
                        <button type="button" data-open="5" aria-controls="modal-5" aria-label="مرحله ۵: توصیف تجربیات"
                            class="relative grid place-items-center rounded-full text-white transition duration-300 hover:scale-110 active:scale-90 h-6 w-6 md:h-9 md:w-9 bg-[#8e97ae] shadow-[0_0_0_3px_rgba(255,255,255,.75),0_6px_12px_rgba(90,100,150,.25)]">
                            <span class="relative grid h-full w-full place-items-center"><svg class="h-[56%] w-[56%]"
                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                                </svg></span>
                        </button>
                        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-3 md:ml-4">
                            <button type="button" data-open="5" aria-controls="modal-5"
                                class="block rounded-2xl bg-white/75 px-3 py-1.5 text-right shadow-[0_8px_22px_rgba(80,90,180,.13)] ring-1 ring-white/80 backdrop-blur-md transition duration-300 hover:scale-105 hover:bg-white/95 active:scale-95 md:rounded-3xl md:px-5 md:py-2.5">
                                <span
                                    class="block whitespace-nowrap text-[13px] font-bold leading-tight text-[#1d2757] md:text-[19px]">مرحله ۵</span>
                                <span
                                    class="block whitespace-nowrap text-[11px] font-medium text-[#5b6485] md:text-[15px]">آزمون</span>
                            </button>
                        </div>
                    </div>
                    <!-- مرحله 6 -->
                    <div class="absolute z-10 -translate-x-1/2 -translate-y-1/2 left-[58.6%] top-[7%]">
                        <button type="button" data-open="6" aria-controls="modal-6"
                            aria-label="مرحله ۶: بیان نظر و احساس"
                            class="relative grid place-items-center rounded-full text-white transition duration-300 hover:scale-110 active:scale-90 h-6 w-6 md:h-9 md:w-9 bg-[#8e97ae] shadow-[0_0_0_3px_rgba(255,255,255,.75),0_6px_12px_rgba(90,100,150,.25)]">
                            <span class="relative grid h-full w-full place-items-center"><svg class="h-[56%] w-[56%]"
                                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                                </svg></span>
                        </button>
                        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-3 md:ml-4">
                            <button type="button" data-open="6" aria-controls="modal-6"
                                class="block rounded-2xl bg-white/75 px-3 py-1.5 text-right shadow-[0_8px_22px_rgba(80,90,180,.13)] ring-1 ring-white/80 backdrop-blur-md transition duration-300 hover:scale-105 hover:bg-white/95 active:scale-95 md:rounded-3xl md:px-5 md:py-2.5">
                                <span
                                    class="block whitespace-nowrap text-[13px] font-bold leading-tight text-[#1d2757] md:text-[19px]">مرحله ۶</span>
                                <span
                                    class="block whitespace-nowrap text-[11px] font-medium text-[#5b6485] md:text-[15px]">شروع کن به صحبت</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== Bottom banner ===================== -->
        <!-- <section data-reveal
            class="relative mx-4 mt-1 translate-y-4 opacity-0 transition-all duration-700 ease-out md:mx-9 md:mt-4">
            <div
                class="flex items-center gap-3 rounded-[28px] bg-[linear-gradient(90deg,#fff0e1_0%,#ffffff_45%,#fdeee4_100%)] p-4 shadow-[0_14px_40px_rgba(245,138,31,.14)] ring-1 ring-white md:gap-5 md:rounded-[38px] md:p-7">
                <button type="button" data-open="3" aria-controls="modal-3" aria-label="ادامه یادگیری"
                    class="grid h-[54px] w-[54px] shrink-0 place-items-center rounded-full bg-[linear-gradient(145deg,#ffa63d,#f58a1f)] text-white shadow-[0_10px_22px_rgba(245,138,31,.45)] transition duration-300 hover:scale-110 hover:shadow-[0_14px_28px_rgba(245,138,31,.55)] active:scale-90 md:h-20 md:w-20">
                    <svg class="h-6 w-6 md:h-9 md:w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m9 5 7 7-7 7" />
                    </svg>
                </button>
                <div class="min-w-0 flex-1 text-right">
                    <p class="text-[17px] font-bold text-[#1d2757] md:text-[26px]">تو عالی پیش میری!</p>
                    <p class="mt-1 text-[12px] font-medium leading-6 text-[#4d5580] md:text-[17px]">با استمرار در
                        یادگیری، به هدفت می‌رسی.</p>
                </div>
                <svg class="h-[72px] w-[72px] shrink-0 md:h-[110px] md:w-[110px]" viewBox="0 0 110 110" fill="none"
                    aria-hidden="true">
                    <defs>
                        <linearGradient id="cupG" x1="30" y1="20" x2="80" y2="95" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#ffd54a" />
                            <stop offset="1" stop-color="#f59a14" />
                        </linearGradient>
                        <linearGradient id="baseG" x1="30" y1="86" x2="80" y2="100" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#ffb52e" />
                            <stop offset="1" stop-color="#e8870f" />
                        </linearGradient>
                    </defs>
                    <path d="M30 30c-12 0-17 6-15 14 2 9 10 15 20 16M80 30c12 0 17 6 15 14-2 9-10 15-20 16"
                        stroke="#f5a623" stroke-width="5.5" stroke-linecap="round" />
                    <path d="M28 22h54v18c0 16-10 28-27 28S28 56 28 40z" fill="url(#cupG)" />
                    <path d="M36 28v14c0 10 5 18 12 22" stroke="#fff" stroke-opacity=".55" stroke-width="4"
                        stroke-linecap="round" />
                    <path d="m55 32 3.4 6.9 7.6 1.1-5.5 5.4 1.3 7.6-6.8-3.6-6.8 3.6 1.3-7.6-5.5-5.4 7.6-1.1z"
                        fill="#fff3bf" />
                    <rect x="50" y="68" width="10" height="12" rx="2" fill="#f5a623" />
                    <path d="M38 82h34l3 12H35z" fill="url(#baseG)" />
                    <rect x="33" y="92" width="44" height="8" rx="3" fill="#e8870f" />
                    <path d="M12 16l2.2 5.2 5.2 2.2-5.2 2.2L12 31l-2.2-5.4L4.6 23.4l5.2-2.2z" fill="#ffc83d" />
                    <path d="M98 70l1.8 4.2 4.2 1.8-4.2 1.8L98 82l-1.8-4.2L92 76l4.2-1.8z" fill="#ffc83d" />
                    <path d="M96 12l1.4 3.2 3.2 1.4-3.2 1.4L96 21l-1.4-3-3.2-1.4 3.2-1.4z" fill="#ffd96b" />
                </svg>
            </div>
        </section> -->
    </main>

    <!-- ===================== Stage popups (static) ===================== -->
    <!-- ===== پاپ‌آپ مرحله ۱ ===== -->


<div id="modal-1" data-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="mTitle-1"
    aria-hidden="true"
    class="fixed inset-0 z-50 flex items-end justify-center invisible opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-6">

    <!-- Overlay -->
    <div data-close
        class="absolute inset-0 bg-[#1b2559]/45 backdrop-blur-[4px]">
    </div>

    <!-- Panel -->
    <div data-panel
        class="relative flex h-[94dvh] max-h-[94dvh] w-full max-w-[460px] translate-y-10 scale-[.98] flex-col overflow-hidden rounded-t-[30px] bg-white shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:h-[90vh] md:max-h-[850px] md:max-w-[560px] md:rounded-[36px]">

        <!-- Header -->
        <div class="flex shrink-0 items-center justify-between px-5 py-4">

            <div>
                <h2 id="mTitle-1"
                    class="text-lg font-extrabold text-[#26316c]">
                    مسیر یادگیری
                </h2>

                <p class="mt-1 text-[11px] text-gray-400">
                    مسیر پیشرفت خودت رو دنبال کن
                </p>
            </div>

            <button data-close type="button"
                class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-600">
                ✕
            </button>

        </div>

        <!-- Legend -->
        <div class="flex shrink-0 items-center justify-center gap-4 border-y border-gray-100 px-3 py-3 text-[10px]">

            <span class="flex items-center gap-1.5 text-green-600">
                <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                تکمیل‌شده
            </span>

            <span class="flex items-center gap-1.5 text-blue-600">
                <span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                مرحله فعال
            </span>

            <span class="flex items-center gap-1.5 text-gray-400">
                <span class="h-2.5 w-2.5 rounded-full bg-gray-400"></span>
                قفل‌شده
            </span>

        </div>

        <!-- Map -->
        <div class="min-h-0 flex-1 overflow-y-auto bg-[#d8edff]">

            <div class="relative mx-auto w-full max-w-[520px]">

                <img
                    src="{{ asset('assets/image/4d96d521-6f39-4af1-b261-a73d4b5a5631.webp') }}"
                    alt="نقشه مراحل"
                    class="block h-auto w-full select-none"
                    draggable="false"
                >

                <!-- Stage 1 -->
                <div class="absolute left-[70%] top-[89%] flex -translate-y-1/2 items-center">

                    <span class="rounded-lg bg-green-500 px-2 py-1 text-[10px] font-bold text-white shadow-md">
                        ۱ | شروع مسیر ✓
                    </span>

                </div>

                <!-- Stage 2 -->
                <div class="absolute right-[55%] top-[79%] flex -translate-y-1/2 justify-end">

                    <span class="rounded-lg bg-green-500 px-2 py-1 text-[10px] font-bold text-white shadow-md">
                        ۲ | آشنایی ✓
                    </span>

                </div>

                <!-- Stage 3 -->
                <div class="absolute left-[80%] top-[75%] flex -translate-y-1/2">

                    <span class="rounded-lg bg-green-500 px-2 py-1 text-[10px] font-bold text-white shadow-md">
                        ۳ | تمرین اول ✓
                    </span>

                </div>

                <!-- Stage 4 -->
                <div class="absolute left-[70%] top-[68%] flex -translate-y-1/2 justify-end">

                    <span class="rounded-lg bg-green-500 px-2 py-1 text-[10px] font-bold text-white shadow-md">
                        ۴ | یادگیری ✓
                    </span>

                </div>

                <!-- Stage 5 -->
                <div class="absolute right-[68%] top-[63%] flex -translate-y-1/2">

                    <span class="rounded-lg bg-green-500 px-2 py-1 text-[10px] font-bold text-white shadow-md">
                        ۵ | مرور ✓
                    </span>

                </div>

                <!-- Stage 6 -->
                <div class="absolute right-[20%] top-[53%] flex -translate-y-1/2 justify-end">
                    <span class="rounded-lg border border-white bg-blue-600 px-2.5 py-1.5 text-[10px] font-bold text-white shadow-lg ring-2 ring-blue-300/40">
                        ۶ | چالش جدید ●
                    </span>
                </div>

                <!-- Stage 7 -->
                <div class="absolute left-[3%] top-[48%] flex -translate-y-1/2">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۷ | مهارت هفتم 🔒
                    </span>

                </div>

                <!-- Stage 8 -->
                <div class="absolute right-[10%] top-[42%] flex -translate-y-1/2 justify-end">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۸ | مرحله هشتم 🔒
                    </span>

                </div>

                <!-- Stage 9 -->
                <div class="absolute left-[20%] top-[37%] flex -translate-y-1/2">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۹ | مرحله نهم 🔒
                    </span>

                </div>

                <!-- Stage 10 -->
                <div class="absolute right-[16%] top-[31%] flex -translate-y-1/2 justify-end">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۱۰ | مرحله دهم 🔒
                    </span>

                </div>

                <!-- Stage 11 -->
                <div class="absolute left-[15%] top-[27%] flex -translate-y-1/2">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۱۱ | مرحله یازدهم 🔒
                    </span>

                </div>

                <!-- Stage 12 -->
                <div class="absolute right-[15%] top-[22%] flex -translate-y-1/2 justify-end">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۱۲ | مرحله دوازدهم 🔒
                    </span>

                </div>

                <!-- Stage 13 -->
                <div class="absolute left-[7%] top-[15%] flex -translate-y-1/2">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۱۳ | مرحله سیزدهم 🔒
                    </span>

                </div>

                <!-- Stage 14 -->
                <div class="absolute right-[14%] top-[12%] flex -translate-y-1/2 justify-end">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۱۴ | مرحله چهاردهم 🔒
                    </span>

                </div>

                <!-- Stage 15 -->
                <div class="absolute left-[16%] top-[7%] flex -translate-y-1/2">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۱۵ | مرحله پانزدهم 🔒
                    </span>

                </div>

                <!-- Stage 16 -->
                <div class="absolute right-[20%] top-[4%] flex -translate-y-1/2 justify-end">

                    <span class="rounded-lg bg-white px-2 py-1 text-[10px] font-bold text-gray-500 shadow-md">
                        ۱۶ | مرحله پایانی 🔒
                    </span>

                </div>

            </div>

        </div>

        <!-- Bottom info -->
        <div class="shrink-0 border-t border-gray-100 bg-white px-4 pb-5 pt-3">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-[10px] text-gray-400">
                        وضعیت پیشرفت
                    </p>

                    <p class="mt-1 text-sm font-bold text-[#26316c]">
                        ۵ مرحله از ۱۶ مرحله تکمیل شده
                    </p>
                </div>

                <div class="text-sm font-extrabold text-green-600">
                    ۳۱٪
                </div>

            </div>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">

                <div class="h-full w-[31.25%] rounded-full bg-green-500">
                </div>

            </div>

        </div>

    </div>
</div>



    <!-- <div id="modal-1" data-modal role="dialog" aria-modal="true" aria-labelledby="mTitle-1" aria-hidden="true"
        class="invisible fixed inset-0 z-50 flex items-end justify-center opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-8">
        <div data-close class="absolute inset-0 bg-[#1b2559]/40 backdrop-blur-[3px]"></div>

        <div data-panel
            class="relative max-h-[55vh] min-h-[55vh] w-full max-w-[460px] translate-y-10 scale-[.98] md:translate-y-6 overflow-y-auto rounded-t-[32px] bg-white p-1 pb-20 shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[36px] md:p-8">
            <img class="scale-108 mt-2" src="{{asset('assets/image/adc0428f-dfcc-42b5-b4a8-1aaf1e1f9ed1.webp')}}" alt="">

            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-[#dfe2ef] md:hidden"></div>

            <button type="button" data-close aria-label="بستن"
                class="absolute left-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-[#f1f3fb] text-[#4d5580] transition duration-300 hover:rotate-90 hover:bg-[#e6e9f6] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">
                <svg class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>

            <div class="flex items-center gap-4 pe-10">
                <div
                    class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-white md:h-16 md:w-16 bg-[linear-gradient(145deg,#4ade80,#22b455)] shadow-[0_10px_20px_rgba(34,197,94,.35)]">
                    <span class="grid h-7 w-7 place-items-center md:h-8 md:w-8"><svg class="h-[60%] w-[60%]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12.5 4.5 4.5L19 7.5" />
                        </svg></span>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-[#6b7399] md:text-[15px]">مرحله ۱ از6</p>
                    <h3 id="mTitle-1" class="text-[21px] font-black leading-tight text-[#1d2757] md:text-[27px]">شروع
                        مکالمه</h3>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span
                    class="rounded-full px-3 py-1 text-[12px] font-bold md:text-[14px] bg-[#e3f8ea] text-[#16883f]">تکمیل
                    شده</span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#f1f3fb] px-3 py-1 text-[12px] font-medium text-[#4d5580] md:text-[14px]"><svg
                        class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg><span>حدود ۴۰ دقیقه · ۴ درس</span></span>
            </div>

            <p class="mt-4 text-[14px] leading-7 text-[#3d4676] md:text-[16px]">یاد می‌گیری چطور سلام و احوال‌پرسی کنی و
                یک مکالمه‌ی کوتاه را با اعتمادبه‌نفس شروع کنی.</p>

            <h4 class="mb-2 mt-5 text-[14px] font-bold text-[#1d2757] md:text-[16px]">درس‌های این مرحله</h4>
            <ul class="space-y-2">
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">سلام و احوال‌پرسی</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">جمله‌های ساده‌ی شروع
                        مکالمه</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">تلفظ صداها و حروف</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">تمرین مکالمه‌ی کوتاه</span>
                </li>
            </ul>

            <button type="button" data-close
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl py-3.5 text-[15px] font-bold transition duration-300 active:scale-[.97] md:py-4 md:text-[17px] bg-[#eef0fb] text-[#1d2757] hover:bg-[#e3e6f7]">مرور
                مرحله</button>
        </div>
    </div> -->
    <!-- ===== پاپ‌آپ مرحله ۲ ===== -->
    <div id="modal-2" data-modal role="dialog" aria-modal="true" aria-labelledby="mTitle-2" aria-hidden="true"
        class="invisible fixed inset-0 z-50 flex items-end justify-center opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-8">
        <div data-close class="absolute inset-0 bg-[#1b2559]/40 backdrop-blur-[3px]"></div>

        <div data-panel
            class="relative max-h-[88vh] w-full max-w-[460px] translate-y-10 scale-[.98] md:translate-y-6 overflow-y-auto rounded-t-[32px] bg-white p-5 pb-7 shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[36px] md:p-8">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-[#dfe2ef] md:hidden"></div>

            <button type="button" data-close aria-label="بستن"
                class="absolute left-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-[#f1f3fb] text-[#4d5580] transition duration-300 hover:rotate-90 hover:bg-[#e6e9f6] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">
                <svg class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>

            <div class="flex items-center gap-4 pe-10">
                <div
                    class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-white md:h-16 md:w-16 bg-[linear-gradient(145deg,#4ade80,#22b455)] shadow-[0_10px_20px_rgba(34,197,94,.35)]">
                    <span class="grid h-7 w-7 place-items-center md:h-8 md:w-8"><svg class="h-[60%] w-[60%]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.4"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m5 12.5 4.5 4.5L19 7.5" />
                        </svg></span>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-[#6b7399] md:text-[15px]">مرحله ۲ از6</p>
                    <h3 id="mTitle-2" class="text-[21px] font-black leading-tight text-[#1d2757] md:text-[27px]">معرفی
                        خود</h3>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span
                    class="rounded-full px-3 py-1 text-[12px] font-bold md:text-[14px] bg-[#e3f8ea] text-[#16883f]">تکمیل
                    شده</span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#f1f3fb] px-3 py-1 text-[12px] font-medium text-[#4d5580] md:text-[14px]"><svg
                        class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg><span>حدود ۴۵ دقیقه · ۴ درس</span></span>
            </div>

            <p class="mt-4 text-[14px] leading-7 text-[#3d4676] md:text-[16px]">خودت را به‌خوبی معرفی کن؛ از نام و سن تا
                شغل، تحصیلات و علاقه‌مندی‌هایت.</p>

            <h4 class="mb-2 mt-5 text-[14px] font-bold text-[#1d2757] md:text-[16px]">درس‌های این مرحله</h4>
            <ul class="space-y-2">
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">معرفی نام و سن</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">صحبت درباره‌ی شغل و
                        تحصیلات</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">علایق و سرگرمی‌ها</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">معرفی خود در ۳۰ ثانیه</span>
                </li>
            </ul>

            <button type="button" data-close
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl py-3.5 text-[15px] font-bold transition duration-300 active:scale-[.97] md:py-4 md:text-[17px] bg-[#eef0fb] text-[#1d2757] hover:bg-[#e3e6f7]">مرور
                مرحله</button>
        </div>
    </div>
    <!-- ===== پاپ‌آپ مرحله ۳ ===== -->
    <div id="modal-3" data-modal role="dialog" aria-modal="true" aria-labelledby="mTitle-3" aria-hidden="true"
        class="invisible fixed inset-0 z-50 flex items-end justify-center opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-8">
        <div data-close class="absolute inset-0 bg-[#1b2559]/40 backdrop-blur-[3px]"></div>

        <div data-panel
            class="relative max-h-[88vh] w-full max-w-[460px] translate-y-10 scale-[.98] md:translate-y-6 overflow-y-auto rounded-t-[32px] bg-white p-5 pb-7 shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[36px] md:p-8">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-[#dfe2ef] md:hidden"></div>

            <button type="button" data-close aria-label="بستن"
                class="absolute left-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-[#f1f3fb] text-[#4d5580] transition duration-300 hover:rotate-90 hover:bg-[#e6e9f6] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">
                <svg class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>

            <div class="flex items-center gap-4 pe-10">
                <div
                    class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-white md:h-16 md:w-16 bg-[linear-gradient(145deg,#3f86ff,#1b5cf0)] shadow-[0_10px_22px_rgba(31,107,255,.4)]">
                    <span class="grid h-7 w-7 place-items-center md:h-8 md:w-8"><svg
                            class="h-[50%] w-[50%] translate-x-[6%]" viewBox="0 0 24 24" fill="currentColor"
                            aria-hidden="true">
                            <path
                                d="M7.5 4.6v14.8a1 1 0 0 0 1.5.86l12-7.4a1 1 0 0 0 0-1.72l-12-7.4a1 1 0 0 0-1.5.86z" />
                        </svg></span>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-[#6b7399] md:text-[15px]">مرحله ۳ از6</p>
                    <h3 id="mTitle-3" class="text-[21px] font-black leading-tight text-[#1d2757] md:text-[27px]">ارتباط
                        با دیگران</h3>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="rounded-full px-3 py-1 text-[12px] font-bold md:text-[14px] bg-[#e4edff] text-[#1f5fe0]">در
                    حال یادگیری</span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#f1f3fb] px-3 py-1 text-[12px] font-medium text-[#4d5580] md:text-[14px]"><svg
                        class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg><span>حدود ۵۰ دقیقه · ۵ درس</span></span>
            </div>

            <p class="mt-4 text-[14px] leading-7 text-[#3d4676] md:text-[16px]">یاد می‌گیری سؤال بپرسی، درخواست کمک کنی
                و در گفتگوهای روزمره با دیگران ارتباط بگیری.</p>

            <div class="mt-4">
                <div
                    class="mb-2 flex items-center justify-between text-[12px] font-semibold text-[#4d5580] md:text-[14px]">
                    <span>پیشرفت این مرحله</span>
                    <span>۴۰٪</span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-[#e6e8f0]">
                    <div data-width="40"
                        class="h-full w-0 rounded-full bg-[#1f6bff] transition-all duration-700 ease-out"></div>
                </div>
            </div>
            <h4 class="mb-2 mt-5 text-[14px] font-bold text-[#1d2757] md:text-[16px]">درس‌های این مرحله</h4>
            <ul class="space-y-2">
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">پرسیدن و پاسخ دادن</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#22c55e" stroke="none" />
                            <path d="m7.5 12.5 3 3 6-6.5" stroke="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#4d5580]">درخواست کمک و توضیح
                        بیشتر</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#eaf1ff] ring-1 ring-[#1f6bff]/20">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5" viewBox="0 0 24 24"
                            fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" fill="#1f6bff" />
                            <path d="M10 8.3v7.4a.6.6 0 0 0 .9.5l6-3.7a.6.6 0 0 0 0-1l-6-3.7a.6.6 0 0 0-.9.5z"
                                fill="#fff" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#1d2757]">ادامه دادن گفتگو</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5 text-[#cfd4e6]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9.5" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#1d2757]">موافقت و مخالفت مودبانه</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-5 w-5 text-[#cfd4e6]"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <circle cx="12" cy="12" r="9.5" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#1d2757]">تمرین گفتگوی گروهی</span>
                </li>
            </ul>

            <button type="button" data-close
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl py-3.5 text-[15px] font-bold transition duration-300 active:scale-[.97] md:py-4 md:text-[17px] bg-[linear-gradient(145deg,#3f86ff,#1b5cf0)] text-white shadow-[0_12px_26px_rgba(31,107,255,.4)] hover:shadow-[0_16px_32px_rgba(31,107,255,.5)]">ادامه
                یادگیری</button>
        </div>
    </div>
    <!-- ===== پاپ‌آپ مرحله ۴ ===== -->
    <div id="modal-4" data-modal role="dialog" aria-modal="true" aria-labelledby="mTitle-4" aria-hidden="true"
        class="invisible fixed inset-0 z-50 flex items-end justify-center opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-8">
        <div data-close class="absolute inset-0 bg-[#1b2559]/40 backdrop-blur-[3px]"></div>

        <div data-panel
            class="relative max-h-[88vh] w-full max-w-[460px] translate-y-10 scale-[.98] md:translate-y-6 overflow-y-auto rounded-t-[32px] bg-white p-5 pb-7 shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[36px] md:p-8">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-[#dfe2ef] md:hidden"></div>

            <button type="button" data-close aria-label="بستن"
                class="absolute left-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-[#f1f3fb] text-[#4d5580] transition duration-300 hover:rotate-90 hover:bg-[#e6e9f6] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">
                <svg class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>

            <div class="flex items-center gap-4 pe-10">
                <div
                    class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-white md:h-16 md:w-16 bg-[#8e97ae]">
                    <span class="grid h-7 w-7 place-items-center md:h-8 md:w-8"><svg class="h-[56%] w-[56%]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-[#6b7399] md:text-[15px]">مرحله ۴ از6</p>
                    <h3 id="mTitle-4" class="text-[21px] font-black leading-tight text-[#1d2757] md:text-[27px]">زندگی
                        روزمره</h3>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span
                    class="rounded-full px-3 py-1 text-[12px] font-bold md:text-[14px] bg-[#eceef5] text-[#6b7399]">قفل
                    است</span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#f1f3fb] px-3 py-1 text-[12px] font-medium text-[#4d5580] md:text-[14px]"><svg
                        class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg><span>حدود ۵۵ دقیقه · ۴ درس</span></span>
            </div>

            <p class="mt-4 text-[14px] leading-7 text-[#3d4676] md:text-[16px]">عبارت‌های پرکاربرد برای خرید، رستوران،
                مسیریابی و کارهای روزانه را یاد می‌گیری.</p>

            <h4 class="mb-2 mt-5 text-[14px] font-bold text-[#1d2757] md:text-[16px]">درس‌های این مرحله</h4>
            <ul class="space-y-2">
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">خرید و پرداخت</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">در رستوران</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">پرسیدن آدرس</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">برنامه‌ریزی روزانه</span>
                </li>
            </ul>

            <button type="button" data-close disabled
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl py-3.5 text-[15px] font-bold transition duration-300 active:scale-[.97] md:py-4 md:text-[17px] cursor-not-allowed bg-[#eceef5] text-[#8e97ae]">این
                مرحله هنوز قفل است</button>
        </div>
    </div>
    <!-- ===== پاپ‌آپ مرحله ۵ ===== -->
    <div id="modal-5" data-modal role="dialog" aria-modal="true" aria-labelledby="mTitle-5" aria-hidden="true"
        class="invisible fixed inset-0 z-50 flex items-end justify-center opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-8">
        <div data-close class="absolute inset-0 bg-[#1b2559]/40 backdrop-blur-[3px]"></div>

        <div data-panel
            class="relative max-h-[88vh] w-full max-w-[460px] translate-y-10 scale-[.98] md:translate-y-6 overflow-y-auto rounded-t-[32px] bg-white p-5 pb-7 shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[36px] md:p-8">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-[#dfe2ef] md:hidden"></div>

            <button type="button" data-close aria-label="بستن"
                class="absolute left-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-[#f1f3fb] text-[#4d5580] transition duration-300 hover:rotate-90 hover:bg-[#e6e9f6] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">
                <svg class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>

            <div class="flex items-center gap-4 pe-10">
                <div
                    class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-white md:h-16 md:w-16 bg-[#8e97ae]">
                    <span class="grid h-7 w-7 place-items-center md:h-8 md:w-8"><svg class="h-[56%] w-[56%]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-[#6b7399] md:text-[15px]">مرحله ۵ از6</p>
                    <h3 id="mTitle-5" class="text-[21px] font-black leading-tight text-[#1d2757] md:text-[27px]">توصیف
                        تجربیات</h3>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span
                    class="rounded-full px-3 py-1 text-[12px] font-bold md:text-[14px] bg-[#eceef5] text-[#6b7399]">قفل
                    است</span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#f1f3fb] px-3 py-1 text-[12px] font-medium text-[#4d5580] md:text-[14px]"><svg
                        class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg><span>حدود ۶۰ دقیقه · ۴ درس</span></span>
            </div>

            <p class="mt-4 text-[14px] leading-7 text-[#3d4676] md:text-[16px]">درباره‌ی اتفاق‌ها و خاطره‌هایت صحبت
                می‌کنی و تجربه‌هایت را روان و دقیق تعریف می‌کنی.</p>

            <h4 class="mb-2 mt-5 text-[14px] font-bold text-[#1d2757] md:text-[16px]">درس‌های این مرحله</h4>
            <ul class="space-y-2">
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">گذشته‌ی ساده در گفتگو</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">تعریف یک خاطره</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">توصیف سفر</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">تمرین داستان‌گویی</span>
                </li>
            </ul>

            <button type="button" data-close disabled
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl py-3.5 text-[15px] font-bold transition duration-300 active:scale-[.97] md:py-4 md:text-[17px] cursor-not-allowed bg-[#eceef5] text-[#8e97ae]">این
                مرحله هنوز قفل است</button>
        </div>
    </div>
    <!-- ===== پاپ‌آپ مرحله ۶ ===== -->
    <div id="modal-6" data-modal role="dialog" aria-modal="true" aria-labelledby="mTitle-6" aria-hidden="true"
        class="invisible fixed inset-0 z-50 flex items-end justify-center opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-8">
        <div data-close class="absolute inset-0 bg-[#1b2559]/40 backdrop-blur-[3px]"></div>

        <div data-panel
            class="relative max-h-[88vh] w-full max-w-[460px] translate-y-10 scale-[.98] md:translate-y-6 overflow-y-auto rounded-t-[32px] bg-white p-5 pb-7 shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[36px] md:p-8">
            <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-[#dfe2ef] md:hidden"></div>

            <button type="button" data-close aria-label="بستن"
                class="absolute left-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-[#f1f3fb] text-[#4d5580] transition duration-300 hover:rotate-90 hover:bg-[#e6e9f6] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">
                <svg class="h-4 w-4 md:h-5 md:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.6" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>

            <div class="flex items-center gap-4 pe-10">
                <div
                    class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl text-white md:h-16 md:w-16 bg-[#8e97ae]">
                    <span class="grid h-7 w-7 place-items-center md:h-8 md:w-8"><svg class="h-[56%] w-[56%]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                </div>
                <div class="min-w-0">
                    <p class="text-[13px] font-semibold text-[#6b7399] md:text-[15px]">مرحله ۶ از6</p>
                    <h3 id="mTitle-6" class="text-[21px] font-black leading-tight text-[#1d2757] md:text-[27px]">بیان
                        نظر و احساس</h3>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span
                    class="rounded-full px-3 py-1 text-[12px] font-bold md:text-[14px] bg-[#eceef5] text-[#6b7399]">قفل
                    است</span>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-[#f1f3fb] px-3 py-1 text-[12px] font-medium text-[#4d5580] md:text-[14px]"><svg
                        class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg><span>حدود ۶۰ دقیقه · ۴ درس</span></span>
            </div>

            <p class="mt-4 text-[14px] leading-7 text-[#3d4676] md:text-[16px]">یاد می‌گیری نظر و احساست را بیان کنی و
                در گفتگوها از دیدگاهت دفاع کنی.</p>

            <h4 class="mb-2 mt-5 text-[14px] font-bold text-[#1d2757] md:text-[16px]">درس‌های این مرحله</h4>
            <ul class="space-y-2">
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">بیان علاقه و نظر</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">توضیح احساسات</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">مقایسه و انتخاب</span>
                </li>
                <li class="flex items-center gap-3 rounded-2xl px-3.5 py-3 bg-[#f5f6fc]">
                    <span class="grid h-5 w-5 shrink-0 place-items-center"><svg class="h-4 w-4 text-[#8e97ae]"
                            viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M7 10V8a5 5 0 0 1 10 0v2h.5A2.5 2.5 0 0 1 20 12.5v7a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 19.5v-7A2.5 2.5 0 0 1 6.5 10zm2.2 0h5.6V8a2.8 2.8 0 0 0-5.6 0z" />
                        </svg></span>
                    <span class="text-[13.5px] font-medium md:text-[15px] text-[#8e97ae]">تمرین بحث کوتاه</span>
                </li>
            </ul>

            <button type="button" data-close disabled
                class="mt-6 flex w-full items-center justify-center gap-2 rounded-2xl py-3.5 text-[15px] font-bold transition duration-300 active:scale-[.97] md:py-4 md:text-[17px] cursor-not-allowed bg-[#eceef5] text-[#8e97ae]">این
                مرحله هنوز قفل است</button>
        </div>
    </div>
    <div class="fixed top-0 h-dvh w-full flex items-center justify-center z-99999 invisible opacity-0">
        <div class="w-full h-full bg-black/50"></div>
        <div class="bg-white p-4 rounded-4xl absolute">
            <div class="bg-[#342d64] p-5 rounded-full text-3xl text-white shadow-md shadow-[#342d64]">لطفا ثبت نام کنید</div>
        </div>
    </div>
    {{-- Mobile Bottom Navigation --}}
<style>
    #install-prompt {
        display: none !important;
    }

    @media (min-width: 1024px) {
        .mobile-bottom-nav {
            display: none !important;
        }
    }
</style>

<footer dir="rtl"
    class="mobile-bottom-nav fixed -bottom-1 left-0 w-full z-[999]
           px-3 pb-[calc(10px+env(safe-area-inset-bottom))]
           pt-3">

    <div class="relative max-w-[520px] mx-auto">

        <div
            class="relative h-[70px] bg-white rounded-[24px]
                   border border-slate-100
                   shadow-[0_-5px_35px_rgba(20,32,51,0.12)]
                   flex items-center justify-around px-2">

            {{-- خانه --}}
            <a href="{{ route('home') }}" id="homeIcon"
                class="flex-1 h-[58px] flex flex-col items-center justify-center gap-1.5
                       rounded-2xl transition-all duration-200 ease-out
                       focus:bg-slate-300 focus:scale-95 group">

                <svg viewBox="0 0 24 24" class="size-[22px] transition-transform duration-500 ease-in-out
                    focus:translate-y-1 focus:scale-90 group-hover:stroke-[#342d64] transaition-all" fill="none"
                    stroke="{{ Route::is('home') ? '#342d64' : '#94A3B8' }}"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z" />
                </svg>

                <span class="text-[10px] font-bold group-hover:text-[#342d64] transaition-all duration-300
                    {{ Route::is('home') ? 'text-[#342d64]' : 'text-slate-400' }}">
                    خانه
                </span>
            </a>


            {{-- علاقه مندی --}}
            <a href="{{route('course.listcourseuser')}}" class="flex-1 h-[58px] flex flex-col items-center justify-center gap-1.5
                       cursor-pointer rounded-2xl transition-all duration-200 ease-out
                       focus:bg-slate-300 focus:scale-95 group">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="size-6.5 @if(Route::is('course.listcourseuser')) fill-[#342d64] @else fill-black @endif group-hover:fill-[#342d64] transaition-all duration-300">
                <path d="M320 80c2.5 0 5 .4 7.4 1.3l218 78.7-218 78.7c-2.4 .9-4.9 1.3-7.4 1.3s-5-.4-7.4-1.3L184.9 192.6l140.8-52.8c8.3-3.1 12.5-12.3 9.4-20.6s-12.3-12.5-20.6-9.4L154.9 169.6c-5.2 2-10.3 4.2-15.3 6.6L94.7 160l218-78.7c2.4-.9 4.9-1.3 7.4-1.3zM15.8 182.6l77.4 27.9c-27.2 28.7-43.7 66.7-45.1 107.7c-.1 .6-.1 1.2-.1 1.8c0 28.4-10.8 57.8-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7c-3.2-14-7.5-28.3-13.4-41.5c1.9-37 19.2-70.9 46.7-94.2l169.5 61.2c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 182.6c9.5-3.4 15.8-12.5 15.8-22.6s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32s-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6zm480.8 80l-46.5 16.8 12.7 120.5c-4.8 3.5-12.8 8-24.6 12.6C410 423.6 368 432 320 432s-90-8.4-118.3-19.4c-11.8-4.6-19.8-9.2-24.6-12.6l12.7-120.5-46.5-16.8L128 408c0 35.3 86 72 192 72s192-36.7 192-72L496.7 262.6zM467.4 396a.7 .7 0 1 0 -1.2-.7 .7 .7 0 1 0 1.2 .7zm-294.8 0a.7 .7 0 1 0 1.2-.6 .7 .7 0 1 0 -1.2 .6z"/>
            </svg>

                <span class="text-[10px] font-medium group-hover:text-[#342d64] transaition-all duration-300 {{ Route::is('listcourseuser') ? 'text-[#342d64]' : 'text-slate-400' }}">
                    دوره ها
                </span>
            </a>


            {{-- اسکنر مرکزی --}}
            <a href="{{route('leitnary.userLeitnary')}}" class="flex-1 h-[58px] flex justify-center items-center relative cursor-pointer
                        rounded-full transition-all duration-200 ease-out
                        focus:bg-slate-300 focus:scale-95 group flex flex-col gap-1.5"
                onclick="scanQr('open')">

{{--                <div id="qrIcon"--}}
{{--                    class="absolute -top-4 flex flex-col items-center gap-1.5">--}}

{{--                    <div--}}
{{--                        class="size-[54px] rounded-full--}}
{{--                               bg-[#342d64]--}}
{{--                               border-[5px] border-white--}}
{{--                               shadow-[0_5px_15px_rgba(255,144,24,0.35)]--}}
{{--                               flex items-center justify-center--}}
{{--                               transition-all duration-200">--}}

{{--                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="size-6.5 fill-white">--}}
{{--                        <g>--}}
{{--                            <path d="M3.179 5.998a1.005 1.005 0 0 0-1.408.132L.494 7.669a1.004 1.004 0 0 0 .131 1.407l7.888 6.542-3.807-8.354-1.527-1.266zm3.834-3.315l-1.82.829a1.005 1.005 0 0 0-.495 1.324l4.25 9.325.213-9.179-.822-1.804c-.23-.5-.826-.723-1.326-.495zm7.198.204a1.003 1.003 0 0 0-.976-1.023l-2-.046a1.003 1.003 0 0 0-1.022.976l-.239 10.243 4.19-8.167.047-1.983zm4.98.95l-1.779-.913a1.005 1.005 0 0 0-1.347.434L9.674 15.814a1.004 1.004 0 0 0 .434 1.347l1.779.913a1.003 1.003 0 0 0 1.346-.433l6.391-12.456a1.005 1.005 0 0 0-.433-1.348zm-6.392 12.456a1 1 0 1 1-1.78-.911 1 1 0 0 1 1.78.911z"></path>--}}
{{--                        </g>--}}
{{--                    </svg>--}}

{{--                    </div>--}}

{{--                    <span class="text-[10px] font-bold group-hover:text-[#342d64] transaition-all duration-300 @if(Route::is('leitnary.userLeitnary')) text-[#342d64] @else text-slate-400 @endif">--}}
{{--                        لایتنر--}}
{{--                    </span>--}}

{{--                </div>--}}


                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="size-6.5 ">
                        <g>
                            <path d="M3.179 5.998a1.005 1.005 0 0 0-1.408.132L.494 7.669a1.004 1.004 0 0 0 .131 1.407l7.888 6.542-3.807-8.354-1.527-1.266zm3.834-3.315l-1.82.829a1.005 1.005 0 0 0-.495 1.324l4.25 9.325.213-9.179-.822-1.804c-.23-.5-.826-.723-1.326-.495zm7.198.204a1.003 1.003 0 0 0-.976-1.023l-2-.046a1.003 1.003 0 0 0-1.022.976l-.239 10.243 4.19-8.167.047-1.983zm4.98.95l-1.779-.913a1.005 1.005 0 0 0-1.347.434L9.674 15.814a1.004 1.004 0 0 0 .434 1.347l1.779.913a1.003 1.003 0 0 0 1.346-.433l6.391-12.456a1.005 1.005 0 0 0-.433-1.348zm-6.392 12.456a1 1 0 1 1-1.78-.911 1 1 0 0 1 1.78.911z"></path>
                        </g>
                    </svg>

                <span class="text-[10px] font-bold group-hover:text-[#342d64] transaition-all duration-300 @if(Route::is('leitnary.userLeitnary')) text-[#342d64] @else text-slate-400 @endif">
                        لایتنر
                    </span>

            </a>


            {{-- سفارشات --}}
            <div class="flex-1 h-[58px] flex flex-col items-center justify-center gap-1.5
                        cursor-pointer relative rounded-2xl
                        transition-all duration-200 ease-out
                        focus:bg-slate-300 focus:scale-95"
                id="orderLink">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="size-6.5">
                    <path d="M128 128a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM269.7 336c80 0 145 64.3 146.3 144H32c1.2-79.7 66.2-144 146.3-144h91.4zM224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3zm431 208c17 0 30.7-13.8 30.7-30.7C640 392.2 567.8 320 478.7 320H417.3c-4.4 0-8.8 .2-13.2 .5c11.3 9.4 21.6 19.9 30.7 31.5h43.9c71 0 128.6 57.2 129.3 128H480c0 .8 0 1.5 0 2.3c0 10.8-2.8 20.9-7.6 29.7H609.3zM432 256c61.9 0 112-50.1 112-112s-50.1-112-112-112c-24.8 0-47.7 8.1-66.3 21.7c5.2 9.8 9.3 20.3 12.4 31.2C392.3 71.9 411.2 64 432 64c44.2 0 80 35.8 80 80s-35.8 80-80 80c-25.2 0-47.6-11.6-62.3-29.8c-4.7 10.3-10.4 19.9-17 28.9C373 243.4 401 256 432 256z"/>
                </svg>

                <span class="text-[10px] font-medium text-slate-400">
                    هم بحثی
                </span>
            </div>


            {{-- داشبورد --}}
            <a href="{{route('user.profile')}}"
                id="userIcon"
                class="flex-1 h-[58px] flex flex-col items-center justify-center gap-1.5
                       relative cursor-pointer rounded-2xl
                       transition-all duration-200 ease-out
                       focus:bg-slate-300 focus:scale-95 group">

                <svg viewBox="0 0 24 24"
                    class="size-[22px] transition-transform duration-500 ease-in-out
                    focus:translate-y-1 focus:scale-90 group-hover:stroke-[#342d64] transaition-all {{ Route::is('user.profile') ? 'stroke-[#342d64]' : 'stroke-slate-600' }}"
                    fill="none"
                    stroke="black"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <rect x="3" y="3" width="8" height="8" rx="1.5" />
                    <rect x="13" y="3" width="8" height="5" rx="1.5" />
                    <rect x="13" y="10" width="8" height="11" rx="1.5" />
                    <rect x="3" y="13" width="8" height="8" rx="1.5" />
                </svg>

                <span class="text-[10px] font-bold group-hover:text-[#342d64] transaition-all duration-300 {{ Route::is('user.profile') ? 'text-[#342d64]' : 'text-slate-400' }}">
                    داشبورد
                </span>

            </a>

        </div>
    </div>
</footer>

    <script>
        const $ = (s) => document.querySelector(s);
        const fa = (n) => String(n).replace(/\d/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);

        /* ---------- Today's tasks (algorithm only; values live in the HTML) ---------- */
        const DONE_CIRCLE = ['border-[#22c55e]', 'bg-[#22c55e]'];
        const TODO_CIRCLE = ['border-[#cfd4e6]', 'bg-white', 'group-hover:border-[#22c55e]/60'];
        const DONE_CHECK = ['scale-100', 'opacity-100'];
        const TODO_CHECK = ['scale-50', 'opacity-0'];

        // 0 -> 0, 1 -> 16, 2 -> 32, 3 -> 66, 4 -> 100
        const pctFor = (done) => Math.min(100, done <= 2 ? done * 16 : 32 + (done - 2) * 34);

        function updateTasks() {
            const buttons = [...document.querySelectorAll('[data-task]')];
            const done = buttons.filter((b) => b.getAttribute('aria-pressed') === 'true').length;
            const left = buttons.length - done;
            const pct = pctFor(done);

            $('#taskRemainText').textContent = left > 0 ? fa(left) + ' فعالیت باقی مانده' : 'همه‌ی فعالیت‌ها انجام شد';
            $('#taskBar').style.width = pct + '%';
            $('#taskBarWrap').setAttribute('aria-valuenow', pct);
        }

        $('#taskList').addEventListener('click', (e) => {
            const b = e.target.closest('[data-task]');
            if (!b) return;
            const on = b.getAttribute('aria-pressed') !== 'true';
            const circle = b.querySelector('[data-circle]');
            const check = b.querySelector('[data-check]');

            b.setAttribute('aria-pressed', on);
            circle.classList.remove(...(on ? TODO_CIRCLE : DONE_CIRCLE));
            circle.classList.add(...(on ? DONE_CIRCLE : TODO_CIRCLE));
            check.classList.remove(...(on ? TODO_CHECK : DONE_CHECK));
            check.classList.add(...(on ? DONE_CHECK : TODO_CHECK));
            updateTasks();
        });

        /* ---------- Popups (content lives in the HTML; JS only opens/closes + animates) ---------- */
        const PANEL_CLOSED = ['translate-y-10', 'scale-[.98]', 'md:translate-y-6'];
        let activeModal = null;
        let lastFocus = null;

        function openModal(id) {
            const m = document.getElementById('modal-' + id);
            if (!m) return;
            lastFocus = document.activeElement;
            activeModal = m;

            m.classList.remove('invisible', 'opacity-0');
            m.setAttribute('aria-hidden', 'false');
            const panel = m.querySelector('[data-panel]');
            panel.classList.remove(...PANEL_CLOSED);
            panel.scrollTop = 0;
            document.body.classList.add('overflow-hidden');

            m.querySelectorAll('[data-width]').forEach((bar) => {
                bar.style.width = '0%';
                requestAnimationFrame(() => requestAnimationFrame(() => { bar.style.width = bar.dataset.width + '%'; }));
            });
            setTimeout(() => m.querySelector('button[data-close]').focus(), 50);
        }

        function closeModal() {
            if (!activeModal) return;
            const m = activeModal;
            m.classList.add('invisible', 'opacity-0');
            m.setAttribute('aria-hidden', 'true');
            m.querySelector('[data-panel]').classList.add(...PANEL_CLOSED);
            document.body.classList.remove('overflow-hidden');
            activeModal = null;
            if (lastFocus) lastFocus.focus();
        }

        document.addEventListener('click', (e) => {
            const opener = e.target.closest('[data-open]');
            if (opener) return openModal(opener.dataset.open);
            const closer = e.target.closest('[data-close]');
            if (closer && !closer.disabled) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });

        /* ---------- Entrance ---------- */
        window.addEventListener('load', () => {
            document.querySelectorAll('[data-reveal]').forEach((el, i) => {
                setTimeout(() => el.classList.remove('translate-y-4', 'opacity-0'), 120 + i * 140);
            });
        });
    </script>
</body>



</html>