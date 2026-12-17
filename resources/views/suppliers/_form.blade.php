@php
    $field = fn (string $name) => old($name, $supplier->{$name});
@endphp

<div class="form-grid">
    <div class="{{ $errors->has('nama_supplier') ? 'has-error' : '' }}">
        <label for="nama_supplier">Nama Supplier <span class="req">*</span></label>
        <input type="text" id="nama_supplier" name="nama_supplier" value="{{ $field('nama_supplier') }}" required>
        @error('nama_supplier') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="{{ $errors->has('nama_toko') ? 'has-error' : '' }}">
        <label for="nama_toko">Nama Toko</label>
        <input type="text" id="nama_toko" name="nama_toko" value="{{ $field('nama_toko') }}">
        @error('nama_toko') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="{{ $errors->has('nama_kontak') ? 'has-error' : '' }}">
        <label for="nama_kontak">Nama Kontak (PIC)</label>
        <input type="text" id="nama_kontak" name="nama_kontak" value="{{ $field('nama_kontak') }}">
        @error('nama_kontak') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="{{ $errors->has('telepon') ? 'has-error' : '' }}">
        <label for="telepon">Telepon <span class="req">*</span></label>
        <input type="tel" id="telepon" name="telepon" value="{{ $field('telepon') }}" placeholder="08123456789" required>
        @error('telepon') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="full {{ $errors->has('email') ? 'has-error' : '' }}">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ $field('email') }}">
        @error('email') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="full {{ $errors->has('alamat_toko') ? 'has-error' : '' }}">
        <label for="alamat_toko">Alamat Toko <span class="req">*</span></label>
        <textarea id="alamat_toko" name="alamat_toko" required>{{ $field('alamat_toko') }}</textarea>
        @error('alamat_toko') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="{{ $errors->has('kota') ? 'has-error' : '' }}">
        <label for="kota">Kota <span class="req">*</span></label>
        <input type="text" id="kota" name="kota" value="{{ $field('kota') }}" required>
        @error('kota') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="{{ $errors->has('jenis_pasokan') ? 'has-error' : '' }}">
        <label for="jenis_pasokan">Jenis Pasokan <span class="req">*</span></label>
        <select id="jenis_pasokan" name="jenis_pasokan" required>
            @foreach (\App\Models\Supplier::JENIS_PASOKAN as $val => $label)
                <option value="{{ $val }}" @selected($field('jenis_pasokan') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('jenis_pasokan') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="{{ $errors->has('bahan_utama') ? 'has-error' : '' }}">
        <label for="bahan_utama">Bahan Utama <span class="req">*</span></label>
        <input type="text" id="bahan_utama" name="bahan_utama" value="{{ $field('bahan_utama') }}" placeholder="mis. Sayur, tomat, cabai" required>
        <div class="hint">Pisahkan dengan koma.</div>
        @error('bahan_utama') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="{{ $errors->has('status') ? 'has-error' : '' }}">
        <label for="status">Status <span class="req">*</span></label>
        <select id="status" name="status" required>
            @foreach (\App\Models\Supplier::STATUS as $val => $label)
                <option value="{{ $val }}" @selected($field('status') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="full {{ $errors->has('catatan') ? 'has-error' : '' }}">
        <label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan">{{ $field('catatan') }}</textarea>
        @error('catatan') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-ghost">Batal</a>
</div>
