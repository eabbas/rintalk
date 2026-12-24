@extends('welcome')
@section('title', 'ایجاد بخش جامعه')
@section('content')

<div dir="rtl" class="min-h-screen bg-gray-100">
    <div class="max-w-4xl mx-auto">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
            ایجاد بخش 
            </h1>
        </div>

        <form  class="space-y-6 mb-30" action="{{route('corseStepPart.store')}}" method="POST">
            @csrf
            <!-- اطلاعات اصلی بخش -->
            <div class="bg-white rounded-2xl shadow-sm p-6">

                <h2 class="text-lg font-bold text-gray-800 mb-6 border-b pb-4">
                    اطلاعات  بخش
                </h2>

                <div class="space-y-5">
                    <div class="flex items-center justify-between">
                        <div class="w-9/12">
                            <label class="text-sm font-semibold text-gray-700 mb-2">
                                عنوان بخش
                            </label>

                            <input
                                name="title"
                                type="text"
                                id="courseTitle"
                                required
                                placeholder="عنوان بخش را وارد کنید"
                                class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100"
                                >
                        </div>
                        <select name="step" id="" class="text-sm font-semibold text-gray-700 mt-6 rounded-2xl border px-8 py-3">
                            @foreach ($courseStep as $step)
                                <option @if($step->id==$id) selected @endif value="{{$step->id}}">{{$step->title}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            توضیحات بخش
                        </label>

                        <textarea
                            name="description"
                            id="courseDescription"
                            rows="4"
                            placeholder="توضیحات بخش را وارد کنید"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-100"
                        ></textarea>
                    </div>

                </div>
            </div>

            <!-- بخش های بخش -->
            <div class="bg-white rounded-2xl shadow-sm p-6">

                <div class="flex justify-between items-center mb-6 border-b pb-4">

                    <div>
                        <h2 class="text-lg font-bold text-gray-800">
                            قسمت های بخش
                        </h2>
                    </div>

                    <span id="sectionCount"
                        class="bg-purple-100 text-purple-700 px-3 py-2 rounded-lg text-sm font-bold">
                        1 قسمت
                    </span>

                </div>

                <!-- محل نمایش بخش ها -->
                <div id="sectionsContainer" class="space-y-4">

                    <div class="section-item border border-gray-200 bg-gray-50 rounded-xl p-5">

                        <div class="flex justify-between items-center mb-4">

                            <h3 class="section-number font-bold text-gray-700">
                                قسمت شماره 1
                            </h3>

                            <button
                                type="button"
                                class="remove-section text-red-500 bg-red-50 px-3 py-2 rounded-lg text-sm hover:bg-red-100"
                            >
                                حذف قسمت
                            </button>

                        </div>

                        <div class="space-y-4">

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    عنوان
                                </label>

                                <input
                                    name="part[]"
                                    type="text"
                                    name="sectionTitle[]"
                                    required
                                    placeholder="عنوان قسمت را وارد کنید"
                                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 outline-none focus:border-purple-500"
                                >
                            </div>

                        </div>
                    </div>

                </div>

                <!-- دکمه افزودن بخش -->
                <button
                    type="button"
                    id="addSection"
                    class="mt-5 w-full border-2 border-dashed border-purple-300 bg-purple-50 text-purple-700 rounded-xl py-4 font-bold hover:bg-purple-100 transition"
                >
                    + افزودن قسمت جدید
                </button>

            </div>

            <!-- ثبت نهایی -->
            <div class="flex justify-end">

                <button
                    class="bg-purple-700 text-white px-10 py-3 rounded-xl font-bold hover:bg-purple-800 transition"
                >
                    ثبت بخش
                </button>

            </div>

        </form>
    </div>
</div>


<!-- JavaScript -->
<script>

    const sectionsContainer = document.getElementById("sectionsContainer");
    const addSectionBtn = document.getElementById("addSection");
    const sectionCount = document.getElementById("sectionCount");
    const courseForm = document.getElementById("courseForm");


    // بروزرسانی شماره بخش ها
    function updateSections() {

        const sections = document.querySelectorAll(".section-item");

        sections.forEach((section, index) => {

            section.querySelector(".section-number").textContent =
                `قسمت شماره ${index + 1}`;

        });

        sectionCount.textContent = `${sections.length} قسمت`;
    }


    // افزودن بخش جدید
    addSectionBtn.addEventListener("click", function () {

        const section = document.createElement("div");

        section.className =
            "section-item border border-gray-200 bg-gray-50 rounded-xl p-5";

        section.innerHTML = `

            <div class="flex justify-between items-center mb-4">

                <h3 class="section-number font-bold text-gray-700">
                    قسمت جدید
                </h3>

                <button
                    type="button"
                    class="remove-section text-red-500 bg-red-50 px-3 py-2 rounded-lg text-sm hover:bg-red-100"
                >
                    حذف قسمت
                </button>

            </div>

            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        عنوان 
                    </label>

                    <input
                        name="part[]"
                        type="text"
                        name="sectionTitle[]"
                        required
                        placeholder="عنوان قسمت را وارد کنید"
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 outline-none focus:border-purple-500"
                    >
                </div>



            </div>
        `;

        sectionsContainer.appendChild(section);

        updateSections();

    });


    // حذف بخش
    sectionsContainer.addEventListener("click", function (e) {

        const removeBtn = e.target.closest(".remove-section");

        if (!removeBtn) return;

        removeBtn.closest(".section-item").remove();

        updateSections();

    });


    // دریافت اطلاعات فرم
    // courseForm.addEventListener("submit", function (e) {

    //     e.preventDefault();

    //     const sections = [];

    //     document.querySelectorAll(".section-item").forEach(section => {

    //         sections.push({

    //             title: section.querySelector(
    //                 '[name="sectionTitle[]"]'
    //             ).value,

    //             description: section.querySelector(
    //                 '[name="sectionDescription[]"]'
    //             ).value

    //         });

    //     });


    //     const formData = {

    //         title: document.getElementById("courseTitle").value,

    //         description: document.getElementById("courseDescription").value,

    //         sections: sections

    //     };


    //     console.log("اطلاعات بخش:", formData);

    //     alert("اطلاعات بخش با موفقیت دریافت شد!");

    // });


    // اجرای اولیه
    updateSections();

</script>

@endsection