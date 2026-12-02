@extends('layouts.admin')

@section('title', 'Kelola Kategori - DYNOVA')

@section('content')
    <div class="admin-heading">
        <div>
            <h1>Kelola Kategori</h1>
            <p>Atur kategori agar game lebih mudah ditemukan.</p>
        </div>
        <div><a class="btn btn-primary" href="{{ route('admin.categories.create') }}">+ Tambah Kategori</a></div>
    </div>

    <section class="card panel" style="margin-top:24px">
        <h2>Daftar Kategori</h2>
        <p class="panel-sub" style="font-size:15px">{{ $categories->total() }} kategori untuk mengelompokkan game tim DYNOVA.</p>
        @if ($categories->isNotEmpty())
            <table class="table" style="margin-top:28px">
                <thead><tr><th style="width:302px">Nama kategori</th><th style="width:538px">Deskripsi</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td style="padding:30px 0"><strong style="color:var(--text);font-size:16px;font-weight:800">{{ $category->name }}</strong></td>
                        <td style="font-size:15px">{{ $category->description ?: '—' }}</td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <p class="table-foot">Menampilkan {{ $categories->firstItem() }}–{{ $categories->lastItem() }} dari {{ $categories->total() }} kategori</p>
            <div style="margin-top:16px">{{ $categories->links() }}</div>
        @else
            <p class="panel-sub" style="margin-top:28px">Belum ada kategori. Tambahkan kategori untuk mengelompokkan game.</p>
        @endif
    </section>
@endsection
