<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Novo Banner</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Imagem (obrigatório)</label>
                        <input type="file" name="image" class="w-full" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Título</label>
                        <input type="text" name="title" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Subtítulo</label>
                        <input type="text" name="subtitle" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Texto do Botão</label>
                        <input type="text" name="button_text" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Link do Botão</label>
                        <input type="text" name="button_link" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">
                            <input type="checkbox" name="is_active" value="1" checked>
                            Ativo
                        </label>
                    </div>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Salvar</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
