<x-layout>
    <x-header :categories="$categories"/>
    <main class="max-w-6xl mx-auto mt-6 lg:mt-20 space-y-6">
        @if($posts->count())
            <x-posts-grid :posts="$posts"/>
            {{ $posts->links() }}
        @else
            <h6 class="text-center">

                عذراً، لم يتم العثور على
                    <br>

                @if(request('search'))
                   " {{ request('search') }} "
                @elseif(request('category'))
                    " {{ request('category') }} "

                @else
                أي فعالية حالياً٫ عد لنا مرة أخرى او اشترك حتى تصلك الفعاليات أول بأول
                @endif
            </h6>
        @endif
    </main>
</x-layout>
