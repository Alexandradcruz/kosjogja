@extends('layouts.app')

@section('title', 'Tambah Kos — KosJogja')

@section('content')
    @include('admin.kos.form', ['kos' => null])
@endsection