@extends('backend.dashboard.index')

@section('title', 'Riwayat Payroll')

@section('content')

<h4 class="fw-bold mb-3">Riwayat Payroll - {{ $emp->nama }}</h4>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Total Gaji</th>
                    <th width="190" style="text-align: center;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payroll as $p)
            <tr>
                {{-- Periode payroll diambil dari kolom "bulan" --}}
                <td>{{ $p->bulan }}</td>
                <td>Rp {{ number_format($p->total_gaji, 0, ',', '.') }}</td>
                <td><a href="{{ route('pyr_detail', $p->id) }}" class="btn btn-info btn-sm">Details</a>
                    {{-- EDIT --}}
                    <a href="{{ route('pyr_edit', $p->id) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    {{-- DELETE --}}
                    <form action="{{ route('pyr_delete', $p->id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus payroll ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Belum ada payroll</td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
