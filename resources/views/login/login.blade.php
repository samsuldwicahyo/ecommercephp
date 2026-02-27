@extends('layouts.guest')

@section('content')

    <div class="container py-5 my-5">
        <div class="row justify-content-center">
            
            {{-- KOLOM KIRI: FORM LOGIN --}}
            <div class="col-lg-5 col-md-6">
                <div class="p-4 p-md-5 rounded-3 border">
                    <div class="d-flex align-items-center mb-4">
                        {{-- Logo (Asumsi sudah didefinisikan di layout atau menggunakan styling) --}}
                        <div class="me-2" style="width: 30px; height: 30px; background-color: #F8B400; border-radius: 4px;">
                            <span class="fw-bold text-white d-block text-center">F</span>
                        </div>
                        <h4 class="fw-bold mb-0">IU PARFUME.</h4>
                    </div>
                    
                    <h2 class="fw-bold mb-1" style="color: #432356;">Sign In</h2>
                    <p class="text-secondary small mb-4">Please fill your detail to access your account.</p>

                    <form method="POST" action="{{ route('login') }}">
    @csrf

    {{-- Email --}}
    <div class="mb-3">
        <label for="email" class="form-label fw-bold small">Email *</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" 
               id="email" name="email" value="{{ old('email') }}" 
               placeholder="Enter Email Address" required autofocus>
        @error('email')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>

    {{-- Password --}}
    <div class="mb-3">
        <label for="password" class="form-label fw-bold small">Password *</label>
        <div class="input-group">
            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                   id="password" name="password" placeholder="Enter Password" required>
            <span class="input-group-text bg-white border-start-0 text-secondary" style="cursor: pointer;">
                <i class="bi bi-eye-slash" id="togglePassword"></i>
            </span>
        </div>
        @error('password')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
    </div>

    {{-- Remember Me & Forgot Password --}}
    <div class="d-flex justify-content-between align-items-center mb-4 small">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label text-secondary" for="remember">
                Remember me
            </label>
        </div>
        <a href="#" class="text-success text-decoration-none fw-bold">Forgot Password?</a>
    </div>

    <button type="submit" class="btn fw-bold w-100 text-white py-2 mb-3 rounded-pill" style="background-color: #432356;">
        Sign In
    </button>
</form>
                    
                    {{-- OR Sign In With --}}
                    <div class="text-center small text-secondary mb-3">
                        or sign in with
                    </div>

                    {{-- Google Sign In --}}
                    <button class="btn btn-outline-secondary fw-bold w-100 py-2 d-flex align-items-center justify-content-center mb-4 rounded-pill">
                        <i class="bi bi-google me-2"></i> Sign In With Google
                    </button>
                    
                    {{-- Don't have an account? --}}
                    <div class="text-center small">
                        Don't have an account? <a href="{{ route('register') }}" class="text-success text-decoration-none fw-bold">Sign Up</a>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: GAMBAR & QUOTE --}}
            <div class="col-lg-5 col-md-6 d-none d-md-block">
                <div class="p-4 rounded-3 h-100 position-relative" style="
                    background-image: url('{{ asset('img/poster.png') }}'); 
                    background-size: cover; 
                    background-position: center;
                ">
                    {{-- Placeholder/Overlay untuk Quote --}}
                    <div class="position-absolute w-75 p-3 rounded" style="
                        bottom: 20px; 
                        left: 50%; 
                        transform: translateX(-50%); 
                        background: rgba(255, 255, 255, 0.9);
                        backdrop-filter: blur(5px); 
                        border-left: 5px solid #F8B400;
                    ">
                        <p class="small fst-italic mb-2">"Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore."</p>
                        <p class="mb-0 fw-bold small">Cameron Williamson</p>
                        <p class="mb-0 small text-secondary">Interior Designer</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    {{-- Script untuk Toggle Password Visibility --}}
    <script>
        document.getElementById('togglePassword').addEventListener('click', function (e) {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Mengganti ikon
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
    
@endsection