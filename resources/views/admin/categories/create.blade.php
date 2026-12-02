@extends('layouts.admin')

@section('title', 'Tambah Kategori - DYNOVA')

@section('content')
    <div class="admin-heading" style="min-height:0">
        <div><h1>Tambah Kategori</h1><p>Buat kategori baru untuk mengelompokkan game.</p></div>
    </div>
    @include('admin.categories.form', ['category' => null, 'formAction' => route('admin.categories.store'), 'formMethod' => 'POST'])
@endsection
