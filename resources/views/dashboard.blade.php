<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="p-4 bg-green-100 rounded-lg shadow-sm border border-green-200">
                            <h3 class="text-lg font-bold text-green-800">Serviços</h3>
                            <p class="text-3xl font-semibold text-green-600">{{ $servicesCount }}</p>
                        </div>
                        <div class="p-4 bg-blue-100 rounded-lg shadow-sm border border-blue-200">
                            <h3 class="text-lg font-bold text-blue-800">Produtos</h3>
                            <p class="text-3xl font-semibold text-blue-600">{{ $productsCount }}</p>
                        </div>
                        <div class="p-4 bg-yellow-100 rounded-lg shadow-sm border border-yellow-200">
                            <h3 class="text-lg font-bold text-yellow-800">Depoimentos</h3>
                            <p class="text-3xl font-semibold text-yellow-600">{{ $testimonialsCount }}</p>
                        </div>
                        <div class="p-4 bg-purple-100 rounded-lg shadow-sm border border-purple-200">
                            <h3 class="text-lg font-bold text-purple-800">Mensagens</h3>
                            <p class="text-3xl font-semibold text-purple-600">{{ $messagesCount }}</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <canvas id="overviewChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if(window.Chart) {
            const ctx = document.getElementById('overviewChart').getContext('2d');
            const myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Serviços', 'Produtos', 'Depoimentos', 'Mensagens'],
                    datasets: [{
                        label: 'Estatísticas',
                        data: [{{ $servicesCount }}, {{ $productsCount }}, {{ $testimonialsCount }}, {{ $messagesCount }}],
                        backgroundColor: [
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)',
                            'rgba(153, 102, 255, 0.2)'
                        ],
                        borderColor: [
                            'rgba(75, 192, 192, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    });
    </script>
</x-app-layout>
