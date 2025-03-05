@extends('layouts.app')
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-6 col-12">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-12">
                        <div class="card">
                            <span class="mask bg-primary opacity-10 border-radius-lg"></span>
                            <div class="card-body p-3 position-relative">
                                <div class="row">
                                    <div class="col-8 text-start">
                                        <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                            <i class="fa-regular fa-circle-user fa-lg" style="color: #000;"></i>
                                        </div>
                                        <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                            {{ $dealers ?? 0 }}
                                        </h5>
                                        <span class="text-white text-sm">Total Dealers</span>
                                    </div>
                                    <div class="col-4">
                                        <div class="dropdown text-end mb-6">
                                            
                                        </div>
                                        <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">
                                            {{ $percentageChange >= 0 ? '+' : '' }}{{ $percentageChange }}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 col-md-6 col-12 mt-4 mt-md-0">
                        <div class="card">
                            <span class="mask bg-dark opacity-10 border-radius-lg"></span>
                            <div class="card-body p-3 position-relative">
                                <div class="row">
                                    <div class="col-8 text-start">
                                        <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                            <i class="fa-solid fa-house-fire fa-lg" style="color: #000;"></i>
                                        </div>
                                        <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                            {{ $accessories ?? 0 }}
                                        </h5>
                                        <span class="text-white text-sm">Total Accessories</span>
                                    </div>
                                    <div class="col-4">
                                        <div class="dropstart text-end mb-6">
                                            
                                        </div>
                                        <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">
                                        {{ $accessoriesPercentageChange >= 0 ? '+' : '' }}{{ $accessoriesPercentageChange }}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-6 col-md-6 col-12 mt-4">
                        <div class="card">
                            <span class="mask bg-dark opacity-10 border-radius-lg"></span>
                            <div class="card-body p-3 position-relative">
                                <div class="row">
                                    <div class="col-8 text-start">
                                        <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                            <i class="fa-solid fa-chart-diagram fa-lg" style="color: #000;"></i>
                                        </div>
                                        <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                            {{ $trim_levels ?? 0 }}
                                        </h5>
                                        <span class="text-white text-sm">Total Trim Levels</span>
                                    </div>
                                    <div class="col-4">
                                        <div class="dropdown text-end mb-6">
                                            
                                        </div>
                                        <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">
                                            {{ $trimLevelsPercentageChange >= 0 ? '+' : '' }}{{ $trimLevelsPercentageChange }}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-12 mt-4 mt-md-0">
                        <div class="card">
                            <span class="mask bg-dark opacity-10 border-radius-lg"></span>
                            <div class="card-body p-3 position-relative">
                                <div class="row">
                                    <div class="col-8 text-start">
                                        <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                                            <i class="fa-solid fa-users fa-lg" style="color: #000;"></i>
                                        </div>
                                        <h5 class="text-white font-weight-bolder mb-0 mt-3">
                                            {{ $Sellers ?? 0 }}
                                        </h5>
                                        <span class="text-white text-sm">Total Sellers</span>
                                    </div>
                                    <div class="col-4">
                                        <div class="dropstart text-end mb-6">
                                            
                                        </div>
                                        <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">
                                            {{ $percentageChange >= 0 ? '+' : '' }}{{ $percentageChange }}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="col-lg-6 col-12 mt-4 mt-lg-0">
                <div class="card shadow h-100">
                    <canvas id="accessoriesChart" class="chart-canvas p-3" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="row my-4">
            <div class="col-lg-8 col-md-6 mb-md-0 mb-4">
                <div class="card">
                    <div class="card-header pb-0">
                        <div class="row">
                            <div class="col-lg-6 col-7">
                                <h6>Purchases</h6>
                                <p class="text-sm mb-0">
                                    <i class="fa fa-check text-info" aria-hidden="true"></i>
                                    <span class="font-weight-bold ms-1">{{ $purchases->count() }} acquisti</span> questo mese
                                </p>
                            </div>
                            <div class="col-lg-6 col-5 my-auto text-end">
                                <div class="dropdown float-lg-end pe-4">
                                    <a class="cursor-pointer" id="dropdownTable" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa fa-ellipsis-v text-secondary"></i>
                                    </a>
                                    <ul class="dropdown-menu px-2 py-3 ms-sm-n4 ms-n5" aria-labelledby="dropdownTable">
                                        <li><a class="dropdown-item border-radius-md" href="javascript:;">Action</a></li>
                                        <li><a class="dropdown-item border-radius-md" href="javascript:;">Another action</a></li>
                                        <li><a class="dropdown-item border-radius-md" href="javascript:;">Something else here</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Modello di auto</th>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Rivenditore</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stato</th>
                                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tipo di carburante Number</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchases as $purchase)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <h6 class="mb-0 text-sm">{{ $purchase->car_model }}</h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-xs font-weight-bold">
                                                    {{ $purchase->dealer->name ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="text-xs font-weight-bold">{{ $purchase->status }}</span>
                                            </td>
                                            <td>{{ $purchase->car->fuel_type ?? 'N/A' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100">
                    <canvas id="AllChart" class="chart-canvas p-3" height="220"></canvas>
                </div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var ctx = document.getElementById("accessoriesChart").getContext("2d");
    
            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: @json($labels), // Last 5 dates
                    datasets: [{
                        label: "Accessories Added",
                        backgroundColor: "#4CAF50",
                        hoverBackgroundColor: "#45a049",
                        borderRadius: 5,
                        data: @json($data), // Count of accessories per date
                        maxBarThickness: 15
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: "top",
                            labels: {
                                color: "#333",
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { display: true, color: "rgba(0, 0, 0, 0.1)" },
                            ticks: { color: "#333", font: { size: 12 } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: "#333", font: { size: 12 } }
                        }
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var ctx = document.getElementById("AllChart").getContext("2d");
    
            new Chart(ctx, {
                type: "pie", // Change type to pie chart
                data: {
                    labels: @json($labels), // Labels: Trim Levels, Accessories, Transmissions, Cars
                    datasets: [{
                        label: "Vehicle Data Distribution",
                        backgroundColor: ["#FF5733", "#4CAF50", "#FFC107", "#3498DB"], // Different colors for segments
                        hoverBackgroundColor: ["#E64A19", "#388E3C", "#FFA000", "#2E86C1"],
                        data: @json($values), // Data values: counts of trim_levels, accessories, transmissions, cars
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: "top",
                            labels: {
                                color: "#333",
                                font: { size: 14 }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
