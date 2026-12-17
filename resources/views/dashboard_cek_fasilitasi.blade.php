<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description"
        content="Cek Fasilitasi HKI Merek & Sertifikat Halal IKM JUARA Kota Madiun - Telusuri, Pratinjau, dan Unduh Sertifikat Anda Secara Mandiri.">
    <title>Cek Fasilitasi HKI Merek &amp; Sertifikat Halal — IKM JUARA Kota Madiun</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=1">
    <link rel="apple-touch-icon" href="{{ asset('logo-ikm.png') }}?v=1">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }

        .grid-pattern {
            background-size: 40px 40px;
            background-image:
                linear-gradient(to right, rgba(79, 70, 229, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(79, 70, 229, 0.04) 1px, transparent 1px);
        }

        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-16px) scale(1.03); }
        }

        .anim-float {
            animation: float-slow 8s ease-in-out infinite;
        }

        /* Custom sleek scrollbar for PDF viewer */
        .pdf-scroll-area::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .pdf-scroll-area::-webkit-scrollbar-track {
            background: #e2e8f0;
        }
        .pdf-scroll-area::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 999px;
        }
        .pdf-scroll-area::-webkit-scrollbar-thumb:hover {
            background: #4f46e5;
        }
    </style>
</head>

<body class="bg-slate-50 overflow-x-hidden min-h-screen flex flex-col relative text-slate-800" x-data="cekFasilitasiApp()" x-init="init()">

    {{-- Background Ambient Lights --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-500/10 rounded-full blur-[130px] anim-float"></div>
        <div class="absolute top-1/3 -right-20 w-[450px] h-[450px] bg-blue-500/10 rounded-full blur-[140px]"></div>
        <div class="absolute -bottom-20 left-1/4 w-80 h-80 bg-emerald-500/10 rounded-full blur-[110px]"></div>
        <div class="absolute inset-0 grid-pattern opacity-80"></div>
    </div>

    {{-- Floating Copy Toast --}}
    <div x-show="copiedText" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-3"
        class="fixed bottom-6 right-6 z-50 bg-slate-900 text-white px-5 py-3 rounded-2xl shadow-2xl border border-slate-700 flex items-center gap-2.5 text-xs font-bold">
        <i class="bi bi-check-circle-fill text-emerald-400 text-base"></i>
        <span x-text="copiedText"></span>
    </div>

    {{-- NAVBAR --}}
    <nav class="bg-white/85 backdrop-blur-xl sticky top-0 z-40 border-b border-slate-100 shadow-sm shadow-slate-100/50">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 lg:px-8 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group relative z-10">
                <div class="w-10 h-10 rounded-xl overflow-hidden flex items-center justify-center bg-white shadow-sm border border-slate-100">
                    <img src="{{ asset('logo-ikm.png') }}" alt="Logo IKM" class="w-full object-contain group-hover:scale-110 transition-transform duration-300">
                </div>
                <div>
                    <span class="text-xl font-black tracking-tight text-slate-800 uppercase">IKM<span class="text-amber-500">JUARA</span></span>
                    <p class="text-[9px] font-bold text-indigo-600 tracking-[0.15em] uppercase -mt-1">Cek Fasilitasi HKI &amp; Halal</p>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-3 text-[13px] font-bold">
                <a href="{{ route('dashboard.ikm.juara.cekmandiri') }}"
                    class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-4 py-2.5 rounded-xl transition duration-300 flex items-center gap-2 border border-emerald-200">
                    <i class="bi bi-shield-check"></i>
                    <span>Cek Legalitas Mandiri</span>
                </a>
                <a href="{{ route('dashboard.ikm.juara') }}"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2.5 rounded-xl transition duration-300 flex items-center gap-2 border border-slate-200">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard Pembinaan</span>
                </a>
                <a href="{{ url('/') }}"
                    class="bg-[#0B1229] hover:bg-indigo-600 text-white px-4 py-2.5 rounded-xl transition duration-300 shadow-md flex items-center gap-2">
                    <i class="bi bi-house-door"></i>
                    <span>Utama</span>
                </a>
            </div>

            <button @click="mobileNavOpen = !mobileNavOpen" class="md:hidden p-2 text-slate-700 relative z-10">
                <i class="bi bi-list text-2xl"></i>
            </button>
        </div>

        <div x-show="mobileNavOpen" x-cloak class="md:hidden bg-white border-t border-slate-100 px-6 py-4 space-y-2.5">
            <a href="{{ route('dashboard.ikm.juara.cekmandiri') }}" class="block w-full bg-emerald-600 text-white px-4 py-2.5 rounded-xl font-bold text-center text-xs">
                <i class="bi bi-shield-check me-1"></i> Cek Legalitas Mandiri
            </a>
            <a href="{{ route('dashboard.ikm.juara') }}" class="block w-full bg-slate-100 text-slate-700 px-4 py-2.5 rounded-xl font-bold text-center text-xs">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard Pembinaan
            </a>
            <a href="{{ url('/') }}" class="block w-full bg-[#0B1229] text-white px-4 py-2.5 rounded-xl font-bold text-center text-xs">
                <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard Utama
            </a>
        </div>
    </nav>

    {{-- MAIN CONTAINER --}}
    <main class="flex-grow max-w-7xl w-full mx-auto px-6 lg:px-8 py-8 lg:py-10 relative z-10 space-y-8">

        {{-- HERO BANNER --}}
        <div class="bg-gradient-to-br from-[#0B1229] via-indigo-950 to-blue-900 rounded-[36px] p-8 lg:p-11 text-white relative overflow-hidden shadow-2xl border border-indigo-500/20">
            <div class="absolute right-0 top-0 opacity-10 pointer-events-none transform translate-x-10 -translate-y-6">
                <i class="bi bi-patch-check-fill text-[280px]"></i>
            </div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-3xl space-y-3.5">
                    <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 px-4 py-1.5 rounded-full text-[11px] font-extrabold text-indigo-200 uppercase tracking-widest backdrop-blur-md">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        Layanan Fasilitasi Legalitas • Disnaker KUKM Kota Madiun
                    </div>

                    <h1 class="text-3xl lg:text-5xl font-black tracking-tight leading-tight uppercase">
                        Cek Fasilitasi <span class="text-amber-400">HKI Merek</span> &amp; <span class="text-emerald-400">Sertifikat Halal</span>
                    </h1>

                    <p class="text-slate-300 text-sm lg:text-base font-medium leading-relaxed">
                        Pantau progres fasilitasi, cek masa berlaku sertifikat secara otomatis, lihat pratinjau dokumen langsung di layar, dan unduh berkas resmi Anda dengan mudah.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2.5 text-[11px] font-bold">
                    <div class="bg-white/10 border border-white/15 backdrop-blur-md px-3.5 py-2 rounded-2xl flex items-center gap-2 text-slate-200">
                        <i class="bi bi-shield-lock-fill text-amber-400"></i> Privasi Terjaga
                    </div>
                    <div class="bg-white/10 border border-white/15 backdrop-blur-md px-3.5 py-2 rounded-2xl flex items-center gap-2 text-slate-200">
                        <i class="bi bi-stars text-emerald-400"></i> Deteksi Masa Berlaku Otomatis
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB SWITCHER + SEARCH PANEL --}}
        <div class="bg-white rounded-[36px] p-6 lg:p-8 border border-slate-200/90 shadow-lg shadow-slate-200/40 space-y-6">
            {{-- Segmented Tab Switcher --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/70">
                <button type="button" @click="switchTab('hki')"
                    :class="activeTab === 'hki'
                        ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-md shadow-indigo-600/20 font-black'
                        : 'text-slate-600 font-bold hover:bg-white/70 hover:text-slate-800'"
                    class="px-5 py-3.5 rounded-xl text-xs uppercase tracking-wider transition-all duration-300 flex items-center justify-center gap-2.5">
                    <i class="bi bi-award-fill text-base"></i>
                    <span>Fasilitasi HKI Merek</span>
                </button>
                <button type="button" @click="switchTab('halal')"
                    :class="activeTab === 'halal'
                        ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md shadow-emerald-600/20 font-black'
                        : 'text-slate-600 font-bold hover:bg-white/70 hover:text-slate-800'"
                    class="px-5 py-3.5 rounded-xl text-xs uppercase tracking-wider transition-all duration-300 flex items-center justify-center gap-2.5">
                    <i class="bi bi-patch-check-fill text-base"></i>
                    <span>Fasilitasi Sertifikat Halal</span>
                </button>
            </div>

            {{-- Search Header --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
                <div>
                    <h2 class="text-lg lg:text-xl font-black text-slate-800 uppercase tracking-tight"
                        x-text="activeTab === 'hki' ? 'Telusuri Data Fasilitasi HKI Merek' : 'Telusuri Data Fasilitasi Sertifikat Halal'"></h2>
                    <p class="text-slate-500 text-xs font-medium mt-0.5" x-show="activeTab === 'hki'">
                        Masukkan <b class="text-slate-700">Nomor Pendaftaran (IDM)</b>, <b class="text-slate-700">Nomor Permohonan (DID/JID)</b>, <b class="text-slate-700">Nomor Transaksi</b>, atau <b class="text-slate-700">Nama Merek</b> lalu klik <b class="text-indigo-600">Cari</b>.
                    </p>
                    <p class="text-slate-500 text-xs font-medium mt-0.5" x-show="activeTab === 'halal'" x-cloak>
                        Masukkan <b class="text-slate-700">Nomor Daftar</b>, <b class="text-slate-700">Nomor Sertifikat</b>, <b class="text-slate-700">Nama Pelaku Usaha</b>, atau <b class="text-slate-700">Merek Dagang</b> lalu klik <b class="text-emerald-600">Cari</b>.
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3.5 py-1.5 rounded-full bg-slate-50 text-slate-500 border border-slate-200 self-start md:self-auto">
                    <i class="bi bi-lock-fill text-indigo-500"></i> Hanya data yang Anda cari
                </span>
            </div>

            {{-- Search Form --}}
            <form @submit.prevent="doSearch()" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-grow">
                    <input type="text" x-model="searchQuery"
                        :placeholder="activeTab === 'hki' ? 'Contoh: IDM001..., DID2026..., IPT2025..., atau Nama Merek Anda...' : 'Contoh: Nomor Daftar, ID35..., Nama Usaha, atau Merek Dagang...'"
                        :class="activeTab === 'hki' ? 'focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10' : 'focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10'"
                        class="w-full bg-slate-50 border-2 border-slate-200 rounded-2xl pl-12 pr-11 py-4 text-sm font-bold text-slate-800 outline-none transition duration-200">
                    <div class="absolute left-4 top-4 text-lg"
                        :class="activeTab === 'hki' ? 'text-indigo-600' : 'text-emerald-600'">
                        <i class="bi bi-search"></i>
                    </div>
                    <button type="button" x-show="searchQuery.length > 0" @click="resetSearch()"
                        class="absolute right-4 top-4 text-slate-400 hover:text-slate-600 text-lg transition" title="Hapus kata kunci">
                        <i class="bi bi-x-circle-fill"></i>
                    </button>
                </div>
                <button type="submit" :disabled="isSearching"
                    :class="activeTab === 'hki'
                        ? 'bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 shadow-indigo-600/25'
                        : 'bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-emerald-600/25'"
                    class="text-white px-8 py-4 rounded-2xl font-black text-sm uppercase tracking-wider shadow-lg transition-all duration-200 hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2 disabled:opacity-60 min-w-[140px]">
                    <i class="bi bi-search" x-show="!isSearching"></i>
                    <svg x-show="isSearching" x-cloak class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span x-text="isSearching ? 'Mencari...' : 'Cari'"></span>
                </button>
            </form>

            {{-- Validation Alert --}}
            <div x-show="errorMessage" x-cloak x-transition
                class="py-3.5 px-5 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl text-xs font-bold flex items-center gap-2.5">
                <i class="bi bi-exclamation-circle-fill text-amber-600 text-base"></i>
                <span x-text="errorMessage"></span>
            </div>

            {{-- Communicative 3-Step Guide (Before Searching) --}}
            <div x-show="!hasSearched && !isSearching" x-transition
                class="bg-slate-50/80 rounded-3xl border border-dashed border-slate-200 p-6 lg:p-8 space-y-5">
                <div class="text-center space-y-1.5">
                    <h3 class="text-sm font-black text-slate-700 uppercase tracking-wide">Cara Cek &amp; Unduh Sertifikat Fasilitasi</h3>
                    <p class="text-xs text-slate-400 font-medium max-w-xl mx-auto">
                        Daftar keseluruhan tidak ditampilkan demi menjaga privasi pelaku usaha. Ikuti 3 langkah cepat berikut:
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-xs shrink-0"
                            :class="activeTab === 'hki' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700'">1</div>
                        <div>
                            <h4 class="text-xs font-black text-slate-800 uppercase">Pilih Layanan</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">Pilih tab <b>HKI Merek</b> atau <b>Sertifikat Halal</b> sesuai fasilitasi yang Anda ikuti.</p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-xs shrink-0"
                            :class="activeTab === 'hki' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700'">2</div>
                        <div>
                            <h4 class="text-xs font-black text-slate-800 uppercase">Ketik &amp; Cari</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed"
                                x-text="activeTab === 'hki' ? 'Ketik Nomor Transaksi, Nomor Permohonan, atau Nama Merek lalu klik Cari.' : 'Ketik Nomor Daftar, Nomor Sertifikat, Nama Usaha, atau Merek Dagang lalu klik Cari.'"></p>
                        </div>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-xs shrink-0"
                            :class="activeTab === 'hki' ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700'">3</div>
                        <div>
                            <h4 class="text-xs font-black text-slate-800 uppercase">Cek Masa Berlaku &amp; Unduh</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">Sistem otomatis membaca masa berlaku sertifikat, menampilkan pratinjau, dan menyediakan tombol unduh.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Loading State --}}
            <div x-show="isSearching" x-cloak class="py-12 text-center text-slate-500 font-bold text-xs flex flex-col items-center justify-center gap-3">
                <svg class="animate-spin h-7 w-7" :class="activeTab === 'hki' ? 'text-indigo-600' : 'text-emerald-600'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Menelusuri database fasilitasi resmi...</span>
            </div>

            {{-- Not Found State --}}
            <div x-show="hasSearched && !isSearching && results.length === 0 && !errorMessage" x-cloak x-transition
                class="py-10 text-center bg-rose-50/70 border border-rose-200 rounded-3xl px-6 space-y-2.5">
                <div class="w-14 h-14 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto text-2xl">
                    <i class="bi bi-search"></i>
                </div>
                <h4 class="text-sm font-black text-rose-900 uppercase">Data Tidak Ditemukan</h4>
                <p class="text-xs text-rose-700 max-w-md mx-auto leading-relaxed">
                    Tidak ada data <span x-text="activeTab === 'hki' ? 'HKI Merek' : 'Sertifikat Halal'"></span> yang cocok dengan kata kunci "<b x-text="lastSearchedQuery"></b>". Pastikan penulisan nomor atau nama merek sudah sesuai.
                </p>
            </div>

            {{-- Multiple Results Selector (When > 1 match) --}}
            <div x-show="hasSearched && !isSearching && results.length > 1" x-cloak x-transition class="space-y-3 pt-1">
                <p class="text-xs font-black text-slate-500 uppercase tracking-wider">
                    Ditemukan <span :class="activeTab === 'hki' ? 'text-indigo-600' : 'text-emerald-600'" x-text="results.length"></span> Data Cocok — Pilih salah satu untuk melihat rincian:
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    <template x-for="item in results" :key="item.id">
                        <button type="button" @click="selectItem(item)"
                            :class="selectedItem && selectedItem.id === item.id
                                ? (activeTab === 'hki' ? 'border-indigo-500 bg-indigo-50/60 ring-2 ring-indigo-500/20' : 'border-emerald-500 bg-emerald-50/60 ring-2 ring-emerald-500/20')
                                : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50/60'"
                            class="text-left p-4 rounded-2xl border transition-all duration-200 shadow-sm hover:shadow-md space-y-1.5">
                            <template x-if="activeTab === 'hki'">
                                <div class="space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-black text-slate-800 text-sm uppercase leading-snug" x-text="item.merek"></h4>
                                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-indigo-100 text-indigo-700 whitespace-nowrap" x-text="'Kelas ' + item.kelas"></span>
                                    </div>
                                    <div>
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[10px] font-extrabold border"
                                              :class="getHkiStatusBadgeClass(item)">
                                            <span class="w-1.5 h-1.5 rounded-full" :class="getHkiStatusDotClass(item)"></span>
                                            <span x-text="item.status_permohonan_merek"></span>
                                        </span>
                                    </div>
                                    <p class="text-[11px] font-mono text-slate-500">Permohonan: <b class="text-slate-700" x-text="item.nomor_permohonan"></b></p>
                                    <p class="text-[11px] font-mono text-slate-500">Transaksi: <b class="text-slate-700" x-text="item.nomor_transaksi"></b></p>
                                </div>
                            </template>
                            <template x-if="activeTab === 'halal'">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h4 class="font-black text-slate-800 text-sm uppercase leading-snug" x-text="item.nama_pu"></h4>
                                        <span class="px-2 py-0.5 rounded-lg text-[10px] font-black whitespace-nowrap border"
                                              :class="getHalalStatusBadgeClass(item)"
                                              x-text="item.status"></span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-1.5">Merek: <b class="text-slate-700" x-text="item.merk_dagang"></b></p>
                                    <p class="text-[11px] font-mono text-slate-500">Sertifikat: <b class="text-slate-700" x-text="item.no_sertifikat"></b></p>
                                </div>
                            </template>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- DETAIL & INLINE CERTIFICATE PREVIEW CARD (HKI MEREK)              --}}
        {{-- ================================================================= --}}
        <template x-if="selectedItem && activeTab === 'hki'">
            <div id="detailCardHki" x-transition class="bg-white rounded-[36px] border border-indigo-200/80 shadow-xl shadow-indigo-950/5 overflow-hidden">
                {{-- Top Accent Strip --}}
                <div class="h-1.5 bg-gradient-to-r from-indigo-600 via-blue-500 to-emerald-500"></div>

                <div class="p-6 lg:p-10 space-y-7">
                    {{-- Communicative Header --}}
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-6 border-b border-slate-100">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-indigo-600/25 shrink-0">
                                <i class="bi bi-award-fill"></i>
                            </div>
                            <div>
                                <div class="inline-flex items-center gap-1.5 bg-indigo-50 text-indigo-700 border border-indigo-100 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider mb-1.5">
                                    <i class="bi bi-patch-check-fill"></i> Data Fasilitasi HKI Merek
                                </div>
                                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 uppercase tracking-tight leading-tight" x-text="selectedItem.merek"></h2>
                                <p class="text-xs text-slate-500 font-medium mt-1">
                                    Tercatat resmi pada sistem <b class="text-slate-700">IKM JUARA Kota Madiun</b>. Klik ikon salin di samping nomor untuk menyalin cepat.
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 self-start lg:self-center">
                            <button type="button" @click="copyShareLink()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-2xl text-xs font-bold bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 transition" title="Salin tautan hasil pencarian">
                                <i class="bi bi-link-45deg text-sm"></i>
                                <span>Salin Link</span>
                            </button>
                            <a :href="getShareWhatsAppUrl()" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-2xl text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition" title="Bagikan ke WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                                <span>Bagikan</span>
                            </a>
                            <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs font-black uppercase border shadow-sm"
                                 :class="getHkiStatusBadgeClass(selectedItem)">
                                <span class="w-2 h-2 rounded-full" :class="getHkiStatusDotClass(selectedItem)"></span>
                                <span x-text="selectedItem.status_permohonan_merek"></span>
                            </div>
                        </div>
                    </div>

                    {{-- BANNER KHUSUS UNTUK MEREK MASIH DALAM PROSES --}}
                    <div x-show="getHkiStatusCategory(selectedItem) === 'proses'" x-cloak x-transition
                         class="p-5 lg:p-6 rounded-3xl bg-gradient-to-r from-amber-50 via-yellow-50/70 to-white border-2 border-amber-300/80 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-xl shrink-0 shadow-md shadow-amber-500/20">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="text-[10px] font-black uppercase tracking-wider text-amber-700">Progres Permohonan HKI Merek</span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-900 border border-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Masih Dalam Proses
                                    </span>
                                </div>
                                <h3 class="text-base lg:text-lg font-black text-slate-900" x-text="selectedItem.status_permohonan_merek"></h3>
                                <p class="text-xs text-slate-600 font-medium mt-1 leading-relaxed max-w-2xl">
                                    Permohonan merek ini telah tercatat dan sedang berada dalam tahapan pemeriksaan resmi pada <b>DJKI Kementerian Hukum</b>. Sertifikat Merek &amp; Nomor IDM akan tersedia otomatis setelah status terbit menjadi <b>(TM) Didaftar</b>.
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center shrink-0">
                            <button type="button"
                               @click="handleProtectedAction('Cek di PDKI', 'https://pdki-indonesia.dgip.go.id/search?type=trademark&keyword=' + encodeURIComponent(selectedItem.nomor_permohonan !== '-' ? selectedItem.nomor_permohonan : selectedItem.merek))"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-xs font-black bg-amber-500 hover:bg-amber-600 text-white shadow-md shadow-amber-500/20 transition cursor-pointer">
                                <i class="bi bi-box-arrow-up-right"></i>
                                <span>Cek Progres di PDKI DJKI</span>
                            </button>
                        </div>
                    </div>

                    {{-- BANNER KHUSUS UNTUK MEREK DITOLAK --}}
                    <div x-show="getHkiStatusCategory(selectedItem) === 'ditolak'" x-cloak x-transition
                         class="p-5 lg:p-6 rounded-3xl bg-gradient-to-r from-rose-50 via-red-50/70 to-white border-2 border-rose-200/90 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-rose-600 text-white flex items-center justify-center text-xl shrink-0 shadow-md shadow-rose-600/20">
                                <i class="bi bi-x-octagon-fill"></i>
                            </div>
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-rose-700 block mb-0.5">Status Permohonan HKI Merek</span>
                                <h3 class="text-base lg:text-lg font-black text-rose-900" x-text="selectedItem.status_permohonan_merek"></h3>
                                <p class="text-xs text-rose-700/90 font-medium mt-1 leading-relaxed max-w-2xl">
                                    Permohonan merek ini berstatus ditolak/tidak dapat didaftarkan. Silakan hubungi tim pendamping IKM JUARA Disnaker KUKM Kota Madiun untuk konsultasi pengajuan/revisi merek.
                                </p>
                            </div>
                        </div>
                        <div class="shrink-0 self-start lg:self-center">
                            <a :href="'https://wa.me/' + adminWa + '?text=' + encodeURIComponent('Halo Admin IKM JUARA, saya ingin berkonsultasi terkait status permohonan merek ' + selectedItem.merek + ' (' + selectedItem.nomor_permohonan + ').')"
                               target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-xs font-black bg-rose-600 hover:bg-rose-700 text-white shadow-md transition">
                                <i class="bi bi-whatsapp"></i>
                                <span>Konsultasi Admin</span>
                            </a>
                        </div>
                    </div>

                    {{-- AUTO-DETECTED MASA BERLAKU SERTIFIKAT BANNER --}}
                    <div x-show="selectedItem.sertifikat_file && selectedItem.sertifikat_file.has_file">
                        {{-- Scanning State --}}
                        <div x-show="isAnalyzingValidity" x-cloak
                            class="p-5 rounded-3xl bg-gradient-to-r from-indigo-50 via-blue-50 to-emerald-50 border border-indigo-200/80 flex items-center gap-4">
                            <div class="w-11 h-11 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-md">
                                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-xs font-black text-indigo-900 uppercase tracking-wide flex items-center gap-1.5">
                                    <i class="bi bi-stars text-indigo-600"></i> Membaca Nomor IDM &amp; Masa Berlaku Otomatis...
                                </div>
                                <p class="text-[11px] text-slate-600 mt-0.5">Sistem sedang mengekstrak Nomor Pendaftaran resmi (IDM) dan masa perlindungan 10 tahun dari dokumen Sertifikat Merek Anda.</p>
                            </div>
                        </div>

                        {{-- Detected Validity Card --}}
                        <div x-show="!isAnalyzingValidity && selectedItem.masa_berlaku_info" x-cloak x-transition
                            :class="{
                                'from-emerald-50 via-teal-50/60 to-white border-emerald-200': selectedItem.masa_berlaku_info?.status_code === 'active',
                                'from-amber-50 via-orange-50/60 to-white border-amber-200': selectedItem.masa_berlaku_info?.status_code === 'warning',
                                'from-rose-50 via-red-50/60 to-white border-rose-200': selectedItem.masa_berlaku_info?.status_code === 'expired'
                            }"
                            class="p-5 lg:p-6 rounded-3xl bg-gradient-to-r border shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl shrink-0 shadow-sm"
                                    :class="{
                                        'bg-emerald-600 text-white': selectedItem.masa_berlaku_info?.status_code === 'active',
                                        'bg-amber-500 text-white': selectedItem.masa_berlaku_info?.status_code === 'warning',
                                        'bg-rose-600 text-white': selectedItem.masa_berlaku_info?.status_code === 'expired'
                                    }">
                                    <i class="bi bi-calendar2-check-fill"></i>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-slate-500">Masa Berlaku Sertifikat HKI Merek</span>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-indigo-100 text-indigo-700">
                                            <i class="bi bi-stars"></i> Otomatis dari Dokumen
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                        <span class="text-xs font-bold text-slate-500">Berlaku s/d:</span>
                                        <span class="text-xl lg:text-2xl font-black text-slate-900 tracking-tight"
                                            x-text="selectedItem.masa_berlaku_info?.formatted_date"></span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1.5 text-[11px] font-semibold text-slate-500">
                                        <span x-show="selectedItem.tanggal_penerimaan">
                                            <i class="bi bi-calendar-event text-indigo-500 me-1"></i>Tanggal Penerimaan: <b class="text-slate-700" x-text="selectedItem.tanggal_penerimaan"></b>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 self-start lg:self-center">
                                <span class="px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-wide shadow-sm"
                                    :class="{
                                        'bg-emerald-600 text-white': selectedItem.masa_berlaku_info?.status_code === 'active',
                                        'bg-amber-500 text-white': selectedItem.masa_berlaku_info?.status_code === 'warning',
                                        'bg-rose-600 text-white': selectedItem.masa_berlaku_info?.status_code === 'expired'
                                    }"
                                    x-text="selectedItem.masa_berlaku_info?.status"></span>
                                <span class="px-3.5 py-2 rounded-2xl text-xs font-extrabold bg-white border border-slate-200 text-slate-700 shadow-sm"
                                    x-text="selectedItem.masa_berlaku_info?.remaining_text"></span>
                                <a x-show="selectedItem.masa_berlaku_info?.status_code === 'warning' || selectedItem.masa_berlaku_info?.status_code === 'expired'"
                                    x-cloak
                                    :href="getRenewalWhatsAppUrl()" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl text-xs font-black bg-emerald-600 hover:bg-emerald-700 text-white shadow-md transition">
                                    <i class="bi bi-whatsapp"></i> Konsultasi Perpanjangan
                                </a>
                            </div>
                        </div>

                        {{-- PROMINENT NOMOR PENDAFTARAN RESMI (IDM) CARD - DIAKUI DI PDKI --}}
                        <div x-show="!isAnalyzingValidity && selectedItem.nomor_pendaftaran" x-cloak x-transition
                            class="mt-4 p-5 lg:p-6 rounded-3xl bg-gradient-to-r from-indigo-50 via-blue-50/70 to-white border-2 border-indigo-200/90 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-600 text-white flex items-center justify-center text-xl shrink-0 shadow-md shadow-indigo-600/20">
                                    <i class="bi bi-patch-check-fill"></i>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Nomor Pendaftaran Resmi Merek (IDM)</span>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <i class="bi bi-shield-fill-check"></i> Diakui di PDKI DJKI
                                        </span>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span class="text-xl lg:text-2xl font-mono font-black text-slate-900 tracking-wide break-all"
                                            x-text="selectedItem.nomor_pendaftaran"></span>
                                    </div>
                                    <p class="text-[11px] text-slate-600 font-medium mt-1.5 leading-relaxed max-w-2xl">
                                        <i class="bi bi-info-circle-fill text-indigo-500 me-1"></i>
                                        Nomor berawalan <b class="text-indigo-700">IDM</b> ini adalah <b>nomor pendaftaran resmi merek yang sudah terbit sertifikatnya</b> dan diakui secara hukum pada <b>Pangkalan Data Kekayaan Intelektual (PDKI)</b> DJKI (berbeda dengan nomor permohonan awal DID/JID).
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5 self-start lg:self-center shrink-0">
                                <button type="button" @click="copyValue(selectedItem.nomor_pendaftaran, 'Nomor Pendaftaran Resmi (IDM) berhasil disalin!')"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-xs font-black bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/25 transition-all duration-200 hover:scale-[1.02] active:scale-95">
                                    <i class="bi bi-clipboard-check-fill text-sm"></i>
                                    <span>Salin Nomor IDM</span>
                                </button>
                                <button type="button"
                                    @click="handleProtectedAction('Cek di PDKI', 'https://pdki-indonesia.dgip.go.id/search?type=trademark&keyword=' + encodeURIComponent(selectedItem.nomor_pendaftaran))"
                                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 shadow-sm transition cursor-pointer">
                                    <i class="bi bi-box-arrow-up-right text-indigo-600"></i>
                                    <span>Cek di PDKI</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Metadata Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="group p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-indigo-200 hover:shadow-sm transition-all duration-200 flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                    <i class="bi bi-receipt"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Nomor Transaksi</span>
                                    <span class="text-sm font-mono font-black text-slate-800 mt-0.5 block break-all" x-text="selectedItem.nomor_transaksi"></span>
                                </div>
                            </div>
                            <button type="button" x-show="selectedItem.nomor_transaksi !== '-'" @click="copyValue(selectedItem.nomor_transaksi, 'Nomor Transaksi disalin!')"
                                class="p-2 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition shrink-0" title="Salin Nomor Transaksi">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>

                        <div class="group p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-indigo-200 hover:shadow-sm transition-all duration-200 flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <i class="bi bi-hash"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Nomor Permohonan (Agenda)</span>
                                    <span class="text-sm font-mono font-black text-slate-800 mt-0.5 block break-all" x-text="selectedItem.nomor_permohonan"></span>
                                    <span class="text-[10px] text-slate-400 font-medium block mt-0.5">Nomor pengajuan awal (DID/JID)</span>
                                </div>
                            </div>
                            <button type="button" x-show="selectedItem.nomor_permohonan !== '-'" @click="copyValue(selectedItem.nomor_permohonan, 'Nomor Permohonan disalin!')"
                                class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition shrink-0" title="Salin Nomor Permohonan">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-indigo-200 hover:shadow-sm transition-all duration-200 flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-tag-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Nama Merek</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.merek"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-indigo-200 hover:shadow-sm transition-all duration-200 flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-layers-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Kelas Merek</span>
                                <span class="text-sm font-black text-indigo-700 mt-0.5 block" x-text="'Kelas ' + selectedItem.kelas"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-indigo-200 hover:shadow-sm transition-all duration-200 flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-briefcase-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Jenis Permohonan</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.tipe_permohonan"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl border flex items-start gap-3"
                             :class="{
                                 'bg-emerald-50/50 border-emerald-200/70': getHkiStatusCategory(selectedItem) === 'terdaftar',
                                 'bg-amber-50/70 border-amber-300/80': getHkiStatusCategory(selectedItem) === 'proses',
                                 'bg-rose-50/60 border-rose-200/80': getHkiStatusCategory(selectedItem) === 'ditolak'
                             }">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                                 :class="{
                                     'bg-emerald-100 text-emerald-700': getHkiStatusCategory(selectedItem) === 'terdaftar',
                                     'bg-amber-100 text-amber-800': getHkiStatusCategory(selectedItem) === 'proses',
                                     'bg-rose-100 text-rose-700': getHkiStatusCategory(selectedItem) === 'ditolak'
                                 }">
                                <i :class="{
                                    'bi bi-check-circle-fill': getHkiStatusCategory(selectedItem) === 'terdaftar',
                                    'bi bi-hourglass-split': getHkiStatusCategory(selectedItem) === 'proses',
                                    'bi bi-x-circle-fill': getHkiStatusCategory(selectedItem) === 'ditolak'
                                }"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider block"
                                      :class="{
                                          'text-emerald-600/80': getHkiStatusCategory(selectedItem) === 'terdaftar',
                                          'text-amber-700/90': getHkiStatusCategory(selectedItem) === 'proses',
                                          'text-rose-600/85': getHkiStatusCategory(selectedItem) === 'ditolak'
                                      }">Status Permohonan Merek</span>
                                <span class="text-sm font-black mt-0.5 block"
                                      :class="{
                                          'text-emerald-700': getHkiStatusCategory(selectedItem) === 'terdaftar',
                                          'text-amber-800': getHkiStatusCategory(selectedItem) === 'proses',
                                          'text-rose-700': getHkiStatusCategory(selectedItem) === 'ditolak'
                                      }"
                                      x-text="selectedItem.status_permohonan_merek"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Document Action Cards --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Link File Tanda Daftar (CLEAN: HANYA BUKA TAUTAN) --}}
                        <div class="p-5 rounded-3xl border flex flex-col justify-between gap-4 transition-all duration-200"
                            :class="selectedItem.tanda_daftar_file.has_file ? 'border-blue-200/90 bg-gradient-to-br from-blue-50/60 to-white' : 'border-slate-200 bg-slate-50/70'">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                                        :class="selectedItem.tanda_daftar_file.has_file ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-200 text-slate-400'">
                                        <i class="bi bi-file-earmark-text-fill text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-slate-800 uppercase block">Link File Tanda Daftar</span>
                                        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed"
                                            x-text="selectedItem.tanda_daftar_file.has_file ? 'Tautan berkas Tanda Daftar tersedia. Klik tombol di bawah untuk membuka.' : 'Tautan berkas Tanda Daftar belum tersedia.'"></p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase shrink-0"
                                    :class="selectedItem.tanda_daftar_file.has_file ? 'bg-blue-100 text-blue-700' : 'bg-slate-200 text-slate-500'"
                                    x-text="selectedItem.tanda_daftar_file.has_file ? 'Tersedia' : 'Belum Ada'"></span>
                            </div>

                            <div class="flex items-center" x-show="selectedItem.tanda_daftar_file.has_file">
                                <button type="button"
                                    @click="handleProtectedAction('Buka Tautan Tanda Daftar', selectedItem.tanda_daftar_file.original_url)"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-black bg-blue-600 hover:bg-blue-700 text-white shadow-md shadow-blue-600/20 transition-all duration-200 hover:scale-[1.02] active:scale-95 cursor-pointer">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                    <span>Buka Tautan Tanda Daftar</span>
                                </button>
                            </div>
                        </div>

                        {{-- Tautan File Sertifikat Merek --}}
                        <div class="p-5 rounded-3xl border flex flex-col justify-between gap-4 transition-all duration-200"
                            :class="selectedItem.sertifikat_file.has_file ? 'border-indigo-200/90 bg-gradient-to-br from-indigo-50/70 to-white' : 'border-slate-200 bg-slate-50/70'">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                                        :class="selectedItem.sertifikat_file.has_file ? 'bg-indigo-600 text-white shadow-sm' : 'bg-slate-200 text-slate-400'">
                                        <i class="bi bi-patch-check-fill text-lg"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-black text-slate-800 uppercase block">Tautan File Sertifikat Merek</span>
                                        <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed"
                                            x-text="selectedItem.sertifikat_file.has_file ? 'Sertifikat resmi siap dilihat langsung di pratinjau bawah atau diunduh.' : 'Berkas Sertifikat Merek belum diunggah oleh admin.'"></p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase shrink-0"
                                    :class="selectedItem.sertifikat_file.has_file ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-500'"
                                    x-text="selectedItem.sertifikat_file.has_file ? 'Siap Unduh' : 'Belum Ada'"></span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2.5" x-show="selectedItem.sertifikat_file.has_file">
                                <button type="button" @click="handleProtectedAction('Download Sertifikat', selectedItem.sertifikat_file.download_url)"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-black bg-emerald-600 hover:bg-emerald-700 text-white shadow-md shadow-emerald-600/20 transition-all duration-200 hover:scale-[1.02] active:scale-95">
                                    <i class="bi bi-cloud-arrow-down-fill text-sm"></i>
                                    <span>Download Sertifikat</span>
                                </button>
                                <button type="button"
                                    @click="handleProtectedAction('Buka Google Drive', selectedItem.sertifikat_file.original_url)"
                                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 transition cursor-pointer">
                                    <i class="bi bi-box-arrow-up-right text-indigo-600"></i>
                                    <span>Buka Google Drive</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- INTERACTIVE PDF.JS CERTIFICATE PREVIEWER WITH SCROLL UP/DOWN BUTTONS --}}
                    <div x-show="selectedItem.sertifikat_file && selectedItem.sertifikat_file.has_file" class="space-y-3 pt-1">
                        <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-lg bg-slate-100">
                            {{-- Preview Toolbar --}}
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-[#0B1229] text-white px-5 lg:px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-300 shrink-0">
                                        <i class="bi bi-file-earmark-pdf-fill text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-sm font-black uppercase tracking-wide">Pratinjau Sertifikat HKI Merek</h3>
                                            <span x-show="pdfTotalPages > 0 && !useIframeFallback" x-cloak
                                                class="px-2 py-0.5 rounded-md bg-white/10 text-[10px] font-bold text-indigo-200"
                                                x-text="pdfTotalPages + ' Halaman'"></span>
                                        </div>
                                        <p class="text-[11px] text-slate-400" x-text="selectedItem.merek + ' • ' + selectedItem.nomor_permohonan"></p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    {{-- Zoom Controls (PDF.js mode) --}}
                                    <div x-show="!useIframeFallback && pdfTotalPages > 0" x-cloak class="flex items-center bg-white/10 rounded-xl p-1 gap-1">
                                        <button type="button" @click="zoomPdf(-0.15)" class="w-7 h-7 rounded-lg hover:bg-white/15 flex items-center justify-center text-xs" title="Perkecil Zoom">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>
                                        <span class="px-1.5 text-[11px] font-mono font-bold text-slate-200" x-text="Math.round(pdfScale * 100) + '%'"></span>
                                        <button type="button" @click="zoomPdf(0.15)" class="w-7 h-7 rounded-lg hover:bg-white/15 flex items-center justify-center text-xs" title="Perbesar Zoom">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>

                                    {{-- Quick Scroll Controls in Toolbar (PDF.js mode) --}}
                                    <div x-show="!useIframeFallback && pdfTotalPages > 0" x-cloak class="flex items-center bg-white/10 rounded-xl p-1 gap-1">
                                        <button type="button" @click="scrollPreview(-380)"
                                            class="px-2.5 py-1.5 rounded-lg hover:bg-indigo-500/40 text-xs font-bold flex items-center gap-1 transition" title="Gulir ke Atas">
                                            <i class="bi bi-arrow-up-circle-fill text-indigo-300"></i>
                                            <span class="hidden sm:inline">Atas</span>
                                        </button>
                                        <button type="button" @click="scrollPreview(380)"
                                            class="px-2.5 py-1.5 rounded-lg hover:bg-indigo-500/40 text-xs font-bold flex items-center gap-1 transition" title="Gulir ke Bawah">
                                            <i class="bi bi-arrow-down-circle-fill text-indigo-300"></i>
                                            <span class="hidden sm:inline">Bawah</span>
                                        </button>
                                    </div>

                                    <button type="button" x-show="!useIframeFallback && pdfTotalPages > 0" x-cloak @click="handleProtectedAction('Cetak Sertifikat', null)"
                                        class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 text-xs font-bold transition flex items-center gap-1.5" title="Cetak Sertifikat">
                                        <i class="bi bi-printer-fill"></i>
                                        <span class="hidden sm:inline">Cetak</span>
                                    </button>
                                    <button type="button" @click="isPreviewExpanded = !isPreviewExpanded"
                                        class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 text-xs font-bold transition flex items-center gap-1.5">
                                        <i :class="isPreviewExpanded ? 'bi bi-arrows-collapse' : 'bi bi-arrows-expand'"></i>
                                        <span x-text="isPreviewExpanded ? 'Perkecil' : 'Perbesar'"></span>
                                    </button>
                                    <button type="button" @click="handleProtectedAction('Download Sertifikat', selectedItem.sertifikat_file.download_url)"
                                        class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-black uppercase tracking-wider transition flex items-center gap-1.5 shadow-md">
                                        <i class="bi bi-cloud-arrow-down-fill text-sm"></i> Download File
                                    </button>
                                    <button type="button"
                                        @click="handleProtectedAction('Layar Penuh', selectedItem.sertifikat_file.original_url)"
                                        class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                        <i class="bi bi-box-arrow-up-right"></i> Layar Penuh
                                    </button>
                                </div>
                            </div>

                            {{-- PDF.js Canvas Viewport + Floating Scroll Up/Down Buttons --}}
                            <div x-show="!useIframeFallback" class="relative bg-slate-200/80">
                                {{-- Loading Spinner --}}
                                <div x-show="isLoadingPdf" x-cloak class="h-[460px] flex flex-col items-center justify-center gap-3 text-slate-600">
                                    <svg class="animate-spin h-8 w-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-xs font-bold">Memuat pratinjau dokumen sertifikat...</span>
                                </div>

                                {{-- Scrollable PDF Pages Container (Keyboard focusable) --}}
                                <div x-ref="pdfScrollHki"
                                    tabindex="0"
                                    @keydown.up.prevent="scrollPreview(-120)"
                                    @keydown.down.prevent="scrollPreview(120)"
                                    @keydown.page-up.prevent="scrollPreview(-480)"
                                    @keydown.page-down.prevent="scrollPreview(480)"
                                    x-show="!isLoadingPdf"
                                    :class="isPreviewExpanded ? 'h-[820px]' : 'h-[580px] lg:h-[650px]'"
                                    class="pdf-scroll-area overflow-y-auto overflow-x-auto p-4 lg:p-6 transition-all duration-300 scroll-smooth outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-400/50">
                                    <div x-ref="pdfPagesHki" class="flex flex-col items-center gap-5"></div>
                                    <div x-show="isRenderingMorePages" x-cloak class="mt-4 text-center">
                                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/90 text-slate-600 text-[11px] font-bold shadow-sm border border-slate-200">
                                            <svg class="animate-spin h-3.5 w-3.5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            Memuat halaman berikutnya...
                                        </span>
                                    </div>
                                </div>

                                {{-- Floating Scroll Up / Down Buttons (Right Bottom Overlay) --}}
                                <div x-show="!isLoadingPdf && pdfTotalPages > 0" x-cloak
                                    class="absolute right-5 bottom-5 z-20 flex flex-col gap-2">
                                    <button type="button" @click="scrollToEdge('top')"
                                        class="w-11 h-11 rounded-2xl bg-slate-900/85 hover:bg-indigo-600 text-white shadow-xl backdrop-blur-md flex items-center justify-center transition hover:scale-105 active:scale-95"
                                        title="Gulir ke Paling Atas">
                                        <i class="bi bi-chevron-double-up text-base"></i>
                                    </button>
                                    <button type="button" @click="scrollPreview(-380)"
                                        class="px-3.5 py-2.5 rounded-2xl bg-indigo-600/95 hover:bg-indigo-500 text-white shadow-xl backdrop-blur-md flex items-center gap-1.5 text-xs font-black transition hover:scale-105 active:scale-95"
                                        title="Gulir ke Atas">
                                        <i class="bi bi-arrow-up-short text-lg leading-none"></i>
                                        <span class="hidden sm:inline">Gulir Atas</span>
                                    </button>
                                    <button type="button" @click="scrollPreview(380)"
                                        class="px-3.5 py-2.5 rounded-2xl bg-indigo-600/95 hover:bg-indigo-500 text-white shadow-xl backdrop-blur-md flex items-center gap-1.5 text-xs font-black transition hover:scale-105 active:scale-95"
                                        title="Gulir ke Bawah">
                                        <i class="bi bi-arrow-down-short text-lg leading-none"></i>
                                        <span class="hidden sm:inline">Gulir Bawah</span>
                                    </button>
                                    <button type="button" @click="scrollToEdge('bottom')"
                                        class="w-11 h-11 rounded-2xl bg-slate-900/85 hover:bg-indigo-600 text-white shadow-xl backdrop-blur-md flex items-center justify-center transition hover:scale-105 active:scale-95 self-end"
                                        title="Gulir ke Paling Bawah">
                                        <i class="bi bi-chevron-double-down text-base"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Graceful Iframe Fallback (if file is not a direct PDF) --}}
                            <div x-show="useIframeFallback" x-cloak class="bg-slate-100">
                                <iframe :src="selectedItem.sertifikat_file.preview_url"
                                    :class="isPreviewExpanded ? 'h-[820px]' : 'h-[580px] lg:h-[650px]'"
                                    class="w-full border-0 bg-white transition-all duration-300"
                                    allow="autoplay"
                                    loading="lazy"></iframe>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-400 flex items-center gap-1.5 px-1">
                            <i class="bi bi-info-circle-fill text-indigo-400"></i>
                            <span>Gunakan tombol <b class="text-slate-600">Gulir Atas / Gulir Bawah</b> di pojok kanan pratinjau untuk membaca halaman sertifikat dengan nyaman, atau klik <b class="text-slate-600">Download File</b> untuk menyimpan salinan PDF.</span>
                        </p>
                    </div>
                </div>
            </div>
        </template>

        {{-- ================================================================= --}}
        {{-- DETAIL & INLINE CERTIFICATE PREVIEW CARD (SERTIFIKAT HALAL)       --}}
        {{-- ================================================================= --}}
        <template x-if="selectedItem && activeTab === 'halal'">
            <div x-transition class="bg-white rounded-[36px] border border-emerald-200/80 shadow-xl shadow-emerald-950/5 overflow-hidden">
                <div class="h-1.5 bg-gradient-to-r from-emerald-500 via-teal-500 to-indigo-500"></div>

                <div class="p-6 lg:p-10 space-y-8">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-6 border-b border-slate-100">
                        <div class="flex items-start gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-600 text-white flex items-center justify-center text-2xl shadow-lg shadow-emerald-600/25 shrink-0">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div>
                                <div class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-100 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider mb-1.5">
                                    <i class="bi bi-shield-check"></i> Data Fasilitasi Sertifikat Halal
                                </div>
                                <h2 class="text-2xl lg:text-3xl font-black text-slate-900 uppercase tracking-tight leading-tight" x-text="selectedItem.nama_pu"></h2>
                                <p class="text-xs text-slate-500 font-medium mt-1">
                                    Merek Dagang: <b class="text-slate-700" x-text="selectedItem.merk_dagang"></b> • Tercatat resmi pada sistem <b class="text-slate-700">IKM JUARA Kota Madiun</b>.
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 self-start lg:self-center">
                            <button type="button" @click="copyShareLink()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-2xl text-xs font-bold bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 transition" title="Salin tautan hasil pencarian">
                                <i class="bi bi-link-45deg text-sm"></i>
                                <span>Salin Link</span>
                            </button>
                            <a :href="getShareWhatsAppUrl()" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-2xl text-xs font-bold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition" title="Bagikan ke WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                                <span>Bagikan</span>
                            </a>
                            <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs font-black uppercase border shadow-sm"
                                 :class="getHalalStatusBadgeClass(selectedItem)">
                                <span class="w-2 h-2 rounded-full" :class="getHalalStatusDotClass(selectedItem)"></span>
                                <span x-text="selectedItem.status"></span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-emerald-200 transition flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                    <i class="bi bi-file-earmark-medical"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Nomor Daftar</span>
                                    <span class="text-sm font-mono font-black text-slate-800 mt-0.5 block break-all" x-text="selectedItem.no_daftar"></span>
                                </div>
                            </div>
                            <button type="button" x-show="selectedItem.no_daftar !== '-'" @click="copyValue(selectedItem.no_daftar, 'Nomor Daftar disalin!')"
                                class="p-2 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition shrink-0" title="Salin Nomor Daftar">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-emerald-200 transition flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                    <i class="bi bi-patch-check-fill"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Nomor Sertifikat Halal</span>
                                    <span class="text-sm font-mono font-black text-emerald-700 mt-0.5 block break-all" x-text="selectedItem.no_sertifikat"></span>
                                </div>
                            </div>
                            <button type="button" x-show="selectedItem.no_sertifikat !== '-'" @click="copyValue(selectedItem.no_sertifikat, 'Nomor Sertifikat Halal disalin!')"
                                class="p-2 rounded-lg text-slate-400 hover:text-teal-600 hover:bg-teal-50 transition shrink-0" title="Salin Nomor Sertifikat">
                                <i class="bi bi-clipboard"></i>
                            </button>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-emerald-200 transition flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Nama Pelaku Usaha</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.nama_pu"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-emerald-200 transition flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-tag-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Merek Dagang</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.merk_dagang"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 hover:border-emerald-200 transition flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-box-seam-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Jenis Produk</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.jenis_produk"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl border flex items-start gap-3"
                             :class="{
                                 'bg-emerald-50/50 border-emerald-200/70': getHalalStatusCategory(selectedItem) === 'terbit',
                                 'bg-amber-50/70 border-amber-300/80': getHalalStatusCategory(selectedItem) === 'proses',
                                 'bg-rose-50/60 border-rose-200/80': getHalalStatusCategory(selectedItem) === 'ditolak'
                             }">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0"
                                 :class="{
                                     'bg-emerald-100 text-emerald-700': getHalalStatusCategory(selectedItem) === 'terbit',
                                     'bg-amber-100 text-amber-800': getHalalStatusCategory(selectedItem) === 'proses',
                                     'bg-rose-100 text-rose-700': getHalalStatusCategory(selectedItem) === 'ditolak'
                                 }">
                                <i :class="{
                                    'bi bi-check-circle-fill': getHalalStatusCategory(selectedItem) === 'terbit',
                                    'bi bi-hourglass-split': getHalalStatusCategory(selectedItem) === 'proses',
                                    'bi bi-x-circle-fill': getHalalStatusCategory(selectedItem) === 'ditolak'
                                }"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider block"
                                      :class="{
                                          'text-emerald-600/80': getHalalStatusCategory(selectedItem) === 'terbit',
                                          'text-amber-700/90': getHalalStatusCategory(selectedItem) === 'proses',
                                          'text-rose-600/85': getHalalStatusCategory(selectedItem) === 'ditolak'
                                      }">Status Sertifikasi</span>
                                <span class="text-sm font-black mt-0.5 block"
                                      :class="{
                                          'text-emerald-700': getHalalStatusCategory(selectedItem) === 'terbit',
                                          'text-amber-800': getHalalStatusCategory(selectedItem) === 'proses',
                                          'text-rose-700': getHalalStatusCategory(selectedItem) === 'ditolak'
                                      }"
                                      x-text="selectedItem.status"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 transition flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Tanggal Daftar</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.tanggal_daftar"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 transition flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-calendar-check-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Tanggal Sertifikat</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.tanggal_sertifikat"></span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50/80 hover:bg-white border border-slate-200/70 transition flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center shrink-0">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="min-w-0">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block">Fasilitator</span>
                                <span class="text-sm font-black text-slate-800 mt-0.5 block" x-text="selectedItem.nama_fasilitator"></span>
                            </div>
                        </div>
                    </div>

                    {{-- File Sertifikat Halal Card --}}
                    <div class="p-5 rounded-3xl border flex flex-col md:flex-row md:items-center justify-between gap-4"
                        :class="selectedItem.sertifikat_file.has_file ? 'border-emerald-200/90 bg-gradient-to-br from-emerald-50/70 to-white' : 'border-slate-200 bg-slate-50/70'">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0"
                                :class="selectedItem.sertifikat_file.has_file ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-200 text-slate-400'">
                                <i class="bi bi-file-earmark-check-fill text-lg"></i>
                            </div>
                            <div>
                                <span class="text-xs font-black text-slate-800 uppercase block">Tautan File Sertifikat Halal</span>
                                <p class="text-[11px] text-slate-500 mt-0.5"
                                    x-text="selectedItem.sertifikat_file.has_file ? 'Sertifikat Halal siap dipratinjau langsung di bawah dan diunduh.' : 'Berkas Sertifikat Halal belum diunggah oleh admin.'"></p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2.5" x-show="selectedItem.sertifikat_file.has_file">
                            <button type="button" @click="handleProtectedAction('Download Sertifikat', selectedItem.sertifikat_file.download_url)"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-black bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-md shadow-emerald-600/20 hover:scale-[1.02] active:scale-95">
                                <i class="bi bi-cloud-arrow-down-fill text-sm"></i> Download Sertifikat Halal
                            </button>
                            <button type="button"
                                @click="handleProtectedAction('Buka Google Drive', selectedItem.sertifikat_file.original_url)"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 transition cursor-pointer">
                                <i class="bi bi-box-arrow-up-right text-emerald-600"></i> Buka Google Drive
                            </button>
                        </div>
                    </div>

                    {{-- INTERACTIVE PDF.JS PREVIEWER (HALAL) --}}
                    <div x-show="selectedItem.sertifikat_file && selectedItem.sertifikat_file.has_file" class="space-y-3 pt-1">
                        <div class="rounded-3xl overflow-hidden border border-slate-200 shadow-lg bg-slate-100">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-[#0B1229] text-white px-5 lg:px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-300 shrink-0">
                                        <i class="bi bi-file-earmark-pdf-fill text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-sm font-black uppercase tracking-wide">Pratinjau Sertifikat Halal</h3>
                                            <span x-show="pdfTotalPages > 0 && !useIframeFallback" x-cloak
                                                class="px-2 py-0.5 rounded-md bg-white/10 text-[10px] font-bold text-emerald-200"
                                                x-text="pdfTotalPages + ' Halaman'"></span>
                                        </div>
                                        <p class="text-[11px] text-slate-400" x-text="selectedItem.nama_pu + ' • ' + selectedItem.no_sertifikat"></p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <div x-show="!useIframeFallback && pdfTotalPages > 0" x-cloak class="flex items-center bg-white/10 rounded-xl p-1 gap-1">
                                        <button type="button" @click="zoomPdf(-0.15)" class="w-7 h-7 rounded-lg hover:bg-white/15 flex items-center justify-center text-xs" title="Perkecil Zoom">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>
                                        <span class="px-1.5 text-[11px] font-mono font-bold text-slate-200" x-text="Math.round(pdfScale * 100) + '%'"></span>
                                        <button type="button" @click="zoomPdf(0.15)" class="w-7 h-7 rounded-lg hover:bg-white/15 flex items-center justify-center text-xs" title="Perbesar Zoom">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>
                                    <div x-show="!useIframeFallback && pdfTotalPages > 0" x-cloak class="flex items-center bg-white/10 rounded-xl p-1 gap-1">
                                        <button type="button" @click="scrollPreview(-380)"
                                            class="px-2.5 py-1.5 rounded-lg hover:bg-emerald-500/40 text-xs font-bold flex items-center gap-1 transition" title="Gulir ke Atas">
                                            <i class="bi bi-arrow-up-circle-fill text-emerald-300"></i>
                                            <span class="hidden sm:inline">Atas</span>
                                        </button>
                                        <button type="button" @click="scrollPreview(380)"
                                            class="px-2.5 py-1.5 rounded-lg hover:bg-emerald-500/40 text-xs font-bold flex items-center gap-1 transition" title="Gulir ke Bawah">
                                            <i class="bi bi-arrow-down-circle-fill text-emerald-300"></i>
                                            <span class="hidden sm:inline">Bawah</span>
                                        </button>
                                    </div>
                                    <button type="button" x-show="!useIframeFallback && pdfTotalPages > 0" x-cloak @click="handleProtectedAction('Cetak Sertifikat', null)"
                                        class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 text-xs font-bold transition flex items-center gap-1.5" title="Cetak Sertifikat">
                                        <i class="bi bi-printer-fill"></i>
                                        <span class="hidden sm:inline">Cetak</span>
                                    </button>
                                    <button type="button" @click="isPreviewExpanded = !isPreviewExpanded"
                                        class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 text-xs font-bold transition flex items-center gap-1.5">
                                        <i :class="isPreviewExpanded ? 'bi bi-arrows-collapse' : 'bi bi-arrows-expand'"></i>
                                        <span x-text="isPreviewExpanded ? 'Perkecil' : 'Perbesar'"></span>
                                    </button>
                                    <button type="button" @click="handleProtectedAction('Download Sertifikat', selectedItem.sertifikat_file.download_url)"
                                        class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white text-xs font-black uppercase tracking-wider transition flex items-center gap-1.5 shadow-md">
                                        <i class="bi bi-cloud-arrow-down-fill text-sm"></i> Download File
                                    </button>
                                    <button type="button"
                                        @click="handleProtectedAction('Layar Penuh', selectedItem.sertifikat_file.original_url)"
                                        class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                        <i class="bi bi-box-arrow-up-right"></i> Layar Penuh
                                    </button>
                                </div>
                            </div>

                            <div x-show="!useIframeFallback" class="relative bg-slate-200/80">
                                <div x-show="isLoadingPdf" x-cloak class="h-[460px] flex flex-col items-center justify-center gap-3 text-slate-600">
                                    <svg class="animate-spin h-8 w-8 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-xs font-bold">Memuat pratinjau sertifikat halal...</span>
                                </div>

                                <div x-ref="pdfScrollHalal"
                                    tabindex="0"
                                    @keydown.up.prevent="scrollPreview(-120)"
                                    @keydown.down.prevent="scrollPreview(120)"
                                    @keydown.page-up.prevent="scrollPreview(-480)"
                                    @keydown.page-down.prevent="scrollPreview(480)"
                                    x-show="!isLoadingPdf"
                                    :class="isPreviewExpanded ? 'h-[820px]' : 'h-[580px] lg:h-[650px]'"
                                    class="pdf-scroll-area overflow-y-auto overflow-x-auto p-4 lg:p-6 transition-all duration-300 scroll-smooth outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-400/50">
                                    <div x-ref="pdfPagesHalal" class="flex flex-col items-center gap-5"></div>
                                    <div x-show="isRenderingMorePages" x-cloak class="mt-4 text-center">
                                        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/90 text-slate-600 text-[11px] font-bold shadow-sm border border-slate-200">
                                            <svg class="animate-spin h-3.5 w-3.5 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            Memuat halaman berikutnya...
                                        </span>
                                    </div>
                                </div>

                                <div x-show="!isLoadingPdf && pdfTotalPages > 0" x-cloak
                                    class="absolute right-5 bottom-5 z-20 flex flex-col gap-2">
                                    <button type="button" @click="scrollToEdge('top')"
                                        class="w-11 h-11 rounded-2xl bg-slate-900/85 hover:bg-emerald-600 text-white shadow-xl backdrop-blur-md flex items-center justify-center transition hover:scale-105 active:scale-95"
                                        title="Gulir ke Paling Atas">
                                        <i class="bi bi-chevron-double-up text-base"></i>
                                    </button>
                                    <button type="button" @click="scrollPreview(-380)"
                                        class="px-3.5 py-2.5 rounded-2xl bg-emerald-600/95 hover:bg-emerald-500 text-white shadow-xl backdrop-blur-md flex items-center gap-1.5 text-xs font-black transition hover:scale-105 active:scale-95"
                                        title="Gulir ke Atas">
                                        <i class="bi bi-arrow-up-short text-lg leading-none"></i>
                                        <span class="hidden sm:inline">Gulir Atas</span>
                                    </button>
                                    <button type="button" @click="scrollPreview(380)"
                                        class="px-3.5 py-2.5 rounded-2xl bg-emerald-600/95 hover:bg-emerald-500 text-white shadow-xl backdrop-blur-md flex items-center gap-1.5 text-xs font-black transition hover:scale-105 active:scale-95"
                                        title="Gulir ke Bawah">
                                        <i class="bi bi-arrow-down-short text-lg leading-none"></i>
                                        <span class="hidden sm:inline">Gulir Bawah</span>
                                    </button>
                                    <button type="button" @click="scrollToEdge('bottom')"
                                        class="w-11 h-11 rounded-2xl bg-slate-900/85 hover:bg-emerald-600 text-white shadow-xl backdrop-blur-md flex items-center justify-center transition hover:scale-105 active:scale-95 self-end"
                                        title="Gulir ke Paling Bawah">
                                        <i class="bi bi-chevron-double-down text-base"></i>
                                    </button>
                                </div>
                            </div>

                            <div x-show="useIframeFallback" x-cloak class="bg-slate-100">
                                <iframe :src="selectedItem.sertifikat_file.preview_url"
                                    :class="isPreviewExpanded ? 'h-[820px]' : 'h-[580px] lg:h-[650px]'"
                                    class="w-full border-0 bg-white transition-all duration-300"
                                    allow="autoplay"
                                    loading="lazy"></iframe>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-400 flex items-center gap-1.5 px-1">
                            <i class="bi bi-info-circle-fill text-emerald-400"></i>
                            <span>Gunakan tombol <b class="text-slate-600">Gulir Atas / Gulir Bawah</b> di pojok kanan pratinjau untuk membaca halaman sertifikat dengan nyaman.</span>
                        </p>
                    </div>
                </div>
            </div>
        </template>

    </main>

    {{-- MODAL SURVEI KEPUASAN LAYANAN (SKL) WAJIB ISI SEBELUM DOWNLOAD / CETAK --}}
    <div x-show="showSklModal" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/65 backdrop-blur-sm p-4">

        <div x-show="showSklModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="bg-white w-full max-w-lg rounded-[28px] shadow-2xl border border-slate-100 overflow-hidden">

            <div class="p-7 sm:p-8 space-y-6">
                {{-- Header --}}
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Survei Kepuasan</h3>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-0.5">IKM JUARA • Disnaker KUKM Kota Madiun</p>
                    </div>
                    <button type="button" @click="closeSklModal()" class="text-slate-400 hover:text-slate-600 p-1 transition" title="Batal (tidak mengunduh)">
                        <i class="bi bi-x-lg text-lg"></i>
                    </button>
                </div>

                {{-- Star Rating Selector --}}
                <div class="text-center space-y-3 py-1">
                    <p class="text-sm font-extrabold text-slate-800">Seberapa puas Anda terhadap layanan kami?</p>

                    <div class="flex items-center justify-center gap-2 sm:gap-3" @mouseleave="sklHover = 0">
                        <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                            <button type="button"
                                @mouseenter="sklHover = star"
                                @click="sklRating = star; sklError = ''"
                                class="text-4xl sm:text-5xl transition-transform duration-150 hover:scale-110 active:scale-95 focus:outline-none"
                                :class="(sklHover || sklRating) >= star ? 'text-amber-400 drop-shadow-sm' : 'text-slate-200'">
                                ★
                            </button>
                        </template>
                    </div>

                    <p class="text-xs font-bold transition-colors"
                        :class="(sklHover || sklRating) > 0 ? 'text-indigo-600' : 'text-slate-500'"
                        x-text="getSklRatingLabel(sklHover || sklRating)"></p>
                </div>

                {{-- Kritik atau Saran --}}
                <div class="space-y-2">
                    <label class="block text-xs font-extrabold text-slate-800">Kritik atau saran</label>
                    <textarea x-model="sklKritik" rows="4"
                        placeholder="Tuliskan kritik atau saran untuk peningkatan layanan kami..."
                        class="w-full bg-white border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl p-4 text-sm font-medium text-slate-800 outline-none transition resize-none"></textarea>
                </div>

                {{-- Error message --}}
                <div x-show="sklError" x-cloak class="px-4 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold flex items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span x-text="sklError"></span>
                </div>

                {{-- Submit Button --}}
                <div class="space-y-2.5">
                    <button type="button" @click="submitSkl()" :disabled="isSubmittingSkl"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3.5 px-6 rounded-2xl font-black text-sm shadow-lg shadow-blue-600/25 transition-all duration-200 hover:scale-[1.01] active:scale-95 disabled:opacity-60 flex items-center justify-center gap-2">
                        <svg x-show="isSubmittingSkl" x-cloak class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="isSubmittingSkl ? 'Mengirim Penilaian...' : 'Kirim Penilaian'"></span>
                    </button>
                    <p class="text-[11px] text-center text-slate-400 font-medium">
                        Survei ini cukup diisi 1 kali pada kunjungan ini. Setelah dikirim, tautan atau berkas akan otomatis dilanjutkan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-slate-100 py-6 text-center text-xs text-slate-400 font-semibold relative z-10 mt-12">
        © {{ date('Y') }} IKM JUARA — Dinas Tenaga Kerja, Koperasi Usaha Kecil dan Menengah Kota Madiun
    </footer>

    <script>
        if (window.pdfjsLib) {
            window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }

        function cekFasilitasiApp() {
            let currentPdfDoc = null;
            let activeRenderToken = 0;

            const BULAN_MAP = {
                'januari': 1, 'jan': 1, 'january': 1,
                'februari': 2, 'feb': 2, 'february': 2, 'pebruari': 2,
                'maret': 3, 'mar': 3, 'march': 3,
                'april': 4, 'apr': 4,
                'mei': 5, 'may': 5,
                'juni': 6, 'jun': 6, 'june': 6,
                'juli': 7, 'jul': 7, 'july': 7,
                'agustus': 8, 'agu': 8, 'agt': 8, 'august': 8, 'aug': 8,
                'september': 9, 'sep': 9, 'sept': 9,
                'oktober': 10, 'okt': 10, 'october': 10, 'oct': 10,
                'november': 11, 'nov': 11, 'nopember': 11,
                'desember': 12, 'des': 12, 'december': 12, 'dec': 12,
            };

            function parseIndoDateToIso(dayStr, monthStr, yearStr) {
                const d = parseInt(dayStr, 10);
                const m = BULAN_MAP[monthStr.toLowerCase()];
                const y = parseInt(yearStr, 10);
                if (!d || !m || !y || d < 1 || d > 31 || y < 1990 || y > 2100) return null;
                return `${y}-${String(m).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            }

            return {
                mobileNavOpen: false,
                activeTab: 'hki',
                searchQuery: '',
                lastSearchedQuery: '',
                isSearching: false,
                hasSearched: false,
                errorMessage: '',
                results: [],
                selectedItem: null,
                isPreviewExpanded: false,
                copiedText: '',
                copyTimer: null,

                // PDF.js & Auto-Validity state (default tampilkan iframe instan 0 detik, upgrade otomatis ke PDF.js jika proxy tersedia)
                isLoadingPdf: false,
                isRenderingMorePages: false,
                useIframeFallback: true,
                pdfTotalPages: 0,
                pdfScale: 1.15,
                isAnalyzingValidity: false,
                adminWa: '{{ $adminWaFormatted ?? "6285655480223" }}',
                gasProxyUrl: @json($gasProxyUrl ?? ''),

                getHkiStatusCategory(item) {
                    if (!item) return 'terdaftar';
                    if (item.status_category) return item.status_category;
                    const s = String(item.status_permohonan_merek || '(TM) Didaftar').toLowerCase().trim();
                    if (s.includes('ditolak') || s.includes('ditarik') || s.includes('dihapus') || s.includes('batal') || s.includes('gugur')) {
                        return 'ditolak';
                    }
                    if (
                        !s.includes('untuk didaftar') &&
                        !s.includes('proses') &&
                        !s.includes('belum') &&
                        (s.includes('didaftar') || s.includes('terdaftar') || s.includes('terbit') || s.includes('sertifikasi') || s.includes('disetujui') || s.includes('selesai'))
                    ) {
                        return 'terdaftar';
                    }
                    return 'proses';
                },

                getHkiStatusBadgeClass(item) {
                    const cat = this.getHkiStatusCategory(item);
                    if (cat === 'terdaftar') return 'bg-emerald-100 text-emerald-800 border-emerald-200';
                    if (cat === 'ditolak') return 'bg-rose-100 text-rose-700 border-rose-200';
                    return 'bg-amber-100 text-amber-800 border-amber-300';
                },

                getHkiStatusDotClass(item) {
                    const cat = this.getHkiStatusCategory(item);
                    if (cat === 'terdaftar') return 'bg-emerald-500';
                    if (cat === 'ditolak') return 'bg-rose-500';
                    return 'bg-amber-500 animate-pulse';
                },

                getHalalStatusCategory(item) {
                    if (!item) return 'terbit';
                    if (item.status_category) return item.status_category;
                    const s = String(item.status || 'Terbit').toLowerCase().trim();
                    if (s.includes('ditolak') || s.includes('batal') || s.includes('dicabut')) {
                        return 'ditolak';
                    }
                    if (!s.includes('proses') && !s.includes('belum') && (s.includes('terbit') || s.includes('sertifikasi') || s.includes('terdaftar') || s.includes('disetujui') || s.includes('selesai'))) {
                        return 'terbit';
                    }
                    return 'proses';
                },

                getHalalStatusBadgeClass(item) {
                    const cat = this.getHalalStatusCategory(item);
                    if (cat === 'terbit') return 'bg-emerald-100 text-emerald-800 border-emerald-200';
                    if (cat === 'ditolak') return 'bg-rose-100 text-rose-700 border-rose-200';
                    return 'bg-amber-100 text-amber-800 border-amber-300';
                },

                getHalalStatusDotClass(item) {
                    const cat = this.getHalalStatusCategory(item);
                    if (cat === 'terbit') return 'bg-emerald-500';
                    if (cat === 'ditolak') return 'bg-rose-500';
                    return 'bg-amber-500 animate-pulse';
                },

                // State Modal Survei Kepuasan Layanan (SKL)
                showSklModal: false,
                sklRating: 0,
                sklHover: 0,
                sklKritik: '',
                sklError: '',
                isSubmittingSkl: false,
                pendingSklAction: null,

                init() {
                    const params = new URLSearchParams(window.location.search);
                    const tab = (params.get('tab') || '').toLowerCase();
                    const q = (params.get('q') || '').trim();
                    if (tab === 'halal' || tab === 'hki') {
                        this.activeTab = tab;
                    }
                    if (q.length >= 2) {
                        this.searchQuery = q;
                        this.$nextTick(() => this.doSearch());
                    }
                },

                updateBrowserUrl(q) {
                    try {
                        const url = new URL(window.location.href);
                        if (q && q.length >= 2) {
                            url.searchParams.set('tab', this.activeTab);
                            url.searchParams.set('q', q);
                        } else {
                            url.searchParams.delete('tab');
                            url.searchParams.delete('q');
                        }
                        window.history.replaceState({}, '', url.toString());
                    } catch (e) {}
                },

                switchTab(tab) {
                    if (this.activeTab === tab) return;
                    this.activeTab = tab;
                    this.resetSearch();
                },

                resetSearch() {
                    this.searchQuery = '';
                    this.lastSearchedQuery = '';
                    this.hasSearched = false;
                    this.errorMessage = '';
                    this.results = [];
                    this.selectedItem = null;
                    this.isPreviewExpanded = false;
                    this.resetPdfState();
                    this.updateBrowserUrl('');
                },

                resetPdfState() {
                    activeRenderToken++;
                    currentPdfDoc = null;
                    this.isLoadingPdf = false;
                    this.isRenderingMorePages = false;
                    this.useIframeFallback = true;
                    this.pdfTotalPages = 0;
                    this.pdfScale = 1.15;
                    this.isAnalyzingValidity = false;
                },

                async doSearch() {
                    const q = this.searchQuery.trim();
                    this.errorMessage = '';

                    if (q.length < 2) {
                        this.errorMessage = 'Masukkan minimal 2 karakter kata kunci pencarian.';
                        this.results = [];
                        this.selectedItem = null;
                        return;
                    }

                    this.isSearching = true;
                    this.hasSearched = true;
                    this.lastSearchedQuery = q;
                    this.results = [];
                    this.selectedItem = null;
                    this.resetPdfState();
                    this.updateBrowserUrl(q);

                    try {
                        const url = `{{ route('api.cek-fasilitasi') }}?type=${encodeURIComponent(this.activeTab)}&q=${encodeURIComponent(q)}`;
                        const res = await fetch(url, {
                            headers: { 'Accept': 'application/json' }
                        });
                        const json = await res.json();

                        if (!json.success) {
                            this.errorMessage = json.message || 'Gagal melakukan pencarian.';
                            this.results = [];
                        } else {
                            this.results = json.data || [];
                            if (this.results.length > 0) {
                                this.selectItem(this.results[0]);
                            }
                        }
                    } catch (err) {
                        this.errorMessage = 'Terjadi gangguan koneksi ke server. Silakan coba lagi.';
                    } finally {
                        this.isSearching = false;
                    }
                },

                selectItem(item) {
                    this.selectedItem = item;
                    this.isPreviewExpanded = false;
                    this.resetPdfState();

                    if (item?.sertifikat_file?.has_file) {
                        this.$nextTick(() => {
                            this.loadPdfDocument(item);
                        });
                    }
                },

                getActiveScrollEl() {
                    return this.activeTab === 'halal' ? this.$refs.pdfScrollHalal : this.$refs.pdfScrollHki;
                },

                getActivePagesEl() {
                    return this.activeTab === 'halal' ? this.$refs.pdfPagesHalal : this.$refs.pdfPagesHki;
                },

                scrollPreview(deltaY) {
                    const el = this.getActiveScrollEl();
                    if (!el) return;
                    el.scrollBy({ top: deltaY, behavior: 'smooth' });
                },

                scrollToEdge(edge) {
                    const el = this.getActiveScrollEl();
                    if (!el) return;
                    el.scrollTo({ top: edge === 'top' ? 0 : el.scrollHeight, behavior: 'smooth' });
                },

                async zoomPdf(delta) {
                    const next = Math.min(2.0, Math.max(0.7, +(this.pdfScale + delta).toFixed(2)));
                    if (next === this.pdfScale || !currentPdfDoc) return;
                    this.pdfScale = next;
                    await this.renderAllPages(activeRenderToken);
                },

                base64ToUint8Array(base64) {
                    const binaryStr = atob(base64);
                    const len = binaryStr.length;
                    const bytes = new Uint8Array(len);
                    for (let i = 0; i < len; i++) {
                        bytes[i] = binaryStr.charCodeAt(i);
                    }
                    return bytes;
                },

                async fetchPdfBinary(item) {
                    const fileId = item?.sertifikat_file?.file_id;
                    const proxyUrl = item?.sertifikat_file?.proxy_url;

                    // Jalur 1 (Prioritas): Google Apps Script Web App milik dinas (langsung dari server Google, bebas timeout hosting!)
                    if (this.gasProxyUrl && fileId) {
                        try {
                            const sep = this.gasProxyUrl.includes('?') ? '&' : '?';
                            const gasUrl = `${this.gasProxyUrl}${sep}id=${encodeURIComponent(fileId)}`;
                            const controller = new AbortController();
                            const timeoutId = setTimeout(() => controller.abort(), 14000);
                            // Simple GET tanpa custom header agar bebas CORS preflight
                            const resp = await fetch(gasUrl, { signal: controller.signal, redirect: 'follow' });
                            clearTimeout(timeoutId);

                            if (resp.ok) {
                                const json = await resp.json();
                                if (json && json.ok && json.base64) {
                                    return this.base64ToUint8Array(json.base64);
                                }
                            }
                        } catch (e) {
                            // Lanjut coba jalur fallback di bawah
                        }
                    }

                    // Jalur 2 (Fallback): Proxy server Laravel lokal/hosting
                    if (proxyUrl) {
                        const controller = new AbortController();
                        const timeoutId = setTimeout(() => controller.abort(), 4000);
                        const resp = await fetch(proxyUrl, { signal: controller.signal });
                        clearTimeout(timeoutId);

                        if (resp.ok && (resp.headers.get('content-type') || '').includes('pdf')) {
                            return new Uint8Array(await resp.arrayBuffer());
                        }
                    }

                    return null;
                },

                async loadPdfDocument(item) {
                    // Tampilkan pratinjau Google Drive secara INSTAN (0 detik tunggu)
                    this.useIframeFallback = true;
                    this.isLoadingPdf = false;

                    if (!window.pdfjsLib || !item?.sertifikat_file?.has_file) {
                        return;
                    }

                    const token = ++activeRenderToken;
                    const needsValidityCheck = this.activeTab === 'hki' && (!item.masa_berlaku_info || !item.nomor_pendaftaran);

                    try {
                        const pdfBytes = await this.fetchPdfBinary(item);
                        if (!pdfBytes || token !== activeRenderToken) {
                            return; // Tetap di pratinjau Google Drive instan tanpa gangguan
                        }

                        const loadingTask = window.pdfjsLib.getDocument({ data: pdfBytes });
                        const pdf = await loadingTask.promise;

                        if (token !== activeRenderToken) return;

                        // PDF siap -> upgrade mulus ke PDF.js Viewer (Zoom, Cetak, Gulir Atas/Bawah)
                        currentPdfDoc = pdf;
                        this.pdfTotalPages = pdf.numPages;
                        this.useIframeFallback = false;

                        if (needsValidityCheck) {
                            this.isAnalyzingValidity = true;
                        }

                        await this.$nextTick();
                        const firstCanvas = await this.renderFirstPageThenRest(token);

                        if (token !== activeRenderToken) return;

                        if (needsValidityCheck) {
                            await this.extractAndSaveHkiValidity(pdf, item, firstCanvas, token);
                        }
                    } catch (err) {
                        if (token !== activeRenderToken) return;
                        this.isLoadingPdf = false;
                        this.isRenderingMorePages = false;
                        this.isAnalyzingValidity = false;
                        this.useIframeFallback = true;
                    }
                },

                async renderSinglePage(pageNum, container, dpr) {
                    const page = await currentPdfDoc.getPage(pageNum);
                    const viewport = page.getViewport({ scale: this.pdfScale });

                    const wrapper = document.createElement('div');
                    wrapper.className = 'relative bg-white rounded-xl shadow-lg border border-slate-300/70 overflow-hidden max-w-full';

                    const pageBadge = document.createElement('div');
                    pageBadge.className = 'absolute top-3 left-3 bg-slate-900/75 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg backdrop-blur-sm';
                    pageBadge.textContent = `Halaman ${pageNum} / ${currentPdfDoc.numPages}`;
                    wrapper.appendChild(pageBadge);

                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');
                    canvas.width = Math.floor(viewport.width * dpr);
                    canvas.height = Math.floor(viewport.height * dpr);
                    canvas.style.width = `${Math.floor(viewport.width)}px`;
                    canvas.style.height = `${Math.floor(viewport.height)}px`;
                    canvas.className = 'block max-w-full h-auto';

                    wrapper.appendChild(canvas);
                    container.appendChild(wrapper);

                    await page.render({
                        canvasContext: ctx,
                        viewport: viewport,
                        transform: dpr !== 1 ? [dpr, 0, 0, dpr, 0, 0] : null,
                    }).promise;

                    return canvas;
                },

                async renderFirstPageThenRest(token) {
                    const container = this.getActivePagesEl();
                    if (!container || !currentPdfDoc) return null;

                    container.innerHTML = '';
                    const dpr = Math.min(window.devicePixelRatio || 1, 2);

                    // Progressive Step 1: Render halaman 1 secepat mungkin
                    const firstCanvas = await this.renderSinglePage(1, container, dpr);
                    if (token !== activeRenderToken) return null;

                    // Progressive Step 2: Render halaman 2..N di latar belakang tanpa memblokir UI
                    if (currentPdfDoc.numPages > 1) {
                        this.isRenderingMorePages = true;
                        (async () => {
                            try {
                                for (let p = 2; p <= currentPdfDoc.numPages; p++) {
                                    await new Promise(resolve => requestAnimationFrame(resolve));
                                    if (token !== activeRenderToken) return;
                                    await this.renderSinglePage(p, container, dpr);
                                }
                            } finally {
                                if (token === activeRenderToken) {
                                    this.isRenderingMorePages = false;
                                }
                            }
                        })();
                    }

                    return firstCanvas;
                },

                async renderAllPages(token) {
                    return this.renderFirstPageThenRest(token);
                },

                copyShareLink() {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', this.activeTab);
                    const q = this.activeTab === 'hki'
                        ? (this.selectedItem?.nomor_permohonan !== '-' ? this.selectedItem.nomor_permohonan : this.selectedItem?.merek)
                        : (this.selectedItem?.no_sertifikat !== '-' ? this.selectedItem.no_sertifikat : this.selectedItem?.nama_pu);
                    if (q) url.searchParams.set('q', q);
                    this.copyValue(url.toString(), 'Link hasil pencarian disalin! Siap dibagikan.');
                },

                getShareWhatsAppUrl() {
                    const url = new URL(window.location.href);
                    url.searchParams.set('tab', this.activeTab);
                    const q = this.activeTab === 'hki'
                        ? (this.selectedItem?.nomor_permohonan !== '-' ? this.selectedItem.nomor_permohonan : this.selectedItem?.merek)
                        : (this.selectedItem?.no_sertifikat !== '-' ? this.selectedItem.no_sertifikat : this.selectedItem?.nama_pu);
                    if (q) url.searchParams.set('q', q);

                    const label = this.activeTab === 'hki'
                        ? `Sertifikat HKI Merek "${this.selectedItem?.merek || ''}" (${this.selectedItem?.nomor_permohonan || '-'})`
                        : `Sertifikat Halal "${this.selectedItem?.nama_pu || ''}" (${this.selectedItem?.no_sertifikat || '-'})`;

                    const text = `Halo, berikut tautan Cek Fasilitasi ${label} di IKM JUARA Kota Madiun:\n${url.toString()}`;
                    return `https://wa.me/?text=${encodeURIComponent(text)}`;
                },

                getRenewalWhatsAppUrl() {
                    const merek = this.selectedItem?.merek || '-';
                    const noPerm = this.selectedItem?.nomor_permohonan || '-';
                    const exp = this.selectedItem?.masa_berlaku_info?.formatted_date || '-';
                    const text = `Halo Admin IKM JUARA Disnaker KUKM Kota Madiun, saya ingin konsultasi perpanjangan HKI Merek:\n- Nama Merek: ${merek}\n- No. Permohonan: ${noPerm}\n- Masa Berlaku s/d: ${exp}`;
                    return `https://wa.me/${this.adminWa}?text=${encodeURIComponent(text)}`;
                },

                printRenderedPdf() {
                    const container = this.getActivePagesEl();
                    if (!container) return;
                    const canvases = Array.from(container.querySelectorAll('canvas'));
                    if (canvases.length === 0) return;

                    const win = window.open('', '_blank', 'width=900,height=700');
                    if (!win) {
                        this.copiedText = 'Izinkan pop-up browser untuk mencetak sertifikat.';
                        return;
                    }
                    const imagesHtml = canvases.map(c => `<div class="page"><img src="${c.toDataURL('image/png')}" /></div>`).join('');
                    win.document.write(`<!DOCTYPE html><html><head><title>Cetak Sertifikat — IKM JUARA</title><style>body{margin:0;background:#fff;text-align:center}.page{page-break-after:always;padding:0;margin:0}img{max-width:100%;height:auto;display:block;margin:0 auto}@media print{.page:last-child{page-break-after:auto}}</style></head><body>${imagesHtml}<script>window.onload=function(){setTimeout(function(){window.print();},300);};<\/script></body></html>`);
                    win.document.close();
                },

                async extractAndSaveHkiValidity(pdf, item, firstCanvas, token) {
                    try {
                        let fullText = '';
                        const maxPagesToRead = Math.min(pdf.numPages, 2);
                        for (let p = 1; p <= maxPagesToRead; p++) {
                            const page = await pdf.getPage(p);
                            const textContent = await page.getTextContent();
                            const pageText = textContent.items.map(i => i.str).join(' ');
                            fullText += ' ' + pageText;
                        }

                        const normalized = fullText.replace(/\s+/g, ' ').trim();

                        let nomorPendaftaran = null;
                        let tanggalPenerimaan = null;
                        let tanggalBerakhirIso = null;

                        // 1. Cari Nomor Pendaftaran Resmi berawalan IDM (tepat 9 digit sesuai standar DJKI, cegah tercampur kode INID 151)
                        const idmExactMatch = normalized.match(/(IDM\s*\d{9})/i) || normalized.match(/\b(IDM\d{6,9})\b/i);
                        if (idmExactMatch) {
                            nomorPendaftaran = idmExactMatch[1].replace(/\s+/g, '').toUpperCase();
                        }

                        // 2. Cari Tanggal Penerimaan (mendukung layout 2 kolom DJKI)
                        const acceptMatch = normalized.match(/Tanggal\s+Penerimaan\s*[:\-]?\s*(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/i)
                            || normalized.match(/Etiket\s+Merek\s*[:\-]?\s*(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/i);
                        if (acceptMatch) {
                            tanggalPenerimaan = `${acceptMatch[1]} ${acceptMatch[2]} ${acceptMatch[3]}`;
                        }

                        // 3. Cari Masa Berlaku eksplisit ("sampai dengan tanggal 12 Juli 2035")
                        const expiryMatch = normalized.match(/(?:sampai\s+dengan\s+tanggal|berlaku\s+sampai\s+dengan|hingga\s+tanggal)\s*[:\-]?\s*(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/i);
                        if (expiryMatch) {
                            tanggalBerakhirIso = parseIndoDateToIso(expiryMatch[1], expiryMatch[2], expiryMatch[3]);
                            if (!tanggalPenerimaan) {
                                const expYear = parseInt(expiryMatch[3], 10);
                                if (expYear > 2000) {
                                    tanggalPenerimaan = `${expiryMatch[1]} ${expiryMatch[2]} ${expYear - 10}`;
                                }
                            }
                        }

                        // 4. Fallback UU Merek No. 20/2016 Pasal 35: +10 tahun dari Tanggal Penerimaan
                        if (!tanggalBerakhirIso && acceptMatch) {
                            const acceptIso = parseIndoDateToIso(acceptMatch[1], acceptMatch[2], acceptMatch[3]);
                            if (acceptIso) {
                                const parts = acceptIso.split('-');
                                tanggalBerakhirIso = `${parseInt(parts[0], 10) + 10}-${parts[1]}-${parts[2]}`;
                            }
                        }

                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                        if (tanggalBerakhirIso || nomorPendaftaran) {
                            const res = await fetch(`{{ route('api.cek-fasilitasi.save-metadata') }}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                },
                                body: JSON.stringify({
                                    id: item.id,
                                    tanggal_berakhir: tanggalBerakhirIso,
                                    tanggal_penerimaan: tanggalPenerimaan,
                                    nomor_pendaftaran: nomorPendaftaran,
                                }),
                            });
                            const json = await res.json();
                            if (token === activeRenderToken && json.success) {
                                item.tanggal_berakhir = json.tanggal_berakhir;
                                item.tanggal_penerimaan = json.tanggal_penerimaan;
                                item.nomor_pendaftaran = json.nomor_pendaftaran;
                                item.masa_berlaku_info = json.masa_berlaku_info;
                            }
                        } else if (firstCanvas) {
                            // Cadangan Gemini AI Vision untuk dokumen hasil scan gambar (jika GEMINI_API_KEY aktif)
                            const imageBase64 = firstCanvas.toDataURL('image/jpeg', 0.8);
                            const res = await fetch(`{{ route('api.cek-fasilitasi.analyze-ai') }}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                },
                                body: JSON.stringify({
                                    id: item.id,
                                    image_base64: imageBase64,
                                }),
                            });
                            const json = await res.json();
                            if (token === activeRenderToken && json.success) {
                                item.tanggal_berakhir = json.tanggal_berakhir;
                                item.tanggal_penerimaan = json.tanggal_penerimaan;
                                item.nomor_pendaftaran = json.nomor_pendaftaran;
                                item.masa_berlaku_info = json.masa_berlaku_info;
                            }
                        }
                    } catch (e) {
                        // Biarkan pratinjau tetap berjalan normal meski pembacaan metadata gagal
                    } finally {
                        if (token === activeRenderToken) {
                            this.isAnalyzingValidity = false;
                        }
                    }
                },

                getSklRatingLabel(val) {
                    const labels = {
                        1: 'Sangat Tidak Puas',
                        2: 'Tidak Puas',
                        3: 'Cukup Puas',
                        4: 'Puas',
                        5: 'Sangat Puas',
                    };
                    return labels[val] || 'Silakan pilih tingkat kepuasan';
                },

                hasSubmittedSklRecently() {
                    try {
                        const ts = parseInt(sessionStorage.getItem('ikmjuara_skl_session_done') || '0', 10);
                        return ts > 0;
                    } catch (e) {
                        return false;
                    }
                },

                handleProtectedAction(actionType, downloadUrl) {
                    if (this.hasSubmittedSklRecently()) {
                        this.executePendingAction({ actionType, downloadUrl });
                        return;
                    }
                    this.pendingSklAction = { actionType, downloadUrl };
                    this.sklRating = 0;
                    this.sklHover = 0;
                    this.sklKritik = '';
                    this.sklError = '';
                    this.showSklModal = true;
                },

                closeSklModal() {
                    this.showSklModal = false;
                    this.pendingSklAction = null;
                },

                executePendingAction(action) {
                    if (!action) return;
                    if (action.actionType === 'Cetak Sertifikat') {
                        this.printRenderedPdf();
                    } else if (action.downloadUrl) {
                        const win = window.open(action.downloadUrl, '_blank', 'noopener');
                        if (!win) {
                            window.location.href = action.downloadUrl;
                        }
                    }
                },

                async submitSkl() {
                    if (!this.sklRating || this.sklRating < 1 || this.sklRating > 5) {
                        this.sklError = 'Silakan pilih bintang tingkat kepuasan terlebih dahulu (1–5).';
                        return;
                    }

                    this.isSubmittingSkl = true;
                    this.sklError = '';

                    const layanan = this.activeTab === 'halal'
                        ? 'Cek Fasilitasi Sertifikat Halal'
                        : 'Cek Fasilitasi HKI Merek';

                    const ref = this.activeTab === 'halal'
                        ? `${this.selectedItem?.nama_pu || '-'} (${this.selectedItem?.no_sertifikat || '-'})`
                        : `${this.selectedItem?.merek || '-'} (${this.selectedItem?.nomor_pendaftaran || this.selectedItem?.nomor_permohonan || '-'})`;

                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

                    try {
                        const resp = await fetch(`{{ route('api.skl.store') }}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({
                                rating: this.sklRating,
                                kritik_saran: this.sklKritik.trim(),
                                layanan: layanan,
                                referensi: ref,
                                aksi: this.pendingSklAction?.actionType || 'Download Sertifikat',
                            }),
                        });

                        const json = await resp.json();
                        if (!resp.ok || !json.success) {
                            this.sklError = json.message || 'Gagal menyimpan penilaian. Silakan coba lagi.';
                            return;
                        }

                        try {
                            sessionStorage.setItem('ikmjuara_skl_session_done', String(Date.now()));
                        } catch (e) {}

                        const actionToRun = this.pendingSklAction;
                        this.showSklModal = false;
                        this.pendingSklAction = null;

                        this.copiedText = 'Terima kasih atas penilaian Anda!';
                        clearTimeout(this.copyTimer);
                        this.copyTimer = setTimeout(() => { this.copiedText = ''; }, 3000);

                        this.executePendingAction(actionToRun);
                    } catch (err) {
                        this.sklError = 'Terjadi gangguan jaringan. Silakan coba lagi.';
                    } finally {
                        this.isSubmittingSkl = false;
                    }
                },

                copyValue(val, label) {
                    if (!val || val === '-') return;
                    navigator.clipboard?.writeText(val).then(() => {
                        this.copiedText = label || 'Berhasil disalin!';
                        clearTimeout(this.copyTimer);
                        this.copyTimer = setTimeout(() => {
                            this.copiedText = '';
                        }, 2200);
                    });
                }
            };
        }
    </script>
</body>

</html>
