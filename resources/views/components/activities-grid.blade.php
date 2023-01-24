@props(['activities'])
<x-activity-featured-card :activity="$activities[0]"/>

@if($activities->count() > 1)
    <div class="lg:grid lg:grid-cols-6">
        @foreach($activities->skip(1) as $activity)
            <x-activity-card :activity="$activity" class="{{ $loop->iteration < 3 ? 'col-span-3' : 'col-span-2' }}" />
        @endforeach
    </div>
@endif
