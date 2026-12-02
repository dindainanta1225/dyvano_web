@extends('layouts.admin')

@section('title', 'Edit Kategori - DYNOVA')

@section('content')
    <div class="admin-heading" style="min-height:0">
        <div><h1>Edit Kategori</h1><p>Perbarui informasi kategori.</p></div>
    </div>
    @include('admin.categories.form', ['category' => $category, 'formAction' => route('admin.categories.update', $category), 'formMethod' => 'PUT'])
@endsection
