@extends('layouts.admin')

@section('title', 'Program Kerja')
@section('page_title', 'Program Kerja Lingkungan')
@section('page_subtitle', 'Rencana kegiatan pastoral, jadwal pelaksanaan, penanggung jawab, dan estimasi anggaran Lingkungan St. Filipus Rasul')

@section('content')
<div
    x-data="{
        showCreate: false,
        editItem: null,
        openEdit(p) {
            this.editItem = {
                ...p,
                tanggal_mulai_str: p.tanggal_mulai ? p.tanggal_mulai.substring(0, 10) : '',
                tanggal_selesai_str: p.tanggal_selesai ? p.tanggal_selesai.substring(0, 10) : '',
            };
        }
    }"
    @keydown.escape.window="showCreate = false; editItem = null"
    class="space-y-6"
>
    {{-- KPI Summary Cards --}}
    <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-3 lg:grid-cols-5 lg:gap-4">
        <div class="rounded-xl border border-line bg-white p-4 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-muted">Total Program</div>
            <div class="mt-1 font-display text-3xl font-bold tabular-nums text-crimson">{{ $summary['total'] }}</div>
        </div>
        <div class="rounded-xl border border-line bg-white p-4 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-sky-700">Direncanakan</div>
            <div class="mt-1 font-display text-3xl font-bold tabular-nums text-sky-800">{{ $summary['direncanakan'] }}</div>
        </div>
        <div class="rounded-xl border border-line bg-white p-4 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-[#8E6727]">Berjalan</div>
            <div class="mt-1 font-display text-3xl font-bold tabular-nums text-[#8E6727]">{{ $summary['berjalan'] }}</div>
        </div>
        <div class="rounded-xl border border-line bg-white p-4 shadow-sm">
            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Selesai</div>
            <div class="mt-1 font-display text-3xl font-bold tabular-nums text-emerald-800">{{ $summary['selesai'] }}</div>
        </div>
        <div class="col-span-2 rounded-xl border border-gold/50 bg-[#251715] p-4 text-white shadow-sm sm:col-span-2 lg:col-span-1">
            <div class="text-[11px] font-bold uppercase tracking-wider text-gold-light">Estimasi Anggaran</div>
            <div class="mt-1 font-display text-2xl font-bold tabular-nums text-white">
                Rp {{ number_format($summary['total_anggaran'], 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Action Bar --}}
    <div class="flex flex-col gap-3 rounded-xl border border-line bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="text-sm text-muted">
            Menampilkan <strong class="text-ink">{{ $programs->total() }}</strong> program kerja sesuai filter.
        </div>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:gap-2.5">
            @php
                $exportParams = array_filter(['tahun' => $filters['tahun'], 'bidang' => $filters['bidang'], 'status' => $filters['status']]);
            @endphp
            <a href="{{ route('admin.reports.program-kerja.excel', $exportParams) }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-emerald-600 bg-emerald-50 px-3.5 py-2 text-center text-xs font-bold text-emerald-800 hover:bg-emerald-600 hover:text-white sm:px-4 sm:text-sm">
                Export Excel
            </a>
            <a href="{{ route('admin.reports.program-kerja.pdf', $exportParams) }}" target="_blank" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-line bg-ground px-3.5 py-2 text-center text-xs font-bold text-ink hover:bg-surface sm:px-4 sm:text-sm">
                Cetak PDF
            </a>
            <button
                type="button"
                @click="showCreate = true"
                class="col-span-2 inline-flex min-h-[44px] items-center justify-center rounded-lg bg-crimson px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-crimson-dark sm:col-span-1"
            >
                + Tambah Program Kerja
            </button>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.program-kerja.index') }}" class="rounded-xl border border-line bg-white p-4 shadow-sm">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Cari nama program, PIC, atau lokasi…"
                class="rounded-lg border border-line bg-ground/40 px-3.5 py-2.5 text-sm lg:col-span-2"
            >
            <select name="tahun" class="rounded-lg border border-line bg-ground/40 px-3 py-2.5 text-sm">
                <option value="">Semua Tahun</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" @selected((string) $filters['tahun'] === (string) $y)>{{ $y }}</option>
                @endforeach
            </select>
            <select name="bidang" class="rounded-lg border border-line bg-ground/40 px-3 py-2.5 text-sm">
                <option value="">Semua Bidang</option>
                @foreach($bidangOptions as $b)
                    <option value="{{ $b }}" @selected($filters['bidang'] === $b)>{{ $b }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <select name="status" class="w-full rounded-lg border border-line bg-ground/40 px-3 py-2.5 text-sm">
                    <option value="">Semua Status</option>
                    @foreach($statusOptions as $key => $label)
                        <option value="{{ $key }}" @selected($filters['status'] === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="min-h-[44px] shrink-0 rounded-lg bg-ink px-4 py-2 text-sm font-bold text-white hover:bg-crimson">Filter</button>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-line bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line bg-surface text-xs font-bold uppercase text-ink">
                    <tr>
                        <th class="px-4 py-3.5 text-center">Thn</th>
                        <th class="px-4 py-3.5">Program Kerja & Bidang</th>
                        <th class="px-4 py-3.5">Jadwal & Sasaran</th>
                        <th class="px-4 py-3.5">Penanggung Jawab</th>
                        <th class="px-4 py-3.5 text-right">Estimasi Anggaran</th>
                        <th class="px-4 py-3.5 text-center">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($programs as $p)
                        @php
                            $badgeClass = match($p->status) {
                                'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'berjalan' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'ditunda' => 'bg-rose-50 text-rose-800 border-rose-200',
                                default => 'bg-sky-50 text-sky-800 border-sky-200',
                            };
                        @endphp
                        <tr class="hover:bg-ground/50">
                            <td class="px-4 py-3.5 text-center font-bold tabular-nums text-muted">{{ $p->tahun }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-block rounded bg-crimson-soft px-2 py-0.5 text-[11px] font-bold text-crimson">{{ $p->bidang }}</span>
                                <div class="mt-1 font-bold text-ink">{{ $p->nama_program }}</div>
                                @if($p->keterangan)
                                    <p class="mt-0.5 max-w-md text-xs text-muted">{{ $p->keterangan }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs">
                                <div class="font-semibold text-ink">{{ $p->jadwal_pelaksanaan ?: '-' }}</div>
                                @if($p->sasaran_lokasi)
                                    <div class="mt-0.5 text-muted">{{ $p->sasaran_lokasi }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-xs font-medium text-ink">{{ $p->penanggung_jawab ?: '-' }}</td>
                            <td class="px-4 py-3.5 text-right font-bold tabular-nums whitespace-nowrap text-ink">
                                Rp {{ number_format($p->estimasi_anggaran, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-block rounded border px-2.5 py-0.5 text-xs font-bold {{ $badgeClass }}">
                                    {{ $p->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <button type="button" @click="openEdit(@js($p))" class="rounded border border-line px-2.5 py-1 text-xs font-bold text-ink hover:bg-surface">Ubah</button>
                                <form method="POST" action="{{ route('admin.program-kerja.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus program kerja ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-rose-200 px-2.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-muted">Belum ada program kerja yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($programs->hasPages())
            <div class="border-t border-line px-4 py-3">
                {{ $programs->links() }}
            </div>
        @endif
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreate" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-3 sm:p-4" @click.self="showCreate = false">
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-5 shadow-2xl sm:p-6">
            <div class="flex items-center justify-between border-b border-line pb-3">
                <h3 class="font-display text-2xl font-bold text-ink">Tambah Program Kerja</h3>
                <button type="button" @click="showCreate = false" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
            </div>
            <form method="POST" action="{{ route('admin.program-kerja.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                @csrf
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Nama Program / Kegiatan *</label>
                    <input type="text" name="nama_program" required placeholder="Contoh: Doa Rosario Keliling Bulan Maria" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tahun Periode *</label>
                    <input type="number" name="tahun" value="{{ now()->year }}" min="2020" max="2100" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Bidang Pelayanan *</label>
                    <select name="bidang" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                        @foreach($bidangOptions as $b)
                            <option value="{{ $b }}">{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Jadwal / Waktu Pelaksanaan</label>
                    <input type="text" name="jadwal_pelaksanaan" placeholder="Contoh: Mei & Oktober 2026" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Penanggung Jawab (PIC / Seksi)</label>
                    <input type="text" name="penanggung_jawab" placeholder="Contoh: Seksi Liturgi / Sekretaris" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Mulai (Opsional)</label>
                    <input type="date" name="tanggal_mulai" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Tanggal Selesai (Opsional)</label>
                    <input type="date" name="tanggal_selesai" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Sasaran / Lokasi</label>
                    <input type="text" name="sasaran_lokasi" placeholder="Contoh: Rumah Umat Bergilir / Gereja" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-ink">Estimasi Anggaran (Rp)</label>
                    <input type="number" name="estimasi_anggaran" value="0" min="0" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Status Pelaksanaan *</label>
                    <select name="status" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                        @foreach($statusOptions as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-bold text-ink">Uraian / Catatan Evaluasi</label>
                    <textarea name="keterangan" rows="3" placeholder="Tujuan program atau catatan evaluasi…" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm"></textarea>
                </div>
                <div class="flex flex-col-reverse gap-2 pt-2 sm:col-span-2 sm:flex-row sm:justify-end">
                    <button type="button" @click="showCreate = false" class="min-h-[44px] rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                    <button type="submit" class="min-h-[44px] rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white hover:bg-crimson-dark">Simpan Program Kerja</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editItem !== null" x-cloak style="overscroll-behavior: contain;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-3 sm:p-4" @click.self="editItem = null">
        <template x-if="editItem">
            <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-line bg-white p-5 shadow-2xl sm:p-6">
                <div class="flex items-center justify-between border-b border-line pb-3">
                    <h3 class="font-display text-2xl font-bold text-ink">Ubah Program Kerja</h3>
                    <button type="button" @click="editItem = null" class="rounded px-2.5 py-1 text-sm font-bold text-muted">Tutup</button>
                </div>
                <form method="POST" :action="'/admin/program-kerja/' + editItem.id" class="mt-5 grid gap-4 sm:grid-cols-2">
                    @csrf
                    @method('PUT')
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-ink">Nama Program / Kegiatan *</label>
                        <input type="text" name="nama_program" x-model="editItem.nama_program" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Tahun Periode *</label>
                        <input type="number" name="tahun" x-model="editItem.tahun" min="2020" max="2100" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Bidang Pelayanan *</label>
                        <select name="bidang" x-model="editItem.bidang" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                            @foreach($bidangOptions as $b)
                                <option value="{{ $b }}">{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Jadwal / Waktu Pelaksanaan</label>
                        <input type="text" name="jadwal_pelaksanaan" x-model="editItem.jadwal_pelaksanaan" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Penanggung Jawab (PIC / Seksi)</label>
                        <input type="text" name="penanggung_jawab" x-model="editItem.penanggung_jawab" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Tanggal Mulai (Opsional)</label>
                        <input type="date" name="tanggal_mulai" x-model="editItem.tanggal_mulai_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Tanggal Selesai (Opsional)</label>
                        <input type="date" name="tanggal_selesai" x-model="editItem.tanggal_selesai_str" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Sasaran / Lokasi</label>
                        <input type="text" name="sasaran_lokasi" x-model="editItem.sasaran_lokasi" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-ink">Estimasi Anggaran (Rp)</label>
                        <input type="number" name="estimasi_anggaran" x-model="editItem.estimasi_anggaran" min="0" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-ink">Status Pelaksanaan *</label>
                        <select name="status" x-model="editItem.status" required class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm">
                            @foreach($statusOptions as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-bold text-ink">Uraian / Catatan Evaluasi</label>
                        <textarea name="keterangan" x-model="editItem.keterangan" rows="3" class="mt-1 w-full rounded-lg border border-line px-3.5 py-2.5 text-sm"></textarea>
                    </div>
                    <div class="flex flex-col-reverse gap-2 pt-2 sm:col-span-2 sm:flex-row sm:justify-end">
                        <button type="button" @click="editItem = null" class="min-h-[44px] rounded-lg border border-line px-4 py-2 text-sm font-bold">Batal</button>
                        <button type="submit" class="min-h-[44px] rounded-lg bg-crimson px-5 py-2 text-sm font-bold text-white hover:bg-crimson-dark">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </template>
    </div>
</div>
@endsection
