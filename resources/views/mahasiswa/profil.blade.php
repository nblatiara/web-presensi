@extends('layouts.app')

@section('content')
<h3>Profil Saya</h3>

<p><strong>Nama:</strong> {{ auth()->user()->name }}</p>
<p><strong>Email:</strong> {{ auth()->user()->email }}</p>


@endsection
