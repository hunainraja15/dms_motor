@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h3>Tutti i livelli di allestimento</h1>
        <div class="">
            @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createTrimLevelModal">Nuovo</button>
            @endif
        </div>
    </div>

    <div class="card-body">
        
        {{-- Trim Levels Table --}}
        <table class="table table-bordered dataTable" >
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Allestimento (Trim)</th>
                    <th>Prezzo base</th>
                    <th>Prezzo senza IVA</th>
                    @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                    <th>Azioni</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($trim_levels as $index => $trim_level)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $trim_level->name }}</td>
                        <td>{{ $trim_level->allestimento }}</td>
                        <td>{{ $trim_level->base_price }}</td>
                        <td>€{{ number_format($trim_level->base_price, 2) }}</td>
                        @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                        <td>
                            {{-- Edit Button --}}
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editTrimLevelModal{{ $trim_level->id }}">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            {{-- Delete Button --}}
                            <form action="{{ route('trim_level.destroy', $trim_level->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Sei sicuro di voler eliminare questo livello di allestimento?');">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    {{-- Edit Modal for this Trim Level --}}
                    <div class="modal fade" id="editTrimLevelModal{{ $trim_level->id }}" tabindex="-1" aria-labelledby="editTrimLevelModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('trim_level.update', $trim_level->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editTrimLevelModalLabel">Modifica livello di assetto</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                                    </div>
                                    <div class="modal-body">
                                        
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nomes</label>
                                            <input type="text" class="form-control" name="name" value="{{ $trim_level->name }}" >
                                        </div>
                                        <div class="mb-3">
                                            <label for="allestimento" class="form-label">Allestimento (Trim)</label>
                                            <input type="text" class="form-control" name="allestimento" value="{{ $trim_level->allestimento }}" >
                                        </div>
                                        <div class="mb-3">
                                            <label for="base_price" class="form-label">Prezzo base</label>
                                            <input type="number" class="form-control base_price" name="base_price" value="{{ $trim_level->base_price }}" >
                                        </div>
                                        <div class="mb-3">
                                            
                                            <label for="vat_price" class="form-label">Prezzo senza IVA</label>
                                            <input type="number" id="vat_price" class="form-control" value="{{ $trim_level->vat_price }}" name="vat_price" readonly>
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
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Create Trim Level Modal --}}
<div class="modal fade" id="createTrimLevelModal" tabindex="-1" aria-labelledby="createTrimLevelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('trim_level.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createTrimLevelModalLabel">Aggiungi livello di allestimento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i> </button>
                </div>
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control" name="name" >
                    </div>
                    <div class="mb-3">
                        <label for="allestimento" class="form-label">Allestimento (Trim)</label>
                        <input type="text" class="form-control" name="allestimento" >
                    </div>
                    <div class="mb-3">
                        <label for="base_price" class="form-label">Prezzo base (Dealer Price with VAT)</label>
                        <input 
                            type="number" 
                            class="form-control base_price" 
                            id="base_price" 
                            min="0" 
                            name="base_price" 
                            placeholder="Enter price with VAT" 
                            >
                    </div>
                    <div class="mb-3">
                        <label for="vat_price" class="form-label">Prezzo senza IVA</label>
                        <input type="number" id="vat_price" class="form-control" name="vat_price" readonly>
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


@endsection

@section('js')
<script>
    $(document).on('input', '.base_price', function () {
        const price = parseFloat($(this).val()) || 0;
        const vat = price / 1.22; // Adjust the denominator for the VAT rate (e.g., 1.22 for 22% VAT).
        $(this).closest('.modal-body').find('#vat_price').val(vat.toFixed(2));
    });
    </script> 
@endsection