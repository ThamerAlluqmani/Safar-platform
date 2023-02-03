<x-layout>
    <article>
        <h4>
            {{ $category->name }} التصنيف:
        </h4>
        <h3>التجارب:</h3>
        @foreach($posts as $post)
            <article>
                <h4>
                    <a href="/{{ $post->id }}">{{ $post->title }}</a>
                </h4>
            </article>
        @endforeach
        <p class="mt-5">
            <a  style="border-top: 1px solid black" href="/">العودة</a>
        </p>
    </article>
</x-layout>
