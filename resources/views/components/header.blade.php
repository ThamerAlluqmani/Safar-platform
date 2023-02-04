@props([
    'categories',
])
<header class="max-w-xl mx-auto mt-20 text-center">
    <h1 class="text-4xl">
        منصة <span class="text-blue-500">سفر</span> لمشاركة تجارب الرحلات
    </h1>

    <h2 class="inline-flex mt-2">
        <a href="https://thameralluqmani.github.io/">By Thamer Alluqmani</a>
        <img src="/images/lary-head.svg"
                                                       alt="Head of Lary the mascot"></h2>

    <p class="text-sm mt-14">
        المنصة التي من خلالها يتم نشر تجارب السفر والرحلات وإدراج الصور ومقاطع الفيديو الخاصة بالتجارب
    </p>

    <div class="space-y-2 lg:space-y-0 lg:space-x-4 mt-8">
        <!--  التصنيفات -->
        <div class="relative flex lg:inline-flex items-center bg-gray-100 rounded-xl mb-4">
            <svg class="transform -rotate-90 absolute pointer-events-none" style="left: 12px;" width="22"
                 height="22" viewBox="0 0 22 22">
                <g fill="none" fill-rule="evenodd">
                    <path stroke="#000" stroke-opacity=".012" stroke-width=".5" d="M21 1v20.16H.84V1z">
                    </path>
                    <path fill="#222"
                          d="M13.854 7.224l-3.847 3.856 3.847 3.856-1.184 1.184-5.04-5.04 5.04-5.04z"></path>
                </g>
            </svg>
            <select class="flex-1 appearance-none bg-transparent py-2 pr-3 pl-9 text-sm font-semibold"
                    onchange="location = this.value;">
                <option value="category" disabled selected>التصنيف
                </option>
                <option  value="/" >جميع الأصناف</option>
                @foreach($categories as $category)
                    <option value="/?category={{ $category->shortcut }}"
                        {{ $category->shortcut == request('category') ? "selected" : "" }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>


        </div>

        <!-- Search -->
        <div class="relative flex lg:inline-flex items-center">
            <form method="GET" action="#">
                <div class="bg-gray-100 flex lg:inline-flex px-3 py-2 mb-4 rounded-xl">
                    <input type="text" name="search" placeholder="ابحث عن تجربة"
                           class="bg-transparent placeholder-black font-semibold text-sm"
                           value="{{ request('search') }}"
                    >
                </div>
                <button type="submit"
                        class="transition-colors duration-300 bg-blue-500 hover:bg-blue-600  rounded-xl text-xs font-semibold text-white uppercase px-6 py-2 mb-4"
                >
                    بحث
                </button>
            </form>
        </div>
    </div>
</header>
