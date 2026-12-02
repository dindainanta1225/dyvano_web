@extends('layouts.admin')

@section('title', 'Tambah Game - DYNOVA')

@section('content')
    <div class="admin-heading" style="min-height:0">
        <div>
            <h1>Tambah Game</h1>
            <p>Tambahkan karya baru tim ke katalog DYNOVA.</p>
        </div>
    </div>
    @include('admin.games.form', ['game' => null, 'formAction' => route('admin.games.store'), 'formMethod' => 'POST'])
@endsection
