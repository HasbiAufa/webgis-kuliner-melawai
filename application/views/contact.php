<link rel="stylesheet" href="<?= base_url('assets/css/halaman.css') ?>">

<main class="hal-page">
  <div class="hal-container">
    <header class="hal-header">
      <h1>Contact Us</h1>
      <p>Punya rekomendasi tempat makan atau menemukan data yang keliru? Kabari kami.</p>
    </header>

    <div class="kontak-grid">
      <section class="hal-panel" aria-labelledby="judul-touch">
        <h2 id="judul-touch">Get in Touch</h2>
        <ul class="kontak-info">
          <li><i class="fas fa-envelope" aria-hidden="true"></i><div><span>Email</span><?= html_escape($kontak['email']) ?></div></li>
          <li><i class="fas fa-phone" aria-hidden="true"></i><div><span>Telepon</span><?= html_escape($kontak['telepon']) ?></div></li>
          <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><div><span>Alamat</span><?= html_escape($kontak['alamat']) ?></div></li>
          <li><i class="fas fa-clock" aria-hidden="true"></i><div><span>Jam layanan</span><?= html_escape($kontak['jam']) ?></div></li>
        </ul>

        <h3>Media sosial</h3>
        <ul class="kontak-sosmed">
          <?php foreach ($kontak['sosmed'] as $s): $tag = $s['url'] !== '' ? 'a' : 'div'; ?>
            <li>
              <<?= $tag ?> class="sosmed-item"<?php if ($tag === 'a'): ?> href="<?= html_escape($s['url']) ?>" target="_blank" rel="noopener"<?php endif; ?>>
                <i class="<?= html_escape($s['icon']) ?>" aria-hidden="true"></i>
                <div><span><?= html_escape($s['nama']) ?></span><?= html_escape($s['akun']) ?></div>
              </<?= $tag ?>>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>

      <section class="hal-panel" aria-labelledby="judul-pesan">
        <h2 id="judul-pesan">Send Us a Message</h2>
        <form id="form-pesan" class="kontak-form" data-email="<?= html_escape($kontak['email']) ?>">
          <div class="form-baris">
            <label>Nama<input type="text" name="nama" autocomplete="name" maxlength="80" required></label>
            <label>Email<input type="email" name="email" autocomplete="email" maxlength="120" required></label>
          </div>
          <label>Subjek<input type="text" name="subjek" maxlength="120" required></label>
          <label>Pesan<textarea name="pesan" rows="6" maxlength="1200" required></textarea></label>
          <button type="submit">Tulis di aplikasi email</button>
          <p class="form-catatan" role="status">Pesan akan disiapkan di aplikasi email Anda, lalu Anda kirim dari sana.</p>
        </form>
      </section>
    </div>
  </div>
</main>

<script>
  // Situs ini tidak punya server email, jadi pesan diteruskan ke aplikasi email pengunjung
  document.getElementById('form-pesan').addEventListener('submit', function(e) {
    e.preventDefault();
    var isi = pesan => pesan.value.trim();
    var f = this.elements;
    window.location.href = 'mailto:' + this.dataset.email +
      '?subject=' + encodeURIComponent(isi(f.subjek)) +
      '&body=' + encodeURIComponent(isi(f.pesan) + '\n\n' + isi(f.nama) + '\n' + isi(f.email));
    this.querySelector('.form-catatan').textContent =
      'Aplikasi email Anda sedang dibuka. Kalau tidak muncul, kirim pesan ke ' + this.dataset.email + '.';
  });
</script>
