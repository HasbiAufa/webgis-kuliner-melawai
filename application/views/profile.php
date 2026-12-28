<link rel="stylesheet" href="<?= base_url('assets/css/halaman.css') ?>">

<main class="hal-page">
  <div class="hal-container">
    <header class="hal-header">
      <h1>Profile</h1>
      <p>Tim pembuat Melawai Eats, WebGIS kuliner di kawasan Melawai dan Blok M.</p>
    </header>

    <section class="hal-panel profil-grid" aria-label="Tim pembuat">
      <?php foreach ($tim as $orang): ?>
        <article class="profil-orang">
          <?php if ($orang['foto'] !== ''): ?>
            <img class="profil-avatar" src="<?= base_url('assets/profil/' . rawurlencode($orang['foto'])) ?>" alt="Foto <?= html_escape($orang['nama']) ?>">
          <?php else: ?>
            <div class="profil-avatar" aria-hidden="true"><i class="fas fa-user"></i></div>
          <?php endif; ?>
          <h2><?= html_escape($orang['nama']) ?></h2>
          <p class="profil-role"><?= html_escape($orang['role']) ?></p>
          <dl>
            <div><dt>NIM</dt><dd><?= html_escape($orang['nim']) ?></dd></div>
            <div><dt>Kelas</dt><dd><?= html_escape($orang['kelas']) ?></dd></div>
            <div><dt>Mata kuliah</dt><dd><?= html_escape($orang['matkul']) ?></dd></div>
          </dl>
        </article>
      <?php endforeach; ?>
    </section>
  </div>
</main>
