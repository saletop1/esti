@extends('layouts.app')

@section('title', 'PT. DIYANI REMPAH SAKETI - Produsen & Eksportir Kunyit')
@section('meta_description', 'PT. DIYANI REMPAH SAKETI adalah produsen dan eksportir kunyit berkualitas tinggi dari Semarang, Indonesia.')

@push('styles')
<style>
    html { scroll-behavior: smooth; }
    .fade-in {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 1s ease-out, transform 1s ease-out;
    }
    .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
    }
    #hero {
        background-image: url('https://picsum.photos/id/1043/1600/900');
        background-attachment: fixed;
        background-size: cover;
        background-position: center;
        position: relative;
        width: 100%;
        min-height: 500px; /* Tinggi diperbesar */
    }
    #hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(to right, rgba(250, 204, 21, 0.8), rgba(16, 207, 185, 0.5));
    }
    #hero .container {
        position: relative;
        z-index: 2;
    }
    .form-feedback {
        display: none;
        margin-top: 12px;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 0.9rem;
    }
    .form-feedback.success {
        display: block;
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #6ee7b7;
    }
    .form-feedback.error {
        display: block;
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
    }
    .is-invalid-custom {
        border-color: #ef4444 !important;
    }
    .invalid-msg {
        font-size: 0.8rem;
        color: #ef4444;
        margin-top: 4px;
        display: none;
    }
    .invalid-msg.show {
        display: block;
    }
</style>
@endpush

@section('content')
<!-- Hero Section (tanpa gambar samping, background lebih tinggi) -->
<section id="hero" class="text-white flex items-center">
    <div class="w-full px-6 text-center md:text-left relative z-10">
        <div class="max-w-3xl mx-auto md:mx-0">
            <h2 class="text-3xl md:text-4xl font-bold mb-3">Selamat Datang di PT. DHIYANI REMPAH SAKETI</h2>
            <p class="text-xl mb-6">Mengembangkan peluang pasar baru untuk memenuhi permintaan global akan kunyit Indonesia berkurcumin tinggi.</p>
            <a href="{{ route('about') }}" class="inline-block bg-white text-teal-600 px-8 py-3 rounded-lg font-semibold shadow hover:bg-gray-100 transition">Pelajari Lebih Lanjut</a>
        </div>
    </div>
</section>

<!-- Tentang Singkat -->
<section class="py-16 container mx-auto px-4 fade-in">
    <h2 class="text-3xl font-bold text-center text-teal-600 mb-6">Tentang Perusahaan</h2>
    <p class="text-center text-gray-700 max-w-2xl mx-auto">
        PT. DIYANI REMPAH SAKETI adalah produsen dan eksportir kunyit premium berbasis di Semarang, 
        dengan legalitas resmi dan kualitas teruji laboratorium. Kami menggabungkan keunggulan geografis 
        Indonesia dengan keahlian turun-temurun untuk menghasilkan produk kunyit terbaik.
    </p>
</section>

<!-- Produk Unggulan -->
<section class="py-16 bg-gray-100 fade-in">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-teal-600 mb-10">Produk Unggulan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://picsum.photos/id/30/400/250" alt="Fresh Turmeric" class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-yellow-600 mb-2">Fresh Turmeric</h3>
                    <p class="text-gray-600">Akar kunyit segar pilihan, dipanen pada saat kematangan optimal.</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://picsum.photos/id/42/400/250" alt="Dried Turmeric" class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-yellow-600 mb-2">Dried & Powdered</h3>
                    <p class="text-gray-600">Kunyit kering iris dan bubuk murni dengan aroma kuat dan warna pekat.</p>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://picsum.photos/id/100/400/250" alt="Turmeric Extract" class="w-full h-48 object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-semibold text-yellow-600 mb-2">Extracts & Oleoresins</h3>
                    <p class="text-gray-600">Turunan khusus untuk aplikasi industri makanan, farmasi, dan kosmetik.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kontak -->
<section class="py-16 container mx-auto px-4 fade-in">
    <h2 class="text-3xl font-bold text-center text-teal-600 mb-8">Hubungi Kami</h2>
    <form id="contactForm" class="max-w-xl mx-auto" novalidate>
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
            <input type="text" id="name" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Masukkan nama Anda" autocomplete="name">
            <div class="invalid-msg text-sm text-red-600 mt-1" id="nameError">Nama wajib diisi (minimal 2 karakter).</div>
        </div>
        <div class="mb-4">
            <label for="email" class="block text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
            <input type="email" id="email" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Masukkan email Anda" autocomplete="email">
            <div class="invalid-msg text-sm text-red-600 mt-1" id="emailError">Masukkan alamat email yang valid.</div>
        </div>
        <div class="mb-4">
            <label for="message" class="block text-gray-700 mb-1">Pesan <span class="text-red-500">*</span></label>
            <textarea id="message" rows="4" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="Tulis pesan Anda"></textarea>
            <div class="invalid-msg text-sm text-red-600 mt-1" id="messageError">Pesan wajib diisi (minimal 10 karakter).</div>
        </div>
        <button type="submit" class="w-full bg-teal-600 text-white py-2 rounded hover:bg-teal-700 transition" id="submitBtn">Kirim Pesan</button>
        <div class="form-feedback" id="formFeedback"></div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    const faders = document.querySelectorAll('.fade-in');
    const appearOnScroll = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                appearOnScroll.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });
    faders.forEach(f => appearOnScroll.observe(f));

    const contactForm = document.getElementById('contactForm');
    const nameInput   = document.getElementById('name');
    const emailInput  = document.getElementById('email');
    const msgInput    = document.getElementById('message');
    const feedback    = document.getElementById('formFeedback');
    const submitBtn   = document.getElementById('submitBtn');

    function showError(inputEl, errorEl) {
        inputEl.classList.add('is-invalid-custom');
        errorEl.classList.add('show');
    }
    function clearError(inputEl, errorEl) {
        inputEl.classList.remove('is-invalid-custom');
        errorEl.classList.remove('show');
    }

    nameInput.addEventListener('input', () => {
        nameInput.value.trim().length >= 2
            ? clearError(nameInput, document.getElementById('nameError'))
            : showError(nameInput, document.getElementById('nameError'));
    });
    emailInput.addEventListener('input', () => {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        emailRegex.test(emailInput.value.trim())
            ? clearError(emailInput, document.getElementById('emailError'))
            : showError(emailInput, document.getElementById('emailError'));
    });
    msgInput.addEventListener('input', () => {
        msgInput.value.trim().length >= 10
            ? clearError(msgInput, document.getElementById('messageError'))
            : showError(msgInput, document.getElementById('messageError'));
    });

    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const nameVal  = nameInput.value.trim();
        const emailVal = emailInput.value.trim();
        const msgVal   = msgInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        let isValid = true;

        if (nameVal.length < 2) {
            showError(nameInput, document.getElementById('nameError')); isValid = false;
        } else clearError(nameInput, document.getElementById('nameError'));

        if (!emailRegex.test(emailVal)) {
            showError(emailInput, document.getElementById('emailError')); isValid = false;
        } else clearError(emailInput, document.getElementById('emailError'));

        if (msgVal.length < 10) {
            showError(msgInput, document.getElementById('messageError')); isValid = false;
        } else clearError(msgInput, document.getElementById('messageError'));

        if (!isValid) {
            feedback.className = 'form-feedback error';
            feedback.textContent = 'Harap perbaiki isian yang tidak valid di atas.';
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Mengirim...';
        setTimeout(() => {
            feedback.className = 'form-feedback success';
            feedback.textContent = '✅ Pesan berhasil terkirim! Kami akan menghubungi Anda segera.';
            contactForm.reset();
            submitBtn.disabled = false;
            submitBtn.textContent = 'Kirim Pesan';
        }, 1500);
    });
</script>
@endpush