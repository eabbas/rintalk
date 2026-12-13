@extends('welcome')
@section('title', "سینگل دوره جامع")
@section('content')
<div class="fixed -top-3 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out" id="message"></div>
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

    <div dir="rtl" class="w-full min-h-screen bg-[#f3f3f3] md:p-8 font-[Vazirmatn] mb-25">

        <div class="max-w-4xl mx-auto space-y-6">

            <!-- عنوان صفحه -->
            <div class="text-center mb-8">
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-800">
                    ثبت‌نام در دوره جامع
                </h1>
                <div class="w-20 h-1 bg-[#603bb1] rounded-full mx-auto mt-4"></div>
                <p class="text-gray-500 text-sm mt-4">
                    برای ثبت‌نام در دوره، ابتدا توضیحات را مطالعه کرده و سپس فرم زیر را تکمیل کنید.
                </p>
            </div>

            <!-- توضیحات دوره -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-6 flex flex-col">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center text-[#603bb1]">
                        <span class="text-xl">📚</span>
                    </div>
                    <h2 class="font-bold text-gray-800 text-lg">توضیحات ثبت‌نام</h2>
                </div>
                <div class="text-gray-600 text-sm leading-8 flex flex-col">
                    <span>
                        سلام، خوشحالیم که تصمیم گرفتی زبان یاد بگیری
                    </span>
                    <span>
                        ما اینجا روش‌های مرسوم رو کنار گذاشتیم و به شیوه متفاوتی میخوایم شما رو به نتیجه برسونیم
                    </span>
                    <span>
                        اینجا خبری از گرامر خشک و فقط حفظ لغت نیست
                    </span>
                    <span>
                        اینجا گوش میدی، تمرین میکنی، ارتباط برقرار میکنی و در نتیجه انگلیسی رو وارد جریان زندگیت میکنی و روزانه
                    </span>
                    <span>
                        ازش استفاده میکنی
                    </span>
                    <span>
                        حالا فایل صوتی زیر رو گوش بده و بعدش شروع کن. شما برای بررسی ارسال خواهد شد.
                    </span>
                </div>
                <audio controls class="w-full h-12 mt-3">
                    <source src="{{asset('assets/image/voisce/Mobile Ringtones 01 [SevilMusic].mp3')}}" type="audio/mpeg">
                    مرورگر شما از پخش صوت پشتیبانی نمی‌کند.
                </audio>
            </div>

            <!-- فرم ثبت نام -->
            @if(count($transaction)==0)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-7">

                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center">
                            <span class="text-xl">📝</span>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800 text-lg">فرم ثبت‌نام</h2>
                            <p class="text-xs text-gray-400 mt-1">اطلاعات خود را وارد کنید.</p>
                        </div>
                    </div>

                    <form action="{{ route('transaction.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        <!-- شماره موبایل -->
                        @csrf
                        <input type="hidden" name="course_id" value="{{$generalcourse->id}}">
                        <div class="relative w-full flex flex-col gap-3">
                            <div class="absolute w-full h-full bg-white/50 top-0 @if(!Auth::check()) hidden @endif block"></div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    شماره موبایل
                                </label>

                                <div class="flex flex-col sm:flex-row gap-3">
                                    <input type="tel" @if(Auth::check()) disabled @endif name="mobile" id="phoneNumber"
                                        placeholder="مثلاً 09123456789" required dir="ltr"
                                        class="flex-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm outline-none transition focus:border-[#603bb1] focus:ring-2 focus:ring-purple-100" />

                                    <button type="button" @if(Auth::check()) disabled @endif onclick="sendActivationCode(this)" id="countDown"
                                        class="bg-[#603bb1] hover:bg-[#4b298f] text-white font-semibold text-sm px-6 py-3 rounded-xl transition duration-200 shadow-md shadow-purple-100 whitespace-nowrap">
                                        ارسال کد 
                                    </button>
                                </div>
                            </div>

                            <!-- کد تایید -->
                            <div class="hidden" id="password">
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
                        <div class="w-full flex items-center justify-center gap-5">
                            <div class="flex flex-col gap-1 cursor-pointer" onclick="loginform('login')">
                                <span>ورود</span>
                                <div class="w-full h-[2px] bg-[#603bb1] rounded-xl" id="login"></div>
                            </div>
                            <div class="flex flex-col gap-1 cursor-pointer" onclick="loginform('signup')">
                                <span>ثبت نام</span>
                                <div class="w-full h-[2px] bg-[#603bb1] rounded-xl hidden" id="signup"></div>
                            </div>
                        </div>
                        </div>

                        <!-- آپلود فیش -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                بارگذاری فیش واریزی
                            </label>

                            <label
                                class="flex flex-col items-center justify-center w-full min-h-40 border-2 border-dashed border-purple-200 rounded-2xl bg-purple-50/40 hover:bg-purple-50 hover:border-[#603bb1] transition cursor-pointer p-6">

                                <span class="text-3xl mb-3">📤</span>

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
            @else
            <div class="w-full flex justify-center">
                <div class="w-3/10 h-40 rounded-2xl text-center">منتظر تایید فیش واریز باشید</div>
            </div>
            @endif
        </div>
    </div>
    <script>
        let link = "{{ url('/') }}/"
        let message = document.getElementById('message')
        let phoneNumber = document.getElementById('phoneNumber')
        let code = document.getElementById('code')
        let countDown = document.getElementById('countDown')
        function sendActivationCode(el){
            el.innerHTML = "<div class='size-8 mx-auto border-2 border-white border-t-[#eb3153]/0 rounded-full animate-spin'></div>"
            if(phoneNumber.value == ''){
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
                        'phoneNumber': phoneNumber.value
                    },
                    success: function(response){
                        if(!response){
                            el.innerHTML = 'ارسال کد'
                            openMessage('کاربر قبلا با این شماره ثبت نام نکرده است')
                            setTimeout(function(){
                                closeMessage()
                            }, 2000)
                        } else {
                            counter()
                        }
                    },
                    error: function(){
                        openMessage('خطا در دریافت داده!')
                        setTimeout(function(){
                            closeMessage()
                        }, 2000)
                    }
                })
            }
        }
        function sendCode(el){
            el.innerHTML = "<div class='size-8 mx-auto border-2 border-white border-t-[#eb3153]/0 rounded-full animate-spin'></div>"
            if(phoneNumber.value == ''){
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
                        'phoneNumber': phoneNumber.value
                    },
                    success: function(response){
                        if(!response){
                            el.innerHTML = 'ارسال کد'
                            openMessage('کاربر قبلا با این شماره ثبت نام کرده است')
                            setTimeout(function(){
                                closeMessage()
                            }, 2000)
                        } else {
                            counter()
                        }
                    },
                    error: function(){
                        openMessage('خطا در دریافت داده!')
                        setTimeout(function(){
                            closeMessage()
                        }, 2000)
                    }
                })
            }
        }
        function counter() {
            let phoneNumber = document.getElementById('phoneNumber')
            countDown.classList.add('cursor-no-drop')
            countDown.classList.remove('cursor-pointer')
            countDown.classList.remove('hover:bg-purple-500')
            countDown.classList.add('hover:bg-purple-500/50')
            countDown.classList.remove('bg-purple-500')
            countDown.classList.add('bg-purple-500/50')
            countDown.setAttribute('disabled', true)
            countDown.setAttribute('dir', 'ltr')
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
                            'phoneNumber': phoneNumber.value
                        },
                        success: function(data) {
                            // console.log(data)
                            countDown.classList.remove('cursor-no-drop')
                            countDown.classList.add('bg-purple-500')
                            countDown.classList.remove('bg-purple-500/50')
                            countDown.classList.add('cursor-pointer')
                            countDown.classList.add('hover:bg-purple-500')
                            countDown.classList.remove('hover:bg-purple-500/50')
                            countDown.removeAttribute('disabled')
                            countDown.removeAttribute('dir')
                            countDown.innerText = "ارسال مجدد"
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
                countDown.innerText = minute.toString().padStart(2, "0") + " : " + seconds.toString().padStart(2,
                    "0");
            }, 1000)
        }
        function openMessage(content){
            message.innerHTML = ''
            let element = document.createElement('div')
            element.classList = 'bg-white rounded-md flex items-center justify-center shadow-md'
            element.innerHTML = `
            <div class="p-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 fill-gray-800 cursor-pointer" onclick="closeMessage()" viewBox="0 0 384 512">
                    <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                </svg>
            </div>
            <span class="text-sm text-red-500 py-3 pl-3 pr-0 inline-block">${content}</span>`
            message.appendChild(element)
            message.classList.remove('-top-3')
            message.classList.remove('invisible')
            message.classList.remove('opacity-0')
            message.classList.add('top-10')
        }
        function closeMessage(){
            message.classList.remove('top-10')
            message.classList.add('-top-5')
            message.classList.add('invisible')
            message.classList.add('opacity-0')
        }

        let login=document.getElementById('login')
        let signup=document.getElementById('signup')
        let password=document.getElementById('password')
        function loginform(log){
            if(log=='login'){
                document.getElementById('countDown').setAttribute('onclick' , 'sendActivationCode(this)')
                password.classList.add('hidden')
                login.classList.remove('hidden')
                signup.classList.add('hidden')
            }
            if(log=='signup'){
                document.getElementById('countDown').setAttribute('onclick' , 'sendCode(this)')
                password.classList.remove('hidden')
                login.classList.add('hidden')
                signup.classList.remove('hidden')
            }

        }
    </script>
    <script src="{{ asset('assets/rules.js') }}"></script>
    </script>
@endsection