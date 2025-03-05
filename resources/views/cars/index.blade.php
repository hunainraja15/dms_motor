@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h3>Tutte le configurazioni dell'auto</h3>
        <div>
            @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
            <a href="{{route('download.csv')}}" class="btn btn-success mb-3" >Esporta CSV</a>
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createCarModal">Nuovo</button>
            @endif
        </div>
    </div>
    <div class="card-body">
        <table class="table dataTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Livello di Finitura</th>
                    <th>Tipo di Carburante</th>
                    <th>Trasmissione</th>
                    <th>Prezzo con IVA</th>
                    <th>vat price</th>
                    <th>Stato</th>
                    @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                    <th>Azioni</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($cars as $index => $car)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $car->trimLevel->name }}</td>
                    <td>{{ $car->fuel_type }}</td>
                    <td>{{ $car->transmission->name }}</td>
                    <td>{{ number_format($car->price, 2) }}€</td>
                    <td>{{ number_format($car->vat_price, 2) }}€</td>
                    <td>
                        @if($car->fuel_type == 'Benzina')
                            Benzina
                        @elseif($car->fuel_type == 'Diesel')
                            Diesel
                        @elseif($car->fuel_type == 'GPL')
                            GPL
                        @elseif($car->fuel_type == 'Elettrico')
                            Elettrico
                        @elseif($car->fuel_type == 'Ibrido')
                            Ibrido
                        @else
                            Non Specificato
                        @endif
                    </td>
                    
                    
                    @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                    <td>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editCarModal{{$car->id}}"><i class="fa-solid fa-pen-to-square"></i></button>
                        <form action="{{ route('cars.destroy', $car->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </td>
                    @endif
                </tr>

                {{-- Edit Car Modal --}}
                <div class="modal fade" id="editCarModal{{$car->id}}" tabindex="-1" aria-labelledby="editCarModalLabel{{$car->id}}" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ route('cars.update', $car->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editCarModalLabel{{$car->id}}">Modifica Auto</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="production_id" class="form-label">productions</label>
                                                <select class="form-select" name="production_id" required>
                                                    <option value="" disabled>Seleziona Modello</option>
                                                    @foreach ($productions as $production)
                                                        <option value="{{ $production->id }}" {{ $car->production_id == $production->id ? 'selected' : '' }}>{{ $production->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="" class="form-label">Livello di Finitura</label>
                                                <select class="form-select" name="trim_level_id" required>
                                                    <option value="" disabled>Seleziona Livello di Finitura</option>
                                                    @foreach ($trim_levels as $trim_level)
                                                        <option value="{{ $trim_level->id }}" {{ $car->trim_level_id == $trim_level->id ? 'selected' : '' }}>{{ $trim_level->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="fuel_type" class="form-label">Tipo di Carburante</label>
                                                <select class="form-select" name="fuel_type" required>
                                                    <option value="" disabled>Seleziona Tipo di Carburante</option>
                                                    <option value="Benzina" {{ $car->fuel_type == 'Benzina' ? 'selected' : '' }}>Benzina</option>
                                                    <option value="Diesel" {{ $car->fuel_type == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                                                    <option value="GPL" {{ $car->fuel_type == 'GPL' ? 'selected' : '' }}>GPL</option>
                                                    <option value="Elettrico" {{ $car->fuel_type == 'Elettrico' ? 'selected' : '' }}>Elettrico</option>
                                                    <option value="Ibrido" {{ $car->fuel_type == 'Ibrido' ? 'selected' : '' }}>Ibrido</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="transmission" class="form-label">Trasmissione</label>
                                                <select class="form-select" name="transmission_id" required>
                                                    <option value="" disabled>Seleziona Trasmissione</option>
                                                    @foreach ($transmissions as $transmission)
                                                        <option value="{{ $transmission->id }}" {{ $car->transmission_id == $transmission->id ? 'selected' : '' }}>{{ $transmission->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="price" class="form-label">Prezzo con IVA (€)</label>
                                                <input type="number" class="form-control price" name="price" id="price" value="{{ $car->price }}" step="0.01" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="vat_price" class="form-label">Prezzo senza IVA</label>
                                                <input type="number" id="vat_price" class="form-control" name="vat_price" value="{{ $car->vat_price }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="mb-3">
                                            <label for="status" class="form-label">Stato del veicolo</label>
                                            <select class="form-select" name="status" required>
                                                <option value="" disabled selected>Seleziona Stato del veicolo</option>
                                                <option value="Available" {{ $car->status == 'Available' ? 'selected' : '' }}>Disponibile</option>
                                                <option value="Reserved" {{ $car->status == 'Reserved' ? 'selected' : '' }}>Prenotato</option>
                                                <option value="Booked" {{ $car->status == 'Booked' ? 'selected' : '' }}>Prenotato</option>
                                                <option value="Sold" {{ $car->status == 'Sold' ? 'selected' : '' }}>Venduto</option>
                                            </select>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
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

{{-- Create Car Modal --}}
<div class="modal fade" id="createCarModal" tabindex="-1" aria-labelledby="createCarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('cars.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createCarModalLabel">Aggiungi Auto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                            <label for="production_id" class="form-label">productions</label>
                            <select class="form-select" name="production_id" required>
                                    <option value="" disabled>Seleziona Modello</option>
                                    @foreach ($productions as $production)
                                        <option value="{{ $production->id }}">{{ $production->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                        <div class="col-md-6">
                            
                            <div class="mb-3">
                                <label for="trim_level_id" class="form-label">Livello di Finitura</label>
                                <select class="form-select" name="trim_level_id" required>
                                    <option value="" disabled>Seleziona Livello di Finitura</option>
                                    @foreach ($trim_levels as $trim_level)
                                        <option value="{{ $trim_level->id }}">{{ $trim_level->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                    </div>
                    
                    <div class="row">

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fuel_type" class="form-label">Tipo di Carburante</label>
                                <select class="form-select" name="fuel_type" required>
                                    <option value="" disabled>Seleziona Tipo di Carburante</option>
                                    <option value="Benzina">Benzina</option>
                                    <option value="Diesel">Diesel</option>
                                    <option value="GPL">GPL</option>
                                    <option value="Elettrico">Elettrico</option>
                                    <option value="Ibrido">Ibrido</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="transmission_id" class="form-label">Trasmissione</label>
                                <select class="form-select" name="transmission_id" required>
                                    <option value="" disabled>Seleziona Trasmissione</option>
                                    @foreach ($transmissions as $transmission)
                                        <option value="{{ $transmission->id }}">{{ $transmission->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label">Prezzo con IVA</label>
                                <input type="number" class="form-control price" name="price" id="price" placeholder="Inserisci il prezzo con IVA" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="vat_price" class="form-label">Prezzo senza IVA</label>
                                <input type="number" id="vat_price" class="form-control" name="vat_price" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3">
                            <label for="status" class="form-label">Stato del veicolo</label>
                            <select class="form-select" name="status" required>
                                <option value="" disabled>Seleziona Stato del veicolo</option>
                                <option value="Available">Disponibile</option>
                                <option value="Reserved">Prenotato</option>
                                <option value="Booked">Prenotato</option>
                                <option value="Sold">Venduto</option>
                            </select>
                        </div>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-primary">Aggiungi</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('js')
<script>
$(document).on('input', '.price', function () {
    const price = parseFloat($(this).val()) || 0;
    const vat = price / 1.22; // Adjust the denominator for the VAT rate (e.g., 1.22 for 22% VAT).
    $(this).closest('.modal-body').find('#vat_price').val(vat.toFixed(2));
});
</script>
@endsection
