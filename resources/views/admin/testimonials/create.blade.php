<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Novo Depoimento</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form action="{{ route('admin.testimonials.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nome</label>
                        <input type="text" name="name" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Texto</label>
                        <textarea name="text" rows="4" class="shadow border rounded w-full py-2 px-3 text-gray-700" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nota (1 a 5)</label>
                        <input type="number" name="rating" min="1" max="5" value="5" class="shadow border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Data (Opcional)</label>
                        <input type="date" name="date" class="shadow border rounded w-full py-2 px-3 text-gray-700">
                    </div>
                    <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded">Salvar</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
