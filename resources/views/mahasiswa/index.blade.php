@extends('layouts.app')

@section('content')
<div class="card">

    <div class="header-row">
        <h2>Data Mahasiswa</h2>
        <a href="{{ route('mahasiswa.create') }}" class="btn-primary">
            + Tambah Mahasiswa
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Status Wajah</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($mahasiswas as $m)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $m->nim }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>
                        @if($m->foto_wajah)
                            <span class="badge badge-success">Terdaftar</span>
                        @else
                            <span class="badge badge-warning">Belum Terdaftar</span>
                        @endif
                    </td>
                    <td class="action-cell">
                        <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn-small btn-blue">
                            Edit
                        </a>

                        <form action="{{ route('mahasiswa.destroy', $m->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus mahasiswa ini?')"
                              style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn-small btn-red">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection