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
                    <th>Modello</th>
                    <th>Nome</th>
                    <th>Prezzo base</th>
                    <th>Descrizione</th>
                    @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                    <th>Azioni</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($trim_levels as $index => $trim_level)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $trim_level->model->name ?? 'N/A' }}</td>
                        <td>{{ $trim_level->name }}</td>
                        <td>${{ number_format($trim_level->base_price, 2) }}</td>
                        <td>{{ $trim_level->description }}</td>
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
                                            <label for="model_id" class="form-label">Modello</label>
                                            <select name="model_id" class="form-select" required>
                                                @foreach ($models as $model)
                                                    <option value="{{ $model->id }}" {{ $model->id == $trim_level->model_id ? 'selected' : '' }}>
                                                        {{ $model->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nomes</label>
                                            <input type="text" class="form-control" name="name" value="{{ $trim_level->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="base_price" class="form-label">Prezzo base</label>
                                            <input type="number" class="form-control" name="base_price" value="{{ $trim_level->base_price }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="description" class="form-label">Descrizione</label>
                                            <textarea class="form-control" name="description">{{ $trim_level->description }}</textarea>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="model_id" class="form-label">Modello</label>
                        <select name="model_id" class="form-select" required>
                            <option value="" disabled selected>Seleziona un modello</option>
                            @foreach ($models as $model)
                                <option value="{{ $model->id }}">{{ $model->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="base_price" class="form-label">Prezzo base (Dealer Price with VAT)</label>
                        <input 
                            type="number" 
                            class="form-control" 
                            id="base_price" 
                            min="0" 
                            name="base_price" 
                            placeholder="Enter price with VAT" 
                            required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrizione</label>
                        <textarea class="form-control" name="description"></textarea>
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
