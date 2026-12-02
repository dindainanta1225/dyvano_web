@extends('layouts.admin')

@section('title', 'Edit '.$game->title.' - DYNOVA')

@section('content')
    <div class="admin-heading" style="min-height:0">
        <div>
            <h1>Edit Game</h1>
            <p>Perbarui informasi dan media untuk {{ $game->title }}.</p>
        </div>
    </div>
    @include('admin.games.form', ['game' => $game, 'formAction' => route('admin.games.update', $game), 'formMethod' => 'PUT'])
@endsection
