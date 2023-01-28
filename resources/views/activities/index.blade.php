<x-layout>
    <x-header :clubs="$clubs" :universities="$universities"/>
    <main class="max-w-6xl mx-auto mt-6 lg:mt-20 space-y-6">
        @if($activities->count())
            <x-activities-grid :activities="$activities"/>
            {{ $activities->links() }}
        @else
            <h6 class="text-center">

                عذراً، لم يتم العثور على
                    <br>

                @if(request('search'))
                   " {{ request('search') }} "
                @elseif(request('university'))
                    " {{ request('university') }} "
                @elseif(request('club'))
                    " {{ request('club') }} "

                @else
                أي فعالية حالياً٫ عد لنا مرة أخرى او اشترك حتى تصلك الفعاليات أول بأول
                @endif
            </h6>
        @endif
    </main>
</x-layout>
