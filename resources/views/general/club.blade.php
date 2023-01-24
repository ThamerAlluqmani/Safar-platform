<x-layout>
    <article>
        <h4>
            {{ $club->name }}
        </h4>
        <h5>
            {{ $club->university->name }}
        </h5>
        الانشطة الحالية:
        @foreach($activities as $activity)
            <article>
                <h4>
                    <a href="/{{ $activity->id }}">{{ $activity->title }}</a>
                </h4>
            </article>
        @endforeach
        <p class="mt-5">
            <a  style="border-top: 1px solid black" href="/">العودة</a>
        </p>
    </article>
</x-layout>
