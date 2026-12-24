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

                <span class="text-[14px] font-bold group-hover:text-[#342d64] transaition-all duration-300
                    {{ Route::is('home') ? 'text-[#342d64]' : 'text-gray-600' }}">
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

                <span class="text-[14px] font-medium group-hover:text-[#342d64] transaition-all duration-300 {{ Route::is('listcourseuser') ? 'text-[#342d64]' : 'text-gray-600' }}">
                    دوره ها
                </span>
            </ش>


            {{-- اسکنر مرکزی --}}
            <a href="{{route('leitnary.userLeitnary')}}" class="flex-1 h-[58px] flex justify-center items-center relative cursor-pointer
                        rounded-full transition-all duration-200 ease-out
                        focus:bg-slate-300 focus:scale-95 group"
                onclick="scanQr('open')">

                <div id="qrIcon"
                    class="absolute -top-[27px] flex flex-col items-center gap-1.5">

                    <div
                        class="size-[54px] rounded-full
                               bg-[#342d64]
                               border-[5px] border-white
                               shadow-[0_5px_15px_rgba(255,144,24,0.35)]
                               flex items-center justify-center
                               transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="size-6.5 fill-white">
                        <g>
                            <path d="M3.179 5.998a1.005 1.005 0 0 0-1.408.132L.494 7.669a1.004 1.004 0 0 0 .131 1.407l7.888 6.542-3.807-8.354-1.527-1.266zm3.834-3.315l-1.82.829a1.005 1.005 0 0 0-.495 1.324l4.25 9.325.213-9.179-.822-1.804c-.23-.5-.826-.723-1.326-.495zm7.198.204a1.003 1.003 0 0 0-.976-1.023l-2-.046a1.003 1.003 0 0 0-1.022.976l-.239 10.243 4.19-8.167.047-1.983zm4.98.95l-1.779-.913a1.005 1.005 0 0 0-1.347.434L9.674 15.814a1.004 1.004 0 0 0 .434 1.347l1.779.913a1.003 1.003 0 0 0 1.346-.433l6.391-12.456a1.005 1.005 0 0 0-.433-1.348zm-6.392 12.456a1 1 0 1 1-1.78-.911 1 1 0 0 1 1.78.911z"></path>
                        </g>
                    </svg>

                    </div>

                    <span class="text-[14px] font-bold group-hover:text-[#342d64] transaition-all duration-300 @if(Route::is('leitnary.userLeitnary')) text-[#342d64] @else text-gray-600 @endif">
                        لایتنر
                    </span>

                </div>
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

                <span class="text-[14px] font-medium text-slate-400">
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
                    focus:translate-y-1 focus:scale-90 group-hover:stroke-[#342d64] transaition-all {{ Route::is('user.profile') ? 'stroke-[#342d64]' : 'stroke-gray-600' }}"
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

                <span class="text-[14px] font-bold group-hover:text-[#342d64] transaition-all duration-300 {{ Route::is('user.profile') ? 'text-[#342d64]' : 'text-gray-600' }}">
                    داشبورد
                </span>

            </a>

        </div>
    </div>
</footer>
<script>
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
</script>