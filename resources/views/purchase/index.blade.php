@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Tutti i livelli di allestimento</h3>
            <div>
                @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                <a href="{{route('download.purchase.csv')}}" class="btn btn-success mb-3" >Esporta CSV</a>
                    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createpurchaseModal">
                        Nuovo
                    </button>
                @endif
            </div>
        </div>
        <div class="card-body">
            <table class="table table-bordered dataTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Modello di auto</th>
                        <th>Numero di riferimento</th>
                        <th>Numero fattura</th>
                        <th>Data fattura</th>
                        <th>Pagato</th>
                        <th>Stato</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $index => $purchase)
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $purchase->car_model }}</td>
                        <td>{{ $purchase->reference_number }}</td>
                        <td>{{ $purchase->purchase_invoice_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($purchase->purchase_invoice_date)->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge {{ $purchase->paid == 'yes' ? 'bg-success' : 'bg-danger' }}">
                                {{ $purchase->paid == 'yes' ? 'Sì' : 'No' }}
                            </span>
                        </td>
                        <td>
                            @if ($purchase->status == 'china')
                                <span class="badge bg-primary">Azionario Cina</span>
                            @elseif ($purchase->status == 'germany')
                                <span class="badge bg-warning">Azionario Germania</span>
                            @elseif ($purchase->status == 'italy')
                                <span class="badge bg-success">Stock Italia</span>
                            @else
                                <span class="badge bg-secondary">In produzione</span>
                            @endif
                        </td>
                        <td>
                            <a data-bs-toggle="modal" data-bs-target="#editepurchaseModal-{{ $index + 1 }}"
                                class="btn btn-sm btn-primary"><i class="fa-solid fa-pen-to-square"></i></a>
                            <form action="{{ route('purchase.destroy', $purchase->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Sei sicuro?')"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                            <a href="{{ route('purchase.invoice', $purchase->id) }}" class="btn btn-success">
                                <i class="fa-solid fa-file-invoice"></i>
                            </a>
                        </td>
                        </tr>

                        {{-- Edit Purchase Modal --}}
                        <div class="modal fade" id="editepurchaseModal-{{ $index + 1 }}" tabindex="-1"
                            aria-labelledby="editepurchaseModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('purchase.update', $purchase->id) }}" method="POST">
                                    @csrf

                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editepurchaseModalLabel">Aggiungi livello di
                                                allestimento</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"><i class="fa-regular fa-circle-xmark"></i> </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="car_model" class="form-label">Modello di auto</label>
                                                        <input type="text"
                                                            class="form-control @error('car_model') is-invalid @enderror"
                                                            id="car_model" name="car_model"
                                                            value="{{ $purchase->car_model }}">
                                                        @error('car_model')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="interior_color" class="form-label">Colore
                                                            esterno</label>
                                                        <select name="interior_color"
                                                            class="form-control @error('interior_color') is-invalid @enderror"
                                                            id="interior_color">
                                                            <option disabled value="">Seleziona colore</option>
                                                            @foreach ($productions as $production)
                                                                <option value="{{ $production->id }}"
                                                                    {{ $purchase->interior_color == $production->id ? 'selected' : '' }}>
                                                                    {{ $production->name . ' | ' . $production->color }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('interior_color')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="reference_number" class="form-label">Numero di
                                                            riferimento dell'ordine
                                                            d'acquisto</label>
                                                        <input type="text"
                                                            class="form-control @error('reference_number') is-invalid @enderror"
                                                            id="reference_number" name="reference_number"
                                                            value="{{ $purchase->reference_number }}">
                                                        @error('reference_number')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="purchase_invoice_number" class="form-label">Numero della
                                                            fattura di
                                                            acquisto</label>
                                                        <input type="text"
                                                            class="form-control @error('purchase_invoice_number') is-invalid @enderror"
                                                            id="purchase_invoice_number" name="purchase_invoice_number"
                                                            value="{{ $purchase->purchase_invoice_number }}">
                                                        @error('purchase_invoice_number')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="purchase_invoice_date" class="form-label">Data della
                                                            fattura di
                                                            acquisto</label>
                                                        <input type="date"
                                                            class="form-control @error('purchase_invoice_date') is-invalid @enderror"
                                                            id="purchase_invoice_date" name="purchase_invoice_date"
                                                            value="{{ $purchase->purchase_invoice_date }}">
                                                        @error('purchase_invoice_date')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="paid" class="form-label">Pagato</label>
                                                        <select name="paid" id="paid"
                                                            class="form-control @error('paid') is-invalid @enderror">
                                                            <option disabled value="">Seleziona A pagamento</option>
                                                            <option value="yes"
                                                                {{ $purchase->paid == 'yes' ? 'selected' : '' }}>SÌ
                                                            </option>
                                                            <option value="no"
                                                                {{ $purchase->paid == 'no' ? 'selected' : '' }}>No</option>
                                                        </select>
                                                        @error('paid')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="status" class="form-label">Stato</label>
                                                        <select name="status" id="status"
                                                            class="form-control @error('status') is-invalid @enderror">
                                                            <option disabled value="">Seleziona Stato</option>
                                                            <option value="china"
                                                                {{ $purchase->status == 'china' ? 'selected' : '' }}>
                                                                Azionario
                                                                Cina</option>
                                                            <option value="germany"
                                                                {{ $purchase->status == 'germany' ? 'selected' : '' }}>
                                                                Azionario Germania</option>
                                                            <option value="italy"
                                                                {{ $purchase->status == 'italy' ? 'selected' : '' }}>Stock
                                                                Italia</option>
                                                            <option value="in_production"
                                                                {{ $purchase->status == 'in_production' ? 'selected' : '' }}>
                                                                In produzione</option>
                                                        </select>
                                                        @error('status')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="dealers" class="form-label">Rivenditori</label>
                                                        <select name="dealers"
                                                            class="form-control @error('dealers') is-invalid @enderror"
                                                            id="dealers">
                                                            <option disabled value="">Seleziona Rivenditori</option>
                                                            @foreach ($dealers as $Dealer)
                                                                <option value="{{ $Dealer->id }}"
                                                                    {{ $purchase->dealers == $Dealer->id ? 'selected' : '' }}>
                                                                    {{ $Dealer->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('dealers')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="deference" class="form-label">Riferimento (telaio
                                                            precedente)</label>
                                                        <input type="text"
                                                            class="form-control @error('deference') is-invalid @enderror"
                                                            id="deference" name="deference"
                                                            value="{{ $purchase->deference }}">
                                                        @error('deference')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="trimLevels" class="form-label">Livelli di
                                                            assetto</label>
                                                        <select name="trimLevels"
                                                            class="form-control @error('trimLevels') is-invalid @enderror"
                                                            id="trimLevels">
                                                            <option disabled value="">Seleziona Livello di assetto
                                                            </option>
                                                            @foreach ($trimLevels as $trimLevel)
                                                                <option value="{{ $trimLevel->id }}"
                                                                    {{ $purchase->trimLevels == $trimLevel->id ? 'selected' : '' }}>
                                                                    {{ $trimLevel->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('trimLevels')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col">
                                                    <div class="mb-3">

                                                        <label for="car_id" class="form-label">Auto (tipo di
                                                            carburante)</label>
                                                        <select name="car_id"
                                                            class="form-control @error('car_id') is-invalid @enderror"
                                                            id="car_id">
                                                            <option disabled value="">Seleziona Auto (tipo di
                                                                carburante)</option>
                                                            @foreach ($cars as $car)
                                                                <option value="{{ $car->id }}"
                                                                    {{ $purchase->car_id == $car->id ? 'selected' : '' }}>
                                                                    {{ $car->fuel_type }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('car_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Vicino</button>
                                            <button type="submit" class="btn btn-primary">Salva</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>

    {{-- Create Purchase Modal --}}
    <div class="modal fade" id="createpurchaseModal" tabindex="-1" aria-labelledby="createpurchaseModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('purchase.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createpurchaseModalLabel">Aggiungi livello di allestimento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                                class="fa-regular fa-circle-xmark"></i> </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="car_model" class="form-label">Modello di auto</label>
                                    <input type="text" class="form-control @error('car_model') is-invalid @enderror"
                                        id="car_model" name="car_model" value="{{ old('car_model') }}">
                                    @error('car_model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="interior_color" class="form-label">Colore esterno</label>
                                    <select name="interior_color"
                                        class="form-control @error('interior_color') is-invalid @enderror"
                                        id="interior_color">
                                        <option disabled value="">Seleziona colore</option>
                                        @foreach ($productions as $production)
                                            <option value="{{ $production->id }}"
                                                {{ old('interior_color') == $production->id ? 'selected' : '' }}>
                                                {{ $production->name . ' | ' . $production->color }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('interior_color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="reference_number" class="form-label">Numero di riferimento dell'ordine
                                        d'acquisto</label>
                                    <input type="text"
                                        class="form-control @error('reference_number') is-invalid @enderror"
                                        id="reference_number" name="reference_number"
                                        value="{{ old('reference_number') }}">
                                    @error('reference_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="purchase_invoice_number" class="form-label">Numero della fattura di
                                        acquisto</label>
                                    <input type="text"
                                        class="form-control @error('purchase_invoice_number') is-invalid @enderror"
                                        id="purchase_invoice_number" name="purchase_invoice_number"
                                        value="{{ old('purchase_invoice_number') }}">
                                    @error('purchase_invoice_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="purchase_invoice_date" class="form-label">Data della fattura di
                                        acquisto</label>
                                    <input type="date"
                                        class="form-control @error('purchase_invoice_date') is-invalid @enderror"
                                        id="purchase_invoice_date" name="purchase_invoice_date"
                                        value="{{ old('purchase_invoice_date') }}">
                                    @error('purchase_invoice_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="paid" class="form-label">Pagato</label>
                                    <select name="paid" id="paid"
                                        class="form-control @error('paid') is-invalid @enderror">
                                        <option disabled value="">Seleziona A pagamento</option>
                                        <option value="yes" {{ old('paid') == 'yes' ? 'selected' : '' }}>SÌ</option>
                                        <option value="no" {{ old('paid') == 'no' ? 'selected' : '' }}>No</option>
                                    </select>
                                    @error('paid')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Stato</label>
                                    <select name="status" id="status"
                                        class="form-control @error('status') is-invalid @enderror">
                                        <option disabled value="">Seleziona Stato</option>
                                        <option value="china" {{ old('status') == 'china' ? 'selected' : '' }}>Azionario
                                            Cina</option>
                                        <option value="germany" {{ old('status') == 'germany' ? 'selected' : '' }}>
                                            Azionario Germania</option>
                                        <option value="italy" {{ old('status') == 'italy' ? 'selected' : '' }}>Stock
                                            Italia</option>
                                        <option value="in_production"
                                            {{ old('status') == 'in_production' ? 'selected' : '' }}>In produzione</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dealers" class="form-label">Rivenditori</label>
                                    <select name="dealers" class="form-control @error('dealers') is-invalid @enderror"
                                        id="dealers">
                                        <option disabled value="">Seleziona Rivenditori</option>
                                        @foreach ($dealers as $Dealer)
                                            <option value="{{ $Dealer->id }}"
                                                {{ old('dealers') == $Dealer->id ? 'selected' : '' }}>
                                                {{ $Dealer->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('dealers')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="deference" class="form-label">Riferimento (telaio precedente)</label>
                                    <input type="text" class="form-control @error('deference') is-invalid @enderror"
                                        id="deference" name="deference" value="{{ old('deference') }}">
                                    @error('deference')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="trimLevels" class="form-label">Livelli di assetto</label>
                                    <select name="trimLevels"
                                        class="form-control @error('trimLevels') is-invalid @enderror" id="trimLevels">
                                        <option disabled value="">Seleziona Livello di assetto</option>
                                        @foreach ($trimLevels as $trimLevel)
                                            <option value="{{ $trimLevel->id }}"
                                                {{ old('trimLevels') == $trimLevel->id ? 'selected' : '' }}>
                                                {{ $trimLevel->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('trimLevels')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <label for="car_id" class="form-label">Auto (tipo di carburante)</label>
                                    <select name="car_id" class="form-control @error('car_id') is-invalid @enderror"
                                        id="car_id">
                                        <option disabled value="">Seleziona Auto (tipo di carburante)</option>
                                        @foreach ($cars as $car)
                                            <option value="{{ $car->id }}"
                                                {{ old('car_id') == $car->id ? 'selected' : '' }}>
                                                {{ $car->fuel_type }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('car_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vicino</button>
                        <button type="submit" class="btn btn-primary">Salva</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Check if there are any validation errors
            @if ($errors->any())
                // Use Bootstrap's Modal JavaScript to open the modal
                var myModal = new bootstrap.Modal(document.getElementById('createpurchaseModal'));
                myModal.show();
            @endif
        });
    </script>
@endsection
