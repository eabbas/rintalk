@extends('welcome')
@section('title', 'ویرایش بخش جامعه')
@section('content')


<div dir="rtl" class="min-h-screen bg-gray-100 p-6 mb-30">

    <div class="max-w-4xl mx-auto">

        <!-- عنوان صفحه -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                ویرایش بخش دوره
            </h1>
        </div>

        <form class="space-y-6" action="{{route('corseStepPart.update')}}" method="post">
            @csrf
            <!-- اطلاعات اصلی بخش -->
            <div class="bg-white rounded-2xl shadow-sm p-6">

                <h2 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">
                    اطلاعات اصلی
                </h2>

                <div class="space-y-5">

                    <!-- شناسه بخش -->
                    <input type="hidden" name="id" value="{{$part->id}}">

                    <!-- عنوان -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            عنوان بخش
                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{$part->title}}"
                            required
                            placeholder="عنوان بخش را وارد کنید"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:border-[#342d64] focus:ring-2 focus:ring-[#342d64]/10"
                        >
                    </div>

                    <!-- توضیحات -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            توضیحات بخش
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            placeholder="توضیحات بخش را وارد کنید"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:border-[#342d64] focus:ring-2 focus:ring-[#342d64]/10"
                        >{{$part->description}}</textarea>
                    </div>

                    <!-- وضعیت -->

                </div>
            </div>


            <!-- بخش های مرتبط -->
            <div class="bg-white rounded-2xl shadow-sm p-6">

                <div class="flex items-center justify-between mb-6 border-b pb-4">

                    <div>
                        <h2 class="text-lg font-bold text-gray-800">
                            قسمت های مرتبط
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            بخش‌های مربوط به این بخش را مدیریت کنید.
                        </p>
                    </div>

                </div>


                <!-- محل نمایش بخش ها -->
                <div id="partsContainer" class="space-y-4">

                    <!-- بخش اول -->



                </div>


                <!-- افزودن بخش -->
                <button
                    type="button"
                    onclick="addPart()"
                    class="mt-5 w-full border-2 border-dashed border-[#342d64]/30 bg-[#342d64]/5 text-[#342d64] rounded-xl py-4 font-bold hover:bg-[#342d64]/10 transition"
                >
                    + افزودن بخش جدید
                </button>

            </div>


            <!-- دکمه های ثبت -->
            <div class="flex justify-end gap-3">

                <button
                    class="bg-[#342d64] text-white px-10 py-3 rounded-xl font-bold hover:bg-[#29234f] transition">
                    ذخیره تغییرات
                </button>

            </div>

        </form>

    </div>
</div>


<!-- JavaScript -->
<script>

    const partsContainer = document.getElementById("partsContainer");
    const partCount = document.getElementById("partCount");
    const editForm = document.getElementById("editCourseForm");
    const edit=@json($part->part)

    edit.forEach((parts)=>{
        const part = document.createElement("div");

        part.className =
            "part-item border border-gray-200 bg-gray-50 rounded-xl p-5";

        part.innerHTML = `

            <div class="flex items-center justify-between mb-4">

                <h3 class="part-number font-bold text-gray-700">
                    قسمت جدید
                </h3>

                <button
                    type="button"
                    class="remove-part text-red-500 bg-red-50 px-3 py-2 rounded-lg text-sm hover:bg-red-100"
                >
                    حذف قسمت
                </button>

            </div>
            <div class="space-y-4">

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        عنوان قسمت
                    </label>

                    <input
                        type="text"
                        name="parts_id[${parts['id']}]"
                        value="${parts['part']}"
                        required
                        placeholder="عنوان بخش را وارد کنید"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 outline-none focus:border-[#342d64]"
                    >

                </div>


            </div>

        `;

        partsContainer.appendChild(part);

        // updateParts();
    })
    

    // بروزرسانی شماره بخش ها
    function updateParts() {

        const parts = document.querySelectorAll(".part-item");

        parts.forEach((part, index) => {

            part.querySelector(".part-number").textContent =
                `بخش شماره ${index + 1}`;

        });

        partCount.textContent = `${parts.length} بخش`;

    }


    // افزودن بخش جدید
     function addPart() {

        const part = document.createElement("div");

        part.className =
            "part-item border border-gray-200 bg-gray-50 rounded-xl p-5";

        part.innerHTML = `

            <div class="flex items-center justify-between mb-4">

                <h3 class="part-number font-bold text-gray-700">
                    قسمت جدید
                </h3>

                <button
                    type="button"
                    class="remove-part text-red-500 bg-red-50 px-3 py-2 rounded-lg text-sm hover:bg-red-100"
                >
                    حذف قسمت
                </button>

            </div>

            <div class="space-y-4">

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        عنوان قسمت
                    </label>

                    <input
                        type="text"
                        name="parts[]"
                        required
                        placeholder="عنوان بخش را وارد کنید"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 outline-none focus:border-[#342d64]"
                    >

                </div>


            </div>

        `;

        partsContainer.appendChild(part);

        updateParts();

    };


    // حذف بخش
    partsContainer.addEventListener("click", function (e) {

        const removeBtn = e.target.closest(".remove-part");

        if (!removeBtn) return;

        removeBtn.closest(".part-item").remove();

        updateParts();

    });


    // دریافت اطلاعات فرم
    editForm.addEventListener("submit", function (e) {

        e.preventDefault();

        const formData = new FormData(editForm);

        const data = {

            id: formData.get("id"),

            step_id: formData.get("step_id"),

            title: formData.get("title"),

            description: formData.get("description"),

            status: formData.get("status"),

            parts: []

        };


        const partElements = document.querySelectorAll(".part-item");

        partElements.forEach((part) => {

            data.parts.push({

                id: part.querySelector('[name="part_ids[]"]')?.value || null,

                partStep_id: part.querySelector('[name="partStep_ids[]"]')?.value || null,

                part: part.querySelector('[name="parts[]"]').value,

                status: part.querySelector('[name="part_status[]"]').value

            });

        });


        console.log("اطلاعات ویرایش:", data);

    });


    // اجرای اولیه
    updateParts();

</script>

@endsection