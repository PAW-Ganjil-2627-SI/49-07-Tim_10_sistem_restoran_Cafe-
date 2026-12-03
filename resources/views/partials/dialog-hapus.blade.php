{{--
  Dialog konfirmasi hapus yang dipakai bersama oleh modul Menu dan Meja.
  Tombol pemicu: <button class="btn-hapus" data-action="URL" data-nama="NAMA">
  Variabel: $jenis (contoh: "menu" atau "meja")
--}}
<dialog id="dialog-hapus">
  <h2>Hapus {{ $jenis }}?</h2>
  <p>Data <strong id="nama-hapus"></strong> akan dihapus permanen dan tidak bisa dikembalikan.</p>
  <form id="form-hapus" method="POST">
    @csrf
    @method('DELETE')
    <button type="button" class="btn-batal" id="batal-hapus">Batal</button>
    <button type="submit" class="btn-danger">Ya, hapus</button>
  </form>
</dialog>

<script>
  (function () {
    const dialog = document.getElementById("dialog-hapus");
    document.querySelectorAll(".btn-hapus").forEach(function (tombol) {
      tombol.addEventListener("click", function () {
        document.getElementById("form-hapus").action = tombol.dataset.action;
        document.getElementById("nama-hapus").textContent = tombol.dataset.nama;
        dialog.showModal();
      });
    });
    document.getElementById("batal-hapus").addEventListener("click", function () { dialog.close(); });
    dialog.addEventListener("click", function (e) { if (e.target === dialog) dialog.close(); });
  })();
</script>
