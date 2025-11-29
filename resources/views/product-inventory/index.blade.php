@extends('layout.product-inventory')

@section('content')
    <div>
        @include('layout.sidebar')
    </div>
    <div class="container dashboard-container">

        <h2 class="text-center" style="font-weight:700; margin-bottom:25px;">
            📊 Profit & Loss Dashboard
        </h2>
        <h4 class="text-center" style="margin-top:10px; color:#555;">
            Showing report for: <b>{{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}</b>
        </h4>


        <form method="GET" action="{{ url('/product-inventory') }}" class="text-center mb-4">
            <label for="month">Month:</label>
            <select name="month" id="month">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>

            <label for="year" style="margin-left:10px;">Year:</label>
            <select name="year" id="year">
                @for ($y = date('Y'); $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>

            <button type="submit" class="btn btn-primary btn-sm" style="margin-left:10px;">
                Filter
            </button>
        </form>


        <!-- Summary Cards -->
        <div class="row text-center">
            <div class="col-md-4">
                <div class="card-box">
                    <div class="card-title">Total Sales</div>
                    <div class="big-value text-success">₱{{ number_format($totalSales, 2) }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box">
                    <div class="card-title">Total Cost</div>
                    <div class="big-value text-danger">₱{{ number_format($totalCost, 2) }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box">
                    <div class="card-title">Total Profit</div>
                    <div class="big-value" style="color:{{ $totalProfit >= 0 ? '#28a745' : '#dc3545' }}">
                        ₱{{ number_format($totalProfit, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row">
            <div class="col-md-6 chart-col">
                <canvas id="monthlyProfitChart" height="150"></canvas>
            </div>
            <div class="col-md-6 chart-col">
                <canvas id="brandProfitChart" height="150"></canvas>
            </div>
        </div>

        <!-- Table Section -->
        <div class="card-box">
            <div class="card-title" style="margin-bottom:15px;">📦 Product Inventory</div>
            <div class="table-responsive">
                <table id="inventoryTable" class="table table-bordered table-striped" width="100%">
                    <thead>
                        <tr class="text-center">
                            <th>Item</th>
                            <th>Description</th>
                            <th>Brand</th>
                            <th>Unit</th>
                            <th>Qty</th>
                            <th>Cost</th>
                            <th>Price</th>
                            <th>Profit</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <?php $profit = ($item->price - $item->cost_price) * $item->quantity; ?>
                            <tr>
                                <td>{{ $item->item_name }}</td>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->brand }}</td>
                                <td>{{ $item->unit }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>₱{{ number_format($item->cost_price, 2) }}</td>
                                <td>₱{{ number_format($item->price, 2) }}</td>
                                <td style="color:{{ $profit >= 0 ? 'green' : 'red' }}">
                                    ₱{{ number_format($profit, 2) }}
                                </td>
                                <td>{{ date('Y-m-d', strtotime($item->created_at)) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <script>
        $(function() {
            // ✅ DataTable
            $('#inventoryTable').DataTable({
                responsive: true,
                pageLength: 8,
                order: [
                    [8, "desc"]
                ] // sort by date
            });

            // 📊 Monthly Profit Chart
            new Chart($('#monthlyProfitChart'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($monthlyProfits)) !!},
                    datasets: [{
                        label: "Profit (₱)",
                        data: {!! json_encode(array_values($monthlyProfits)) !!},
                        backgroundColor: "#28a745",
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }]
                    }
                }
            });

            // 🏷️ Brand Profit Chart
            new Chart($('#brandProfitChart'), {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode(array_keys($brandProfits)) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($brandProfits)) !!},
                        backgroundColor: ["#007bff", "#28a745", "#ffc107", "#dc3545", "#17a2b8",
                            "#6f42c1", "#fd7e14"
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    legend: {
                        position: 'bottom'
                    }
                }
            });
        });
    </script>
@endsection
