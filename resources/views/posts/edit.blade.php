<x-layout>
    <section class="px-6 py-8 mx-auto max-w-2xl">
        <h1 class="text-lg font-bold mb-5">
            تعديل تجربة تم نشرها مسبقاً
        </h1>
        <div class="border border-gray-200 p-6 rounded-xl">

            <form action="{{ route('posts.update' , $post->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <x-form.input :post="$post" name="title" arabicName="العنوان" required="required"/>
                <x-form.textarea :post="$post"  name="description" arabicName="الوصف" required="required" />
                <x-form.select :post="$post"  :options="$categories" name="category_id" arabicName="التصنيف" required="required"/>
                <x-form.input  name="thumbnail" arabicName="صورة العرض" type="file" required="" />
                <x-primary-button>تعديل</x-primary-button>
            </form>
        </div>
    </section>
</x-layout>
