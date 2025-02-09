@extends('layouts.app')
@section('content')

  
    <div class="card">
        
        <div class="card-body">
            <!-- Role Filter Dropdown -->
            <div class="d-flex justify-content-between mb-3">
                <div class="form-group">
                    <label for="roleFilter" class="mr-2">Filtra per ruolo:</label>
                    <form id="filterForm" action="{{ route('user.filter') }}" method="GET">
                        <select id="roleFilter" name="role" class="form-control" style="width: 200px;">
                            <option value="" {{ request('role') == '' ? 'selected' : '' }}>Tutto</option>
                            <option value="SuperAdmin" {{ request('role') == 'SuperAdmin' ? 'selected' : '' }}>Super amministratore</option>
                            <option value="Admin" {{ request('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Dealer" {{ request('role') == 'Dealer' ? 'selected' : '' }}>Rivenditore</option>
                            <option value="Seller" {{ request('role') == 'Seller' ? 'selected' : '' }}>Venditore</option>
                        </select>
                    </form>
                    
                    
                </div>
                <div class="create">
                    <button type="button" class="btn btn-primary mt-5" data-bs-toggle="modal"
                        data-bs-target="#createUserModal">
                        nuovo
                    </button>
                </div>
            </div>

            <!-- DataTable -->
            <div id="dataTable_wrapper" class="dt-container">
                <table class="table dataTable dataTable" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Numero di Telefono</th>
                            <th>Ruoli</th>
                            <th>Status</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>  <!-- Display the row number -->
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>
                                    @if($user->role == 'SuperAdmin')
                                        Super amministratore
                                    @elseif($user->role == 'Admin')
                                        Admin
                                    @elseif($user->role == 'Dealer')
                                        Rivenditore
                                    @elseif($user->role == 'Seller')
                                        Venditore
                                    @else
                                        Unknown Role
                                    @endif
                                </td>
                                <td>
                                    <div class="form-check form-switch custom-switch">
                                        <form class="status-form" method="POST" action="{{ route('user.status') }}">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                                            <input type="hidden" name="status" value="{{ $user->status == 'Active' ? 'Inactive' : 'Active' }}">
                                            <input class="form-check-input switch-btn" type="checkbox" role="switch" id="switch-{{ $user->id }}" {{ $user->status == 'Active' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="switch-{{ $user->id }}">Enable Feature</label>
                                        </form>
                                    </div>
                                </td>
                                <td>
                                    <a class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#createUserModal-{{$user->id}}" ><i class="fa-solid fa-pen-to-square"></i></a>
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>


                            <!-- Modal -->
<div class="modal fade" id="createUserModal-{{$user->id}}" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Crea nuovo utente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <form id="createUserForm" action="{{ route('user.update',$user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
        
                    <div class="mb-1">
                        <label for="userName" class="form-label">Nome</label>
                        <input type="text" name="name" class="form-control" id="userName" value="{{ $user->name }}">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userEmail" class="form-label">Indirizzo e-mail</label>
                        <input type="email" name="email" class="form-control" id="userEmail" value="{{ $user->email }}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userPassword" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="userPassword">
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

        
                    <div class="mb-1">
                        <label for="userPhone" class="form-label">Numero di telefono</label>
                        <input type="text" name="phone" class="form-control" id="userPhone" value="{{ $user->phone }}">
                        @error('phone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userRole" class="form-label">Ruolo</label>
                        <select id="userRole" name="role" class="form-select">
                            <option value="SuperAdmin" {{ $user->role == 'SuperAdmin' ? 'selected' : '' }}>Super amministratore</option>
                            <option value="Admin" {{ $user->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Dealer" {{ $user->role == 'Dealer' ? 'selected' : '' }}>Rivenditore</option>
                            <option value="Seller" {{ $user->role == 'Seller' ? 'selected' : '' }}>Venditore</option>
                        </select>
                        @error('role')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                </div>
        
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vicino</button>
                    <button type="submit" class="btn btn-primary" id="saveUserButton">Salva</button>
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

 <!-- Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Crea nuovo utente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <form id="createUserForm" action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="modal-body">
        
                    <div class="mb-1">
                        <label for="userName" class="form-label">Nome</label>
                        <input type="text" name="name" class="form-control" id="userName" value="{{ old('name') }}">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userEmail" class="form-label">Indirizzo e-mail</label>
                        <input type="email" name="email" class="form-control" id="userEmail" value="{{ old('email') }}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userPassword" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="userPassword">
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="confirmPassword" class="form-label">Conferma password</label>
                        <input type="password" name="password_confirmation" class="form-control" id="confirmPassword">
                        @error('password_confirmation')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userPhone" class="form-label">Numero di telefono</label>
                        <input type="text" name="phone" class="form-control" id="userPhone" value="{{ old('phone') }}">
                        @error('phone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userRole" class="form-label">Ruolo</label>
                        <select id="userRole" name="role" class="form-select">
                            <option value="SuperAdmin" {{ old('role') == 'SuperAdmin' ? 'selected' : '' }}>Super amministratore</option>
                            <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Dealer" {{ old('role') == 'Dealer' ? 'selected' : '' }}>Rivenditore</option>
                            <option value="Seller" {{ old('role') == 'Seller' ? 'selected' : '' }}>Venditore</option>
                        </select>
                        @error('role')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                </div>
        
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vicino</button>
                    <button type="submit" class="btn btn-primary" id="saveUserButton">Salva</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
    // Check if there are any validation errors
    @if ($errors->any())
        // Use Bootstrap's Modal JavaScript to open the modal
        var myModal = new bootstrap.Modal(document.getElementById('createUserModal'));
        myModal.show();
    @endif
</script>
<script>
    document.getElementById('roleFilter').addEventListener('change', function () {
        document.getElementById('filterForm').submit();
    });

    
</script>
<script>
$(document).ready(function() {
    $(".switch-btn").on("change", function() {
        let form = $(this).closest(".status-form"); 
        let statusInput = form.find("input[name='status']");
        
        // Toggle the status value dynamically before submitting
        statusInput.val(this.checked ? "Active" : "Inactive");

        // Send AJAX request to the POST route
        $.ajax({
            url: form.attr("action"),
            method: "POST",
            data: form.serialize(),
            success: function(response) {
                if (response.status === 'success') {
                    // Show SweetAlert on success
                    Swal.fire({
                        icon: 'success',
                        title: 'Successo',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                } else {
                    // Show SweetAlert on error
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.message,
                        showConfirmButton: true
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong!',
                    showConfirmButton: true
                });
            }
        });
    });
});
</script>

@endsection