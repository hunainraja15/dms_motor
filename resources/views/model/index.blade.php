@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Tutti i modelli</h3>
            <div>
              @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modelTrimModal">
                    Nuovo
                </button>
                @endif
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover" id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>nome</th>
                        <th>Numero di identificazione del veicolo</th>
                        <th>color</th>
                        @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                        <th>Azioni</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($models as $model)
                        <tr>
                            <td>{{ $model->id }}</td>
                            <td>{{ $model->name }}</td>
                            <td>{{ $model->vin }}</td>
                            <td>{{ $model->color }}</td>
                            @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                            <td>
                                <a class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modelTrimModal{{ $model->id }}"><i
                                        class="fa-solid fa-pen-to-square"></i></a>
                                <form action="{{ route('model.destroy', $model->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this model?')"><i
                                            class="fa-solid fa-trash-can"></i></button>
                                </form>
                            </td>
                            @endif
                        </tr>

                        <!-- Modal -->
                        <div class="modal fade" id="modelTrimModal{{ $model->id }}" tabindex="-1"
                            aria-labelledby="modelTrimModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modelTrimModalLabel">Crea nuovo modello</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"><svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 384 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                                <path
                                                    d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                                            </svg></button>
                                    </div>
                                    <form class="form" action="{{ route('model.update', $model->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body">


                                            <div class="mb-3">
                                                <label for="modelName" class="form-label">Nome</label>
                                                <input type="text" class="form-control" id="modelName"
                                                    value="{{ $model->name }}" name="name"
                                                    placeholder="Enter Nome del modello">
                                            </div>


                                            <div class="mb-3">
                                                <label for="vin" class="form-label">Numero di identificazione del
                                                    veicolo (VIN)</label>
                                                <input type="text" class="form-control" id="vin" name="vin"
                                                    value="{{ $model->vin }}" placeholder="Enter VIN">
                                            </div>


                                            <div class="mb-3">
                                                <label for="color" class="form-label">Colore</label>
                                                <input type="text" class="form-control" name="color" id="color"
                                                    value="{{ $model->color }}" placeholder="Enter Colore">
                                            </div>



                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Vicino</button>
                                            <button type="submit" class="btn btn-primary">Salva</button>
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



    <!-- Modal -->
    <div class="modal fade" id="modelTrimModal" tabindex="-1" aria-labelledby="modelTrimModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modelTrimModalLabel">Crea nuovo modello</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 384 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                            <path
                                d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                        </svg></button>
                </div>
                <form class="form" action="{{ route('model.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">


                        <div class="mb-3">
                            <label for="modelName" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="modelName" name="name"
                                placeholder="Enter Nome del modello">
                        </div>


                        <div class="mb-3">
                            <label for="vin" class="form-label">Numero di identificazione del veicolo (VIN)</label>
                            <input type="text" class="form-control" id="vin" name="vin"
                                placeholder="Enter VIN">
                        </div>


                        <div class="mb-3">
                            <label for="color" class="form-label">Colore</label>
                            <input type="text" class="form-control" name="color" id="color"
                                placeholder="Enter Colore">
                        </div>



                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vicino</button>
                        <button type="submit" class="btn btn-primary">Salva</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
