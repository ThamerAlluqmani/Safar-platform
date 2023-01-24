<x-layout>
    <article>
        <h4>
            {{ $university->name }}
        </h4>
        الاندية الطلابية:
        @foreach($clubs as $club)
            <article>
                <h4>
                    <a href="/clubs/{{ $club->shortcut }}">{{ $club->name }}</a>
                </h4>
            </article>
        @endforeach
        <p class="mt-5">
            <a  style="border-top: 1px solid black" href="/">العودة</a>
        </p>
    </article>
</x-layout>
