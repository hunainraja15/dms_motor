@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Tutte le trasmissioni</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTransmissionModal">Nuovo</button>
        </div>
        <div class="card-body">

            <table class="table dataTable" >
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                        <th>Azioni</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($transmissions as $transmission)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $transmission->name }}</td>
                        @if (Auth::user()->role != 'Seller' && Auth::user()->role != 'Dealer')
                        <td>
                            <!-- Edit Button -->
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editTransmissionModal{{ $transmission->id }}"><i class="fa-solid fa-pen-to-square"></i></button>
                            
                            <!-- Delete Form -->
                            <form action="{{ route('transmissions.destroy', $transmission->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>

                    <!-- Edit Modal for Each Transmission -->
                    <div class="modal fade" id="editTransmissionModal{{ $transmission->id }}" tabindex="-1" aria-labelledby="editTransmissionModalLabel{{ $transmission->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('transmissions.update', $transmission->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editTransmissionModalLabel{{ $transmission->id }}">Modifica trasmissione</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="name{{ $transmission->id }}" class="form-label">Nome</label>
                                            <input type="text" class="form-control @error('edit_name') is-invalid @enderror" 
                                                   name="edit_name" 
                                                   id="name{{ $transmission->id }}" 
                                                   value="{{ old('edit_name', $transmission->name) }}">
                                            @error('edit_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Update</button>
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
</div>

<!-- Create Modal -->
<div class="modal fade" id="createTransmissionModal" tabindex="-1" aria-labelledby="createTransmissionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('transmissions.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createTransmissionModalLabel">Aggiungi trasmissione</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" 
                               id="name" 
                               value="{{ old('name') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
   $(document).ready(function() {
        // Reopen the Create Modal if validation fails
        @if($errors->has('name'))
            $('#createTransmissionModal').modal('show');
        @endif

        // Reopen the Edit Modal if validation fails
        @if(session('edit_id'))
            $('#editTransmissionModal{{ session('edit_id') }}').modal('show');
        @endif
    });
</script>
@endsection
