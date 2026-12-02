<form method="POST" action="{{ $formAction }}">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif
    <section class="card form-card">
        <h2>Informasi Kategori</h2>
        <div class="form-grid">
            <label class="admin-field full"><span>Nama Kategori *</span><input name="name" value="{{ old('name', $category?->name) }}" maxlength="255" required>@error('name')<small>{{ $message }}</small>@enderror</label>
            <label class="admin-field full"><span>Deskripsi</span><textarea name="description" rows="5" maxlength="2000">{{ old('description', $category?->description) }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</label>
        </div>
    </section>
    <div class="form-actions">
        <p>Kategori membantu pengunjung menemukan game.</p>
        <a class="btn" href="{{ route('admin.categories.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">{{ $category ? 'Simpan Perubahan' : 'Simpan Kategori' }}</button>
    </div>
</form>
