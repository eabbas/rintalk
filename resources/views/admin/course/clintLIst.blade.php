@extends('welcome')
@section('title', 'لیست مراحله دوره')
@section('content')

<!-- Course Steps Content -->
<section class="w-full min-h-screen bg-[#f5f6fa] p-4 md:p-6 lg:p-8" dir="rtl">

    <div class="max-w-7xl mx-auto">

        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">

            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                    مراحل دوره
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    مراحل آموزشی دوره را دنبال کنید و یادگیری خود را ادامه دهید.
                </p>
            </div>

            <div class="flex items-center gap-2 bg-white px-4 py-3 rounded-xl border border-gray-100">
                <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center text-xl">
                    🎓
                </div>
                <div>
                    <p class="text-xs text-gray-400">دوره انتخاب شده</p>
                    <p class="text-sm font-bold text-gray-700">دوره آموزش تخصصی</p>
                </div>
            </div>

        </div>

        <!-- Progress Card -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm mb-7">

            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="font-bold text-gray-800 text-sm">
                        میزان پیشرفت شما
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">
                        به مسیر یادگیری خود ادامه دهید
                    </p>
                </div>

                <span class="text-purple-700 font-bold text-lg">۲۵٪</span>
            </div>

            <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden">
                <div class="w-1/4 h-full bg-purple-600 rounded-full"></div>
            </div>

            <div class="flex justify-between mt-3 text-xs text-gray-400">
                <span>۱ مرحله تکمیل شده</span>
                <span>۴ مرحله</span>
            </div>

        </div>

        <!-- Section Title -->
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="font-bold text-gray-800">
                    لیست مراحل آموزشی
                </h2>
                <p class="text-xs text-gray-400 mt-1">
                    برای ادامه آموزش، مرحله موردنظر را انتخاب کنید.
                </p>
            </div>

            <span class="bg-purple-50 text-purple-700 text-xs px-3 py-2 rounded-lg">
                ۴ مرحله
            </span>
        </div>

        <!-- Steps Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- Step 1 -->
            <div class="bg-white rounded-2xl border border-green-100 p-4 hover:shadow-md transition">

                <div class="flex gap-4">

                    <div class="relative shrink-0">
                        <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=300"
                             class="w-24 h-24 md:w-28 md:h-28 object-cover rounded-xl"
                             alt="مرحله اول">

                        <span class="absolute -top-2 -right-2 w-7 h-7 bg-green-500 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            ۱
                        </span>
                    </div>

                    <div class="flex-1 min-w-0 flex flex-col justify-between">

                        <div>
                            <span class="text-[10px] text-green-600 bg-green-50 px-2 py-1 rounded-md">
                                تکمیل شده
                            </span>

                            <h3 class="font-bold text-sm text-gray-800 mt-3">
                                آشنایی با مبانی دوره
                            </h3>

                            <p class="text-xs text-gray-400 leading-6 mt-2 line-clamp-2">
                                آشنایی با مفاهیم اولیه و پیش‌نیازهای اصلی این دوره آموزشی.
                            </p>
                        </div>

                        <button class="mt-3 text-xs font-semibold bg-green-50 text-green-700 hover:bg-green-100 rounded-lg py-2 px-3 w-full transition">
                            مشاهده مرحله ←
                        </button>

                    </div>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bg-white rounded-2xl border-2 border-purple-400 p-4 shadow-sm hover:shadow-md transition">

                <div class="flex gap-4">

                    <div class="relative shrink-0">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=300"
                             class="w-24 h-24 md:w-28 md:h-28 object-cover rounded-xl"
                             alt="مرحله دوم">

                        <span class="absolute -top-2 -right-2 w-7 h-7 bg-purple-600 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            ۲
                        </span>
                    </div>

                    <div class="flex-1 min-w-0 flex flex-col justify-between">

                        <div>
                            <span class="text-[10px] text-purple-700 bg-purple-50 px-2 py-1 rounded-md">
                                در حال انجام
                            </span>

                            <h3 class="font-bold text-sm text-gray-800 mt-3">
                                آموزش مفاهیم اصلی
                            </h3>

                            <p class="text-xs text-gray-400 leading-6 mt-2 line-clamp-2">
                                یادگیری مباحث اصلی و مشاهده آموزش‌های تخصصی این بخش.
                            </p>
                        </div>

                        <button class="mt-3 text-xs font-semibold bg-purple-600 text-white hover:bg-purple-700 rounded-lg py-2 px-3 w-full transition">
                            شروع مرحله ←
                        </button>

                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="bg-white rounded-2xl border border-gray-100 p-4 hover:shadow-md transition">

                <div class="flex gap-4">

                    <div class="relative shrink-0">
                        <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?w=300"
                             class="w-24 h-24 md:w-28 md:h-28 object-cover rounded-xl"
                             alt="مرحله سوم">

                        <span class="absolute -top-2 -right-2 w-7 h-7 bg-gray-400 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            ۳
                        </span>
                    </div>

                    <div class="flex-1 min-w-0 flex flex-col justify-between">

                        <div>
                            <span class="text-[10px] text-gray-500 bg-gray-100 px-2 py-1 rounded-md">
                                شروع نشده
                            </span>

                            <h3 class="font-bold text-sm text-gray-800 mt-3">
                                تمرین و انجام پروژه
                            </h3>

                            <p class="text-xs text-gray-400 leading-6 mt-2 line-clamp-2">
                                انجام تمرین‌های عملی برای تثبیت آموخته‌های دوره.
                            </p>
                        </div>

                        <button disabled class="mt-3 text-xs font-semibold bg-gray-100 text-gray-400 rounded-lg py-2 px-3 w-full cursor-not-allowed">
                            مرحله قفل است 🔒
                        </button>

                    </div>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="bg-white rounded-2xl border border-gray-100 p-4 hover:shadow-md transition">

                <div class="flex gap-4">

                    <div class="relative shrink-0">
                        <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=300"
                             class="w-24 h-24 md:w-28 md:h-28 object-cover rounded-xl"
                             alt="مرحله چهارم">

                        <span class="absolute -top-2 -right-2 w-7 h-7 bg-gray-400 text-white rounded-full flex items-center justify-center text-xs font-bold">
                            ۴
                        </span>
                    </div>

                    <div class="flex-1 min-w-0 flex flex-col justify-between">

                        <div>
                            <span class="text-[10px] text-gray-500 bg-gray-100 px-2 py-1 rounded-md">
                                شروع نشده
                            </span>

                            <h3 class="font-bold text-sm text-gray-800 mt-3">
                                آزمون نهایی دوره
                            </h3>

                            <p class="text-xs text-gray-400 leading-6 mt-2 line-clamp-2">
                                ارزیابی نهایی آموخته‌ها و بررسی میزان تسلط شما بر مطالب.
                            </p>
                        </div>

                        <button disabled class="mt-3 text-xs font-semibold bg-gray-100 text-gray-400 rounded-lg py-2 px-3 w-full cursor-not-allowed">
                            مرحله قفل است 🔒
                        </button>

                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

@endsection