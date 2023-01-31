@props([
'comment'
])
<article class="flex bg-gray-100 border border-gray-200 p-6 rounded-xl">
    <div class="flex-shrink-0 ml-4">
        <img src="https://i.pravatar.cc/60?u={{ $comment->user->id }}" width="60" height="60" alt="img profile">
    </div>
    <div>
        <header class="mb-4">
            <h3 class="font-bold">{{ $comment->user->name }}</h3>
            <p class="text-xs">
                تم النشر
                <time>{{ $comment->created_at->diffForHumans() }}</time>
            </p>
        </header>
        <p>
            {{ $comment->comment }}
        </p>
    </div>
</article>
