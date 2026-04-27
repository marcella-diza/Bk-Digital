@extends('layouts.app')
@section('title', 'Jadwal Konseling — BK Digital')

@section('content')
<div class="page-header">
    <div class="page-title">📅 Jadwal Konseling</div>
    <div class="page-sub">Atur jadwal sesi konseling dengan siswa</div>
</div>

<div class="card">
    <form method="GET" action="{{ route('jadwal.index') }}">
        <div class="filter-bar">
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" name="search" class="search-input"
                    placeholder="Cari nama siswa, topik..."
                    value="{{ request('search') }}">
            </div>
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach(['Terjadwal','Berlangsung','Selesai','Dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline">🔍 Cari</button>
            @if(request()->hasAny(['search','status']))
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline">✕ Reset</a>
            @endif
            <button type="button" class="btn btn-indigo" onclick="openModal('modal-tambah-jadwal')">
                + Buat Jadwal
            </button>
        </div>
    </form>

    @if($jadwals->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📅</div>
            <div class="empty-text">Belum ada jadwal konseling</div>
            <div class="empty-sub">Tambah jadwal baru untuk memulai</div>
        </div>
    @else
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Siswa</th>
                        <th>Kelas</th>
                        <th>Topik</th>
                        <th>Tanggal & Waktu</th>
                        <th>Ruangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwals as $i => $j)
                    <tr>
                        <td>{{ $jadwals->firstItem() + $i }}</td>
                        <td>
                            <div class="td-name">
                                <div class="td-avatar">{{ strtoupper(substr($j->siswa->nama ?? '?', 0, 1)) }}</div>
                                <strong>{{ $j->siswa->nama ?? '-' }}</strong>
                            </div>
                        </td>
                        <td>{{ $j->siswa->kelas ?? '-' }}</td>
                        <td class="td-truncate" title="{{ $j->topik }}">{{ $j->topik }}</td>
                        <td>
                            {{ $j->tanggal->format('d M Y') }}<br>
                            <span style="color:var(--gray-400);font-size:12px;">
                                {{ \Carbon\Carbon::parse($j->waktu)->format('H:i') }} WIB
                            </span>
                        </td>
                        <td>{{ $j->ruangan ?: '-' }}</td>
                        <td><span class="badge {{ $j->statusBadgeClass }}">{{ $j->status }}</span></td>
                        <td>
                            <div class="action-btns">
                                <button class="btn btn-outline btn-sm"
                                    onclick="editJadwal(
                                        {{ $j->id }},
                                        {{ $j->siswa_id }},
                                        '{{ addslashes($j->topik) }}',
                                        '{{ $j->tanggal->format('Y-m-d') }}',
                                        '{{ substr($j->waktu, 0, 5) }}',
                                        '{{ addslashes($j->ruangan ?? '') }}',
                                        '{{ $j->status }}',
                                        '{{ addslashes($j->catatan ?? '') }}'
                                    )">✏️ Edit</button>
                                <form method="POST" action="{{ route('jadwal.destroy', $j) }}"
                                    onsubmit="return confirm('Hapus jadwal ini?')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pag-wrap">{{ $jadwals->links() }}</div>
    @endif
</div>

{{-- MODAL TAMBAH --}}
<div class="modal-overlay" id="modal-tambah-jadwal">
    <div class="modal">
        <div class="modal-title">📅 Buat Jadwal Konseling</div>
        <form method="POST" action="{{ route('jadwal.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Siswa</label>
                    <select name="siswa_id" class="form-control" required>
                        <option value="">Pilih siswa...</option>
                        @foreach($siswas as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} (Kelas {{ $s->kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Topik / Masalah</label>
                    <input type="text" name="topik" class="form-control" placeholder="Topik konseling" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="waktu" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Ruangan</label>
                    <input type="text" name="ruangan" class="form-control" placeholder="Ruang BK / Online / dll">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        @foreach(['Terjadwal','Berlangsung','Selesai','Dibatalkan'] as $st)
                            <option>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Catatan <span style="color:var(--gray-400)">(opsional)</span></label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-tambah-jadwal')">Batal</button>
                <button type="submit" class="btn btn-indigo">💾 Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="modal-edit-jadwal">
    <div class="modal">
        <div class="modal-title">✏️ Edit Jadwal Konseling</div>
        <form method="POST" id="form-edit-jadwal">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Siswa</label>
                    <select name="siswa_id" id="ej-siswa" class="form-control" required>
                        @foreach($siswas as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} (Kelas {{ $s->kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Topik</label>
                    <input type="text" name="topik" id="ej-topik" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" id="ej-tanggal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="waktu" id="ej-waktu" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Ruangan</label>
                    <input type="text" name="ruangan" id="ej-ruangan" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" id="ej-status" class="form-control" required>
                        @foreach(['Terjadwal','Berlangsung','Selesai','Dibatalkan'] as $st)
                            <option>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" id="ej-catatan" class="form-control" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-edit-jadwal')">Batal</button>
                <button type="submit" class="btn btn-indigo">💾 Perbarui</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editJadwal(id, siswaId, topik, tanggal, waktu, ruangan, status, catatan) {
    document.getElementById('form-edit-jadwal').action = '/jadwal/' + id;
    document.getElementById('ej-siswa').value   = siswaId;
    document.getElementById('ej-topik').value   = topik;
    document.getElementById('ej-tanggal').value = tanggal;
    document.getElementById('ej-waktu').value   = waktu;
    document.getElementById('ej-ruangan').value = ruangan;
    document.getElementById('ej-status').value  = status;
    document.getElementById('ej-catatan').value = catatan;
    openModal('modal-edit-jadwal');
}
</script>
@endpush
@endsection