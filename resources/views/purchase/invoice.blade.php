@extends('layouts.app')

@section('content')
<style>
    .invoice-container {
        width: 100%;
        max-width: 900px;
        margin: auto;
        padding: 20px;
        background: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
    }

    .invoice-header {
        text-align: center;
        padding-bottom: 20px;
        border-bottom: 2px solid #007bff;
    }

    .invoice-header h2 {
        margin: 0;
        color: #007bff;
        font-weight: bold;
    }

    .invoice-body {
        margin-top: 20px;
    }

    .invoice-section {
        margin-bottom: 20px;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #f8f9fa;
    }

    .table-responsive {
        overflow-x: auto;
    }

    @media print {
        .invoice-container {
            width: 100%;
            box-shadow: none !important;
            border: none !important;
        }
        .invoice-section {
            width: 100%;
        }
        .no-print {
            display: none;
        }
    }
</style>

<div class="container my-4">
    <div class="invoice-container">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <h2>Fattura di acquisto e tracciabilità del veicolo</h2>
            <p><strong>Fattura di acquisto e tracciabilità del veicolo:</strong> {{ date('d/m/Y') }}</p>
        </div>

        <!-- Invoice Body -->
        <div class="invoice-body">
            <!-- Buyer & Dealer Info -->
            <div class="row invoice-section">
                <div class="col-md-6">
                    <h5><strong>{{ $purchase->dealer->name ?? 'N/A' }}</strong></h5>
                    <p><strong>Numero di riferimento:</strong> {{ $purchase->reference_number }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5><strong>Dealer Information</strong></h5>
                    <p>Rivenditore: {{ $purchase->dealer->name ?? 'N/A' }}</p>
                    <p>Posizione: {{ $purchase->dealer->location ?? 'Unknown' }}</p>
                </div>
            </div>

            <!-- Vehicle Details -->
            <div class="invoice-section">
                <h5><strong>Dettagli del veicolo</strong></h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-primary">
                            <tr>
                                <th>Modello di auto</th>
                                <th>Livello di allestimento (numero di telaio)</th>
                                <th>Produzione (colore esterno)</th>
                                <th>Fuel Type</th>
                                <th>Transmission</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $purchase->car_model }}</td>
                                <td>{{ $purchase->trimLevel->name ?? 'N/A' }}</td>
                                <td>{{ $purchase->production->name ?? 'N/A' }}</td>
                                <td>{{ $purchase->car->fuel_type ?? 'N/A' }}</td>
                                <td>{{ $purchase->car->transmission->name ?? 'N/A' }}</td>
                                <td>€{{ number_format($purchase->car->price ?? 0, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Payment & Delivery Status -->
            <div class="invoice-section">
                <h5><strong>Stato del pagamento e della consegna</strong></h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-success">
                            <tr>
                                <th>Numero della fattura</th>
                                <th>Stato del pagamento</th>
                                <th>Data di consegna</th>
                                <th>Stato attuale</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $purchase->purchase_invoice_number }}</td>
                                <td>
                                    @if($purchase->paid === 'yes')
                                    Pagato ✅
                                    @else
                                    In attesa di ❌
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($purchase->purchase_invoice_date)->format('d/m/Y') }}</td>
                                <td>{{ ucfirst($purchase->status) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Additional Notes -->
            <div class="invoice-section">
                <h5><strong>Note aggiuntive</strong></h5>
                <p>Il veicolo ha superato tutte le ispezioni ed è in transito verso la destinazione finale. Verranno forniti aggiornamenti sul monitoraggio.</p>
            </div>
        </div>

        <!-- Print & Download Buttons -->
        <div class="text-center mt-4 no-print">
            <button class="d-print-none btn btn-primary me-2" onclick="window.print();">Stampa fattura</button>
            {{-- <button class="d-print-none btn btn-secondary">Download PDF</button> --}}
        </div>
    </div>
</div>
@endsection
