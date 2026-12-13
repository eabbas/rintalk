@extends('welcome')
@section('title', 'لیست واریز ها')
@section('content')
<div dir="rtl" class="w-full bg-[#f7f5f0] py-3 sm:py-5 md:p-6 rounded-2xl mb-10">

    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg sm:text-xl font-bold text-gray-800">
                مدیریت واریزی‌ها
            </h2>
            <p class="text-xs text-gray-400 mt-2">
                لیست و بررسی پرداخت دانشجویان
            </p>
        </div>

        <div class=" text-white p-3 rounded-xl">
            
        </div>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">

        <div class="bg-white p-4 rounded-xl">
            <p class="text-xs text-gray-400">کل واریزی‌ها</p>
            <h3 class="text-xl sm:text-2xl font-bold mt-2">۰</h3>
        </div>

        <div class="bg-white p-4 rounded-xl">
            <p class="text-xs text-gray-400">تأیید شده</p>
            <h3 class="text-xl sm:text-2xl font-bold text-emerald-600 mt-2">۰</h3>
        </div>

        <div class="bg-white p-4 rounded-xl">
            <p class="text-xs text-gray-400">رد شده</p>
            <h3 class="text-xl sm:text-2xl font-bold text-red-500 mt-2">۰</h3>
        </div>

        <div class="bg-white p-4 rounded-xl">
            <p class="text-xs text-gray-400">در انتظار</p>
            <h3 class="text-xl sm:text-2xl font-bold text-amber-500 mt-2">۰</h3>
        </div>

    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl p-4 mb-5 shadow-sm">

        <h3 class="font-bold text-sm mb-4">
            فیلتر و جستجوی واریزی‌ها
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">

            <!-- <input type="text"
                placeholder="جستجوی نام واریزکننده..."
                class="w-full min-w-0 border border-gray-200 rounded-xl p-3 text-sm outline-none focus:border-[#b88b38]"> -->

            <select class="w-full min-w-0 border border-gray-200 rounded-xl p-3 text-sm bg-white outline-none">
                    <option>همه دوره‌ها</option>
                    <option value="{{$generalcourse->id}}">{{$generalcourse->title}}</option>
                @foreach ($course as $cou)
                    <option value="{{$cou->id}}">{{$cou->title}}</option>
                @endforeach
            </select>

            <!-- <select class="w-full min-w-0 border border-gray-200 rounded-xl p-3 text-sm bg-white outline-none sm:col-span-2 xl:col-span-1">
                <option>همه وضعیت‌ها</option>
                <option>در انتظار</option>
                <option>تأیید شده</option>
                <option>رد شده</option>
            </select> -->

        </div>
    </div>

    <!-- Desktop Table -->
    <div class="block bg-white rounded-2xl shadow-sm overflow-hidden">

        <div class="p-4 border-b">
            <h3 class="font-bold text-sm">لیست واریزی‌ها</h3>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[800px] text-right">

                <thead class="bg-[#f7f5f0] text-gray-500 text-xs">
                    <tr>
                        <th class="lg:p-4 p-3">ردیف</th>
                        <th class="lg:p-4 p-3">نام واریزکننده</th>
                        <th class="lg:p-4 p-3">دوره آموزشی</th>
                        <th class="lg:p-4 p-3">تاریخ واریز</th>
                        <th class="lg:p-4 p-3">فیش واریزی</th>
                        <th class="lg:p-4 p-3">وضعیت</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                @php
                $i=1
                @endphp
                    <!-- SAMPLE ROW: اطلاعات واقعی را جایگزین کنید -->
                @foreach ($transaction as $trans)
                    <tr class="hover:bg-[#faf8f3] transition">

                        <td class="lg:p-4 p-3 lg:text-base text-sm text-gray-400">
                            {{ $i }}
                        </td>

                        <td class="lg:p-4 p-3 lg:text-base text-sm">
                            <button onclick="openUserModal({{$trans->user->id}})"
                                class="font-bold text-gray-800 hover:text-[#b88b38] transition">
                                {{ $trans->user->name }}
                            </button>
                        </td>

                        <td class="lg:p-4 p-3 lg:text-base text-sm">
                            <div class="flex items-center gap-3">
                            @if($trans->isGeneralcourse==1)
                                <span class="font-medium text-gray-700">
                                    {{-- نام دوره --}}
                                    {{ $generalcourse->title }}
                                </span>
                            @else
                                <span class="font-medium text-gray-700">
                                    {{ $trans->course->title }}
                                </span>
                            @endif
                            </div>
                        </td>

                        <td class="lg:p-4 p-3 lg:text-base text-sm text-gray-500">
                            {{-- تاریخ واریز --}}
                            تاریخ واریز
                        </td>

                        <td class="lg:p-4 p-3 lg:text-base text-sm">
                            <button onclick="openReceiptModal({{$trans->id}})"
                                class="text-[#b88b38] hover:underline text-sm">
                                مشاهده فیش
                            </button>
                        </td>

                        <td class="lg:p-4 p-3 lg:text-base text-sm">
                            <span class="bg-amber-50 px-3 py-2 rounded-full text-sm" style="color: {{ $trans->color }};">
                                {{$trans->state}}
                            </span>
                        </td>
                    </tr>
                    @php
                    $i++
                    @endphp
                @endforeach
                </tbody>

            </table>

        </div>
    </div>


    <!-- Mobile Cards -->
    <!-- <div class="md:hidden space-y-3">

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100">

            <div class="flex justify-between items-center mb-4">

                <span class="text-xs text-gray-400">
                    ردیف شماره ۱
                </span>

                <span class="bg-amber-50 text-amber-600 px-3 py-2 rounded-full text-xs">
                    در انتظار بررسی
                </span>

            </div>

            <div class="flex items-center gap-3 mb-4">

                <img src=""
                    class="w-14 h-14 rounded-xl object-cover bg-gray-100"
                    alt="">

                <div class="min-w-0">

                    <p class="font-bold text-sm text-gray-800 truncate">
                        نام دوره آموزشی
                    </p>

                    <p class="text-xs text-gray-400 mt-2">
                        تاریخ واریز: تاریخ واریز
                    </p>

                </div>

            </div>

            <div class="border-t border-gray-100 pt-3 flex items-center justify-between gap-2">

                <button onclick="openUserModal()"
                    class="text-sm font-semibold text-gray-700 hover:text-[#b88b38]">
                    نام واریزکننده
                </button>

                <button onclick="openReceiptModal()"
                    class="bg-[#f7f2e8] text-[#b88b38] px-4 py-2.5 rounded-xl text-xs font-semibold">
                    مشاهده فیش
                </button>

            </div>

        </div>

    </div> -->

</div>


<!-- User Modal -->
<div id="userModal"
    class="hidden fixed inset-0 z-[9999] bg-black/60 items-center justify-center p-3 sm:p-5">

    <div class="bg-white w-full max-w-xl max-h-[90dvh] overflow-y-auto rounded-2xl shadow-2xl">

        <div class="sticky top-0 bg-white border-b p-4 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">مشخصات واریزکننده</h3>

            <button onclick="closeUserModal()"
                class="bg-gray-100 rounded-lg w-9 h-9">
                ✕
            </button>
        </div>

        <div class="p-4 sm:p-6">

            <div class="flex flex-col items-center mb-6">

                <div class="w-20 h-20 rounded-full bg-[#f7f2e8] text-[#b88b38] flex items-center justify-center text-3xl">
                    <svg class="size-15 rounded-full shadow-md border-2 border-white fill-[#653daf]" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="mdi-account-circle" width="24" height="24" viewBox="0 0 24 24">
                        <path d="M12,19.2C9.5,19.2 7.29,17.92 6,16C6.03,14 10,12.9 12,12.9C14,12.9 17.97,14 18,16C16.71,17.92 14.5,19.2 12,19.2M12,5A3,3 0 0,1 15,8A3,3 0 0,1 12,11A3,3 0 0,1 9,8A3,3 0 0,1 12,5M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12C22,6.47 17.5,2 12,2Z"></path>
                    </svg>
                </div>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-2">نام و نام خانوادگی</p>
                    <p class="text-sm font-semibold" id="name">---</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-2">شماره موبایل</p>
                    <p class="text-sm font-semibold" id="phoneNumber">---</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-2">ایمیل</p>
                    <p class="text-sm font-semibold" id="email">---</p>
                </div>
            </div>

        </div>

    </div>
</div>


<!-- Receipt Modal -->
<div id="receiptModal"
    class="hidden fixed inset-0 z-[9999] bg-black/70 items-center justify-center p-3 sm:p-5">

    <div class="bg-white w-full max-w-2xl max-h-[92dvh] overflow-y-auto rounded-2xl shadow-2xl">

        <div class="sticky top-0 bg-white border-b p-4 flex justify-between items-center">
            <h3 class="font-bold text-gray-800">مشاهده فیش واریزی</h3>

            <button onclick="closeReceiptModal()"
                class="bg-gray-100 rounded-lg w-9 h-9">
                ✕
            </button>
        </div>

        <div class="p-4 sm:p-6 text-center">

            <img id="receiptImage"
                src=""
                alt="فیش واریزی"
                class="max-h-[55dvh] max-w-full object-contain mx-auto rounded-xl border">

            <div class="flex flex-col sm:flex-row gap-3 mt-6 justify-center">

                <a href="{{route('transaction.approveReceipt', $trans->id)}}"
                    class="w-full sm:w-auto bg-emerald-600 hover:bg-emerald-700 text-white px-7 py-3 rounded-xl text-sm transition">
                    ✓ تأیید فیش
                </a>

                <a href="{{route('transaction.rejectReceipt', $trans->id)}}"
                    class="w-full sm:w-auto bg-red-500 hover:bg-red-600 text-white px-7 py-3 rounded-xl text-sm transition">
                    ✕ رد فیش
                </a>

            </div>

        </div>

    </div>

</div>


<script>

    function openUserModal(user_id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });
        $.ajax({
            url: "{{ route('transaction.user') }}",
            type: "POST",
            dataType: "json",
            data:{'id':user_id},
            success: function(data) {
                document.getElementById('name').innerText=data.name;
                document.getElementById('phoneNumber').innerText=data.phoneNumber;
                document.getElementById('email').innerText=data.email;
            }
        });
        document.getElementById('userModal').classList.remove('hidden');
        document.getElementById('userModal').classList.add('flex');
    }

    function closeUserModal() {
        document.getElementById('name').innerText="";
        document.getElementById('phoneNumber').innerText="";
        document.getElementById('email').innerText="";
        document.getElementById('userModal').classList.add('hidden');
        document.getElementById('userModal').classList.remove('flex');
    }

    function openReceiptModal(transaction_id) {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });
        $.ajax({
            url: "{{ route('transaction.receipt') }}",
            type: "POST",
            dataType: "json",
            data:{'id':transaction_id},
            success: function(data) {
                console.log(data)
                document.getElementById('receiptImage').setAttribute('src', "{{ asset('storage/') }}/" + data.image)
            }
        });
        document.getElementById('receiptModal').classList.remove('hidden');
        document.getElementById('receiptModal').classList.add('flex');
    }

    function closeReceiptModal() {
        document.getElementById('receiptModal').classList.add('hidden');
        document.getElementById('receiptModal').classList.remove('flex');
    }

</script>


@endsection