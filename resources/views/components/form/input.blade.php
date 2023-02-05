@props(['post' => null , 'name' , 'arabicName' , 'type' => 'text' , 'required' => 'required'])

<x-form.field>
    <x-form.label name="{{ $name }}" arabicName="{{ $arabicName }}" />
    <input class="border border-gray-400 p-2 w-full"
           type="{{ $type }}"
           name="{{ $name }}"
           @if($post)
             value="{{ $post->$name }}"
           @else
             value="{{ old($name) }}"
           @endif
           id="{{ $name }}"
        {{ $required }}
    >
    <x-form.error name="{{ $name }}"/>
</x-form.field>
