@extends('welcome')
@section('title', 'لیست بخش ')
@section('content')

    
<div dir="rtl" class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-5xl mx-auto">

        <!-- عنوان صفحه -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                لیست بخش ها
            </h1>

        </div>

        <!-- کارت دوره -->
        @if(isset($parts))
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">

                <!-- عنوان و توضیحات کلی -->
                <div class="border-b border-gray-100 pb-5 mb-5">

                    <div class="flex items-center justify-between gap-3">

                        <h2 class="text-xl font-bold text-gray-800">
                            {{$parts->title}}
                        </h2>

                    </div>

                    <p class="text-sm text-gray-500 mt-3 leading-7">
                        {{$parts->description}}
                    </p>

                </div>


                <!-- لیست بخش ها -->
                <div>

                    <h3 class="text-sm font-bold text-gray-700 mb-4">
                        لیست بخش‌های دوره
                    </h3>

                    <div class="space-y-3">

                        <!-- بخش اول -->
                        @php $i=1 @endphp
                        @foreach ($parts->part as $part)
                            <div class="flex items-center gap-3 rounded-xl bg-gray-50 border border-gray-100 p-4">
                                
                                <span class="flex items-center justify-center min-w-8 h-8 rounded-lg bg-[#342d64]/10 text-[#342d64] text-sm font-bold">
                                    {{$i}}
                                </span>

                                <div class="">
                                    
                                    <h4 class="text-sm font-semibold text-gray-800">
                                    {{$part->part}}
                                    </h4>


                                </div>

                            </div>
                            @php $i++ @endphp
                        @endforeach


                <!-- دکمه های عملیات -->
                <div class="flex justify-end gap-2 mt-5 pt-4 border-t border-gray-100">

                    <a href="{{route('corseStepPart.edit' , $parts->id)}}"
                        class="bg-[#342d64]/10 text-[#342d64] px-5 py-2 rounded-lg text-sm font-semibold hover:bg-[#342d64]/20 transition"
                    >
                        ویرایش
                    </a>

                    <button
                        href="{{route('corseStepPart.edit' , $parts->id)}}"
                        class="bg-red-50 text-red-600 px-5 py-2 rounded-lg text-sm font-semibold hover:bg-red-100 transition"
                    >
                        حذف
                    </button>

                </div>

            </div>
        @else
            <div>هنوز بخشی ایجاد نشده</div>
        @endif
    </div>

</div>


@endsection