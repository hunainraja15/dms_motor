@include('layouts.header') 
<style>
.password-toggle {
    color: #F97316; /* Apply the custom orange color */
    font-size: 1.25rem; /* Optional: Adjust the icon size */
}

.password-toggle:hover {
    color: #FF6A00; /* Slightly darker shade on hover (optional) */
    transition: color 0.3s ease; /* Smooth color transition */
}

</style>
<div class="page-header min-vh-75">
    <div class="container">
        <div class="row">
            <div class="col d-flex justify-content-center align-items-center flex-column mx-auto">

                <div class="card">
                    <div class="card-header pb-0 ">
                        <h3 class="font-weight-bolder text-primary">Bentornato</h3>
                        <p class="mb-0">Inserisci la tua email e la password per accedere</p>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}" id="loginForm">
                            @csrf

                            <!-- Email -->
                            <label for="email">E-mail</label>
                            <div class="mb-3">
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email" 
                                    class="form-control @error('email') is-invalid @enderror" 
                                    placeholder="Email" 
                                    value="{{ old('email', request()->cookie('email')) }}" 
                                    required>
                                @error('email')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Password -->
                            <label for="password">Password</label>
                            <div class="mb-3 position-relative">
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password" 
                                    class="form-control @error('password') is-invalid @enderror" 
                                    placeholder="Password" 
                                    value="{{ request()->cookie('password') }}" 
                                    required>
                                <span 
                                    class="password-toggle position-absolute" 
                                    style="top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer;">
                                    <i class="fa-solid fa-eye" id="togglePassword"></i>
                                </span>
                                @error('password')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>


                            <!-- Remember Me -->
                            <div class="form-check form-switch">
                                <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    id="rememberMe" 
                                    name="remember" 
                                    {{ old('remember') || request()->cookie('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="rememberMe">Ricordati di me</label>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary w-100 mt-4 mb-0">Registrazione</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Handle form submission to save cookies
        $('#loginForm').on('submit', function () {
            const rememberMe = $('#rememberMe').is(':checked');
            const email = $('#email').val();
            const password = $('#password').val();

            // Set cookies for email, password, and remember state with long expiration (1 year)
            const expiryDate = new Date();
            expiryDate.setFullYear(expiryDate.getFullYear() + 1); // Set expiration to 1 year from now

            if (rememberMe) {
                // Set cookies without expiration for email, password, and remember state
                document.cookie = `email=${email}; path=/; expires=${expiryDate.toUTCString()}`;
                document.cookie = `password=${btoa(password)}; path=/; expires=${expiryDate.toUTCString()}`;
                document.cookie = `remember=true; path=/; expires=${expiryDate.toUTCString()}`;
            } else {
                // Clear cookies if "Remember Me" is unchecked
                document.cookie = "email=; path=/; max-age=0";
                document.cookie = "password=; path=/; max-age=0";
                document.cookie = "remember=; path=/; max-age=0";
            }
        });

        // Pre-fill fields from cookies
        const getCookie = (name) => {
            const cookies = document.cookie.split(';');
            for (let cookie of cookies) {
                cookie = cookie.trim();
                if (cookie.startsWith(name + '=')) {
                    return cookie.substring(name.length + 1);
                }
            }
            return '';
        };

        // Prefill the email and password fields from the cookies
        $('#email').val(getCookie('email'));
        $('#password').val(atob(getCookie('password')));  // Decode base64 password
        if (getCookie('remember') === 'true') {
            $('#rememberMe').prop('checked', true);
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const passwordInput = document.getElementById('password');
        const togglePasswordIcon = document.getElementById('togglePassword');

        togglePasswordIcon.addEventListener('click', () => {
            // Toggle the input type
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            // Toggle the icon
            togglePasswordIcon.classList.toggle('fa-eye');
            togglePasswordIcon.classList.toggle('fa-eye-slash');
        });
    });
</script>
