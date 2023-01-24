<x-layout>
    <article>
        <h4>
            {{ $author->name }}
        </h4>
        الفعاليات اللي كتبها :
        @foreach($author->activities as $activity)
            <p>
                <a href="/{{ $activity->id }}">{{ $activity->title }}</a>
            </p>
        @endforeach
        <a href="/">العودة</a>
    </article>
</x-layout>
