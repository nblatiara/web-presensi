@extends('layouts.app')

@section('content')

<form method="POST" action="{{ route('mahasiswa.update', $mahasiswa->id) }}">
@csrf
@method('PUT')
<input name="nim" value="{{ $mahasiswa->nim }}">
<input name="nama" value="{{ $mahasiswa->nama }}">
<button>Update</button>
</form>
@endsection