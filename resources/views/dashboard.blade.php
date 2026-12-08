{{-- File: resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $monthlyTotal = collect($monthly)->sum('total');
    $monthlyAverage = count($monthly) > 0 ? $monthlyTotal / count($monthly) : 0;
    $topBooksTotal = collect($topBooks)->sum('total');
    $statusTotal = collect($byStatus)->sum();
    $categoryTotal = collect($byCategory)->sum();
@endphp

@section('content')
    <x-ui.page-header
        title="Dashboard"
        subtitle="A quiet snapshot of the library's collection, members, and lending activity."
    >
        <a href="{{ route('loans.report') }}" class="btn btn-secondary">
            <x-ui.icon name="analytics" class="h-4 w-4" />
            <span>View report</span>
        </a>
        <a href="{{ route('loans.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" class="h-4 w-4" />
            <span>New loan</span>
        </a>
    </x-ui.page-header>

    @if ($apiError)
        <div class="alert alert-error" role="alert">
            <x-ui.icon name="alert" class="mt-0.5 h-5 w-5 shrink-0" />
            <div>
                <p class="font-medium">Live statistics are temporarily unavailable.</p>
                <p>Start the internal API server on port 8012 or check <code>INTERNAL_API_TOKEN</code>.</p>
            </div>
        </div>
    @endif

    <div class="stat-grid">
        <x-ui.stat-card
            label="Total Books"
            :value="$stats['total_books']"
            meta="Across the collection"
            icon="book"
            tone="accent"
        />
        <x-ui.stat-card
            label="Members"
            :value="$stats['total_members']"
            meta="Registered borrowers"
            icon="users"
            tone="default"
        />
        <x-ui.stat-card
            label="Active Loans"
            :value="$stats['active_loans']"
            meta="Currently out"
            icon="loan"
            tone="warning"
        />
        <x-ui.stat-card
            label="Overdue Loans"
            :value="$stats['overdue_loans']"
            meta="Past the due date"
            icon="alert"
            tone="danger"
        />
        <x-ui.stat-card
            label="Total Fines"
            :value="number_format((float) $stats['total_fines'], 2)"
            :meta="'Unpaid: '.number_format((float) ($stats['unpaid_fines'] ?? 0), 2)"
            icon="cash"
            tone="success"
        />
    </div>

    <div class="chart-grid">
        <section class="chart-card">
            <div class="chart-header">
                <div>
                    <h2 class="chart-title">Loans per month</h2>
                    <p class="chart-caption">
                        Last six months · {{ number_format($monthlyTotal) }} loans · avg {{ number_format($monthlyAverage, 1) }}
                    </p>
                </div>
            </div>

            @if ($monthlyTotal > 0)
                <div class="h-64">
                    <canvas id="monthlyChart" aria-label="Loans per month" role="img"></canvas>
                </div>
            @else
                <div class="chart-empty">
                    <x-ui.icon name="analytics" class="h-6 w-6" />
                    <p>No loans in the last six months.</p>
                </div>
            @endif

            <p class="sr-only">
                Loans per month:
                @foreach ($monthly as $month)
                    {{ $month['label'] }} {{ number_format((int) $month['total']) }}@if (! $loop->last), @endif
                @endforeach.
            </p>
        </section>

        <section class="chart-card">
            <div class="chart-header">
                <div>
                    <h2 class="chart-title">Most borrowed books</h2>
                    <p class="chart-caption">
                        Top five titles · {{ number_format($topBooksTotal) }} borrows
                    </p>
                </div>
            </div>

            @if ($topBooksTotal > 0)
                <div class="h-64">
                    <canvas id="topBooksChart" aria-label="Most borrowed books" role="img"></canvas>
                </div>
            @else
                <div class="chart-empty">
                    <x-ui.icon name="book" class="h-6 w-6" />
                    <p>No borrowing activity yet.</p>
                </div>
            @endif

            <p class="sr-only">
                Most borrowed books:
                @foreach ($topBooks as $book)
                    {{ $book['title'] }} {{ number_format((int) $book['total']) }}@if (! $loop->last), @endif
                @endforeach.
            </p>
        </section>

        <section class="chart-card">
            <div class="chart-header">
                <div>
                    <h2 class="chart-title">Loans by status</h2>
                    <p class="chart-caption">
                        Current distribution · {{ number_format($statusTotal) }} loans
                    </p>
                </div>
            </div>

            @if ($statusTotal > 0)
                <div class="h-64">
                    <canvas id="statusChart" aria-label="Loans by status" role="img"></canvas>
                </div>
            @else
                <div class="chart-empty">
                    <x-ui.icon name="loan" class="h-6 w-6" />
                    <p>No loans to summarise yet.</p>
                </div>
            @endif

            <p class="sr-only">
                Loans by status:
                @foreach ($byStatus as $status => $total)
                    {{ ucfirst($status) }} {{ number_format((int) $total) }}@if (! $loop->last), @endif
                @endforeach.
            </p>
        </section>

        <section class="chart-card">
            <div class="chart-header">
                <div>
                    <h2 class="chart-title">Borrowed titles by category</h2>
                    <p class="chart-caption">
                        Ranked by borrow count · {{ number_format($categoryTotal) }} titles
                    </p>
                </div>
            </div>

            @if ($categoryTotal > 0)
                <div class="h-64">
                    <canvas id="categoryChart" aria-label="Loans by category" role="img"></canvas>
                </div>
            @else
                <div class="chart-empty">
                    <x-ui.icon name="tag" class="h-6 w-6" />
                    <p>No category activity yet.</p>
                </div>
            @endif

            <p class="sr-only">
                Borrowed titles by category:
                @foreach (collect($byCategory)->sortDesc() as $category => $total)
                    {{ $category }} {{ number_format((int) $total) }}@if (! $loop->last), @endif
                @endforeach.
            </p>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/chart.umd.min.js') }}"></script>
    <script>
        const monthly = @json($monthly);
        const topBooks = @json($topBooks);
        const byStatus = @json($byStatus);
        const byCategory = @json($byCategory);

        const themeStyles = getComputedStyle(document.documentElement);
        const textColor = themeStyles.getPropertyValue('--chart-text').trim() || '#64748b';
        const gridColor = themeStyles.getPropertyValue('--chart-grid').trim() || '#e2e8f0';
        const tooltipColor = themeStyles.getPropertyValue('--chart-tooltip').trim() || '#ffffff';
        const tooltipTextColor = themeStyles.getPropertyValue('--chart-tooltip-text').trim() || textColor;
        const fontFamily = 'Instrument Sans, ui-sans-serif, system-ui, sans-serif';

        const fullNumber = new Intl.NumberFormat('en-US');
        const compactNumber = new Intl.NumberFormat('en-US', {
            notation: 'compact',
            maximumFractionDigits: 1,
        });

        const truncate = (value, max = 28) => (
            value.length > max ? `${value.slice(0, max - 1)}…` : value
        );

        Chart.defaults.color = textColor;
        Chart.defaults.borderColor = gridColor;
        Chart.defaults.font.family = fontFamily;

        const tooltipOptions = {
            backgroundColor: tooltipColor,
            titleColor: tooltipTextColor,
            bodyColor: tooltipTextColor,
            borderColor: gridColor,
            borderWidth: 1,
            padding: 10,
            cornerRadius: 8,
            displayColors: true,
            boxWidth: 8,
            boxHeight: 8,
            usePointStyle: true,
        };

        const baseOptions = {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 500,
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: tooltipOptions,
            },
        };

        // Draw the value at the end/top of each bar without a chart plugin dependency.
        const valueLabels = (horizontal = false) => ({
            id: `valueLabels-${horizontal ? 'horizontal' : 'vertical'}`,
            afterDatasetsDraw(chart) {
                const meta = chart.getDatasetMeta(0);
                const { ctx } = chart;

                ctx.save();
                ctx.fillStyle = textColor;
                ctx.font = `500 11px ${fontFamily}`;

                if (horizontal) {
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                } else {
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                }

                meta.data.forEach((element, index) => {
                    const value = Number(chart.data.datasets[0].data[index] || 0);

                    if (value <= 0) {
                        return;
                    }

                    if (horizontal) {
                        ctx.fillText(compactNumber.format(value), element.x + 8, element.y);
                    } else {
                        ctx.fillText(compactNumber.format(value), element.x, element.y - 8);
                    }
                });

                ctx.restore();
            },
        });

        // Show the total in the middle of the status doughnut.
        const centreTotal = {
            id: 'centreTotal',
            afterDraw(chart) {
                const meta = chart.getDatasetMeta(0);
                const firstArc = meta.data[0];

                if (! firstArc) {
                    return;
                }

                const total = chart.data.datasets[0].data.reduce(
                    (sum, value) => sum + Number(value || 0),
                    0
                );

                if (total <= 0) {
                    return;
                }

                const { ctx } = chart;
                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = textColor;
                ctx.font = `600 24px ${fontFamily}`;
                ctx.fillText(fullNumber.format(total), firstArc.x, firstArc.y - 6);
                ctx.globalAlpha = 0.6;
                ctx.font = `500 11px ${fontFamily}`;
                ctx.fillText('loans', firstArc.x, firstArc.y + 18);
                ctx.restore();
            },
        };

        const monthlyCanvas = document.getElementById('monthlyChart');

        if (monthlyCanvas) {
            new Chart(monthlyCanvas, {
                type: 'bar',
                data: {
                    labels: monthly.map((item) => item.label),
                    datasets: [{
                        label: 'Loans',
                        data: monthly.map((item) => Number(item.total)),
                        backgroundColor: '#4f46e5',
                        borderRadius: 6,
                        maxBarThickness: 34,
                    }],
                },
                options: {
                    ...baseOptions,
                    layout: {
                        padding: { top: 22 },
                    },
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: {
                            ...tooltipOptions,
                            callbacks: {
                                label: (context) => `Loans: ${fullNumber.format(context.parsed.y)}`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: textColor },
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: textColor,
                                precision: 0,
                                callback: (value) => compactNumber.format(value),
                            },
                            grid: { color: gridColor },
                        },
                    },
                },
                plugins: [valueLabels(false)],
            });
        }

        const topBooksCanvas = document.getElementById('topBooksChart');

        if (topBooksCanvas) {
            const topBookLabels = topBooks.map((item) => item.title);

            new Chart(topBooksCanvas, {
                type: 'bar',
                data: {
                    labels: topBookLabels,
                    datasets: [{
                        label: 'Times borrowed',
                        data: topBooks.map((item) => Number(item.total)),
                        backgroundColor: '#0ea5e9',
                        borderRadius: 6,
                        maxBarThickness: 26,
                    }],
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y',
                    layout: {
                        padding: { right: 34 },
                    },
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: {
                            ...tooltipOptions,
                            callbacks: {
                                label: (context) => `${context.label}: ${fullNumber.format(context.parsed.x)}`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                color: textColor,
                                precision: 0,
                                callback: (value) => compactNumber.format(value),
                            },
                            grid: { color: gridColor },
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                color: textColor,
                                callback: (value, index) => truncate(topBookLabels[index], 26),
                            },
                        },
                    },
                },
                plugins: [valueLabels(true)],
            });
        }

        const statusCanvas = document.getElementById('statusChart');

        if (statusCanvas) {
            const statusOrder = ['borrowed', 'returned', 'late'];
            const statusColors = {
                borrowed: '#f59e0b',
                returned: '#10b981',
                late: '#ef4444',
            };
            const statusEntries = [
                ...statusOrder
                    .filter((status) => Object.prototype.hasOwnProperty.call(byStatus, status))
                    .map((status) => [status, Number(byStatus[status])]),
                ...Object.entries(byStatus)
                    .filter(([status]) => ! statusOrder.includes(status))
                    .map(([status, total]) => [status, Number(total)]),
            ];
            const statusLabels = statusEntries.map(
                ([status]) => status.charAt(0).toUpperCase() + status.slice(1)
            );
            const statusValues = statusEntries.map(([, total]) => total);
            const statusColours = statusEntries.map(
                ([status]) => statusColors[status] || '#94a3b8'
            );

            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: statusColours,
                        borderWidth: 0,
                    }],
                },
                options: {
                    ...baseOptions,
                    cutout: '64%',
                    plugins: {
                        ...baseOptions.plugins,
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                color: textColor,
                                usePointStyle: true,
                                boxWidth: 8,
                                boxHeight: 8,
                                padding: 16,
                                generateLabels(chart) {
                                    const dataset = chart.data.datasets[0];
                                    const total = dataset.data.reduce(
                                        (sum, value) => sum + Number(value || 0),
                                        0
                                    );

                                    return chart.data.labels.map((label, index) => {
                                        const value = Number(dataset.data[index] || 0);
                                        const percentage = total
                                            ? Math.round((value / total) * 100)
                                            : 0;

                                        return {
                                            text: `${label} · ${percentage}%`,
                                            fillStyle: dataset.backgroundColor[index],
                                            strokeStyle: 'transparent',
                                            lineWidth: 0,
                                            pointStyle: 'circle',
                                            hidden: false,
                                            index,
                                        };
                                    });
                                },
                            },
                        },
                        tooltip: {
                            ...tooltipOptions,
                            callbacks: {
                                label(context) {
                                    const dataset = context.dataset;
                                    const value = Number(context.parsed || 0);
                                    const total = dataset.data.reduce(
                                        (sum, item) => sum + Number(item || 0),
                                        0
                                    );
                                    const percentage = total
                                        ? Math.round((value / total) * 100)
                                        : 0;

                                    return `${context.label}: ${fullNumber.format(value)} (${percentage}%)`;
                                },
                            },
                        },
                    },
                },
                plugins: [centreTotal],
            });
        }

        const categoryCanvas = document.getElementById('categoryChart');

        if (categoryCanvas) {
            const categoryEntries = Object.entries(byCategory)
                .map(([category, total]) => [category, Number(total)])
                .sort((a, b) => b[1] - a[1]);
            const topCategories = categoryEntries.slice(0, 6);
            const otherTotal = categoryEntries
                .slice(6)
                .reduce((sum, [, total]) => sum + total, 0);

            if (otherTotal > 0) {
                topCategories.push(['Other', otherTotal]);
            }

            const categoryLabels = topCategories.map(([category]) => category);
            const categoryValues = topCategories.map(([, total]) => total);
            const categoryColours = topCategories.map(
                ([category]) => (category === 'Other' ? '#94a3b8' : '#4f46e5')
            );

            new Chart(categoryCanvas, {
                type: 'bar',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        label: 'Loans',
                        data: categoryValues,
                        backgroundColor: categoryColours,
                        borderRadius: 6,
                        maxBarThickness: 26,
                    }],
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y',
                    layout: {
                        padding: { right: 34 },
                    },
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: {
                            ...tooltipOptions,
                            callbacks: {
                                label: (context) => `${context.label}: ${fullNumber.format(context.parsed.x)}`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                color: textColor,
                                precision: 0,
                                callback: (value) => compactNumber.format(value),
                            },
                            grid: { color: gridColor },
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                color: textColor,
                                callback: (value, index) => truncate(categoryLabels[index], 26),
                            },
                        },
                    },
                },
                plugins: [valueLabels(true)],
            });
        }
    </script>
@endpush
