@extends('layouts.app')

@section('title', 'Daftar Pendaftaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Daftar Pendaftaran</h3>
    <a href="{{ route('registrations.create') }}" class="btn btn-dark">+ Tambah Pendaftaran</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Kegiatan</th>
                        <th>Peserta</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $index => $registration)
                        <tr>
                            <td class="ps-4">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $registration->event->title ?? '-' }}</td>
                            <td>{{ $registration->participant->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($registration->registration_date)->format('d M Y') }}</td>
                            <td>
                                @if ($registration->status === 'confirmed')
                                    <span class="badge bg-success">Confirmed</span>
                                @elseif ($registration->status === 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <form action="{{ route('registrations.destroy', $registration) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pendaftaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
