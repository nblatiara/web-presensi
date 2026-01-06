@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('mahasiswa.store') }}">
@csrf
<input name="nim" placeholder="NIM">
<input name="nama" placeholder="Nama">
<button>Simpan</button>
</form>
@endsection