document.addEventListener('DOMContentLoaded', function () {
  var html = document.documentElement;

  var tombolTema = document.getElementById('tombol-tema');
  if (tombolTema) {
    function ubahIkon() {
      tombolTema.textContent = html.getAttribute('data-tema') === 'dark' ? '☀️' : '🌙';
    }
    ubahIkon();

    tombolTema.addEventListener('click', function () {
      var baru = html.getAttribute('data-tema') === 'dark' ? 'light' : 'dark';
      html.setAttribute('data-tema', baru);
      try {
        localStorage.setItem('gs-tema', baru);
      } catch (e) {}
      ubahIkon();
    });
  }

  var tombolMenu = document.querySelector('.menu-toggle');
  var menu = document.getElementById('menu');
  if (tombolMenu && menu) {
    tombolMenu.addEventListener('click', function () {
      var terbuka = menu.classList.toggle('terbuka');
      tombolMenu.setAttribute('aria-expanded', terbuka);
    });
  }

  var judul = document.getElementById('judul');
  var hitungJudul = document.getElementById('hitung-judul');
  if (judul && hitungJudul) {
    function ubahHitungan() {
      hitungJudul.textContent = judul.value.length;
    }
    judul.addEventListener('input', ubahHitungan);
    ubahHitungan();
  }

  var toast = document.getElementById('toast');
  var waktuToast;
  function tampilkanToast(pesan) {
    if (!toast) return;
    toast.textContent = pesan;
    toast.classList.add('tampil');
    clearTimeout(waktuToast);
    waktuToast = setTimeout(function () {
      toast.classList.remove('tampil');
    }, 2800);
  }

  var dialog = document.getElementById('dialog-hapus');
  var tombolYa = document.getElementById('dialog-ya');
  var tombolBatal = document.getElementById('dialog-batal');
  var teksDialog = document.getElementById('dialog-teks');
  var targetHapus = null;

  if (dialog && tombolYa && tombolBatal) {
    document.addEventListener('click', function (e) {
      var tombol = e.target.closest('[data-hapus]');
      if (!tombol) return;

      targetHapus = tombol;
      var catatan = tombol.getAttribute('data-catatan') || 'Tindakan ini tidak bisa dibatalkan.';
      teksDialog.textContent = 'Hapus "' + tombol.getAttribute('data-nama') + '"? ' + catatan;
      dialog.showModal();
    });

    tombolBatal.addEventListener('click', function () {
      dialog.close();
    });

    tombolYa.addEventListener('click', function () {
      var tombol = targetHapus;
      dialog.close();
      if (!tombol) return;

      var data = new FormData();
      data.append('id', tombol.getAttribute('data-id'));
      data.append('csrf', document.querySelector('meta[name="csrf"]').content);

      fetch(tombol.getAttribute('data-url'), { method: 'POST', body: data })
        .then(function (res) {
          return res.json();
        })
        .then(function (hasil) {
          if (!hasil.success) {
            tampilkanToast(hasil.message);
            return;
          }

          var arah = tombol.getAttribute('data-arah');
          if (arah) {
            window.location.href = arah;
            return;
          }

          var baris = tombol.closest('[data-baris]');
          tampilkanToast(hasil.message);
          if (baris) {
            baris.style.transition = 'opacity 0.3s';
            baris.style.opacity = '0';
            setTimeout(function () {
              var daftar = baris.parentNode;
              baris.remove();
              if (!daftar.querySelector('[data-baris]')) {
                window.location.reload();
              }
            }, 300);
          }
        })
        .catch(function () {
          tampilkanToast('Terjadi kesalahan saat menghubungi server.');
        });
    });
  }
});
