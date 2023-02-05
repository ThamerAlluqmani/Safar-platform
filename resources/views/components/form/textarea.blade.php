@props(['post' => null, 'name' , 'arabicName' , 'type' => 'text' , 'required' => ''])

<x-form.field>
    <x-form.label name="{{ $name }}" arabicName="{{ $arabicName }}" />
    <textarea class="border border-gray-400 p-2 w-full"
              cols="30"
              rows="10"
              type="text"
              name="{{ $name }}"
              id="{{ $name }}"
              {{ $required }}
    >@if($post){{ $post->$name }}@else{{ old($name) }}@endif</textarea>
    <x-form.error name="{{ $name }}"/>
</x-form.field>
