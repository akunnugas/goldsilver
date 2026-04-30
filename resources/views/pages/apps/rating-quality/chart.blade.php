@php
    $chartConfig = $chart ?? ['labels' => [], 'datasets' => []];
@endphp

<x-layout.admin>
    <x-slot:title>
        Grafik Kualitas Modul
    </x-slot:title>
    <x-slot:subtitle>
        Visualisasi rata-rata skor per pertanyaan untuk setiap modul
    </x-slot:subtitle>

    <x-quantum-alert />

    <div class="card">
        <div class="card__body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Grafik Rata-rata Rating per Modul</h3>
                <form id="filter-chart-tenant" method="GET" action="{{ route('apps.rating-quality.chart') }}">
                    <x-quantum.form.dropdown type="select" id="filter-tenant" name="tenant"
                        placeholder="Pilih Klien" :options="$filterTenants"
                        value="{{ $tenantValue ?? '' }}" />
                </form>
            </div>

            @if (!empty($chartConfig['labels']))
                <div style="height: 360px;">
                    <canvas id="ratingQualityChart"></canvas>
                </div>
            @else
                <p class="text-muted mb-0">Belum ada data untuk ditampilkan pada grafik.</p>
            @endif
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            $(document).ready(function() {
                $('#filter-chart-tenant').on('click', '.dropdown__option', function() {
                    $('#filter-chart-tenant').submit();
                });

                const chartConfig = @json($chartConfig);

                if (chartConfig.labels && chartConfig.labels.length && document.getElementById('ratingQualityChart')) {
                    const ctx = document.getElementById('ratingQualityChart').getContext('2d');

                    const colors = {
                        fitur: 'rgba(59, 130, 246, 0.8)',
                        kemudahan: 'rgba(16, 185, 129, 0.8)',
                        kenyamanan: 'rgba(245, 158, 11, 0.8)',
                    };

                    const borderColors = {
                        fitur: 'rgba(37, 99, 235, 1)',
                        kemudahan: 'rgba(5, 150, 105, 1)',
                        kenyamanan: 'rgba(217, 119, 6, 1)',
                    };

                    const datasets = chartConfig.datasets.map((dataset, index) => {
                        const key = index === 0 ? 'fitur' : (index === 1 ? 'kemudahan' : 'kenyamanan');

                        return {
                            label: dataset.label,
                            data: dataset.data,
                            backgroundColor: colors[key],
                            borderColor: borderColors[key],
                            borderWidth: 1,
                        };
                    });

                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: chartConfig.labels,
                            datasets: datasets,
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    suggestedMax: 5,
                                    ticks: {
                                        stepSize: 1,
                                    },
                                    title: {
                                        display: true,
                                        text: 'Skor Rata-rata (0-5)',
                                    },
                                },
                                x: {
                                    ticks: {
                                        autoSkip: false,
                                        maxRotation: 45,
                                        minRotation: 0,
                                    },
                                },
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.dataset.label || '';
                                            const value = context.parsed.y ?? 0;
                                            return `${label}: ${value.toFixed(2)}`;
                                        },
                                        afterBody: function(context) {
                                            const index = context[0]?.dataIndex ?? 0;
                                            const respondents = chartConfig.respondents?.[index] ?? null;
                                            if (respondents === null || respondents === undefined) {
                                                return '';
                                            }
                                            return `Jumlah responden: ${respondents}`;
                                        },
                                    },
                                },
                            },
                        },
                    });
                }
            });
        </script>
    @endpush
</x-layout.admin>

