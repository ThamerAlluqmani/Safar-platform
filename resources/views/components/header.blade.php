@props([
    'clubs',
    'universities'
])
<header class="max-w-xl mx-auto mt-20 text-center">
    <h1 class="text-4xl">
        منصة <span class="text-blue-500">الاندية الطلابية</span> للانشطة والفعاليات
    </h1>

    <h2 class="inline-flex mt-2">
        <a href="https://thameralluqmani.github.io/">By Thamer Alluqmani</a>
        <img src="/images/lary-head.svg"
                                                       alt="Head of Lary the mascot"></h2>

    <p class="text-sm mt-14">
        المنصة التي من خلالها يتم تسهيل وتنظيم المشاركة في الانشطة والفعاليات التي تقام في الاندية الطلابية
    </p>

    <div class="space-y-2 lg:space-y-0 lg:space-x-4 mt-8">

        <!-- الجامعات -->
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
            <select class="flex-1 appearance-none bg-transparent py-2 pl-9 pr-3 text-sm font-semibold"
                    onchange="location = this.value;">
                <option  value="category" disabled selected>الجامعة
                </option>
                <option  value="/" >جميع الجامعات</option>
                @foreach($universities as $university)
                    <option value="/?university={{ $university->shortcut }}&{{http_build_query(request()->except('page'))}}"
                        {{ $university->shortcut == request('university') ? "selected" : "" }}>
                        {{ $university->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!--  الاندية -->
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
                <option value="category" disabled selected>النادي
                </option>
                <option  value="/" >جميع الاندية الطلابية</option>
                @foreach($clubs as $club)
                    <option value="/?club={{ $club->shortcut }}"
                        {{ $club->shortcut == request('club') ? "selected" : "" }}>
                        {{ $club->name }}
                    </option>
                @endforeach
            </select>


        </div>

        <!-- Search -->
        <div class="relative flex lg:inline-flex items-center bg-gray-100 rounded-xl px-3 py-2 mb-4">
            <form method="GET" action="#">
                <input type="text" name="search" placeholder="ابحث عن فعالية"
                       class="bg-transparent placeholder-black font-semibold text-sm"
                       value="{{ request('search') }}"
                >
            </form>
        </div>
    </div>
</header>
