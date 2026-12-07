@extends('welcome')
@section('title', 'لیست کلمات')
@section('content')


  <!-- هدر -->
  <header class="bg-white/80 backdrop-blur shadow-sm sticky top-0 z-10">
    <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
      <h1 class="text-xl md:text-2xl font-bold text-blue-700">
        📚 جملات انگلیسی با معنی
      </h1>
      <span class="text-sm text-slate-500">یادگیری آسان</span>
    </div>
  </header>

  <!-- محتوا -->
  <main class="max-w-5xl mx-auto px-4 py-8">

    <!-- توضیح -->
    <p class="text-center text-slate-600 mb-8">
      در این صفحه هر جمله، کلمات جدا شده، معنی هر کلمه و معنی کل جمله را می‌بینی.
    </p>

    <!-- گرید کارت‌ها -->
    <div class="grid gap-6 md:grid-cols-2 mb-15">

      <!-- کارت ۱ -->
       @php $i=1; @endphp
@foreach($text->sentences as $text)

    <article class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-6 border-t-4 border-blue-500 flex flex-col justify-between">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold bg-blue-100 text-blue-700 px-3 py-1 rounded-full">جمله {{$i}}</span>
        </div>
        <h2 class="text-lg font-bold text-slate-800 mb-3" dir="ltr">{{$text->sentence}}</h2>
        <div class="mb-3">
            <p class="text-xs font-semibold text-slate-500 mb-1">کلمات:</p>
            <div class="flex flex-wrap gap-1" dir="ltr">
                @foreach($text->words as $word)
                <span class="bg-slate-100 text-slate-700 text-xs px-2 py-1 rounded">{{$word->word}}</span>
                @endforeach
            </div>
        </div>
        <div class="mb-3">
            <p class="text-xs font-semibold text-slate-500 mb-1">معنی کلمات:</p>
            <ul class="text-sm text-slate-600 space-y-1">
            @foreach($text->words as $word)
                <li><span class="font-semibold" dir="ltr">{{$word->word}}</span> = @if($word->mean) {{$word->mean}} @else معنی وارد نشده @endif</li>
                @endforeach
            </ul>
        </div>
        <div class="bg-blue-50 rounded-xl p-3">
            <p class="text-xs font-semibold text-blue-600 mb-1">معنی جمله:</p>
            <p class="text-sm text-slate-700">@if($text->mean) {{$text->mean}} @else معنی وارد نشده @endif</p>
        </div>
    </article>
    @php $i++; @endphp
@endforeach

    </div>
  </main>

  <!-- فوتر -->
  <footer class="text-center text-slate-500 text-sm py-6">
    ساخته شده با ❤️ و Tailwind CSS
  </footer>

@endsection