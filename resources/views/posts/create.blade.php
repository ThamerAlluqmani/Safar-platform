<x-layout>
    <section class="px-6 py-8 mx-auto max-w-2xl">
        <h1 class="text-lg font-bold mb-5">
            نشر تجربة جديدة
        </h1>
        <div class="border border-gray-200 p-6 rounded-xl">

            <form action="{{ route('posts.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <x-form.input name="title" arabicName="العنوان" required="required"/>
                <x-form.textarea name="description" arabicName="الوصف" required="required" />
                <x-form.select :options="$categories" name="category_id" arabicName="التصنيف" required="required"/>
                <x-form.input name="thumbnail" arabicName="صورة العرض" type="file" />
                <x-primary-button>نشر</x-primary-button>
            </form>
        </div>
    </section>
</x-layout>
