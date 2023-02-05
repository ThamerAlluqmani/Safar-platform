<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <title>منصة سفر | Safar platform</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('app.css') }}" rel="stylesheet">
</head>
<body style="font-family: 'Cairo', sans-serif">
<section class="px-6 py-8">
    <nav class="md:flex md:justify-between md:items-center">
        <div>
            <a href="/">
                <img src="{{ asset('images/safar-logo.jpg') }}" alt="safar Logo" width="100">
            </a>
        </div>
        <div class="mt-8 md:mt-0">
            @guest
                <a href="/login" class="text-xs font-bold uppercase">سجل دخولك</a>
            @else
                <a href="/dashboard" class="text-xs font-bold uppercase ml-6">المقالات الخاصة بك</a>
                <a href="{{ route('profile.edit') }}" class="text-xs font-bold uppercase ml-6"> البيانات الشخصية</a>
                <!-- Authentication -->
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold uppercase ml-6">
                        تسجيل الخروج
                    </button>
                </form>
            @endguest
            <a href="#footer" class="bg-blue-500 mr-3 rounded-full text-xs font-semibold text-white uppercase py-3 px-5">
                اشترك في النشرة البريدية
            </a>
        </div>
    </nav>
</section>
@if (session('success'))
    <div id="success-alert" class="mt-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">تم إرسال</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
        <span onclick="hideAlert()" class="absolute top-0 bottom-0 left-0 px-4 py-3" id="close">
    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 20 20"><title>إغلاق</title><path
            d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
  </span>
    </div>
@endif
@error('email')
<div id="danger-alert" class="mt-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
    <strong class="font-bold">عذراً</strong>
    <span class="block sm:inline">{{ $message }}</span>
    <span onclick="hideAlert()" class="absolute top-0 bottom-0 left-0 px-4 py-3" id="close">
    <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 20 20"><title>إغلاق</title><path
            d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
  </span>
</div>
@enderror
<section class="px-6 py-8">
    {{ $slot }}
    <footer id="footer" class="bg-gray-100 border border-black border-opacity-5 rounded-xl text-center py-16 px-10 mt-16">
        <img src="/images/lary-newsletter-icon.svg" alt="" class="mx-auto -mb-6" style="width: 145px;">
        <h5 class="text-3xl">اشترك بالنشرة البريدية، عشان نرسل لك آخر التجارب</h5>
        <p class="text-sm mt-3">نوعدك ماراح نزعجك بكثرة الرسائل</p>

        <div class="mt-10">
            <div class="relative inline-block mx-auto lg:bg-gray-200 rounded-full">

                <form method="POST" action="/newsletter" class="lg:flex text-sm">
                    @csrf
                    <div class="lg:py-3 lg:px-5 flex items-center">
                        <label for="email" class="hidden lg:inline-block">
                            <img src="/images/mailbox-icon.svg" alt="mailbox letter">
                        </label>

                        <input id="email" name="email" type="text" placeholder="أدخل بريدك الإلكتروني"
                               class="lg:bg-transparent py-2 lg:py-0 mr-2 focus-within:outline-none">
                    </div>

                    <button type="submit"
                            class="transition-colors duration-300 bg-blue-500 hover:bg-blue-600 mt-4 lg:mt-0 lg:mr-3 rounded-full text-xs font-semibold text-white uppercase py-3 px-8"
                    >
                        إشتراك
                    </button>
                </form>
            </div>
        </div>
    </footer>
</section>
</body>
</html>
<script>
    function hideAlert(){
        document.getElementById('success-alert').classList.add('hidden');
    }
</script>
