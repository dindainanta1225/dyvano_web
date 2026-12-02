<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <section class="card form-card">
        <h2>Informasi Game</h2>
        <div class="form-grid">
            <label class="admin-field"><span>Judul Game *</span><input name="title" value="{{ old('title', $game?->title) }}" placeholder="Masukkan judul game" required maxlength="255">@error('title')<small>{{ $message }}</small>@enderror</label>

            <label class="admin-field"><span>Kategori *</span>
                <select name="category_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $game?->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<small>{{ $message }}</small>@enderror
            </label>

            <label class="admin-field full"><span>Deskripsi *</span><textarea name="description" rows="5" required maxlength="20000" placeholder="Ceritakan tentang game, fitur utama, dan pengalaman bermainnya.">{{ old('description', $game?->description) }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</label>
        </div>
    </section>

    <section class="card form-card">
        <h2>Media Game</h2>
        <div class="upload-grid">
            <div class="admin-field">
                <span>Cover Game</span>
                <div class="upload-box" style="min-height:220px">
                    @if ($game)
                        <img class="admin-preview" src="{{ $game->cover_url }}" alt="Cover {{ $game->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
                        <p style="margin-top:12px">Pilih file untuk mengganti cover.</p>
                    @else
                        <strong style="margin-top:12px">Tarik cover ke sini</strong>
                    @endif
                    <p>JPG / PNG · Maks. 5 MB</p>
                    <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp" {{ $game ? '' : 'required' }}>
                    @error('cover_image')<small style="color:var(--danger-text)">{{ $message }}</small>@enderror
                </div>
            </div>
            <div class="admin-field">
                <span>Screenshot Game</span>
                <div class="upload-box" style="min-height:220px">
                    <strong style="margin-top:12px;font-size:17px">Tambahkan tampilan dari game timmu</strong>
                    <p style="font-size:14px">Pilih beberapa gambar. JPG / PNG · Maks. 5 MB per gambar.</p>
                    <input type="file" name="screenshots[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                    @error('screenshots')<small style="color:var(--danger-text)">{{ $message }}</small>@enderror
                    @error('screenshots.*')<small style="color:var(--danger-text)">{{ $message }}</small>@enderror
                </div>
            </div>
        </div>

        @if ($game && $game->images->isNotEmpty())
            <fieldset class="admin-field" style="margin:24px 0 0;padding:0;border:0">
                <legend style="margin-bottom:8px;font-size:14px;font-weight:800">Screenshot tersimpan — centang untuk menghapus</legend>
                <div class="admin-screenshot-grid">
                    @foreach ($game->images as $image)
                        <label>
                            <img src="{{ $image->url }}" alt="{{ $image->caption ?: 'Screenshot '.$game->title }}" onerror="this.onerror=null;this.src='{{ asset('images/demo-placeholder.svg') }}';">
                            <span style="display:block;margin-top:8px;color:var(--muted);font-size:13px"><input type="checkbox" name="images_to_remove[]" value="{{ $image->id }}"> Hapus</span>
                        </label>
                    @endforeach
                </div>
                @error('images_to_remove')<small>{{ $message }}</small>@enderror
            </fieldset>
        @endif
    </section>

    <section class="card form-card">
        <h2>Informasi Rilis</h2>
        <div class="form-grid" style="grid-template-columns:296px 296px 424px">
            <label class="admin-field"><span>Tanggal Rilis</span><input type="date" name="release_date" value="{{ old('release_date', $game?->release_date?->format('Y-m-d')) }}">@error('release_date')<small>{{ $message }}</small>@enderror</label>
            <label class="admin-field"><span>Status Game *</span>
                <select name="status" required>
                    <option value="coming_soon" @selected(old('status', $game?->status ?? 'coming_soon') === 'coming_soon')>Segera Hadir</option>
                    <option value="available" @selected(old('status', $game?->status) === 'available')>Tersedia</option>
                </select>
                @error('status')<small>{{ $message }}</small>@enderror
            </label>
            <label class="admin-field"><span>URL itch.io</span><input type="url" name="itch_url" value="{{ old('itch_url', $game?->itch_url) }}" placeholder="https://namatim.itch.io/nama-game">@error('itch_url')<small>{{ $message }}</small>@enderror</label>
        </div>
        <p class="form-note">Tanggal dan tautan bermain dapat dilengkapi saat game siap dirilis.</p>
    </section>

    <div class="form-actions">
        <p>Hanya game orisinal karya tim DYNOVA.</p>
        <a class="btn" href="{{ route('admin.games.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">{{ $game ? 'Simpan Perubahan' : 'Simpan Game' }}</button>
    </div>
</form>
