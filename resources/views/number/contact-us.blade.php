@extends('layouts.app')

@section('content')

    {{-- HEADER PAGE --}}
    <section class="bg-light pb-4">
        <div class="container-xl">
            <div class="mb-2 pt-5">
                <h1 class="fw-bold display-4 text-center">Contact Us</h1>
                <p class="text-center small text-secondary">Home / Contact Us</p>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT (FORM & ADDRESS) --}}
    <section class="container py-5">
        <div class="row g-5">

            {{-- KOLOM KIRI: FORM KONTAK (col-lg-7) --}}
            <div class="col-lg-7">
                <h5 class="fw-bold mb-3">Get in Touch</h5>
                <p class="small text-secondary mb-4">Your email address will not be published. Required fields are marked*
                </p>

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">

                        {{-- Nama --}}
                        <div class="col-md-6">
                            <label for="name" class="form-label small">Your Name *</label>
                            <input type="text" name="name" class="form-control" id="name" placeholder="Ex. John Doe"
                                required>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label small">Email *</label>
                            <input type="email" name="email" class="form-control" id="email" placeholder="example@gmail.com"
                                required>
                        </div>

                        {{-- Subject --}}
                        <div class="col-12">
                            <label for="subject" class="form-label small">Subject *</label>
                            <input type="text" name="subject" class="form-control" id="subject" placeholder="Enter Subject"
                                required>
                        </div>

                        {{-- Message --}}
                        <div class="col-12">
                            <label for="message" class="form-label small">Your Message *</label>
                            <textarea name="message" class="form-control" id="message" rows="5" placeholder="Enter here..."
                                required></textarea>
                        </div>

                        {{-- Tombol Kirim --}}
                        <div class="col-12">
                            <button type="submit" class="btn text-white fw-bold py-2 px-4 rounded-pill"
                                style="background-color: #432356;">
                                Send Message
                            </button>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </form>
            </div>

            {{-- KOLOM KANAN: DETAIL ALAMAT (col-lg-5) --}}
            <div class="col-lg-5">
                <div class="card border-0 p-4 rounded-3" style="background-color: #432356; color: white;">
                    <p class="fw-bold mb-1">Alamat</p>
                    <p class="small mb-4">Pintu Air Jl. Bumiayu - Bantarkawung Raya, Kalilangkap, Kec. Bumiayu, Brebes Selatan, Jawa Tengah 52274</p>

                    <p class="fw-bold mb-1">Telpon</p>
                    <p class="small mb-1">Phone: +62 856-4183-3834</p>
                    <p class="small mb-4">Email: iuparfum18@gmail.com</p>

                    <p class="fw-bold mb-1">Waktu Buka</p>
                    <p class="small mb-1">Monday - Friday: 09:00 - 20:00</p>
                    <p class="small mb-4">Saturday - Sunday: 10:00 - 19:00</p>

                    <p class="fw-bold mb-2">Tetap Terhubung</p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-light btn-sm rounded-circle"><i class="bi bi-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BAGIAN MAP/PETA (Lebar Penuh) --}}
    <div class="container-fluid p-0 mb-5">
        {{-- Ganti bagian di bawah ini dengan kode <iframe> Google Maps Anda --}}
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d8549.595289238252!2d108.95085999166223!3d-7.24912387185898!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f85a44bc35891%3A0x184d7b38f5730f62!2sIu%20Parfum!5e0!3m2!1sid!2sid!4v1764237910677!5m2!1sid!2sid"
                width="1600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
    </div>
    </section>

    <div class="d-flex justify-content-center align-items-start gap-5 my-5 flex-wrap">
        <!-- Item 1 -->
        <div class="d-flex align-items-center">
            <div class="d-flex justify-content-center align-items-center me-3"
                style="width: 70px; height: 70px; border-radius: 50%; background-color: #fff; border: 1px solid #ddd;">
                <i class="bi bi-box-seam fs-2 text-warning"></i>
            </div>
            <div>
                <h5 class="mb-1">Pick Up at Store</h5>
                <p class="text-secondary small mb-0">Ambil langsung ketika sudah bayar</p>
            </div>
        </div>
        <!-- Item 2 -->
        <div class="d-flex align-items-center">
            <div class="d-flex justify-content-center align-items-center me-3"
                style="width: 70px; height: 70px; border-radius: 50%; background-color: #fff; border: 1px solid #ddd;">
                <i class="bi bi-credit-card fs-2 text-warning"></i>
            </div>
            <div>
                <h5 class="mb-1">Flexible Payment</h5>
                <p class="text-secondary small mb-0">Pembayaran cicilan yang aman</p>
            </div>
        </div>
        <!-- Item 3 -->
        <div class="d-flex align-items-center">
            <div class="d-flex justify-content-center align-items-center me-3"
                style="width: 70px; height: 70px; border-radius: 50%; background-color: #fff; border: 1px solid #ddd;">
                <i class="bi bi-headset fs-2 text-warning"></i>
            </div>
            <div>
                <h5 class="mb-1">24x7 Support</h5>
                <p class="text-secondary small mb-0">Melayani online sepanjang hari</p>
            </div>
        </div>
    </div>

@endsection