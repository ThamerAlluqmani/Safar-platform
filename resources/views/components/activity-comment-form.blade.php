@props([
'id'
])
<form action="{{ route('comment.store' , $id) }}" method="post"
      class="border border-gray-200 p-6 rounded-xl">
    @csrf


    <header class="flex items-center">
        @auth
        <img src="https://i.pravatar.cc/60?u={{ auth()->id() }}" width="40" height="40"
             class="rounded-full">
        @endauth
        @auth
            <h2 class="mr-2">هل تريد المشاركة؟ ضع تعليقك</h2>
        @else
            <h2 class="mr-2">هل تريد المشاركة؟ سجل دخولك</h2>
        @endauth

    </header>
    <div class="mt-6">
        <textarea required @guest disabled @endguest placeholder="شاركنا وش ودك تقول" class="p-2 w-full text-sm focus:outline-none" name="comment" cols="30" rows="3"></textarea>
    @error('comment')
        <span class="text-red-600">{{ $message }}</span>
    @enderror
    </div>
    @auth
        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200 pt-6">
            <button class="bg-blue-500 text-white uppercase font-semibold text-xs py-2 px-10 rounded-2xl hover:bg-blue-600" type="submit">إرسال</button>
        </div>
    @else
        <div class="flex justify-end mt-6 pt-6 border-t border-gray-200 pt-6">
            <a href="{{ route('login') }}" class="bg-blue-500 text-white uppercase font-semibold text-xs py-2 px-10 rounded-2xl hover:bg-blue-600">تسجيل الدخول</a>
        </div>
    @endauth


</form>
