@extends('layouts.guest') 

@section('content')

    <div class="container py-5 my-5">
        <div class="row justify-content-center">
            
            {{-- KOLOM KIRI: FORM REGISTER --}}
            <div class="col-lg-5 col-md-6">
                <div class="p-4 p-md-5 rounded-3 border">
                    <div class="d-flex align-items-center mb-4">
                        <div class="me-2" style="width: 30px; height: 30px; background-color: #F8B400; border-radius: 4px;">
                            <span class="fw-bold text-white d-block text-center">F</span>
                        </div>
                        <h4 class="fw-bold mb-0">Furniture.</h4>
                    </div>
                    
                    <h2 class="fw-bold mb-1" style="color: #432356;">Sign Up</h2>
                    <p class="text-secondary small mb-4">Fill your information below or register with your social account.</p>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row g-3">
                            {{-- First Name --}}
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label fw-bold small">First Name *</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="firstName" name="first_name" placeholder="Enter First Name" value="{{ old('first_name') }}" required>
                                @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Last Name --}}
                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label fw-bold small">Last Name *</label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="lastName" name="last_name" placeholder="Enter Last Name" value="{{ old('last_name') }}" required>
                                @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold small">Email *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter Email Address" value="{{ old('email') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold small">Password *</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Enter Password" required>
                                <span class="input-group-text bg-white border-start-0 text-secondary" style="cursor: pointer;">
                                    <i class="bi bi-eye-slash" id="togglePasswordRegister"></i>
                                </span>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Password Confirmation --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-bold small">Confirm Password *</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required>
                        </div>
                        
                        {{-- Agreement --}}
                        <div class="form-check mb-4 small">
                            <input class="form-check-input" type="checkbox" value="1" id="agreeTerms" required>
                            <label class="form-check-label text-secondary" for="agreeTerms">
                                Agree with <a href="#" class="text-success fw-bold text-decoration-none">Terms & Condition</a> and <a href="#" class="text-success fw-bold text-decoration-none">Privacy Policy</a>
                            </label>
                        </div>

                        {{-- Tombol Sign Up --}}
                        <button type="submit" class="btn fw-bold w-100 text-white py-2 mb-3" style="background-color: #432356;">
                            Sign Up
                        </button>
                    </form>
                    
                    <div class="text-center small text-secondary mb-3">
                        or Sign Up with
                    </div>

                    {{-- Google Sign In --}}
                    <button class="btn btn-outline-secondary fw-bold w-100 py-2 d-flex align-items-center justify-content-center mb-4">
                        <i class="bi bi-google me-2"></i> Sign Up With Google
                    </button>
                    
                    {{-- Already have an account? --}}
                    <div class="text-center small">
                        Already have an account? <a href="{{ route('login') }}" class="text-success text-decoration-none fw-bold">Sign In</a>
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
                        <p class="mb-0 fw-bold small">Annette Black</p>
                        <p class="mb-0 small text-secondary">Architecture</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    {{-- Script untuk Toggle Password Visibility --}}
    <script>
        document.getElementById('togglePasswordRegister').addEventListener('click', function (e) {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Mengganti ikon
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
    
@endsection