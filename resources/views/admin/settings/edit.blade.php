<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Configurações do Site</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Informações da Empresa</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nome da Empresa</label>
                                <input type="text" name="company_name" value="{{ $setting->company_name ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">E-mail de Contato</label>
                                <input type="email" name="company_email" value="{{ $setting->company_email ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Telefone/WhatsApp Principal</label>
                                <input type="text" name="company_phone" value="{{ $setting->company_phone ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Endereço Físico</label>
                                <input type="text" name="company_address" value="{{ $setting->company_address ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                        </div>

                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Redes Sociais</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">WhatsApp (Apenas números)</label>
                                <input type="text" name="social_whatsapp" value="{{ $setting->social_whatsapp ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Instagram (Link)</label>
                                <input type="text" name="social_instagram" value="{{ $setting->social_instagram ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Facebook (Link)</label>
                                <input type="text" name="social_facebook" value="{{ $setting->social_facebook ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                        </div>

                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Identidade Visual (Logo, Cores)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Logo Principal</label>
                                @if($setting->logo_path ?? false)
                                    <img src="{{ Storage::url($setting->logo_path) }}" class="h-16 mb-2 border p-1 rounded">
                                @endif
                                <input type="file" name="logo" class="w-full">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Favicon</label>
                                @if($setting->favicon_path ?? false)
                                    <img src="{{ Storage::url($setting->favicon_path) }}" class="h-8 mb-2 border p-1 rounded">
                                @endif
                                <input type="file" name="favicon" class="w-full">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Cor Primária</label>
                                <input type="color" name="color_primary" value="{{ $setting->color_primary ?? '#00FF00' }}" class="h-10 w-24">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Cor Secundária</label>
                                <input type="color" name="color_secondary" value="{{ $setting->color_secondary ?? '#008000' }}" class="h-10 w-24">
                            </div>
                        </div>

                        <h3 class="text-lg font-bold mb-4 border-b pb-2">SEO (Otimização para Buscas)</h3>
                        <div class="mb-6">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Título do Site (Meta Title)</label>
                                <input type="text" name="seo_title" value="{{ $setting->seo_title ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Descrição (Meta Description)</label>
                                <textarea name="seo_description" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">{{ $setting->seo_description ?? '' }}</textarea>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Palavras-chave (Meta Keywords separadas por vírgula)</label>
                                <input type="text" name="seo_keywords" value="{{ $setting->seo_keywords ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight">
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Salvar Configurações
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
