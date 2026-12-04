@extends('layouts.app')

@section('title', 'Edit Kos — KosJogja')

@section('content')
    @include('admin.kos.form', ['kos' => $kos])
@endsection