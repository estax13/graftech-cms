<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detalhes da Mensagem
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 font-bold uppercase">Nome</p>
                            <p class="text-lg">{{ $message->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-bold uppercase">Telefone/WhatsApp</p>
                            <p class="text-lg">
                                {{ $message->phone }}
                                <a href="https://wa.me/55{{ preg_replace('/\D/', '', $message->phone) }}" target="_blank" class="ml-2 text-sm bg-green-500 text-white px-2 py-1 rounded">
                                    Responder no WhatsApp
                                </a>
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 font-bold uppercase">Data</p>
                            <p class="text-lg">{{ $message->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        @php
                            $extra = json_decode($message->dynamic_fields, true) ?? [];
                        @endphp
                        <div>
                            <p class="text-sm text-gray-500 font-bold uppercase">Serviço de Interesse</p>
                            <p class="text-lg">{{ $extra['service_interest'] ?? 'Não informado' }}</p>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <p class="text-sm text-gray-500 font-bold uppercase mb-2">Mensagem do Cliente</p>
                        <div class="bg-gray-50 p-4 rounded border text-gray-800 whitespace-pre-line">
                            {{ $message->message }}
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between">
                        <a href="{{ route('admin.messages.index') }}" class="text-blue-500 hover:underline">&larr; Voltar para a lista</a>

                        <form action="{{ route('admin.messages.update', $message) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <button type="submit" name="is_read" value="0" class="text-yellow-600 hover:underline">Marcar como não lida</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
