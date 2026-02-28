@extends('layouts.app')

@section('title', 'Tentang Kami - PT. DIYANI REMPAH SAKETI')
@section('meta_description', 'PT. DIYANI REMPAH SAKETI adalah produsen dan eksportir kunyit berkualitas tinggi dari Semarang, Indonesia.')

@section('content')
<!-- Hero Section -->
<div class="relative min-h-[55vh] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?q=80&w=2070&auto=format&fit=crop" 
             alt="Container Port Operations" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-teal-900/80 to-transparent"></div>
    </div>

    <div class="absolute bottom-6 right-6 opacity-20">
        <svg class="w-48 h-48 text-teal-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M5,6L7,7L5,8V6M4,4L20,12L4,20V4Z"/>
        </svg>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-4xl">
            <span class="inline-flex items-center gap-2 px-4 py-2 bg-teal-500/20 border border-teal-400/30 text-teal-300 text-sm font-bold rounded-full mb-5 backdrop-blur-sm animate-pulse">
                <i class="fas fa-certificate"></i>
                VERIFIED GLOBAL EXPORTER
            </span>
            
            <h1 class="text-4xl md:text-6xl font-black text-white mb-4 leading-tight">
                PT. DIYANI REMPAH
                <span class="block text-3xl md:text-4xl text-yellow-400 mt-1">SAKETI</span>
            </h1>
            
            <p class="text-xl md:text-2xl text-slate-200 mb-6 border-l-4 border-yellow-400 pl-4">
                Gateway Rempah Premium Indonesia ke Pasar Dunia
            </p>
            
            <!-- Stats Hero -->
            <div class="flex flex-wrap gap-3 mb-6">
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-2.5 rounded-lg">
                    <i class="fas fa-globe-asia text-teal-400 text-2xl"></i>
                    <div>
                        <span class="block text-yellow-400 text-2xl font-bold leading-none">4</span>
                        <span class="text-slate-300 text-sm">Benua Tujuan</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-2.5 rounded-lg">
                    <i class="fas fa-container-storage text-teal-400 text-2xl"></i>
                    <div>
                        <span class="block text-yellow-400 text-2xl font-bold leading-none">500+</span>
                        <span class="text-slate-300 text-sm">Ton/Tahun</span>
                    </div>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-2.5 rounded-lg">
                    <i class="fas fa-award text-teal-400 text-2xl"></i>
                    <div>
                        <span class="block text-yellow-400 text-2xl font-bold leading-none">ISO</span>
                        <span class="text-slate-300 text-sm">Certified</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="#products" class="px-6 py-2.5 bg-yellow-400 text-slate-900 font-bold rounded-lg hover:bg-yellow-300 transition-all transform hover:scale-105 shadow-lg text-base">
                    <i class="fas fa-box-open mr-2"></i> Lihat Produk
                </a>
                <a href="#contact" class="px-6 py-2.5 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700 transition-all transform hover:scale-105 shadow-lg text-base">
                    <i class="fas fa-phone-alt mr-2"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-gradient-to-b from-slate-50 to-white">
    <div class="container mx-auto px-4 py-12">
        
        <!-- Company Profile Section -->
        <div class="flex flex-col lg:flex-row gap-10 items-center mb-16">
            <div class="lg:w-1/2 relative">
                <div class="relative group">
                    <div class="absolute -inset-2 bg-gradient-to-r from-teal-500 to-yellow-400 rounded-2xl blur-xl opacity-30 group-hover:opacity-50 transition duration-500"></div>
                    
                    <div class="relative w-full h-[400px] overflow-hidden rounded-2xl shadow-2xl bg-slate-100">
                        <img src="{{ asset('picture/esti.png') }}" 
                            alt="Ibu Esti Madiyani - CEO PT. DIYANI REMPAH SAKETI" 
                            class="w-full h-full object-cover object-top transform group-hover:scale-105 transition duration-700"
                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Ibu+Esti&size=600&background=14b8a6&color=fff&bold=true&format=svg';">
                        
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-slate-900/95 via-slate-900/60 to-transparent p-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center text-slate-900 shadow-xl">
                                    <i class="fas fa-user-tie text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-white font-bold text-xl leading-tight">Ibu Esti Madiyani</h4>
                                    <p class="text-teal-300 text-sm font-semibold">Chief Executive Officer</p>
                                    <p class="text-slate-400 text-sm">Export License: SIUP/2025/DRS</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -top-4 -right-4 bg-teal-600 text-white p-3 rounded-xl shadow-2xl z-20">
                        <p class="text-yellow-300 text-sm font-bold">ESTABLISHED</p>
                        <p class="text-white text-2xl font-bold leading-none">2025</p>
                    </div>

                    <div class="absolute -bottom-4 -left-4 bg-slate-900 text-white p-3 rounded-xl shadow-2xl z-20">
                        <i class="fas fa-handshake text-yellow-400 text-xl mb-1 block"></i>
                        <p class="text-sm">Trusted by</p>
                        <p class="font-bold text-base">50+ Importers</p>
                    </div>
                </div>
            </div>

            <div class="lg:w-1/2">
                <span class="inline-flex items-center gap-2 text-teal-600 font-black uppercase tracking-widest text-sm mb-3">
                    <i class="fas fa-building"></i> COMPANY PROFILE
                </span>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 mb-4">
                    Your Trusted Spice 
                    <span class="text-teal-600">Export Partner</span>
                </h2>
                <div class="w-20 h-1.5 bg-gradient-to-r from-yellow-400 to-teal-500 mb-5 rounded-full"></div>
                
                <p class="text-slate-600 leading-relaxed mb-4 text-lg">
                    PT. DIYANI REMPAH SAKETI beroperasi sebagai eksportir terdepan untuk komoditas kunyit premium dari jantung Jawa Tengah. Dengan fasilitas processing modern dan rantai pasok terintegrasi, kami memastikan konsistensi kualitas ekspor.
                </p>
                
                <p class="text-slate-600 leading-relaxed mb-6 text-base">
                    Didukung infrastruktur logistik canggih dan kemitraan strategis dengan pelabuhan internasional, kami menjamin pengiriman tepat waktu ke seluruh dunia dengan dokumentasi lengkap sesuai standar perdagangan internasional.
                </p>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-ship text-xl"></i>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-slate-800 leading-tight">FOB/CIF</span>
                            <span class="text-sm text-slate-500">Terms Available</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-yellow-100 text-yellow-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-certificate text-xl"></i>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-slate-800 leading-tight">COA</span>
                            <span class="text-sm text-slate-500">Certified</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1.5 bg-slate-100 text-slate-700 text-sm font-semibold rounded-full">
                        <i class="fas fa-check-circle text-green-500 mr-1"></i> HACCP Compliant
                    </span>
                    <span class="px-3 py-1.5 bg-slate-100 text-slate-700 text-sm font-semibold rounded-full">
                        <i class="fas fa-check-circle text-green-500 mr-1"></i> Phytosanitary Ready
                    </span>
                    <span class="px-3 py-1.5 bg-slate-100 text-slate-700 text-sm font-semibold rounded-full">
                        <i class="fas fa-check-circle text-green-500 mr-1"></i> Halal Certified
                    </span>
                </div>
            </div>
        </div>

        <!-- Legal Documents Section -->
        <div class="bg-gradient-to-br from-slate-900 to-teal-900 rounded-2xl p-8 md:p-10 mb-16 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            </div>
            
            <div class="relative z-10">
                <div class="text-center mb-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-yellow-400/20 text-yellow-400 font-bold text-sm rounded-full mb-3">
                        <i class="fas fa-shield-alt"></i> LEGAL COMPLIANCE
                    </span>
                    <h2 class="text-3xl font-bold text-white mb-2">Legalitas & Sertifikasi Ekspor</h2>
                    <p class="text-teal-300 text-base">Dokumen Resmi untuk Perdagangan Internasional</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- AHU Card -->
                    <div class="bg-white/10 backdrop-blur border border-teal-400/30 rounded-xl p-5 hover:bg-white/20 transition-all hover:border-yellow-400/50">
                        <div class="w-12 h-12 bg-gradient-to-br from-teal-400 to-teal-600 text-white rounded-xl flex items-center justify-center mb-3 shadow-lg">
                            <i class="fas fa-balance-scale text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-1">Legal Entity</h3>
                        <p class="text-sm text-teal-300 uppercase tracking-wider mb-2">KEMENKUMHAM RI</p>
                        <div class="bg-slate-900/50 p-2.5 rounded-lg">
                            <p class="text-yellow-400 font-mono text-base">066520.AH.01.30.2025</p>
                        </div>
                    </div>

                    <!-- NIB Card -->
                    <div class="bg-white/10 backdrop-blur border border-teal-400/30 rounded-xl p-5 hover:bg-white/20 transition-all hover:border-yellow-400/50">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-600 text-white rounded-xl flex items-center justify-center mb-3 shadow-lg">
                            <i class="fas fa-id-card text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-1">Business License</h3>
                        <p class="text-sm text-teal-300 uppercase tracking-wider mb-2">NIB-OSS BKPM</p>
                        <div class="bg-slate-900/50 p-2.5 rounded-lg">
                            <p class="text-yellow-400 font-mono text-base">0812250009634</p>
                        </div>
                    </div>

                    <!-- Export License -->
                    <div class="bg-white/10 backdrop-blur border border-teal-400/30 rounded-xl p-5 hover:bg-white/20 transition-all hover:border-yellow-400/50">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-green-600 text-white rounded-xl flex items-center justify-center mb-3 shadow-lg">
                            <i class="fas fa-file-export text-xl"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-1">Export License</h3>
                        <p class="text-sm text-teal-300 uppercase tracking-wider mb-2">KEMENDAG RI</p>
                        <div class="bg-slate-900/50 p-2.5 rounded-lg">
                            <p class="text-yellow-400 font-mono text-base">SIUP/2025/EXP</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laboratory Testing Section -->
        <div class="mb-16">
            <div class="text-center mb-10">
                <span class="inline-flex items-center gap-2 text-teal-600 font-black uppercase tracking-widest text-sm">
                    <i class="fas fa-flask"></i> QUALITY ASSURANCE
                </span>
                <h2 class="text-3xl font-bold text-slate-800 mt-3 mb-3">Laboratory Certified Quality</h2>
                <p class="text-slate-600 max-w-2xl mx-auto text-base">
                    Setiap batch produk melalui pengujian laboratorium independen untuk memastikan kualitas ekspor terbaik
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">
                <div class="flex flex-col lg:flex-row">
                    <!-- Lab Visual Section -->
                    <div class="lg:w-2/5 bg-gradient-to-br from-teal-600 to-teal-800 p-8 flex flex-col justify-center items-center text-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-10">
                            <img src="https://www.transparenttextures.com/patterns/diagmonds.png" class="w-full h-full object-cover" alt="">
                        </div>
                        
                        <div class="relative z-10 mb-4">
                            <div class="w-36 h-36 bg-white/10 rounded-full flex items-center justify-center backdrop-blur">
                                <img src="https://cdn-icons-png.flaticon.com/512/2784/2784461.png" 
                                     alt="Laboratory Testing" 
                                     class="w-24 h-24 object-contain">
                            </div>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-white mb-2 relative z-10">SIG Laboratory</h3>
                        <p class="text-teal-100 relative z-10 mb-3 text-base">Accredited Testing Facility</p>
                        
                        <div class="bg-yellow-400 text-slate-900 px-5 py-2 rounded-full font-bold text-sm relative z-10">
                            <i class="fas fa-certificate mr-2"></i>
                            ISO/IEC 17025:2017
                        </div>
                    </div>

                    <!-- Lab Results Section -->
                    <div class="lg:w-3/5 p-7">
                        <div class="flex items-center justify-between mb-6 border-b border-slate-200 pb-4">
                            <div>
                                <h4 class="font-bold text-2xl text-slate-800">Dried Turmeric Analysis</h4>
                                <p class="text-slate-500 text-sm mt-0.5">Test Report: SIG.MARK.E.XII.2025003864</p>
                            </div>
                            <div class="bg-green-100 text-green-700 px-3 py-1.5 rounded-full text-sm font-bold whitespace-nowrap">
                                <i class="fas fa-check-circle mr-1"></i> PASSED
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <!-- Curcumin -->
                            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 p-4 rounded-xl border border-yellow-200">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-9 h-9 bg-yellow-400 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-sun text-white text-sm"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-600">CURCUMIN</span>
                                </div>
                                <p class="text-3xl font-bold text-slate-800 leading-none">28,270</p>
                                <p class="text-sm text-slate-500 mt-1">mg/kg (2.83%)</p>
                            </div>
                            
                            <!-- Volatile Oil -->
                            <div class="bg-gradient-to-br from-teal-50 to-teal-100 p-4 rounded-xl border border-teal-200">
                                <div class="flex items-center gap-2 mb-2">
                                    <div class="w-9 h-9 bg-teal-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-tint text-white text-sm"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-600">VOLATILE OIL</span>
                                </div>
                                <p class="text-3xl font-bold text-slate-800 leading-none">5.38</p>
                                <p class="text-sm text-slate-500 mt-1">% w/w</p>
                            </div>
                        </div>

                        <!-- Nutritional Values -->
                        <div class="bg-slate-50 rounded-xl p-4 mb-4">
                            <h5 class="font-semibold text-slate-700 mb-3 text-base flex items-center gap-2">
                                <i class="fas fa-chart-bar text-teal-500"></i> Nutritional Composition
                            </h5>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                <div>
                                    <span class="text-sm text-slate-500">Carbohydrate</span>
                                    <p class="font-bold text-lg text-slate-800">69.87%</p>
                                </div>
                                <div>
                                    <span class="text-sm text-slate-500">Protein</span>
                                    <p class="font-bold text-lg text-slate-800">10.56%</p>
                                </div>
                                <div>
                                    <span class="text-sm text-slate-500">Moisture</span>
                                    <p class="font-bold text-lg text-slate-800">7.91%</p>
                                </div>
                                <div>
                                    <span class="text-sm text-slate-500">Energy</span>
                                    <p class="font-bold text-lg text-slate-800">328.74 kcal</p>
                                </div>
                            </div>
                        </div>

                        <!-- Safety Certification -->
                        <div class="bg-gradient-to-r from-green-50 to-teal-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 bg-green-500 text-white rounded-full flex items-center justify-center shadow-lg flex-shrink-0">
                                    <i class="fas fa-shield-check text-lg"></i>
                                </div>
                                <div class="flex-1">
                                    <h5 class="font-bold text-green-800 text-base">Food Safety Certified</h5>
                                    <div class="flex flex-wrap gap-3 mt-1">
                                        <span class="text-sm text-green-700">
                                            <i class="fas fa-times-circle mr-1"></i>Aflatoxin: Not Detected
                                        </span>
                                        <span class="text-sm text-green-700">
                                            <i class="fas fa-times-circle mr-1"></i>Heavy Metals: Below Limit
                                        </span>
                                        <span class="text-sm text-green-700">
                                            <i class="fas fa-check-circle mr-1"></i>Microbiological: Safe
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vision & Mission Cards -->
        <div class="mb-16">
            <div class="text-center mb-8">
                <span class="text-teal-600 font-black uppercase tracking-widest text-sm">OUR COMMITMENT</span>
                <h2 class="text-3xl font-bold text-slate-800 mt-2">Visi & Misi Perusahaan</h2>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Vision Card -->
                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-teal-500 to-yellow-400 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative bg-white p-7 rounded-2xl shadow-xl">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-teal-600 text-white rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                                <i class="fas fa-eye text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800">Visi 2030</h3>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-lg">
                            Menjadi eksportir rempah terkemuka di Asia Tenggara dengan jaringan distribusi global, menghadirkan inovasi produk berkelanjutan yang memenuhi standar internasional tertinggi.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-teal-600">
                            <i class="fas fa-chart-line text-xl"></i>
                            <span class="font-semibold text-base">Target: Top 5 ASEAN Exporter</span>
                        </div>
                    </div>
                </div>

                <!-- Mission Card -->
                <div class="group relative">
                    <div class="absolute -inset-1 bg-gradient-to-r from-yellow-400 to-teal-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative bg-white p-7 rounded-2xl shadow-xl">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-500 text-white rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                                <i class="fas fa-bullseye text-xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-800">Misi Kami</h3>
                        </div>
                        <ul class="space-y-3 text-slate-600">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-teal-500 mt-1 text-lg flex-shrink-0"></i>
                                <span class="leading-relaxed text-base">Implementasi teknologi modern dalam proses produksi dan quality control.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-teal-500 mt-1 text-lg flex-shrink-0"></i>
                                <span class="leading-relaxed text-base">Partnership berkelanjutan dengan 500+ petani lokal bersertifikat.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="fas fa-check-circle text-teal-500 mt-1 text-lg flex-shrink-0"></i>
                                <span class="leading-relaxed text-base">Zero defect delivery dengan sistem tracking real-time.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Showcase -->
        <div class="mb-16" id="products">
            <div class="text-center mb-8">
                <span class="inline-flex items-center gap-2 text-teal-600 font-black uppercase tracking-widest text-sm">
                    <i class="fas fa-boxes"></i> PRODUCT PORTFOLIO
                </span>
                <h2 class="text-3xl font-bold text-slate-800 mt-3 mb-2">Premium Turmeric Products</h2>
                <p class="text-slate-600 max-w-2xl mx-auto text-base">
                    Rangkaian produk kunyit berkualitas ekspor dengan berbagai spesifikasi sesuai kebutuhan pasar internasional
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <!-- Fresh Turmeric -->
                <div class="group relative overflow-hidden rounded-xl shadow-xl h-72 bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1615485500704-8e990f9900f7?q=80&w=800&auto=format&fit=crop" 
                         alt="Fresh Turmeric Rhizomes" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/95 via-slate-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                        <span class="inline-block px-2.5 py-1 bg-teal-500/30 backdrop-blur text-teal-300 text-sm font-semibold rounded-full mb-2 border border-teal-400/30">
                            FRESH
                        </span>
                        <h4 class="text-xl font-bold mb-1 leading-tight">Fresh Rhizomes</h4>
                        <p class="text-slate-300 text-sm mb-1">Premium hand-picked fresh turmeric</p>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm">
                            <i class="fas fa-box"></i>
                            <span>MOQ: 500 kg</span>
                        </div>
                    </div>
                </div>

                <!-- Dried Sliced -->
                <div class="group relative overflow-hidden rounded-xl shadow-xl h-72 bg-slate-900">
                    <img src="https://images.pexels.com/photos/2114360/pexels-photo-2114360.jpeg?auto=compress&cs=tinysrgb&w=800" 
                         alt="Dried Turmeric Slices" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/95 via-slate-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                        <span class="inline-block px-2.5 py-1 bg-yellow-500/30 backdrop-blur text-yellow-300 text-sm font-semibold rounded-full mb-2 border border-yellow-400/30">
                            DRIED
                        </span>
                        <h4 class="text-xl font-bold mb-1 leading-tight">Dried Slices</h4>
                        <p class="text-slate-300 text-sm mb-1">Sun-dried premium turmeric slices</p>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm">
                            <i class="fas fa-box"></i>
                            <span>MOQ: 1000 kg</span>
                        </div>
                    </div>
                </div>

                <!-- Powder -->
                <div class="group relative overflow-hidden rounded-xl shadow-xl h-72 bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1596040033229-a9821ebd058d?q=80&w=800&auto=format&fit=crop" 
                         alt="Turmeric Powder" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/95 via-slate-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                        <span class="inline-block px-2.5 py-1 bg-orange-500/30 backdrop-blur text-orange-300 text-sm font-semibold rounded-full mb-2 border border-orange-400/30">
                            POWDER
                        </span>
                        <h4 class="text-xl font-bold mb-1 leading-tight">Turmeric Powder</h4>
                        <p class="text-slate-300 text-sm mb-1">Fine mesh powder 60-80</p>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm">
                            <i class="fas fa-box"></i>
                            <span>MOQ: 500 kg</span>
                        </div>
                    </div>
                </div>

                <!-- Extract -->
                <div class="group relative overflow-hidden rounded-xl shadow-xl h-72 bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?q=80&w=800&auto=format&fit=crop" 
                         alt="Curcumin Extract" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/95 via-slate-900/40 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                        <span class="inline-block px-2.5 py-1 bg-purple-500/30 backdrop-blur text-purple-300 text-sm font-semibold rounded-full mb-2 border border-purple-400/30">
                            EXTRACT
                        </span>
                        <h4 class="text-xl font-bold mb-1 leading-tight">Curcumin 95%</h4>
                        <p class="text-slate-300 text-sm mb-1">Pharmaceutical grade extract</p>
                        <div class="flex items-center gap-1 text-yellow-400 text-sm">
                            <i class="fas fa-box"></i>
                            <span>MOQ: 25 kg</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Specifications -->
            <div class="mt-6 bg-gradient-to-r from-teal-50 to-yellow-50 rounded-xl p-5 border border-teal-200">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white rounded-xl shadow-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clipboard-list text-teal-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-lg">Custom Specifications Available</h4>
                            <p class="text-slate-600 text-base">We can adjust product specs according to your requirements</p>
                        </div>
                    </div>
                    <button class="px-5 py-2.5 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700 transition-all transform hover:scale-105 text-base whitespace-nowrap">
                        <i class="fas fa-download mr-2"></i> Download Catalog
                    </button>
                </div>
            </div>
        </div>

        <!-- Global Network Section -->
        <div class="bg-gradient-to-br from-slate-900 to-teal-900 rounded-2xl p-8 relative overflow-hidden">
            <div class="absolute inset-0 opacity-20">
                <img src="https://images.unsplash.com/photo-1528127269322-539801943592?q=80&w=2070&auto=format&fit=crop" 
                     class="w-full h-full object-cover" 
                     alt="World Map">
            </div>
            
            <div class="relative z-10">
                <div class="text-center mb-8">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-yellow-400/20 text-yellow-400 font-bold text-sm rounded-full mb-3">
                        <i class="fas fa-globe-americas"></i> GLOBAL REACH
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Export Network Coverage</h2>
                    <p class="text-teal-300 max-w-2xl mx-auto text-base">
                        Jaringan ekspor kami mencakup pasar utama di seluruh dunia dengan dukungan logistik terintegrasi
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
                    <!-- Export Destinations -->
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marked-alt text-yellow-400"></i>
                            Export Destinations
                        </h3>
                        
                        <div class="space-y-3 mb-6">
                            <div class="bg-white/10 backdrop-blur rounded-xl p-3.5 border border-teal-400/30 hover:bg-white/20 transition">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-teal-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-globe-asia text-white text-base"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold text-base">Asia Pacific</h4>
                                            <p class="text-slate-400 text-sm">Singapore, Malaysia, Japan, Korea</p>
                                        </div>
                                    </div>
                                    <span class="text-yellow-400 font-bold text-base">45%</span>
                                </div>
                            </div>

                            <div class="bg-white/10 backdrop-blur rounded-xl p-3.5 border border-teal-400/30 hover:bg-white/20 transition">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-yellow-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-globe-europe text-white text-base"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold text-base">Europe</h4>
                                            <p class="text-slate-400 text-sm">Germany, Netherlands, UK, France</p>
                                        </div>
                                    </div>
                                    <span class="text-yellow-400 font-bold text-base">30%</span>
                                </div>
                            </div>

                            <div class="bg-white/10 backdrop-blur rounded-xl p-3.5 border border-teal-400/30 hover:bg-white/20 transition">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-globe-americas text-white text-base"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold text-base">Americas</h4>
                                            <p class="text-slate-400 text-sm">USA, Canada, Brazil</p>
                                        </div>
                                    </div>
                                    <span class="text-yellow-400 font-bold text-base">15%</span>
                                </div>
                            </div>

                            <div class="bg-white/10 backdrop-blur rounded-xl p-3.5 border border-teal-400/30 hover:bg-white/20 transition">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-globe text-white text-base"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold text-base">Middle East & Africa</h4>
                                            <p class="text-slate-400 text-sm">UAE, Saudi Arabia, Egypt</p>
                                        </div>
                                    </div>
                                    <span class="text-yellow-400 font-bold text-base">10%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Logistics Partners -->
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
                            <i class="fas fa-handshake text-yellow-400"></i>
                            Logistics Excellence
                        </h3>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white/10 backdrop-blur p-4 rounded-xl border border-white/20 hover:border-teal-400 transition group">
                                <i class="fas fa-ship text-teal-400 text-2xl mb-2 group-hover:scale-110 transition-transform block"></i>
                                <h4 class="text-white font-bold text-base mb-0.5">Sea Freight</h4>
                                <p class="text-slate-400 text-sm">FCL & LCL Options</p>
                            </div>
                            
                            <div class="bg-white/10 backdrop-blur p-4 rounded-xl border border-white/20 hover:border-yellow-400 transition group">
                                <i class="fas fa-plane text-yellow-400 text-2xl mb-2 group-hover:scale-110 transition-transform block"></i>
                                <h4 class="text-white font-bold text-base mb-0.5">Air Cargo</h4>
                                <p class="text-slate-400 text-sm">Express Delivery</p>
                            </div>
                            
                            <div class="bg-white/10 backdrop-blur p-4 rounded-xl border border-white/20 hover:border-green-400 transition group">
                                <i class="fas fa-warehouse text-green-400 text-2xl mb-2 group-hover:scale-110 transition-transform block"></i>
                                <h4 class="text-white font-bold text-base mb-0.5">Warehousing</h4>
                                <p class="text-slate-400 text-sm">Climate Controlled</p>
                            </div>
                            
                            <div class="bg-white/10 backdrop-blur p-4 rounded-xl border border-white/20 hover:border-orange-400 transition group">
                                <i class="fas fa-file-invoice text-orange-400 text-2xl mb-2 group-hover:scale-110 transition-transform block"></i>
                                <h4 class="text-white font-bold text-base mb-0.5">Documentation</h4>
                                <p class="text-slate-400 text-sm">Full Export Support</p>
                            </div>
                        </div>

                        <div class="mt-5 p-4 bg-yellow-400/20 backdrop-blur rounded-xl border border-yellow-400/30">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-white font-semibold text-base">Ready to Import?</p>
                                    <p class="text-yellow-300 text-sm">Get quotation within 24 hours</p>
                                </div>
                                <button class="px-4 py-2 bg-yellow-400 text-slate-900 font-bold rounded-lg hover:bg-yellow-300 transition text-base">
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection