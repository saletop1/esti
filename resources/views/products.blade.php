@extends('layouts.app')

@section('title', 'Produk Kami - PT. DIYANI REMPAH SAKETI')
@section('meta_description', 'Produk kunyit premium berkualitas ekspor dari PT. DIYANI REMPAH SAKETI.')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap');

    .products-page { font-family: 'DM Sans', sans-serif; }
    .heading-font { font-family: 'Syne', sans-serif; }

    /* Hero */
    .hero-products {
        background: linear-gradient(135deg, #0f172a 0%, #134e4a 60%, #0f172a 100%);
        position: relative;
        overflow: hidden;
    }
    .hero-products::before {
        content: '';
        position: absolute;
        inset: 0;
        background: 
            radial-gradient(ellipse 60% 50% at 80% 50%, rgba(20,184,166,0.18) 0%, transparent 70%),
            radial-gradient(ellipse 40% 60% at 10% 80%, rgba(251,191,36,0.12) 0%, transparent 60%);
    }
    .hero-grid-pattern {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(20,184,166,0.07) 1px, transparent 1px),
            linear-gradient(90deg, rgba(20,184,166,0.07) 1px, transparent 1px);
        background-size: 40px 40px;
    }

    /* Product Card */
    .product-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        border: 1px solid #f1f5f9;
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 50px rgba(13,148,136,0.18);
        border-color: #99f6e4;
    }
    .product-card-img {
        position: relative;
        overflow: hidden;
        height: 200px;
        background: #f8fafc;
    }
    .product-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .product-card:hover .product-card-img img {
        transform: scale(1.07);
    }
    .product-card-img .badge {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
    }
    .product-card-img .overlay-icon {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15,23,42,0.55) 0%, transparent 60%);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 14px;
    }
    .product-card:hover .overlay-icon { opacity: 1; }

    /* WA Button */
    .wa-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 10px 16px;
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #fff;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.25s ease;
        text-decoration: none;
        letter-spacing: 0.01em;
    }
    .wa-btn:hover {
        background: linear-gradient(135deg, #15803d, #166534);
        transform: scale(1.02);
        box-shadow: 0 6px 20px rgba(21,128,61,0.35);
    }
    .wa-btn i { font-size: 1rem; }

    /* Price tag */
    .price-tag {
        background: linear-gradient(135deg, #f0fdfa, #ccfbf1);
        border: 1px solid #99f6e4;
        border-radius: 8px;
        padding: 6px 12px;
        display: inline-block;
    }

    /* Filter pills */
    .filter-pill {
        padding: 6px 16px;
        border-radius: 100px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        border: 1.5px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        transition: all 0.2s ease;
        letter-spacing: 0.02em;
    }
    .filter-pill:hover, .filter-pill.active {
        background: #0d9488;
        border-color: #0d9488;
        color: #fff;
    }

    /* Empty state */
    .empty-card {
        background: linear-gradient(135deg, #f8fafc, #f0fdfa);
        border: 2px dashed #99f6e4;
        border-radius: 20px;
        padding: 60px 40px;
        text-align: center;
    }

    /* Stats bar */
    .stats-bar {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 12px;
    }

    /* Animate in */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .product-card { animation: fadeUp 0.5s ease both; }

    /* Perulangan untuk animation delay */
    @for ($i = 1; $i <= 12; $i++)
        .product-card:nth-child({{ $i }}) { animation-delay: {{ ($i - 1) * 0.06 }}s; }
    @endfor
</style>

<div class="products-page">

    <!-- ── Hero ── -->
    <section class="hero-products py-14">
        <div class="hero-grid-pattern"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-teal-500/20 border border-teal-400/30 text-teal-300 text-xs font-bold rounded-full mb-5 tracking-widest uppercase">
                    <i class="fas fa-boxes"></i> Product Portfolio
                </span>
                <h1 class="heading-font text-4xl md:text-5xl font-extrabold text-white mb-4 leading-tight">
                    Premium Turmeric
                    <span class="text-yellow-400"> Products</span>
                </h1>
                <p class="text-slate-300 text-base mb-8 max-w-xl mx-auto leading-relaxed">
                    Kunyit berkualitas ekspor, diproses dari sumber terbaik Jawa Tengah untuk pasar internasional.
                </p>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-3 max-w-lg mx-auto">
                    <div class="stats-bar px-4 py-3 text-center">
                        <p class="heading-font text-yellow-400 text-2xl font-bold leading-none">{{ $products->count() }}</p>
                        <p class="text-slate-400 text-xs mt-1">Produk Tersedia</p>
                    </div>
                    <div class="stats-bar px-4 py-3 text-center">
                        <p class="heading-font text-yellow-400 text-2xl font-bold leading-none">COA</p>
                        <p class="text-slate-400 text-xs mt-1">Bersertifikat</p>
                    </div>
                    <div class="stats-bar px-4 py-3 text-center">
                        <p class="heading-font text-yellow-400 text-2xl font-bold leading-none">24h</p>
                        <p class="text-slate-400 text-xs mt-1">Respon Cepat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Products ── -->
    <section class="bg-gradient-to-b from-slate-50 to-white py-12">
        <div class="container mx-auto px-4">

            <!-- Toolbar -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
                <div>
                    <h2 class="heading-font text-xl font-bold text-slate-800">Semua Produk</h2>
                    <p class="text-slate-500 text-sm mt-0.5">{{ $products->count() }} produk ditemukan</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <button class="filter-pill active">Semua</button>
                    <button class="filter-pill">Fresh</button>
                    <button class="filter-pill">Dried</button>
                    <button class="filter-pill">Powder</button>
                    <button class="filter-pill">Extract</button>
                </div>
            </div>

            <!-- Grid -->
            @if($products->isEmpty())
                <div class="empty-card">
                    <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-box-open text-teal-500 text-2xl"></i>
                    </div>
                    <h3 class="heading-font text-xl font-bold text-slate-700 mb-2">Belum Ada Produk</h3>
                    <p class="text-slate-500 text-sm">Produk akan segera tersedia. Hubungi kami untuk informasi lebih lanjut.</p>
                    <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" target="_blank"
                       class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-green-500 text-white font-semibold rounded-xl text-sm hover:bg-green-600 transition">
                        <i class="fab fa-whatsapp"></i> Hubungi Kami
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($products as $product)
                    <div class="product-card group">

                        <!-- Image -->
                        <div class="product-card-img">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->name }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-teal-50 to-slate-100 flex flex-col items-center justify-center gap-2">
                                    <i class="fas fa-seedling text-teal-400 text-3xl"></i>
                                    <span class="text-xs text-slate-400 font-medium">No Image</span>
                                </div>
                            @endif

                            <!-- Badge -->
                            @if(isset($product->category))
                            <div class="badge">
                                <span class="px-2.5 py-1 bg-teal-600/90 backdrop-blur text-white text-xs font-bold rounded-full tracking-wide uppercase">
                                    {{ $product->category }}
                                </span>
                            </div>
                            @endif

                            <!-- Hover overlay -->
                            <div class="overlay-icon">
                                <span class="text-white text-xs font-semibold flex items-center gap-1.5">
                                    <i class="fas fa-eye text-teal-300"></i> Lihat Detail
                                </span>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="p-4">
                            <!-- Name -->
                            <h3 class="heading-font text-sm font-bold text-slate-800 mb-1 leading-snug line-clamp-2">
                                {{ $product->name }}
                            </h3>

                            <!-- Description -->
                            <p class="text-slate-500 text-xs leading-relaxed mb-3 line-clamp-2">
                                {{ Str::limit($product->description, 70) }}
                            </p>

                            <!-- Meta row -->
                            <div class="flex items-center justify-between mb-3 flex-wrap gap-1">
                                <!-- Price -->
                                <div class="price-tag">
                                    <span class="text-teal-700 font-bold text-sm leading-none">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <!-- MOQ badge if exists -->
                                @if(isset($product->moq))
                                <span class="text-xs text-slate-400 flex items-center gap-1">
                                    <i class="fas fa-box text-teal-400"></i> {{ $product->moq }}
                                </span>
                                @endif
                            </div>

                            <!-- WA Button -->
                            <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}?text=Halo%20saya%20ingin%20memesan%20produk%20*{{ urlencode($product->name) }}*"
                               target="_blank" 
                               class="wa-btn">
                                <i class="fab fa-whatsapp"></i>
                                Pesan via WhatsApp
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination (jika ada) -->
                @if(method_exists($products, 'links'))
                <div class="mt-10 flex justify-center">
                    {{ $products->links() }}
                </div>
                @endif
            @endif

        </div>
    </section>

    <!-- ── CTA Banner ── -->
    <section class="bg-gradient-to-r from-teal-700 via-teal-800 to-slate-900 py-10">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
                <div>
                    <h3 class="heading-font text-2xl font-bold text-white mb-1">Butuh Spesifikasi Khusus?</h3>
                    <p class="text-teal-200 text-sm">Tim kami siap membantu menyesuaikan produk sesuai kebutuhan ekspor Anda.</p>
                </div>
                <div class="flex gap-3 flex-wrap justify-center">
                    <a href="https://wa.me/{{ env('WHATSAPP_NUMBER') }}" target="_blank"
                       class="inline-flex items-center gap-2 px-6 py-2.5 bg-green-500 hover:bg-green-400 text-white font-bold rounded-xl text-sm transition shadow-lg">
                        <i class="fab fa-whatsapp text-base"></i> Chat WhatsApp
                    </a>
                    <a href="{{ route('contact') ?? '#contact' }}"
                       class="inline-flex items-center gap-2 px-6 py-2.5 bg-white/10 hover:bg-white/20 text-white font-bold rounded-xl text-sm transition border border-white/20">
                        <i class="fas fa-envelope text-base"></i> Email Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    // Filter pill interactivity (visual only — filter logic disesuaikan dengan backend)
    document.querySelectorAll('.filter-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            document.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>

@endsection