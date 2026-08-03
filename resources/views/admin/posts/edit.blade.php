<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Post</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Título</label>
                        <input type="text" name="title" value="{{ $post->title }}" class="shadow border rounded w-full py-2 px-3 text-gray-700 wysiwyg">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Conteúdo</label>
                        <textarea name="content" rows="10" class="shadow border rounded w-full py-2 px-3 text-gray-700 wysiwyg">{{ $post->content }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Imagem Atual</label>
                        @if($post->image_path)
                            <img src="{{ Storage::url($post->image_path) }}" class="h-32 mb-2">
                        @endif
                        <input type="file" name="image" class="w-full">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }}>
                            Publicado
                        </label>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Atualizar</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
