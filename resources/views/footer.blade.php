<style>
    .popup-list {
        touch-action: pan-y;
        transform: translateY(0);
        transition: transform 0.3s ease;
        will-change: transform;
        overscroll-behavior: contain;
    }
    .popup-logincourse {
        touch-action: pan-y;
        transform: translateY(0);
        transition: transform 0.3s ease;
        will-change: transform;
        overscroll-behavior: contain;
    }
</style>
<div class="fixed -top-3 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out" id="footermessage"></div>
@if(session('message'))
<div class="fixed top-10 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out">
    <div class="bg-white rounded-md flex items-center justify-center shadow-md">
        <div class="p-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-gray-800 cursor-pointer" onclick="closeMessage()" viewBox="0 0 384 512">
                <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
            </svg>
        </div>
        <span class="text-sm text-red-500 py-3 pl-3 pr-0 inline-block">{{ session('message') }}</span>
    </div>
</div>
@endif
<footer dir="rtl"
    class="mobile-bottom-nav fixed -bottom-1 left-0 w-full z-[999]
           px-3 pb-[calc(10px+env(safe-area-inset-bottom))]">

    <div class="relative max-w-[520px] mx-auto">

        <div
            class="relative h-[60px] bg-white rounded-[24px]
                   border border-slate-100
                   shadow-[0_-5px_35px_rgba(20,32,51,0.12)]
                   flex items-center justify-around px-2">

            {{-- خانه --}}
            <a href="{{ route('home') }}" id="homeIcon"
                class="flex-1 h-[58px] flex flex-col items-center justify-center gap-[2px]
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
            <div onclick="course('open')" class="flex-1 h-[58px] flex flex-col items-center justify-center gap-1
                       cursor-pointer rounded-2xl transition-all duration-200 ease-out
                       focus:bg-slate-300 focus:scale-95 group">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="size-6.5 @if(Route::is('course.listcourseuser')) fill-[#342d64] @else fill-[#94A3B8] @endif group-hover:fill-[#342d64] transaition-all duration-300">
                <path d="M320 80c2.5 0 5 .4 7.4 1.3l218 78.7-218 78.7c-2.4 .9-4.9 1.3-7.4 1.3s-5-.4-7.4-1.3L184.9 192.6l140.8-52.8c8.3-3.1 12.5-12.3 9.4-20.6s-12.3-12.5-20.6-9.4L154.9 169.6c-5.2 2-10.3 4.2-15.3 6.6L94.7 160l218-78.7c2.4-.9 4.9-1.3 7.4-1.3zM15.8 182.6l77.4 27.9c-27.2 28.7-43.7 66.7-45.1 107.7c-.1 .6-.1 1.2-.1 1.8c0 28.4-10.8 57.8-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7c-3.2-14-7.5-28.3-13.4-41.5c1.9-37 19.2-70.9 46.7-94.2l169.5 61.2c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 182.6c9.5-3.4 15.8-12.5 15.8-22.6s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32s-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6zm480.8 80l-46.5 16.8 12.7 120.5c-4.8 3.5-12.8 8-24.6 12.6C410 423.6 368 432 320 432s-90-8.4-118.3-19.4c-11.8-4.6-19.8-9.2-24.6-12.6l12.7-120.5-46.5-16.8L128 408c0 35.3 86 72 192 72s192-36.7 192-72L496.7 262.6zM467.4 396a.7 .7 0 1 0 -1.2-.7 .7 .7 0 1 0 1.2 .7zm-294.8 0a.7 .7 0 1 0 1.2-.6 .7 .7 0 1 0 -1.2 .6z"/>
            </svg>

                <span class="text-[10px] font-medium group-hover:text-[#342d64] transaition-all duration-300 {{ Route::is('listcourseuser') ? 'text-[#342d64]' : 'text-slate-400' }}">
                    دوره ها
                </span>
            </div>


            {{-- اسکنر مرکزی --}}
            <a href="{{route('leitnary.userLeitnary')}}" class="flex-1 h-[58px] flex justify-center items-center relative cursor-pointer
                        rounded-full transition-all duration-200 ease-out
                        focus:bg-slate-300 focus:scale-95 group flex-col gap-[2px]"
                onclick="scanQr('open')">

{{--                <div id="qrIcon"--}}
{{--                    class="absolute -top-4 flex flex-col items-center gap-1">--}}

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


                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="size-6.5 fill-[#94A3B8] group-hover:fill-[#342d64] transaition-all duration-300">
                        <g>
                            <path d="M3.179 5.998a1.005 1.005 0 0 0-1.408.132L.494 7.669a1.004 1.004 0 0 0 .131 1.407l7.888 6.542-3.807-8.354-1.527-1.266zm3.834-3.315l-1.82.829a1.005 1.005 0 0 0-.495 1.324l4.25 9.325.213-9.179-.822-1.804c-.23-.5-.826-.723-1.326-.495zm7.198.204a1.003 1.003 0 0 0-.976-1.023l-2-.046a1.003 1.003 0 0 0-1.022.976l-.239 10.243 4.19-8.167.047-1.983zm4.98.95l-1.779-.913a1.005 1.005 0 0 0-1.347.434L9.674 15.814a1.004 1.004 0 0 0 .434 1.347l1.779.913a1.003 1.003 0 0 0 1.346-.433l6.391-12.456a1.005 1.005 0 0 0-.433-1.348zm-6.392 12.456a1 1 0 1 1-1.78-.911 1 1 0 0 1 1.78.911z"></path>
                        </g>
                    </svg>

                <span class="text-[10px] font-bold group-hover:text-[#342d64] transaition-all duration-300 @if(Route::is('leitnary.userLeitnary')) text-[#342d64] @else text-slate-400 @endif">
                        لایتنر
                    </span>

            </a>


            {{-- سفارشات --}}
            <div class="flex-1 h-[58px] flex flex-col items-center justify-center gap-[2px]
                        cursor-pointer relative rounded-2xl
                        transition-all duration-200 ease-out
                        focus:bg-slate-300 focus:scale-95"
                id="orderLink">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="size-6.5 fill-[#94A3B8]">
                    <path d="M128 128a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM269.7 336c80 0 145 64.3 146.3 144H32c1.2-79.7 66.2-144 146.3-144h91.4zM224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3zm431 208c17 0 30.7-13.8 30.7-30.7C640 392.2 567.8 320 478.7 320H417.3c-4.4 0-8.8 .2-13.2 .5c11.3 9.4 21.6 19.9 30.7 31.5h43.9c71 0 128.6 57.2 129.3 128H480c0 .8 0 1.5 0 2.3c0 10.8-2.8 20.9-7.6 29.7H609.3zM432 256c61.9 0 112-50.1 112-112s-50.1-112-112-112c-24.8 0-47.7 8.1-66.3 21.7c5.2 9.8 9.3 20.3 12.4 31.2C392.3 71.9 411.2 64 432 64c44.2 0 80 35.8 80 80s-35.8 80-80 80c-25.2 0-47.6-11.6-62.3-29.8c-4.7 10.3-10.4 19.9-17 28.9C373 243.4 401 256 432 256z"/>
                </svg>

                <span class="text-[10px] font-medium text-slate-400">
                    هم بحثی
                </span>
            </div>


            {{-- داشبورد --}}
            <a href="{{route('user.profile')}}"
                id="userIcon"
                class="flex-1 h-[58px] flex flex-col items-center justify-center gap-[2px]
                       relative cursor-pointer rounded-2xl
                       transition-all duration-200 ease-out
                       focus:bg-slate-300 focus:scale-95 group">

                <svg viewBox="0 0 24 24"
                    class="size-[22px] transition-transform duration-500 ease-in-out
                    focus:translate-y-1 focus:scale-90 group-hover:stroke-[#342d64] transaition-all {{ Route::is('user.profile') ? 'stroke-[#342d64]' : 'stroke-[#94A3B8]' }}"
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




<div id="coursepopup" data-modal role="dialog" aria-modal="true"
    aria-labelledby="mTitle-1" aria-hidden="true"
    class="invisible fixed inset-0 z-50 flex items-end justify-center opacity-0 transition-[opacity,visibility] duration-300 md:items-center md:p-8 ">

    <!-- Backdrop -->
    <div data-close onclick="course('close')"
        class="absolute inset-0 bg-[#1b2559]/45 backdrop-blur-[4px]">
    </div>

    <!-- Main Panel -->
    <div data-panel
        class="relative flex popup-list max-h-[76vh] min-h-[75vh] w-full max-w-[460px] translate-y-10 pb-20 scale-[.98] flex-col overflow-hidden rounded-t-[32px] bg-[#f8f9fd] shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[32px]">

        <!-- Drag Handle -->
        <div class="absolute left-1/2 top-3 z-20 h-1.5 w-12 -translate-x-1/2 rounded-full bg-[#dfe2ef] md:hidden">
        </div>

        <!-- Close Button -->
        <button type="button" data-close onclick="course('close')"
            aria-label="بستن"
            class="absolute left-4 top-5 z-30 grid h-9 w-9 place-items-center rounded-full bg-white text-[#4d5580] shadow-sm transition duration-300 hover:rotate-90 hover:bg-[#eef0fa] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">

            <svg class="h-4 w-4 md:h-5 md:w-5"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round">
                <path d="M6 6l12 12M18 6 6 18"/>
            </svg>
        </button>


        <!-- Header -->
        <div class="relative shrink-0 overflow-hidden bg-white px-5 pb-5 pt-12 md:px-7 md:pt-9">

            <!-- Decorative Background -->
            <div class="absolute -left-12 -top-16 h-40 w-40 rounded-full bg-[#eef0ff] blur-2xl">
            </div>

            <div class="relative flex items-center gap-4">

                <!-- Icon -->
                <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-[#eef0ff] text-[#344078] md:h-16 md:w-16">

                    <svg class="h-7 w-7 md:h-8 md:w-8"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 3 8l9 5 9-5-9-5Z"/>
                        <path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>
                    </svg>

                </div>

                <!-- Title -->
                <div class="min-w-0 flex-1">
                    <h3 id="mTitle-1"
                        class="text-[20px] font-black text-[#1d2757] md:text-[24px]">
                        دوره‌های آموزشی
                    </h3>
                </div>

            </div>

        </div>

        <!-- Scrollable Courses -->
        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-2 pb-6 md:px-7 mt-3">

            <div class="space-y-3" id="courseList">
                <!-- Course 1 -->
            </div>
        </div>

    </div>
</div>

<div id="courselogin" data-modal role="dialog" aria-modal="true"
    aria-labelledby="mTitle-1" aria-hidden="true"
    class="invisible opacity-0 fixed inset-0 z-50 flex items-end justify-center transition-[opacity,visibility] duration-300 md:items-center md:p-8 ">

    <!-- Backdrop -->
    <div data-close onclick="logincourse('close')"
        class="absolute inset-0 bg-[#1b2559]/45 backdrop-blur-[4px]">
    </div>

    <!-- Main Panel -->
    <div data-panel
        class="relative flex max-h-[76vh] popup-logincourse mb-5 min-h-[75vh] overflow-y-auto w-full max-w-[460px] translate-y-10 pb-20 scale-[.98] flex-col overflow-hidden rounded-t-[32px] bg-[#f8f9fd] shadow-[0_-20px_60px_rgba(40,50,140,.25)] transition-all duration-300 ease-out md:max-w-[560px] md:rounded-[32px]">

        <!-- Drag Handle -->
        <div class="absolute left-1/2 top-3 z-20 h-1.5 w-12 -translate-x-1/2 rounded-full bg-[#dfe2ef] md:hidden">
        </div>

        <!-- Close Button -->
        <button type="button" data-close onclick="logincourse('close')"
            aria-label="بستن"
            class="absolute left-4 top-5 z-30 grid h-9 w-9 place-items-center rounded-full bg-white text-[#4d5580] shadow-sm transition duration-300 hover:rotate-90 hover:bg-[#eef0fa] active:scale-90 md:left-6 md:top-6 md:h-11 md:w-11">

            <svg class="h-4 w-4 md:h-5 md:w-5"
                viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round">
                <path d="M6 6l12 12M18 6 6 18"/>
            </svg>
        </button>


        <!-- Header -->
        <div class="relative shrink-0 overflow-hidden bg-white px-5 pb-5 pt-12 md:px-7 md:pt-9">

            <!-- Decorative Background -->
            <div class="absolute -left-12 -top-16 h-40 w-40 rounded-full bg-[#eef0ff] blur-2xl">
            </div>
        </div>

        <!-- Scrollable Courses -->
                <div class="max-w-4xl mx-auto space-y-6">

            <!-- عنوان صفحه -->
            <div class="text-center mb-3 mt-3">
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">
                    ثبت‌نام در دوره جامع
                </h1>
            </div>
            <!-- توضیحات دوره -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-6 flex flex-col">
                <div class="text-gray-600 text-sm leading-8 flex flex-col">
                    <span>
                    ما اینجا با یه روش کاملا متفاوت از اون چیزی که تا حالا دیدین میریم جلو، ویس زیر رو گوش کنید 
                    </span>
                </div>
                <audio controls class="w-full h-12 mt-3">
                    <source src="{{asset('assets/image/voisce/Mobile Ringtones 01 [SevilMusic].mp3')}}" type="audio/mpeg">
                    مرورگر شما از پخش صوت پشتیبانی نمی‌کند.
                </audio>
            </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-7">

                    <div class="flex items-center justify-center gap-3 mb-6 w-full">
                        <div>
                            <h2 class="font-bold text-gray-800 text-lg text-center">فرم ثبت‌نام</h2>
                            <p class="text-xs text-gray-400 mt-1">اطلاعات خود را وارد کنید.</p>
                        </div>
                    </div>

                    <form action="{{ route('transaction.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        <!-- شماره موبایل -->
                        @csrf
                        <input type="hidden" name="course_id" id="generalcourse_id" value="">
                        <div class="relative w-full flex flex-col gap-3 @if(Auth::check()) hidden @endif">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    شماره موبایل
                                </label>
                                <div class="flex gap-3">
                                    <input type="tel" @if(Auth::check()) disabled @endif name="mobile" id="footerphoneNumber"
                                        placeholder="مثلاً 09123456789" required dir="ltr"
                                        class="flex-1 w-8/12 text-end rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#603bb1] focus:ring-2 focus:ring-purple-100" />
                                    <button type="button" @if(Auth::check()) disabled @endif onclick="footersendActivationCode(this)" id="countDown"
                                        class="bg-[#513bb1] w-3/12 hover:bg-[#4b298f] text-white font-semibold text-sm px-6 py-3 rounded-xl transition duration-200 shadow-md shadow-purple-100 whitespace-nowrap">
                                        ارسال کد 
                                    </button>
                                </div>
                            </div>
                            <!-- کد تایید -->
                            <div class="hidden" id="footerpassword">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    رمز عبور  
                                </label>
                                <input type="password" name="password" placeholder="پس ورد خود را وارد کنید"
                                    dir="ltr" id="code"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-end outline-none transition focus:border-[#603bb1] focus:ring-2 focus:ring-purple-100" />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    کد ارسال شده
                                </label>

                                <input type="text" name="verification_code" placeholder="کد تأیید پیامک شده را وارد کنید"
                                    @if(Auth::check()) disabled @endif required dir="ltr" id="code"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-end outline-none transition focus:border-[#603bb1] focus:ring-2 focus:ring-purple-100" />
                            </div>
                        </div>
                        <!-- آپلود فیش -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                بارگذاری فیش واریزی
                            </label>

                            <label
                                class="flex flex-col items-center justify-center w-full min-h-40 border-2 border-dashed border-purple-200 rounded-2xl bg-purple-50/40 hover:bg-purple-50 hover:border-[#603bb1] transition cursor-pointer p-6">

                                <span class="text-sm font-semibold text-gray-700">
                                    برای انتخاب فیش واریزی کلیک کنید
                                </span>

                                <span class="text-xs text-gray-400 mt-2">
                                    فرمت‌های مجاز: JPG، PNG و PDF
                                </span>

                                <input type="file" name="image" accept=".jpg,.jpeg,.png,.pdf" required
                                    class="hidden" />
                            </label>
                        </div>

                        <!-- دکمه ثبت -->
                        <button type="submit"
                            class="w-full bg-[#603bb1] hover:bg-[#4b298f] text-white font-bold rounded-xl py-4 transition duration-200 shadow-lg shadow-purple-100">
                            ثبت درخواست عضویت
                        </button>

                        <p class="text-center text-xs text-gray-400">
                            پس از ارسال درخواست، اطلاعات شما بررسی خواهد شد.
                        </p>

                    </form>
                </div>

            <!-- <div class="w-full flex justify-center">
                <div class="w-3/10 h-40 rounded-2xl text-center">منتظر تایید فیش واریز باشید</div>
            </div> -->


        </div>

    </div>
</div>

<script>
    let footermessage = document.getElementById('message')
    let footerphoneNumber = document.getElementById('footerphoneNumber')
    let footercode = document.getElementById('footercode')
    let footercountDown = document.getElementById('footercountDown')
    let footerpassword = document.getElementById('footerpassword')
    let courselogin =document.getElementById('courselogin')
    let coursepopup = document.getElementById('coursepopup');
    let popup = document.querySelector('.popup-list');
    let popuplogincourse = document.querySelector('.popup-logincourse');
    let courseList=document.getElementById('courseList')
    let generalcourse=document.getElementById('generalcourse_id')
    let linkapi = "{{ url('/') }}/"
    let startY = 0;
    let currentY = 0;
    let isDragging = false;
            function footersendActivationCode(el){
            el.innerHTML = "<div class='size-8 mx-auto border-2 border-white border-t-[#eb3153]/0 rounded-full animate-spin'></div>"
            if(footerphoneNumber.value == ''){
                openMessage('پر کردن همه فیلد ها الزامی است')
                setTimeout(function(){
                    closeMessage()
                }, 2000)
                el.innerHTML = 'ارسال کد'
            } else {
                
                $.ajax({
                    url: link+"api/sendActivationCode",
                    type: "POST",
                    dataType: "json",
                    data: {
                        'footerphoneNumber': footerphoneNumber.value
                    },
                    success: function(response){
                        if(!response){
                            el.innerHTML = 'ارسال کد'
                            openMessage('کاربر قبلا با این شماره ثبت نام نکرده است برای ثبت‌نام پسورد خود رو وارد کنید')
                            setTimeout(function(){
                                closeMessage()
                            }, 5000)
                            footerpassword.classList.remove('hidden')
                            footercountDown.setAttribute('onclick' , 'footersendCode(this)')
                        } else {
                            counter()
                        }
                    },
                    error: function(){
                        openMessage('خطا در دریافت داده!')
                        setTimeout(function(){
                            closeMessage()
                        }, 5000)
                    }
                })
            }
        }
        
        function footersendCode(el){
            el.innerHTML = "<div class='size-8 mx-auto border-2 border-white border-t-[#eb3153]/0 rounded-full animate-spin'></div>"
            if(footerphoneNumber.value == ''){
                openMessage('پر کردن همه فیلد ها الزامی است')
                setTimeout(function(){
                    closeMessage()
                }, 2000)
                el.innerHTML = 'ارسال کد'
            } else {
                
                $.ajax({
                    url: link+"api/sendCode",
                    type: "POST",
                    dataType: "json",
                    data: {
                        'footerphoneNumber': footerphoneNumber.value
                    },
                    success: function(response){
                        if(!response){
                            el.innerHTML = 'ارسال کد'
                            openMessage('کاربر قبلا با این شماره ثبت نام کرده است')
                            setTimeout(function(){
                                closeMessage()
                            }, 4000)
                        } else {
                            footercounter()
                        }
                    },
                    error: function(){
                        openMessage('خطا در دریافت داده!')
                        setTimeout(function(){
                            closeMessage()
                        }, 4000)
                    }
                })
            }
        }

    // باز و بسته کردن پاپ آپ
    function logincourse(door){
        if(door=='open'){
            popuplogincourse.style.transition = 'none';
            popuplogincourse.style.transform = 'translateY(0)';

            courselogin.classList.remove('invisible');
            courselogin.classList.remove('opacity-0');
            requestAnimationFrame(() => {
                popup.style.transition = 'transform 0.3s ease';
            });
            popup.style.transition = 'transform 0.3s ease';
            popup.style.transform = 'translateY(100%)';

            setTimeout(() => {
                coursepopup.classList.add('opacity-0');
                coursepopup.classList.add('invisible');
            }, 300);
        }
        if(door== 'close'){
            popuplogincourse.style.transition = 'transform 0.3s ease';
            popuplogincourse.style.transform = 'translateY(100%)';

            setTimeout(() => {
                courselogin.classList.add('opacity-0');
                courselogin.classList.add('invisible');
            }, 300);
        }
    }
    function course(door) {
        if (door === 'open') {
            $.ajax({
                url: linkapi+"api/courselit",
                type: "GET",
                dataType: "json",
                success: function(data){
                    generalcourse.value=data.generalcourse['id']
                    courseList.innerHTML=""
                    let div=document.createElement('div')
                    div.setAttribute('onclick' , 'logincourse("open")')
                    div.classList="group cursor-pointer flex items-stretch gap-3 rounded-[20px] border border-[#edf0f8] bg-white p-3 shadow-[0_3px_12px_rgba(30,40,100,.03)] transition duration-300 hover:border-[#cbd3f3] hover:shadow-[0_8px_20px_rgba(30,40,100,.07)]"
                    div.innerHTML=`
                    <div class="h-[112px] w-[112px] shrink-0 overflow-hidden rounded-[15px] bg-[#eef0f8]">
                        <img
                            src="${'{{ asset('storage/') }}/' + data.generalcourse['img']}"
                            alt="مکالمه انگلیسی"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col items-start justify-between py-1 text-right">
                        <div class="w-full">
                            <h5 class="mt-1 text-[14px] font-black leading-6 text-[#1d2757]">
                                ${data.generalcourse['title']}
                            </h5>

                            <p class="mt-1 line-clamp-2 text-[11px] leading-5 text-[#858da9]">
                                ${data.generalcourse['description']}
                            </p>
                        </div>
                        <div class="w-full flex justify-end">
                            <a href="#"
                               class="mt-2 flex items-center gap-1 text-[17px] font-extrabold text-[#344078] transition hover:text-[#22b455]">
                                مشاهده
                                <svg xmlns="http://www.w3.org/2000/svg" stroke="currentColor" viewBox="0 0 320 512" class="size-5">
                                    <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    `
                    generalcourse.value=data.generalcourse['id']
                    courseList.appendChild(div)
                    if(data.course.length!=0){
                        data.course.forEach((course)=>{
                            let coursea=document.createElement('a')
                            coursea.setAttribute('href', "{{ url('/course/single') }}/" + course['id']);
                            coursea.classList="group flex items-stretch gap-3 rounded-[20px] border border-[#edf0f8] bg-white p-3 shadow-[0_3px_12px_rgba(30,40,100,.03)] transition duration-300 hover:border-[#cbd3f3] hover:shadow-[0_8px_20px_rgba(30,40,100,.07)]"
                            coursea.innerHTML=`
                            <div class="h-[112px] w-[112px] shrink-0 overflow-hidden rounded-[15px] bg-[#eef0f8]">
                                <img
                                    src="${'{{ asset('storage/') }}/' + course['image']}"
                                    alt="مکالمه انگلیسی"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <div class="flex min-w-0 flex-1 flex-col items-start justify-between py-1 text-right">
                                <div class="w-full">
                                    <h5 class="mt-1 text-[14px] font-black leading-6 text-[#1d2757]">
                                        ${course['title']}
                                    </h5>
                                    <p class="mt-1 line-clamp-2 text-[11px] leading-5 text-[#858da9]">
                                        ${course['description']}
                                    </p>
                                </div>
                                <div class="w-full flex justify-end">
                                    <a href="#"
                                    class="mt-2 flex items-center gap-1 text-[17px] font-extrabold text-[#344078] transition hover:text-[#22b455]">
                                        مشاهده
                                        <svg xmlns="http://www.w3.org/2000/svg" stroke="currentColor" viewBox="0 0 320 512" class="size-5">
                                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            `
                            courseList.appendChild(coursea)
                        })
                    }
                },
            })
            popup.style.transition = 'none';
            popup.style.transform = 'translateY(0)';

            coursepopup.classList.remove('invisible');
            coursepopup.classList.remove('opacity-0');

            requestAnimationFrame(() => {
                popup.style.transition = 'transform 0.3s ease';
            });
        }

        if (door === 'close') {

            popup.style.transition = 'transform 0.3s ease';
            popup.style.transform = 'translateY(100%)';

            setTimeout(() => {
                coursepopup.classList.add('opacity-0');
                coursepopup.classList.add('invisible');
            }, 300);
        }
    }


    // شروع کشیدن با انگشت
    popup.addEventListener('touchstart', (e) => {
        e.preventDefault();
        startY = e.touches[0].clientY;
        currentY = 0;
        isDragging = true;

        popup.style.transition = 'none';

    }, { passive: true });


    // حرکت انگشت
    popup.addEventListener('touchmove', (e) => {

        e.preventDefault();

        if (!isDragging) return;

        const moveY = e.touches[0].clientY - startY;

        if (moveY > 0) {

            currentY = moveY;

            popup.style.transform = `translateY(${moveY}px)`;
        }

    }, { passive: true });


    // رها کردن انگشت
    popup.addEventListener('touchend', () => {

        // e.preventDefault()

        if (!isDragging) return;

        isDragging = false;

        popup.style.transition = 'transform 0.3s ease';
        if (currentY > 50) {

            course('close');

        } else {

            popup.style.transform = 'translateY(0)';
        }

        currentY = 0;

    });


    // بازگشت به حالت اولیه در صورت لغو لمس
    popup.addEventListener('touchcancel', () => {

        isDragging = false;
        currentY = 0;

        popup.style.transition = 'transform 0.3s ease';
        popup.style.transform = 'translateY(0)';

    });

    // شروع کشیدن با انگشت
    popuplogincourse.addEventListener('touchstart', (e) => {
        e.preventDefault();
        startY = e.touches[0].clientY;
        currentY = 0;
        isDragging = true;

        popup.style.transition = 'none';

    }, { passive: true });


    // حرکت انگشت
    popuplogincourse.addEventListener('touchmove', (e) => {

        e.preventDefault();

        if (!isDragging) return;

        const moveY = e.touches[0].clientY - startY;

        if (moveY > 0) {

            currentY = moveY;

            popuplogincourse.style.transform = `translateY(${moveY}px)`;
        }

    }, { passive: true });


    // رها کردن انگشت
    popuplogincourse.addEventListener('touchend', () => {

        // e.preventDefault();

        if (!isDragging) return;

        isDragging = false;

        popuplogincourse.style.transition = 'transform 0.3s ease';

        if (currentY > 50) {

            logincourse('close');

        } else {

            popuplogincourse.style.transform = 'translateY(0)';
        }

        currentY = 0;

    });


    // بازگشت به حالت اولیه در صورت لغو لمس
    popuplogincourse.addEventListener('touchcancel', () => {

        isDragging = false;
        currentY = 0;

        popuplogincourse.style.transition = 'transform 0.3s ease';
        popuplogincourse.style.transform = 'translateY(0)';

    });



    (function() {
        // ========== مدیریت سایدبار در موبایل ==========
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const openBtn = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');

        function openSidebar() {
            sidebar.classList.add('translate-x-0');
            sidebar.classList.remove('translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        }
        if (openBtn) openBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);

        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                if (sidebar.classList.contains('translate-x-0') && !sidebar.classList.contains('lg:translate-x-0')) {
                    sidebar.classList.remove('translate-x-0');
                    sidebar.classList.add('translate-x-full');
                }
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
            }
        });

        // ========== مدیریت دراپ‌داون‌های منو (دوره‌ها، فصل‌ها، درس‌ها) ==========
        const dropdownTriggers = document.querySelectorAll('.dropdown-trigger');

        dropdownTriggers.forEach(trigger => {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                // بستن سایر دراپ‌داون‌ها (اختیاری)
                // این کار باعث می‌شود فقط یکی باز بماند. برای تجربه بهتر می‌توانید آن را فعال کنید.
                // اما بنا بر نیاز کاربر، معمولاً بهتر است همزمان چند تا باز باشند. ما هر کدام را مستقل می‌کنیم.

                const parentItem = this.closest('.dropdown-item');
                const menuD = parentItem.querySelector('.dropdown-menu');
                const chevron = this.querySelector('.chevron');

                if (menuD.classList.contains('hidden')) {
                    menuD.classList.remove('hidden');
                    chevron.classList.add('rotate-180');
                } else {
                    menuD.classList.add('hidden');
                    chevron.classList.remove('rotate-180');
                }
            });
        });

        // جلوگیری از بسته شدن وقتی روی لینک‌های زیرمنو کلیک می‌شود
        document.querySelectorAll('.dropdown-menu a').forEach(link => {
            link.addEventListener('click', (e) => {
                // اجازه می‌دهد لینک کار کند، ولی سایدبار در موبایل بسته نمی‌شود
                // در صورت نیاز می‌توانید کد اضافه کنید
                console.log('رفتن به:', link.innerText);
            });
        });
    })();
            function openMessage(content){
            footermessage.innerHTML = ''
            let element = document.createElement('div')
            element.classList = 'bg-white rounded-md flex items-center justify-center shadow-md'
            element.innerHTML = `
            <div class="p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-gray-800 cursor-pointer" onclick="closeMessage()" viewBox="0 0 384 512">
                    <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                </svg>
            </div>
            <span class="text-sm text-red-500 py-3 pl-3 pr-0 inline-block">${content}</span>`
            footermessage.appendChild(element)
            footermessage.classList.remove('-top-3')
            footermessage.classList.remove('invisible')
            footermessage.classList.remove('opacity-0')
            footermessage.classList.add('top-10')
        }
        function closeMessage(){
            footermessage.classList.remove('top-10')
            footermessage.classList.add('-top-5')
            footermessage.classList.add('invisible')
            footermessage.classList.add('opacity-0')
        }
            function footercounter() {
            let footerphoneNumber = document.getElementById('footerphoneNumber')
            footercountDown.classList.add('cursor-no-drop')
            footercountDown.classList.remove('cursor-pointer')
            footercountDown.classList.remove('hover:bg-purple-500')
            footercountDown.classList.add('hover:bg-purple-500/50')
            footercountDown.classList.remove('bg-purple-500')
            footercountDown.classList.add('bg-purple-500/50')
            footercountDown.setAttribute('disabled', true)
            footercountDown.setAttribute('dir', 'ltr')
            let count = 120
            let result = setInterval(() => {
                let minute = Math.floor(count / 60)
                let seconds = count % 60
                count -= 1
                if (count < 0) {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}"
                        }
                    })
                    $.ajax({
                        url: link+'api/removeActivationCode',
                        type: "POST",
                        dataType: "json",
                        data: {
                            'footerphoneNumber': footerphoneNumber.value
                        },
                        success: function(data) {
                            // console.log(data)
                            footercountDown.classList.remove('cursor-no-drop')
                            footercountDown.classList.add('bg-purple-500')
                            footercountDown.classList.remove('bg-purple-500/50')
                            footercountDown.classList.add('cursor-pointer')
                            footercountDown.classList.add('hover:bg-purple-500')
                            footercountDown.classList.remove('hover:bg-purple-500/50')
                            footercountDown.removeAttribute('disabled')
                            footercountDown.removeAttribute('dir')
                            footercountDown.innerText = "ارسال مجدد"
                        },
                        error: function() {
                            openMessage('خطا در دریافت اطلاعات')
                            setTimeout(function(){
                                closeMessage()
                            }, 2000)
                        }
                    })
                    clearInterval(result)
                }
                footercountDown.innerText = minute.toString().padStart(2, "0") + " : " + seconds.toString().padStart(2,
                    "0");
            }, 1000)
        }
</script>