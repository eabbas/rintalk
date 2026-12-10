@include('header')
<style>
    * {
        box-sizing: border-box;
    }

    .audio-player {

        max-width: 1200px;

        background: #07164f;
        border-radius: 20px;
        display: flex;
        align-items: center;
        /* gap:2px; */

    }

    .play-btn {
        width: 50px;
        height: 50px;
        border: none;
        border-radius: 50%;
        background: #ff8c1a;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .time {
        color: #fff;
        font-size: 16px;
        min-width: 75px;
        text-align: center;
    }

    .progress {
        flex: 1;
        height: 4px;
        appearance: none;
        background: #6973a8;
        border-radius: 50px;
    }

    .progress::-webkit-slider-thumb {
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #ff8c1a;
        cursor: pointer;
    }


    /* .waveform span{
            width:4px;
            background:#ff8c1a;
            border-radius:10px;

        } */

    .animate {
        animation: wave 1.2s infinite ease-in-out;
    }


    @media (min-width: 641px) {}

    @media (max-width: 640px) {}



    @media (max-width: 640px) {
        #waveform ::part(cursor) {
            height: 35px;
            width: 3px !important;
            /* پهنای نشانگر */
            background: #002284 !important;
            /* رنگ نشانگر */
            border-radius: 4px !important;
            /* گردی گوشه‌ها */
            opacity: 0.9 !important;
        }
    }


    @media (min-width: 641px) {

        /* ۴. استایل دادن به نشانگر موقعیت پخش */
        #waveform ::part(cursor) {
            height: 77px;
            width: 3px !important;
            /* پهنای نشانگر */
            background: #002284 !important;
            /* رنگ نشانگر */
            border-radius: 4px !important;
            /* گردی گوشه‌ها */
            opacity: 0.9 !important;
        }
    }


    @media (max-width: 640px) {
        #waveform1 ::part(cursor) {
            height: 35px;
            width: 3px !important;
            /* پهنای نشانگر */
            background: #002284 !important;
            /* رنگ نشانگر */
            border-radius: 4px !important;
            /* گردی گوشه‌ها */
            opacity: 0.9 !important;
        }
    }


    @media (min-width: 641px) {

        /* ۴. استایل دادن به نشانگر موقعیت پخش */
        #waveform1 ::part(cursor) {
            height: 77px;
            width: 3px !important;
            /* پهنای نشانگر */
            background: #002284 !important;
            /* رنگ نشانگر */
            border-radius: 4px !important;
            /* گردی گوشه‌ها */
            opacity: 0.9 !important;
        }
    }

    @media (max-width: 640px) {
        #waveform2 ::part(cursor) {
            height: 35px;
            width: 3px !important;
            /* پهنای نشانگر */
            background: #002284 !important;
            /* رنگ نشانگر */
            border-radius: 4px !important;
            /* گردی گوشه‌ها */
            opacity: 0.9 !important;
        }
    }


    @media (min-width: 641px) {

        /* ۴. استایل دادن به نشانگر موقعیت پخش */
        #waveform2 ::part(cursor) {
            height: 77px;
            width: 3px !important;
            /* پهنای نشانگر */
            background: #002284 !important;
            /* رنگ نشانگر */
            border-radius: 4px !important;
            /* گردی گوشه‌ها */
            opacity: 0.9 !important;
        }
    }

    /* ۵. استایل دادن به حاشیه یا پس‌زمینه محفظه */
    /*#waveform ::part(wrapper) {*/
    /*    background: transparent !important;*/
    /*    border: 2px solid #dfe6e9;*/
    /*    border-radius: 12px;*/
    /*}*/



    .playboxshadow {
        box-shadow: 0px 3px 15px #e5e2e2
    }

    .playsvegboxshadow {
        box-shadow: 0px 3px 15px #d0cbcb
    }

    .playsvegplayboxshadow {
        box-shadow: 0px 0px 2px 2px #002284
    }

    .boxgradeanet1 {
        background-image: linear-gradient(90deg, #5c49b6, #2e1c68);
    }

    /*  style mahdi  */
    .heder_hover_phone:hover:hover .heder_hover_items_item {
        visibility: visible;
        opacity: 1;

    }

    .heder_hover_phone:hover .heder_hover_items_rotate {
        rotate: 270deg;
    }

    .gradientereer {
        background-image: linear-gradient(90deg, rgb(128, 0, 255), rgb(255, 0, 166));


    }

    /*  style mahdi  */

    /*  style amir  */
    .mohtava_2 {
        background: linear-gradient(220deg, #2c3e50 0%, #0aacb4 100%);
    }

    .peer {
        background: linear-gradient(180deg, #2c3e50 0%, #3498db 100%);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .peer::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 90%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .peer:hover::after {
        width: 1300px;
        height: 1000px;
    }

    /* .peer:hover {
          transform: translateY(-5px);
      } */
    .peer:hover .peerr {
        transform: translateX(-20px);
    }

    .mohtava_1 {
        background: linear-gradient(140deg, #2c3e50 0%, #9b0c5d 100%);
        /* box-shadow: 0 6px 0 #2c3e50, 0 8px 10px rgba(0,0,0,0.2); */
        /* transition: all 0.1s ease; */
    }

    .mohtava_1:hover {
        transform: translateY(-5px);
        /*box-shadow: 0 4px 0 #9b0c5d, 0 6px 8px rgba(0,0,0,0.2);*/
    }

    .mohtava_2:hover {
        transform: translateY(-5px);
        /*box-shadow: 0 4px 0 #9b0c5d, 0 6px 8px rgba(0,0,0,0.2);*/
    }

    /*   .mohtava_1:active {*/
    /*       transform: translateY(2px);*/
    /*       box-shadow: 0 2px 0 #2c3e50, 0 4px 6px rgba(0,0,0,0.2);*/
    /*   }*/
    .boxgradeanet {
        background-image: linear-gradient(160deg, #342d64, #342d64);
    }
</style>
<!-- <section class="w-full flex justify-center relative mt-4 mb-1">
    <div class=" w-11/12 pt-1 rounded-lg flex items-center gap-5 justify-between">
        @foreach($story as $story)
        <div class="min-w-17 max-w-17 lg:min-w-17 lg:max-w-17 flex  flex-col gap-1 items-center pup_up_story stoey cursor-pointer pb-3" onclick="story('open' , '{{$story->path}}')">
            <div class="w-full rounded-full border-2 border-[#342d64] flex jsutfiy-center items-center p-0.5 ">
                <div class="w-full h-full rounded-full overflow-hidden flex justify-center items-center">
                    <img src="{{asset('storage/' . $story->path)}}" alt="" class="object-cover rounded-full size-15">
                </div>
            </div>
            <span class="w-full text-xs md:text-[1rem] lg:text-[1.2rem] text-nowrap text-center">{{$story->title}}</span>
        </div>
        @endforeach
    </div>
</section> -->

<!-- <section class="w-full flex justify-center">
    <div class="w-11/12 ">
        <img class="w-full min-h-44 max-h-44 lg:min-h-100 lg:max-h-100 object-cover rounded-xl" src="{{asset('assets/image/hero.webp')}}" alt="">
    </div>
</section> -->
<!-- <section class="w-full mt-3">
        <a href="{{route('course.listcourseuser')}}" class="w-full mx-auto h-14 flex justify-between items-center px-2 boxgradeanet ">
            <div class="rounded-full p-[1px] flex justify-center items-center">
                <div class="rounded-full p-1.5 flex justify-center items-center overflow-hidden">
                    <span class="text-2xl">🎓</span>
                </div>
            </div>
            <span class="text-white"> لیست دوره ها  </span>
            <div class="px-2 py-1.5 bg-[#003e8c] rounded-xl flex gap-1 justify-center items-center">
                <div class="text-[12px] text-white md:text-[1.2rem] lg:text-[1.6rem] font-bold"> دوره ها</div>
                <div class="rounded-full  bg-[#121e32] flex justify-center items-center">
                    <svg viewBox="0 -50 448 512" class="size-3 md:size-4 lg:size-6 rotate-90" fill="white">
                        <path d="M241 337c-9.4 9.4-24.6 9.4-33.9 0L47 177c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l143 143L367 143c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9L241 337z"></path>
                    </svg>
                </div>
            </div>
        </a>
    </section> -->
<!-- {{--</div>--}} -->


<div
    class="relative mx-auto w-full">
    <!-- تصویر پس‌زمینه فقط شامل عکس هدفون، کتاب و بیگ‌بن است. -->
    <img src="{{asset('assets/image/rintak_baner_bg.webp')}}" alt="هدفون، کتاب آموزش زبان انگلیسی و برج بیگ بن لندن"
        class="min-w-full max-h-55  min-h-45" />

    <!-- موج‌ها و سطوح رنگی پس‌زمینه -->
    <!-- <div
        class="pointer-events-none absolute -bottom-[19%] -left-[7%] z-[1] h-[43%] w-[63%] rounded-[50%] bg-gradient-to-r from-[#8177ff] via-[#b5adff] to-[#e4e1ff]">
    </div>
    <div
        class="pointer-events-none absolute -bottom-[15%] left-[38%] z-[1] h-[52%] w-[65%] rounded-[50%] bg-gradient-to-r from-[#fff0c5] via-[#ffd85f] to-[#ffb21d]">
    </div>
    <div
        class="pointer-events-none absolute -bottom-[5%] left-[-5%] z-[2] h-[31%] w-[61%] rounded-[50%] bg-gradient-to-r from-[#fffdfb]/95 via-[#fffdfb]/90 to-[#f5f4ff]/90">
    </div> -->

    <!-- محتوای سمت چپ؛ تمام متن‌ها و اجزا HTML هستند. -->
    <section class="w-57/100 h-full absolute top-0 left-0 text-[#17166f] flex flex-col gap-1.5 items-center pt-3">
        <div
            class="px-4 py-1 items-center justify-center rounded-full bg-gradient-to-r from-[#ff9800] to-[#ff7900] text-sm font-medium leading-none text-white">
            دوره جامع
        </div>
        <!-- <svg viewBox="0 0 100 90" class="absolute left-[70%] top-[0.5%] h-[14%] w-[10%] text-amber-400"
            fill="currentColor" aria-hidden="true">
            <path d="M18 55C25 29 34 9 45 5c8-3 12 5 8 14L31 57c-4 8-16 7-13-2Z" />
            <path d="M48 62c12-19 25-32 36-33 8-1 11 7 4 14L59 70c-7 6-17 1-11-8Z" />
            <path d="M46 79c18-6 34-7 42-1 6 5 3 12-6 12l-34-2c-8-1-10-7-2-9Z" opacity=".35" />
        </svg> -->

        <h1
            class="w-full whitespace-nowrap text-center text-[33px] leading-8 font-bold tracking-tight text-[#17166f]">
            زبان انگلیسی</h1>

        <div
            class="px-2.5 py-0.5 flex items-center justify-center rounded-full bg-[#e8e7ff]/95 text-center text-[10px] font-bold text-[#17166f]">
            یادگیری زبان، به شیوه‌ای متفاوت!
        </div>
        <!-- <div class="absolute left-[28%] top-[60%] h-[1.2%] w-[38%] -rotate-1 rounded-full bg-amber-300/80"></div> -->
        <!-- <div class="absolute left-[34%] top-[62%] h-[.8%] w-[30%] rotate-2 rounded-full bg-amber-300/70"></div> -->

        <a href="#"
            class="px-2.5 py-1.5 flex items-center justify-center gap-1 rounded-full bg-gradient-to-r from-[#3e159c] to-[#32108b] text-[11px] font-medium leading-none text-white shadow-lg">
            <span>شروع کنید</span>
            <svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="4"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
        </a>

        <div id="features" class="w-90/100 flex justify-between items-center gap-1 text-[#17166f] mb-5 text-[6px] mt-1">
            <div class="flex flex-col items-center justify-start gap-1 text-center">
               
                <svg viewBox="0 0 48 48" class="size-3 text-[#32149a]" fill="none" stroke="currentColor"
                    stroke-width="5" aria-hidden="true">
                    <circle cx="24" cy="24" r="19" />
                    <path d="m20 15 13 9-13 9V15Z" stroke-linejoin="round" />
                </svg>
                <span class="whitespace-nowrap font-bold leading-none">آموزش تعاملی</span>
            </div>
            <span class="min-w-[1px] max-w-[1px] h-3.5 bg-[#786be8] rounded-full"></span>
            <div class="flex flex-col items-center justify-start gap-1 text-center">
                
                <svg viewBox="0 0 48 48" class="size-3 text-[#32149a]" fill="none" stroke="currentColor"
                    stroke-width="5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 41h37" />
                    <path d="M10 35V25h8v10M22 35V17h8v18M34 35V9h8v26" />
                    <path d="m8 17 12-7 9 3 11-9M34 4h6v6" />
                </svg>
                <span class="whitespace-nowrap font-bold leading-none">پیشرفت مرحله‌ای</span>
            </div>
            <span class="min-w-[1px] max-w-[1px] h-3.5 bg-[#786be8] rounded-full"></span>
            <div class="flex flex-col items-center justify-start gap-1 text-center">
                
                <svg viewBox="0 0 48 48" class="size-3 text-[#32149a]" fill="none" stroke="currentColor"
                    stroke-width="5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 26v-5a16 16 0 0 1 32 0v5" />
                    <rect x="5" y="23" width="8" height="14" rx="4" />
                    <rect x="35" y="23" width="8" height="14" rx="4" />
                    <path d="M39 37c-2 5-7 7-14 7h-3" />
                    <rect x="18" y="41" width="7" height="4" rx="2" />
                </svg>
                <span class="whitespace-nowrap font-bold leading-none">پشتیبانی و مشاوره</span>
            </div>
            <span class="min-w-[1px] max-w-[1px] h-3.5 bg-[#786be8] rounded-full"></span>
            <div class="flex flex-col items-center justify-start gap-1 text-center">
                <svg viewBox="0 0 48 48" class="size-3 text-[#32149a]" fill="none" stroke="currentColor"
                    stroke-width="5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M24 4 42 11v12c0 11-7 17-18 21C13 40 6 34 6 23V11L24 4Z" />
                    <path d="m15 24 6 6 12-13" />
                </svg>
                <span class="whitespace-nowrap font-bold leading-none">گواهینامه معتبر</span>
            </div>
            <!-- <div class="flex flex-col items-center justify-start gap-[7%] border-l border-[#786be8] text-center">
                <svg viewBox="0 0 48 48" class="h-[54%] w-[19%] text-[#32149a]" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 26v-5a16 16 0 0 1 32 0v5" />
                    <rect x="5" y="23" width="8" height="14" rx="4" />
                    <rect x="35" y="23" width="8" height="14" rx="4" />
                    <path d="M39 37c-2 5-7 7-14 7h-3" />
                    <rect x="18" y="41" width="7" height="4" rx="2" />
                </svg>
                <span class="whitespace-nowrap font-bold leading-none">پشتیبانی و مشاوره</span>
            </div>
            <div class="flex flex-col items-center justify-start gap-[7%] border-l border-[#786be8] text-center">
                <svg viewBox="0 0 48 48" class="h-[54%] w-[19%] text-[#32149a]" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 41h37" />
                    <path d="M10 35V25h8v10M22 35V17h8v18M34 35V9h8v26" />
                    <path d="m8 17 12-7 9 3 11-9M34 4h6v6" />
                </svg>
                <span class="whitespace-nowrap font-bold leading-none">پیشرفت مرحله‌ای</span>
            </div>
            <div class="flex flex-col items-center justify-start gap-[7%] text-center">
                <svg viewBox="0 0 48 48" class="h-[54%] w-[19%] text-[#32149a]" fill="none" stroke="currentColor"
                    stroke-width="2" aria-hidden="true">
                    <circle cx="24" cy="24" r="19" />
                    <path d="m20 15 13 9-13 9V15Z" stroke-linejoin="round" />
                </svg>
                <span class="whitespace-nowrap font-bold leading-none">آموزش تعاملی</span>
            </div> -->
        </div>
    </section>
</div>



<div class="fixed top-0 w-full h-dvh flex justify-center items-center opacity-0 invisible transition-all duration-300 z-2" id="popupstory">
    <div class="w-full h-full bg-black/30 cursor-pointer" onclick="story('clos')"></div>
    <div class="w-6/12 absolute md:h-100 lg:h-150">
        <img class="w-full h-full rounded-3xl" src="" alt="" id="imgstory">
    </div>
</div>
{{--tasc mahdi--}}

{{--tasc Amir--}}

<main class="w-full relative mx-auto md:mt-20 mb-15">



    <script>
        // imgstory=document.getElementById('imgstory')
        // popupstory.document.getElementById('popupstory')
        // function story(dor , img){
        //     if(dor=='open'){
        //         imgstory.setAttribute("src" , "{{ asset('storage/') }}/" + img)
        //         popupstory.classList.remove('opacity-0')
        //         popupstory.classList.remove('invisible')
        //     }
        //     if(dor=="clos"){
        //         popupstory.classList.add('opacity-0')
        //         popupstory.classList.add('invisible')
        //     }
        // }


        // const audio = document.getElementById("audio");
        // const playBtn = document.getElementById("playBtn");
        // const progress = document.getElementById("progress");
        // const currentTime = document.getElementById("currentTime");
        // const duration = document.getElementById("duration");

        // let wave=document.querySelector('.waveform')

        // playBtn.addEventListener("click", () => {
        //     wave.classList.toggle('animate')
        //     if(audio.paused){
        //         audio.play();
        //         playBtn.textContent = "❚❚";

        //     }else{
        //         audio.pause();
        //         playBtn.innerHTML=""
        //         let cree=document.createElement('div')
        //         cree.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="w-4" fill="white"><!--! Font Awesome Pro 6.5.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"/></svg>`
        //         playBtn.appendChild(cree)
        //     }
        // });

        // audio.addEventListener("loadedmetadata", () => {
        //     duration.textContent = formatTime(audio.duration);
        // });

        // audio.addEventListener("timeupdate", () => {
        //     currentTime.textContent = formatTime(audio.currentTime);

        //     const percent =
        //         (audio.currentTime / audio.duration) * 100;

        //     progress.value = percent || 0;
        // });

        // progress.addEventListener("input", () => {
        //     audio.currentTime =
        //         (progress.value / 100) * audio.duration;
        // });

        // audio.addEventListener("ended", () => {
        //     playBtn.textContent = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--! Font Awesome Pro 6.5.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. --><path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"/></svg>`
        // });

        // function formatTime(seconds){
        //     const mins = Math.floor(seconds / 60);
        //     const secs = Math.floor(seconds % 60);

        //     return `${String(mins).padStart(2,"0")}:${String(secs).padStart(2,"0")}`;
        // }    
    </script>
    <!-- <section class="w-full flex justify-center mt-5">
        <div class="w-11/12 flex items-center justify-end ">
            <a href="{{route('course.listcourseuser')}}" class="w-1/2 min-h-full lg: bg-white flex justify-end items-end relative rounded-xl border-1 border-white h-20" style="box-shadow:0.5PX 0.5PX 5PX #d4d4e6">
                <div class="w-full"></div>
                <div class="w-full h-full py-1.5 pr-3 flex flex-col justify-between gap-1 items-start absolute left-11 top-3">
                    <div class="w-full flex gap-4 items-center justify-center">
                        <div class="flex flex-col text-center ">
                            <h4 class="text-[16px] md:text-[1.4rem] lg:text-[2rem] font-bold text-[#051b61]">شرکت در دوره</h4>
                            <span class="text-[12px] md:text-[1.3rem] lg:text-[1.8rem] font-bold text-[#051b61]">همین حالا </span>
                        </div>
                    </div>
                </div>
                <img src="{{asset('storage/home/949c2d04-e7eb-4bd4-92a4-4f6bffa86ddb.jpg')}}" alt="" class="object-cover size-12/12 lg:size-7/12">
            </a>
        </div>
    </section> -->




    <section class="flex items-center justify-center mt-4">
        <div class="w-11/12 flex items-center justify-between gap-1 ">
            <div class="min-w-22 max-w-22 flex flex-col items-center justify-between p-1 py-2 px-3 bg-[#DFE8FF] rounded-xl gap-1">
                <div class="flex w-12 h-12 items-center justify-center bg-[#7E97FF] rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="size-5 fill-white">
                        <path d="M243.5 37.3c8-3.4 17-3.4 25 0l176.7 75c11.3 4.8 18.9 15.5 18.8 27.6c-.5 94-39.4 259.8-195.5 334.5c-7.9 3.8-17.2 3.8-25.1 0C87.3 399.6 48.5 233.8 48 139.8c-.1-12.1 7.5-22.8 18.8-27.6l176.7-75zM281 7.8c-16-6.8-34-6.8-50 0L54.3 82.8c-22 9.3-38.4 31-38.3 57.2c.5 99.2 41.3 280.7 213.6 363.2c16.7 8 36.1 8 52.8 0C454.7 420.7 495.5 239.2 496 140c.1-26.2-16.3-47.9-38.3-57.2L281 7.8zm82.3 195.5c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L224 297.4l-52.7-52.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l64 64c6.2 6.2 16.4 6.2 22.6 0l128-128z" />
                    </svg>
                </div>
                <span class="text-xs text-[#263B87] text-nowrap">گواهینامه معتبر</span>
                <span class="text-xs text-[#263B87] text-nowrap">و پایان دوره</span>
            </div>
            <div class="min-w-22 max-w-22 flex flex-col items-center justify-between p-1 py-2 px-3 bg-[#D3EEFF] rounded-xl gap-1">
                <div class="flex w-12 h-12 items-center justify-center bg-[#008CFC] rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="size-5 fill-white">
                        <path d="M480 80H96c-26.5 0-48 21.5-48 48V320c0 26.5 21.5 48 48 48h53.5l-34.7 34.7c-4 4-7.4 8.5-10.2 13.3H96c-53 0-96-43-96-96V128C0 75 43 32 96 32H480c53 0 96 43 96 96V320c0 53-43 96-96 96h-8.6c-2.8-4.8-6.2-9.2-10.2-13.3L426.5 368H480c26.5 0 48-21.5 48-48V128c0-26.5-21.5-48-48-48zM198.6 432H377.4L288 342.6 198.6 432zm112-134.6l128 128c9.2 9.2 11.9 22.9 6.9 34.9s-16.6 19.8-29.6 19.8H160c-12.9 0-24.6-7.8-29.6-19.8s-2.2-25.7 6.9-34.9l128-128c12.5-12.5 32.8-12.5 45.3 0z" />
                    </svg>
                </div>
                <span class="text-xs text-[#263B87]">دسترسی</span>
                <span class="text-xs text-[#263B87]">همیشگی</span>
            </div>
            <div class="min-w-22 max-w-22 flex flex-col items-center justify-between p-1 py-2 px-3 bg-[#DBE5FE] rounded-xl gap-1">
                <div class="flex w-12 h-12 items-center justify-center bg-[#8098FB] rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="size-5 fill-white">
                        <path d="M128 128a96 96 0 1 1 192 0 96 96 0 1 1 -192 0zM269.7 336c80 0 145 64.3 146.3 144H32c1.2-79.7 66.2-144 146.3-144h91.4zM224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3zm431 208c17 0 30.7-13.8 30.7-30.7C640 392.2 567.8 320 478.7 320H417.3c-4.4 0-8.8 .2-13.2 .5c11.3 9.4 21.6 19.9 30.7 31.5h43.9c71 0 128.6 57.2 129.3 128H480c0 .8 0 1.5 0 2.3c0 10.8-2.8 20.9-7.6 29.7H609.3zM432 256c61.9 0 112-50.1 112-112s-50.1-112-112-112c-24.8 0-47.7 8.1-66.3 21.7c5.2 9.8 9.3 20.3 12.4 31.2C392.3 71.9 411.2 64 432 64c44.2 0 80 35.8 80 80s-35.8 80-80 80c-25.2 0-47.6-11.6-62.3-29.8c-4.7 10.3-10.4 19.9-17 28.9C373 243.4 401 256 432 256z" />
                    </svg>
                </div>
                <span class="text-xs text-[#263B87]">پشتیبانی</span>
                <span class="text-xs text-[#263B87]">و مشاوره</span>
            </div>
            <div class="min-w-22 max-w-22 flex flex-col items-center justify-between p-1 py-2 px-3 bg-[#FEF0E3] rounded-xl gap-1">
                <div class="flex w-12 h-12 items-center justify-center bg-[#FF891C] rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="size-5 fill-white">
                        <path d="M226.5 168.8L287.9 42.3l61.4 126.5c4.6 9.5 13.6 16.1 24.1 17.7l137.4 20.3-99.8 98.8c-7.4 7.3-10.8 17.8-9 28.1l23.5 139.5L303 407.7c-9.4-5-20.7-5-30.2 0L150.2 473.2l23.5-139.5c1.7-10.3-1.6-20.7-9-28.1L65 206.8l137.4-20.3c10.5-1.5 19.5-8.2 24.1-17.7zM424.9 509.1c8.1 4.3 17.9 3.7 25.3-1.7s11.2-14.5 9.7-23.5L433.6 328.4 544.8 218.2c6.5-6.4 8.7-15.9 5.9-24.5s-10.3-14.9-19.3-16.3L378.1 154.8 309.5 13.5C305.5 5.2 297.1 0 287.9 0s-17.6 5.2-21.6 13.5L197.7 154.8 44.5 177.5c-9 1.3-16.5 7.6-19.3 16.3s-.5 18.1 5.9 24.5L142.2 328.4 116 483.9c-1.5 9 2.2 18.1 9.7 23.5s17.3 6 25.3 1.7l137-73.2 137 73.2z" />
                    </svg>
                </div>
                <span class="text-xs text-[#263B87] text-nowrap">اساتید مجرب</span>
                <span class="text-xs text-[#263B87]">و حرفه‌ای</span>
            </div>
        </div>
    </section>
    <!-- <section class="flex items-center justify-center mt-4">
        <div class="w-11/12 flex items-center justify-between px-5 p-2 boxgradeanet1 rounded-xl">
            <div class="w-14/20 h-full flex flex-col items-cener ">
                <span class="text-lg text-white font-bold"> هم بحثیت منتظره</span>
                <span class="text-[.7rem] text-white text-nowrap">سیستم هوشمنده جستوجو و انتخاب</span>
                <span class="text-[.7rem] text-white text-nowrap">دوره بهترین مدرس رو بهت پیشنهاد میده</span>
            </div>
            <div class="w-6/20 flex items-center justify-center rounded-full bg-[#07D2B5]">
                <div class="py-2 px-5 text-lg font-bold text-white text-nowrap">بزن بریم!</div>
            </div>
        </div>
    </section> -->
    <section class="flex flex-col gap-2 mt-5">
        <div class="w-11/12 mx-auto flex flex-col items-center justify-center rounded-[4.5rem] playboxshadow px-4 xl:px-6 p-2 xl:p-4">
            <div class="w-full flex items-center justify-between gap-5">
                <div class="sm:w-21/24 w-21/24 flex flex-col justify-between xl:gap-2">
                    <div class="w-full px-3 sm:px-1">
                        <div class="flex gap-2 items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 512" class="size-3 xl:size-5 fill-gray-500">
                                <path d="M64 360a56 56 0 1 0 0 112 56 56 0 1 0 0-112zm0-160a56 56 0 1 0 0 112 56 56 0 1 0 0-112zM120 96A56 56 0 1 0 8 96a56 56 0 1 0 112 0z" />
                            </svg>
                            <span class="sm:text-xl text-[.8rem] text-bold"> هدف </span>
                        </div>
                    </div>
                    <div id="waveform"></div>
                    <div class="flex items-center justify-between gap-2 w-full ">
                        <div class="flex items-center justify-center lg:justify-end ">
                            <span id="duration" class="w-12 text-center sm:text-[1.1rem] text-[.6rem]">00:00</span>
                            <span class="text-gray-400 sm:text-[1.1rem] text-[.6rem]">/</span>
                            <span id="currentTime" class="w-12 text-center sm:text-[1.1rem] text-[.6rem] text-[#002284]">00:00</span>
                        </div>
                    </div>
                </div>
                <div class="sm:w-3/24 w-3/24 flex items-center justify-center">
                    <div class="lg:min-w-30 lg:max-w-30 lg:h-30 md:h-25 md:25 md:min-w-25 md:max-w-25 min-w-12 max-w-12 h-12 rounded-full flex items-center justify-center playsvegboxshadow">
                        <div id="playBtn" class="lg:min-w-20 lg:max-w-20 md:min-w-15 md:max-w-15 lg:h-20 md:h-15 min-w-7 max-w-7 h-7 bg-[#002284] rounded-full flex items-center justify-center playsvegplayboxshadow">
                            <span id="playIcon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="lg:size-7 md:size-6 size-3 fill-white">
                                    <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-11/12 mx-auto flex flex-col items-center justify-center rounded-[4.5rem] playboxshadow px-4 xl:px-6 p-2 xl:p-4">
            <div class="w-full flex items-center justify-between gap-5">
                <div class="sm:w-21/24 w-21/24 flex flex-col justify-between xl:gap-2">
                    <div class="w-full px-3 sm:px-1">
                        <div class="flex gap-2 items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 512" class="size-3 xl:size-5 fill-gray-500">
                                <path d="M64 360a56 56 0 1 0 0 112 56 56 0 1 0 0-112zm0-160a56 56 0 1 0 0 112 56 56 0 1 0 0-112zM120 96A56 56 0 1 0 8 96a56 56 0 1 0 112 0z" />
                            </svg>
                            <span class="sm:text-xl text-[.8rem] text-bold"> یادگیری </span>
                        </div>
                    </div>
                    <div id="waveform1"></div>
                    <div class="flex items-center justify-between gap-2 w-full">
                        <div class="flex items-center justify-center lg:justify-end ">
                            <span id="duration1" class="w-12 text-center sm:text-[1.1rem] text-[.6rem]">00:00</span>
                            <span class="text-gray-400 sm:text-[1.1rem] text-[.6rem]">/</span>
                            <span id="currentTime1" class="w-12 text-center sm:text-[1.1rem] text-[.6rem] text-[#002284]">00:00</span>
                        </div>
                    </div>
                </div>
                <div class="sm:w-3/24 w-3/24 flex items-center justify-center">
                    <div class="lg:min-w-30 lg:max-w-30 lg:h-30 md:h-25 md:25 md:min-w-25 md:max-w-25 min-w-12 max-w-12 h-12 rounded-full flex items-center justify-center playsvegboxshadow">
                        <div id="playBtn1" class="lg:min-w-20 lg:max-w-20 md:min-w-15 md:max-w-15 lg:h-20 md:h-15 min-w-7 max-w-7 h-7 bg-[#002284] rounded-full flex items-center justify-center playsvegplayboxshadow">
                            <span id="playIcon1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="lg:size-7 md:size-6 size-3 fill-white">
                                    <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-11/12 mx-auto flex flex-col items-center justify-center rounded-[4.5rem] playboxshadow px-4 xl:px-6 p-2 xl:p-4">
            <div class="w-full flex items-center justify-between gap-5">
                <div class="sm:w-21/24 w-21/24 flex flex-col justify-between xl:gap-2">
                    <div class="w-full px-3 sm:px-1">
                        <div class="flex gap-2 items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 512" class="size-3 xl:size-5 fill-gray-500">
                                <path d="M64 360a56 56 0 1 0 0 112 56 56 0 1 0 0-112zm0-160a56 56 0 1 0 0 112 56 56 0 1 0 0-112zM120 96A56 56 0 1 0 8 96a56 56 0 1 0 112 0z" />
                            </svg>
                            <span class="sm:text-xl text-[.8rem] text-bold">برنامه ریزی</span>
                        </div>
                    </div>
                    <div id="waveform2"></div>
                    <div class="flex items-center justify-between gap-2 w-full">
                        <div class="flex items-center justify-center lg:justify-end ">
                            <span id="duration2" class="w-12 text-center sm:text-[1.1rem] text-[.6rem]">00:00</span>
                            <span class="text-gray-400 sm:text-[1.1rem] text-[.6rem]">/</span>
                            <span id="currentTime2" class="w-12 text-center sm:text-[1.1rem] text-[.6rem] text-[#002284]">00:00</span>
                        </div>
                    </div>
                </div>
                <div class="sm:w-3/24 w-3/24 flex items-center justify-center">
                    <div class="lg:min-w-30 lg:max-w-30 lg:h-30 md:h-25 md:25 md:min-w-25 md:max-w-25 min-w-12 max-w-12 h-12 rounded-full flex items-center justify-center playsvegboxshadow">
                        <div id="playBtn2" class="lg:min-w-20 lg:max-w-20 md:min-w-15 md:max-w-15 lg:h-20 md:h-15 min-w-7 max-w-7 h-7 bg-[#002284] rounded-full flex items-center justify-center playsvegplayboxshadow">
                            <span id="playIcon2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="lg:size-7 md:size-6 size-3 fill-white">
                                    <path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- پادکست -->
</main>

{{--tasc Amir end--}}


<script>
    let playBtn = document.getElementById('playBtn')
    const currentTimeEl = document.getElementById('currentTime');
    const durationEl = document.getElementById('duration');
    const playIcon = document.getElementById('playIcon');

    function getWaveHeight() {
        if (window.innerWidth < 640) {
            return 22; // موبایل: ارتفاع کم
        } else if (window.innerWidth < 1024) {
            return 60; // تبلت: ارتفاع متوسط
        } else {
            return 70; // دسکتاپ: ارتفاع زیاد
        }
    }

    function barWidth() {
        if (window.innerWidth < 640) {
            return 1.5; // موبایل: ارتفاع کم
        } else if (window.innerWidth < 1024) {
            return 2; // تبلت: ارتفاع متوسط
        } else {
            return 3; // دسکتاپ: ارتفاع زیاد
        }
    }
    const wavesurfer = WaveSurfer.create({
        container: '#waveform', // جعبه‌ای که waveform توش کشیده میشه
        waveColor: '#053feb', // رنگ موج (ارغوانی)
        progressColor: '#01258e', // رنگ قسمتی که پخش شده
        url: "{{asset('assets/image/voisce/Mobile Ringtones 01 [SevilMusic].mp3')}}", // آدرس فایل صوتی شما
        height: getWaveHeight(), // ← ارتفاع بر اساس اندازه صفحه
        barWidth: barWidth(), // پهنای هر نوار
        barRadius: 3, // گردی گوشه نوارها
    });
    playBtn.addEventListener('click', () => {
        wavesurfer.playPause();
    });
    wavesurfer.on('play', () => {
        playIcon.innerHTML = ""
        playIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-7 md:size-6 size-3 fill-white"><path d="M48 64C21.5 64 0 85.5 0 112V400c0 26.5 21.5 48 48 48H80c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48H48zm192 0c-26.5 0-48 21.5-48 48V400c0 26.5 21.5 48 48 48h32c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48H240z"/></svg>';
    });
    wavesurfer.on('pause', () => {
        playIcon.innerHTML = ""
        playIcon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="lg:size-7 md:size-6 size-3 fill-white"><path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"/></svg>';
    });
    wavesurfer.on('timeupdate', (currentTime) => {
        const minutes = Math.floor(currentTime / 60);
        const seconds = Math.floor(currentTime % 60);
        currentTimeEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    });
    wavesurfer.on('ready', () => {
        const duration = wavesurfer.getDuration();
        const minutes = Math.floor(duration / 60);
        const seconds = Math.floor(duration % 60);
        durationEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    });


    let playBtn1 = document.getElementById('playBtn1')
    const currentTimeEl1 = document.getElementById('currentTime1');
    const durationEl1 = document.getElementById('duration1');
    const playIcon1 = document.getElementById('playIcon1');

    function getWaveHeight1() {
        if (window.innerWidth < 640) {
            return 22; // موبایل: ارتفاع کم
        } else if (window.innerWidth < 1024) {
            return 60; // تبلت: ارتفاع متوسط
        } else {
            return 70; // دسکتاپ: ارتفاع زیاد
        }
    }

    function barWidth1() {
        if (window.innerWidth < 640) {
            return 1.5; // موبایل: ارتفاع کم
        } else if (window.innerWidth < 1024) {
            return 2; // تبلت: ارتفاع متوسط
        } else {
            return 3; // دسکتاپ: ارتفاع زیاد
        }
    }
    const wavesurfer1 = WaveSurfer.create({
        container: '#waveform1', // جعبه‌ای که waveform توش کشیده میشه
        waveColor: '#053feb', // رنگ موج (ارغوانی)
        progressColor: '#01258e', // رنگ قسمتی که پخش شده
        url: "{{asset('assets/image/voisce/Mobile Ringtones 01 [SevilMusic].mp3')}}", // آدرس فایل صوتی شما
        height: getWaveHeight1(), // ← ارتفاع بر اساس اندازه صفحه
        barWidth: barWidth1(), // پهنای هر نوار
        barRadius: 3, // گردی گوشه نوارها
    });
    playBtn1.addEventListener('click', () => {
        wavesurfer1.playPause();
    });
    wavesurfer1.on('play', () => {
        playIcon1.innerHTML = ""
        playIcon1.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-7 md:size-6 size-3 fill-white"><path d="M48 64C21.5 64 0 85.5 0 112V400c0 26.5 21.5 48 48 48H80c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48H48zm192 0c-26.5 0-48 21.5-48 48V400c0 26.5 21.5 48 48 48h32c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48H240z"/></svg>';
    });
    wavesurfer1.on('pause', () => {
        playIcon1.innerHTML = ""
        playIcon1.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="lg:size-7 md:size-6 size-3 fill-white"><path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"/></svg>';
    });
    wavesurfer1.on('timeupdate', (currentTime) => {
        const minutes = Math.floor(currentTime / 60);
        const seconds = Math.floor(currentTime % 60);
        currentTimeEl1.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    });
    wavesurfer1.on('ready', () => {
        const duration = wavesurfer1.getDuration();
        const minutes = Math.floor(duration / 60);
        const seconds = Math.floor(duration % 60);
        durationEl1.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    });

    let playBtn2 = document.getElementById('playBtn2')
    const currentTimeEl2 = document.getElementById('currentTime2');
    const durationEl2 = document.getElementById('duration2');
    const playIcon2 = document.getElementById('playIcon2');

    function getWaveHeight2() {
        if (window.innerWidth < 640) {
            return 22; // موبایل: ارتفاع کم
        } else if (window.innerWidth < 1024) {
            return 60; // تبلت: ارتفاع متوسط
        } else {
            return 70; // دسکتاپ: ارتفاع زیاد
        }
    }

    function barWidth2() {
        if (window.innerWidth < 640) {
            return 1.5; // موبایل: ارتفاع کم
        } else if (window.innerWidth < 1024) {
            return 2; // تبلت: ارتفاع متوسط
        } else {
            return 3; // دسکتاپ: ارتفاع زیاد
        }
    }
    const wavesurfer2 = WaveSurfer.create({
        container: '#waveform2', // جعبه‌ای که waveform توش کشیده میشه
        waveColor: '#053feb', // رنگ موج (ارغوانی)
        progressColor: '#01258e', // رنگ قسمتی که پخش شده
        url: "{{asset('assets/image/voisce/Mobile Ringtones 01 [SevilMusic].mp3')}}", // آدرس فایل صوتی شما
        height: getWaveHeight2(), // ← ارتفاع بر اساس اندازه صفحه
        barWidth: barWidth2(), // پهنای هر نوار
        barRadius: 3, // گردی گوشه نوارها
    });
    playBtn2.addEventListener('click', () => {
        wavesurfer2.playPause();
    });
    wavesurfer2.on('play', () => {
        playIcon2.innerHTML = ""
        playIcon2.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-7 md:size-6 size-3 fill-white"><path d="M48 64C21.5 64 0 85.5 0 112V400c0 26.5 21.5 48 48 48H80c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48H48zm192 0c-26.5 0-48 21.5-48 48V400c0 26.5 21.5 48 48 48h32c26.5 0 48-21.5 48-48V112c0-26.5-21.5-48-48-48H240z"/></svg>';
    });
    wavesurfer2.on('pause', () => {
        playIcon2.innerHTML = ""
        playIcon2.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="lg:size-7 md:size-6 size-3 fill-white"><path d="M73 39c-14.8-9.1-33.4-9.4-48.5-.9S0 62.6 0 80V432c0 17.4 9.4 33.4 24.5 41.9s33.7 8.1 48.5-.9L361 297c14.3-8.7 23-24.2 23-41s-8.7-32.2-23-41L73 39z"/></svg>';
    });
    wavesurfer2.on('timeupdate', (currentTime) => {
        const minutes = Math.floor(currentTime / 60);
        const seconds = Math.floor(currentTime % 60);
        currentTimeEl2.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    });
    wavesurfer2.on('ready', () => {
        const duration = wavesurfer2.getDuration();
        const minutes = Math.floor(duration / 60);
        const seconds = Math.floor(duration % 60);
        durationEl2.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    });







    let story = document.querySelectorAll('.pup_up_story')
    // console.log(story)
    story.forEach((item) => {
        item.addEventListener('click', function() {
            if (item.nextElementSibling.children[0].classList.contains('invisible')) {
                item.nextElementSibling.children[0].classList.remove('invisible')
                item.nextElementSibling.children[0].classList.remove('opacity-0')
                item.nextElementSibling.children[1].classList.remove('invisible')
                item.nextElementSibling.children[1].classList.remove('opacity-0')
            }
        })
    })
    let pup_up_story_items = document.getElementById('pup_up_story_items')
    let pup_up_story_black = document.getElementById('pup_up_story_black')

    function pup_up_story_close_out() {
        console.log('skdbf.s')
        pup_up_story_items.classList.add('invisible')
        pup_up_story_items.classList.add('opacity-0')
        pup_up_story_black.classList.add('invisible')
        pup_up_story_black.classList.add('opacity-0')
    }

    let like_change_svg = document.querySelectorAll('.like_change_svg')

    like_change_svg.forEach((item) => {
        item.addEventListener('click', function() {
            item.children[1].classList.toggle('hidden')
            item.children[0].classList.toggle('hidden')
        })
    })

    let show_reply = document.querySelectorAll('.show_reply')

    show_reply.forEach((item) => {
        item.addEventListener('click', function() {


            if (item.nextElementSibling.classList.contains('max-h-145')) {
                item.nextElementSibling.classList.remove('max-h-145')
                item.nextElementSibling.classList.remove('max-h-75')
                // item.nextElementSibling.classList.remove('pb-5')
                item.nextElementSibling.classList.add('max-h-0')
            } else {
                item.nextElementSibling.classList.toggle('max-h-0')
                item.nextElementSibling.classList.toggle('max-h-75')
                // item.nextElementSibling.classList.toggle('pb-5')
            }
        })
    })
    let all_reply = document.querySelectorAll('.all_reply')
    all_reply.forEach((item) => {
        item.addEventListener('click', function() {
            item.parentElement.classList.toggle('max-h-75')
            item.parentElement.classList.toggle('max-h-145')
        })
    })

    let more_comment_item = document.getElementById('more_comment_item')
    let more_comment_up_down = document.getElementById('more_comment_up_down')

    function more_comment(viwe) {
        if (viwe == 'up') {
            if (more_comment_item.classList.contains('h-1/2')) {
                more_comment_item.classList.remove('h-1/2')
                more_comment_item.classList.add('h-full')
            }
        }
        if (viwe == 'dowen') {
            if (more_comment_item.classList.contains('h-full')) {
                more_comment_item.classList.add('h-1/2')
                more_comment_item.classList.remove('h-full')
            } else {
                more_comment_item.classList.remove('h-1/2')
                more_comment_item.classList.add('h-0')
            }
        }
    }

    function open_command() {
        more_comment_item.classList.remove('h-0')
        more_comment_item.classList.add('h-1/2')
    } {
        {
            --tasc mahdi--
        }
    }

    //     amir.script
    // const audio = document.getElementById("myAudio");
    // const playBtn = document.getElementById("playBtn");
    // const playIcon = document.getElementById("playIcon");
    // const progress = document.getElementById("progress");
    // const currentTimeEl = document.getElementById("currentTime");
    // const durationEl = document.getElementById("duration");
    // const volume = document.getElementById("volume");

    // let isPlaying = false;

    // // پخش/توقف
    // function togglePlay() {
    //     if (isPlaying) {
    //         audio.pause();
    //     } else {
    //         audio.play();
    //     }
    // }

    // آپدیت UI
    // audio.addEventListener("play", () => {
    //     isPlaying = true;
    //     playIcon.textContent = "⏸️";
    //     playBtn.classList.add("bg-pink-600", "hover:bg-pink-700");
    // });

    // audio.addEventListener("pause", () => {
    //     isPlaying = false;
    //     playIcon.textContent = "▶️";
    //     playBtn.classList.remove("bg-pink-600", "hover:bg-pink-700");
    //     playBtn.classList.add("bg-purple-600", "hover:bg-purple-700");
    // });

    // Progress bar
    // audio.addEventListener("timeupdate", () => {
    //     const percent = (audio.currentTime / audio.duration) * 100;
    //     progress.style.width = percent + "%";

    //     currentTimeEl.textContent = formatTime(audio.currentTime);
    // });

    // audio.addEventListener("loadedmetadata", () => {
    //     durationEl.textContent = formatTime(audio.duration);
    // });

    // // تنظیم موقعیت
    // function setPosition(event) {
    //     const rect = event.target.getBoundingClientRect();
    //     const pos = (event.clientX - rect.left) / rect.width;
    //     audio.currentTime = pos * audio.duration;
    // }

    // // صدا
    // volume.addEventListener("input", () => {
    //     audio.volume = volume.value;
    // });

    // // فرمت زمان
    // function formatTime(seconds) {
    //     const mins = Math.floor(seconds / 60);
    //     const secs = Math.floor(seconds % 60);
    //     return `${mins.toString().padStart(2, "0")}:${secs
    //         .toString()
    //         .padStart(2, "0")}`;
    // }

    // function menu(meno) {
    //     meno.classList.toggle("h-20");
    //     meno.classList.toggle("py-5");
    // }
</script>

@include("footer")