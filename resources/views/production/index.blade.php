@extends('layouts.app')

@section('content')
<style>
    .color-picker {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .color-box {
        width: 40px;
        height: 40px;
        border: 2px solid #ccc;
        border-radius: 5px;
        cursor: pointer;
    }
    .color-input {
        display: none;
    }
    .disabled {
        pointer-events: none;
        opacity: 0.6;
    }
    .color-box:hover {
        opacity: 0.8;
    }
</style>

<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Tutte le fasi produttive</h3>
            @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modelproduction_phases">
                Nuovo
            </button>
            @endif
        </div>
        <div class="card-body">

            <table class="table dataTable" >
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>Colore</th>
                        @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                        <th>Azioni</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($phases as $index => $phase)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $phase->name }}</td>
                            <td>
                                <div class="color-picker">
                                    <div class="color-box" style="background-color: {{ $phase->color }};"></div>
                                    <input disabled type="color" class="form-control form-control-color color-input" value="{{ $phase->color }}">
                                    {{ $phase->color }}
                                </div>
                            </td>
                            @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                            <td>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modelproduction_phases{{$phase->id}}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('production_phases.destroy', $phase->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Sei sicuro?')"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </td>
                            @endif
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade @if ($errors->any() && old('id') == $phase->id) show @endif" id="modelproduction_phases{{$phase->id}}" tabindex="-1" aria-labelledby="modelproduction_phases{{$phase->id}}Label" aria-hidden="true" style="@if ($errors->any() && old('id') == $phase->id) display: block; @endif">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modelproduction_phases{{$phase->id}}Label">Modifica fase</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                                    </div>
                                    <form action="{{ route('production_phases.update', $phase->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="name">Nome</label>
                                                <input type="text" name="name" class="form-control" value="{{ old('name', $phase->name) }}">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="color">Colore</label>
                                                <div class="color-box" style="background-color: {{ old('color', $phase->color) }};"></div>
                                                <input name="color" type="color" class="form-control form-control-color color-input" value="{{ old('color', $phase->color) }}">
                                                @error('color')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Salva fase</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade @if ($errors->any() && !request()->routeIs('production_phases.edit')) show @endif" id="modelproduction_phases" tabindex="-1" aria-labelledby="modelproduction_phasesLabel" aria-hidden="true" style="@if ($errors->any() && !request()->routeIs('production_phases.edit')) display: block; @endif">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modelproduction_phasesLabel">Crea nuovo modello</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <form action="{{ route('production_phases.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Nome</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="color">Colore</label>
                        <div class="color-box" style="background-color: {{ old('color', '#F97316') }};"></div>
                        <input name="color" type="color" class="form-control form-control-color color-input" value="{{ old('color', '#F97316') }}">
                        @error('color')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Salva fase</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll(".color-box").forEach((box, index) => {
        const colorInput = document.querySelectorAll(".color-input")[index];

        box.addEventListener("click", () => {
            colorInput.click();
        });

        colorInput.addEventListener("input", (event) => {
            box.style.backgroundColor = event.target.value;
        });
    });

    // Reopen the modal if there are validation errors
    @if ($errors->any())
        document.addEventListener("DOMContentLoaded", function () {
            var myModal = new bootstrap.Modal(document.getElementById('modelproduction_phases'));
            myModal.show();
        });
    @endif
</script>
@endsection
