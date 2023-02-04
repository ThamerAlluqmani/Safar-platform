@props(['options' , 'name' , 'arabicName' , 'required' => 'required'])

<x-form.field>
    <x-form.label name="{{ $name }}" arabicName="{{ $arabicName }}" />
    <select class="border border-gray-400 p-2 w-full"
            type="text"
            name="{{ $name }}"
            id="{{ $name }}"
            {{ $required }}
    >
        @foreach($options as $option)
            <option
                value="{{ $option->id }}"
                {{ old($name) == $option->id ? 'selected' : '' }}
            >
                {{ $option->name }}
            </option>
        @endforeach
    </select>
    <x-form.error name="{{ $name }}"/>
</x-form.field>
