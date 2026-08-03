<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Produto</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nome do Produto</label>
                        <input type="text" name="name" value="{{ $product->name }}" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Categoria</label>
                        <select name="category_id" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                            <option value="">Sem Categoria</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Preço (Opcional)</label>
                        <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Descrição</label>
                        <textarea name="description" rows="4" class="shadow border rounded w-full py-2 px-3 text-gray-700">{{ $product->description }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Imagem Atual</label>
                        @if($product->image_path)
                            <img src="{{ Storage::url($product->image_path) }}" class="h-32 mb-2 border p-1 rounded">
                        @endif
                        <input type="file" name="image" class="w-full">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Ordem de Exibição</label>
                        <input type="number" name="display_order" value="{{ $product->display_order }}" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Atualizar</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
