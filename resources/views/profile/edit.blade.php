@extends('layouts.app')
@section('content')
<style>
    .card {
        width: 100%;
        max-width: 600px;
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .profile-section {
        background: linear-gradient(135deg, #ff7e5f, #ffb199);
        color: white;
        text-align: center;
        padding: 40px 20px;
    }
    .profile-section img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: white;
        padding: 5px;
    }
    .info-section {
        padding: 20px;
    }
    .info-section h6 {
        font-weight: bold;
    }
    .info-section p {
        margin-bottom: 5px;
    }
</style>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card d-flex flex-row">
        <div class="profile-section d-flex flex-column align-items-center w-50">
            <img src="{{url('public/assets/img/download_user.png')}}" alt="Profile Picture">
            <h5 class="mt-3">{{ Auth::user()->name }}</h5>
            <p>
                @if(Auth::user()->role == 'SuperAdmin')
                                        Super amministratore
                                    @elseif(Auth::user()->role == 'Admin')
                                        Admin
                                    @elseif(Auth::user()->role == 'Dealer')
                                        Rivenditore
                                    @elseif(Auth::user()->role == 'Seller')
                                        Venditore
                                    @else
                                        Unknown Role
                                    @endif
            </p>
        </div>
        <div class="info-section w-50">
            <a class="btn btn-primary btn-sm" data-bs-toggle="modal"
            data-bs-target="#createUserModal-{{Auth::user()->id}}" ><i class="fa-solid fa-pen-to-square"></i></a>
            <h6>Information</h6>
            <hr>
            <p><strong>Email</strong> <br> {{ Auth::user()->email }} </p>
            <p><strong>Phone</strong> <br> {{Auth::user()->phone}} </p>
            
        </div>
    </div>
</div>

 <!-- Modal -->
 <div class="modal fade" id="createUserModal-{{Auth::user()->id}}" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Crea nuovo utente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <form id="createUserForm" action="{{ route('user.update',Auth::user()) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
        
                    <div class="mb-1">
                        <label for="userName" class="form-label">Nome</label>
                        <input type="text" name="name" class="form-control" id="userName" value="{{ Auth::user()->name }}">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userEmail" class="form-label">Indirizzo e-mail</label>
                        <input type="email" name="email" class="form-control" id="userEmail" value="{{ Auth::user()->email }}">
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
                        <input type="text" name="phone" class="form-control" id="userPhone" value="{{ Auth::user()->phone }}">
                        @error('phone')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
        
                    <div class="mb-1">
                        <label for="userRole" class="form-label">Ruolo</label>
                        <select id="userRole" name="role" class="form-select">
                            <option value="SuperAdmin" {{ Auth::user()->role == 'SuperAdmin' ? 'selected' : '' }}>Super amministratore</option>
                            <option value="Admin" {{ Auth::user()->role == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="Dealer" {{ Auth::user()->role == 'Dealer' ? 'selected' : '' }}>Rivenditore</option>
                            <option value="Seller" {{ Auth::user()->role == 'Seller' ? 'selected' : '' }}>Venditore</option>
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


@endsection