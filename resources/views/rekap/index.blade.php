@extends('layouts.app')

@section('content')
<h3>Rekap Presensi Mahasiswa</h3>

<form method="GET" class="filter-form">
    <label>
        Filter Tanggal:
        <input type="date" name="tanggal" value="{{ request('tanggal') }}">
    </label>

    <button type="submit">Terapkan</button>
    <a href="{{ url()->current() }}">Reset</a>
</form>

<table border="1" cellpadding="8" width="100%">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Nama</th>
            <th>Foto Presensi</th>
            <th>Kehadiran</th>
        </tr>
    </thead>
    <tbody>
        @foreach($presensis as $p)
        <tr>
            <td>{{ $p->tanggal }}</td>
            <td>{{ $p->waktu }}</td>
            <td>{{ $p->mahasiswa->nama }}</td>
            <td>
                <img 
                    src="{{ asset('storage/'.$p->foto_presensi) }}" 
                    width="60"
                    style="cursor:pointer;border-radius:6px"
                    onclick="previewFoto(this.src)"
                >
            </td>
            <td>
            <form method="POST" action="{{ route('rekap.update', $p->id) }}">
                @csrf
                @method('PUT')
                <select 
                    name="status"
                    onchange="this.form.submit()"
                    style="
                        padding:6px;
                        border-radius:6px;
                        font-weight:bold;
                        color:white;
                        background:
                            {{ $p->status=='hadir' ? '#28a745' : 
                                ($p->status=='sakit' ? '#007bff' : '#dc3545') }};">
                    <option value="hadir" {{ $p->status=='hadir'?'selected':'' }}>Hadir</option>
                    <option value="sakit" {{ $p->status=='sakit'?'selected':'' }}>Sakit</option>
                    <option value="alpha" {{ $p->status=='alpha'?'selected':'' }}>Alpha</option>
                </select>
            </form>
        </td>
        </tr>
        @endforeach
    </tbody>
</table>
<div id="fotoModal"
    style="
        display:none;
        position:fixed;
        z-index:9999;
        left:0;
        top:0;
        width:100%;
        height:100%;
        background:rgba(0,0,0,0.8);">
    <span onclick="closeModal()" 
        style="
            position:absolute;
            top:20px;
            right:40px;
            font-size:40px;
            color:white;
            cursor:pointer;">
        &times;
    </span>
    <img id="fotoModalImg" 
        style="
            display:block;
            margin:auto;
            max-width:80%;
            max-height:80%;
            margin-top:5%;
            border-radius:10px;">
</div>

@endsection

<script>
function previewFoto(src) {
    const modal = document.getElementById('fotoModal');
    const img = document.getElementById('fotoModalImg');
    img.src = src;
    modal.style.display = 'block';
}
function closeModal() {
    document.getElementById('fotoModal').style.display = 'none';
}
</script>