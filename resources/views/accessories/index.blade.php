@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h3>Gestione Accessori</h3>
        <div class="">
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createAccessoryModal">Nuovo</button>
        </div>
    </div>

    <div class="card-body">
        {{-- Accessories Table --}}
        <table class="table table-bordered dataTable" >
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Prezzo</th>
                    <th>Prezzo vat</th>
                    <th>Descrizione</th>
                    @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                    <th>Azioni</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($accessories as $index => $accessory)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $accessory->name }}</td>
                        <td>{{ number_format($accessory->price, 2) }}€</td>
                        <td>{{ number_format($accessory->vat_price, 2) }}€</td>
                        <td>{{ $accessory->description }}</td>
                        @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                        <td>
                            {{-- Edit Button --}}
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editAccessoryModal{{ $accessory->id }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            {{-- Delete Button --}}
                            <form action="{{ route('accessories.destroy', $accessory->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Sei sicuro di voler eliminare questo accessorio?');">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    {{-- Edit Modal for this Accessory --}}
                    <div class="modal fade" id="editAccessoryModal{{ $accessory->id }}" tabindex="-1" aria-labelledby="editAccessoryModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('accessories.update', $accessory->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editAccessoryModalLabel">Modifica Accessorio</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="trim_levels" class="form-label">Trim Levels</label>
                                            <select name="trim_levels[]" id="trim_levels" class="form-control" multiple >
                                                @foreach($trim_levels as $trimLevel)
                                                    <option value="{{ $trimLevel->id }}" 
                                                        @if($accessory->trimLevels->contains($trimLevel->id)) selected @endif>
                                                        {{ $trimLevel->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nome</label>
                                            <input type="text" class="form-control" name="name" value="{{ $accessory->name }}" >
                                        </div>
                                        <div class="mb-3">
                                            <label for="price" class="form-label">Prezzo con IVA</label>
                                            <input type="number" class="form-control price" value="{{$accessory->price}}" name="price" id="price" placeholder="Inserisci il prezzo con IVA" step="0.01" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="vat_price" class="form-label">Prezzo senza IVA</label>
                                            <input type="number" id="vat_price" class="form-control" value="{{$accessory->vat_price}}" name="vat_price" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="description" class="form-label">Descrizione</label>
                                            <textarea class="form-control" name="description">{{ $accessory->description }}</textarea>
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

{{-- Create Accessory Modal --}}
<div class="modal fade" id="createAccessoryModal" tabindex="-1" aria-labelledby="createAccessoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('accessories.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createAccessoryModalLabel">Aggiungi Accessorio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="trim_levels" class="form-label">Trim Levels</label>
                        <select name="trim_levels[]" id="trim_levels" class="form-control js-select2-multi" multiple >
                            @foreach($trim_levels as $trimLevel)
                                <option value="{{ $trimLevel->id }}">{{ $trimLevel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control" name="name" >
                    </div>
                     <div class="mb-3">
                        <label for="price" class="form-label">Prezzo con IVA</label>
                        <input type="number" class="form-control price" name="price" id="price" placeholder="Inserisci il prezzo con IVA" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="vat_price" class="form-label">Prezzo senza IVA</label>
                        <input type="number" id="vat_price" class="form-control" name="vat_price" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrizione</label>
                        <textarea class="form-control" name="description"></textarea>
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
