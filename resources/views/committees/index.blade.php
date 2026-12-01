@extends('layouts.app')

@section('title', 'Daftar Panitia')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold mb-0">Daftar Panitia</h3>
    <a href="{{ route('registrations.create') }}" class="btn btn-dark">+ Tambah Panitia</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Nama Panitia</th>
                        <th>NIM</th>
                        <th>Kegiatan</th>
                        <th>Divisi</th>
                        <th>Jabatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($committees as $index => $committee)
                    <tr>
                        <td class="ps-4">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $committee->name }}</td>
                        <td>{{ $committee->nim }}</td>
                        <td>{{ $committee->event->title }}</td>
                        <td>{{ $committee->division }}</td>
                        <td>{{ $committee->role }}</td>
                        <td class="text-end">
                            <a href="{{ route('committees.edit', $committee) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                            <form action="{{ route('committees.destroy', $committee) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data panitia ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data panitia.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
