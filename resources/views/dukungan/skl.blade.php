@extends('layouts.dukungan')

@section('title', 'Survei Kepuasan Layanan (SKL)')

@section('content')
<div class="p-8 lg:p-10 space-y-8">

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3 text-sm font-bold">
                <span class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- KPI CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Total Responden</p>
                <p class="text-3xl font-black text-slate-800 mt-1">{{ number_format($totalResponden) }}</p>
                <p class="text-[11px] font-semibold text-slate-400 mt-1">Bulan ini: <b class="text-indigo-600">{{ number_format($bulanIniCount) }}</b></p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl font-black">
                👥
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Rata-Rata Rating</p>
                <p class="text-3xl font-black text-amber-500 mt-1">{{ number_format($avgRating, 2) }} <span class="text-sm text-slate-400 font-bold">/ 5.00</span></p>
                <p class="text-[11px] font-semibold text-slate-400 mt-1">Skala bintang 1–5</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl">
                ★
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Nilai Indeks Kepuasan</p>
                <p class="text-3xl font-black text-emerald-600 mt-1">{{ number_format($indeksKepuasan, 1) }}</p>
                <p class="text-[11px] font-semibold text-slate-400 mt-1">Konversi skala 0–100</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl">
                📊
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Mutu Pelayanan</p>
                <p class="text-lg font-black mt-1 text-{{ $mutuColor }}-600">{{ $mutu }}</p>
                <p class="text-[11px] font-semibold text-slate-400 mt-1">Standar SKM PermenPANRB</p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-{{ $mutuColor }}-50 text-{{ $mutuColor }}-600 flex items-center justify-center text-2xl">
                🏆
            </div>
        </div>
    </div>

    {{-- DISTRIBUSI BINTANG 1-5 --}}
    <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-100 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-black text-slate-800 uppercase tracking-tight">Sebaran Penilaian Bintang</h3>
                <p class="text-xs text-slate-400 font-medium">Ringkasan distribusi kepuasan responden sesuai filter aktif.</p>
            </div>
            <a href="{{ route('dukungan.skl.export', request()->query()) }}"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider shadow-md shadow-emerald-600/20 transition self-start sm:self-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Export Excel (CSV)</span>
            </a>
        </div>

        <div class="space-y-3 pt-2">
            @foreach($starDistribution as $star => $info)
                <div class="flex items-center gap-4">
                    <div class="w-24 text-xs font-extrabold text-slate-700 flex items-center gap-1 shrink-0">
                        <span class="text-amber-400 text-base">★</span>
                        <span>{{ $star }} Bintang</span>
                    </div>
                    <div class="flex-1 h-3 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500 {{ $star >= 4 ? 'bg-emerald-500' : ($star == 3 ? 'bg-amber-400' : 'bg-rose-500') }}"
                             style="width: {{ $info['percent'] }}%"></div>
                    </div>
                    <div class="w-28 text-right text-xs font-bold text-slate-600 shrink-0">
                        {{ $info['count'] }} <span class="text-slate-400">({{ $info['percent'] }}%)</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- FILTER & TABEL DATA SURVEI --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 space-y-4">
            <h3 class="text-base font-black text-slate-800 uppercase tracking-tight">Daftar Kritik, Saran &amp; Penilaian Pengunjung</h3>

            <form method="GET" action="{{ route('dukungan.skl.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kritik, saran, merek..."
                    class="lg:col-span-2 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-700 outline-none focus:border-indigo-500">

                <select name="rating" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-700 outline-none focus:border-indigo-500">
                    <option value="">Semua Rating</option>
                    @for($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" {{ request('rating') == $r ? 'selected' : '' }}>★ {{ $r }} Bintang</option>
                    @endfor
                </select>

                <select name="layanan" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-700 outline-none focus:border-indigo-500">
                    <option value="">Semua Layanan</option>
                    @foreach($layananList as $lay)
                        <option value="{{ $lay }}" {{ request('layanan') == $lay ? 'selected' : '' }}>{{ $lay }}</option>
                    @endforeach
                </select>

                <input type="date" name="start_date" value="{{ request('start_date') }}" title="Tanggal Mulai"
                    class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-bold text-slate-700 outline-none focus:border-indigo-500">

                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition">
                        Filter
                    </button>
                    @if(request()->anyFilled(['q', 'rating', 'layanan', 'start_date', 'end_date']))
                        <a href="{{ route('dukungan.skl.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-3 py-2.5 rounded-xl text-xs font-bold transition flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Layanan &amp; Aksi</th>
                        <th class="px-6 py-4">Referensi / Merek</th>
                        <th class="px-6 py-4 text-center">Rating</th>
                        <th class="px-6 py-4">Kritik &amp; Saran</th>
                        <th class="px-6 py-4 text-right">Hapus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($surveys as $item)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-slate-600">
                                <div class="font-bold text-slate-800">{{ $item->created_at?->format('d/m/Y') }}</div>
                                <div class="text-[11px] text-slate-400">{{ $item->created_at?->format('H:i') }} WIB</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-extrabold text-slate-800">{{ $item->layanan }}</div>
                                @if($item->aksi)
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[10px] font-bold">{{ $item->aksi }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-700">
                                {{ $item->referensi ?: '-' }}
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-0.5 text-amber-400 text-sm">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="{{ $i <= $item->rating ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                                    @endfor
                                </div>
                                <div class="text-[10px] font-black text-slate-500 mt-0.5">{{ $item->rating }} / 5</div>
                            </td>
                            <td class="px-6 py-4 max-w-md">
                                @if($item->kritik_saran)
                                    <p class="text-slate-700 font-medium leading-relaxed whitespace-pre-line">{{ $item->kritik_saran }}</p>
                                @else
                                    <span class="text-slate-400 italic">Tidak ada catatan tambahan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="{{ route('dukungan.skl.destroy', $item->id) }}" onsubmit="return confirm('Hapus data survei ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-bold">
                                Belum ada data Survei Kepuasan Layanan yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($surveys->hasPages())
            <div class="p-6 border-t border-slate-100">
                {{ $surveys->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
