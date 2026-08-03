<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Banner</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Imagem Atual</label>
                        @if($banner->image_path)
                            <img src="{{ Storage::url($banner->image_path) }}" class="h-32 mb-2">
                        @endif
                        <input type="file" name="image" class="w-full">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Título</label>
                        <input type="text" name="title" value="{{ $banner->title }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Subtítulo</label>
                        <input type="text" name="subtitle" value="{{ $banner->subtitle }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Texto do Botão</label>
                        <input type="text" name="button_text" value="{{ $banner->button_text }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Link do Botão</label>
                        <input type="text" name="button_link" value="{{ $banner->button_link }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }}>
                            Ativo
                        </label>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Atualizar</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
