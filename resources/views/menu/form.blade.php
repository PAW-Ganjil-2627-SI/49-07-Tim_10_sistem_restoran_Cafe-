{{-- Field form menu, dipakai oleh halaman tambah dan ubah. $menu = null saat tambah. --}}
<div class="field">
  <label for="nama_menu">Nama Menu</label>
  <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}">
</div>

<div class="field">
  <label for="deskripsi">Deskripsi</label>
  <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
</div>

<div class="field">
  <label for="harga">Harga</label>
  <input type="text" id="harga" name="harga" value="{{ old('harga', $menu->harga ?? '') }}">
</div>

<div class="field">
  <span class="label">Halal</span>
  <div class="pilihan">
    <label><input type="radio" name="halal" value="Halal"
      @checked(old('halal', $menu->halal ?? '') === 'Halal')> Halal</label>
    <label><input type="radio" name="halal" value="Non-Halal"
      @checked(old('halal', $menu->halal ?? '') === 'Non-Halal')> Non-Halal</label>
  </div>
</div>

<div class="field">
  <label for="alergen">Alergen <span class="opsional">(opsional)</span></label>
  <input type="text" id="alergen" name="alergen" value="{{ old('alergen', $menu->alergen ?? '') }}">
</div>
