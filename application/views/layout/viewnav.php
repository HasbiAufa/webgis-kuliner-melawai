<?php
  $active = $this->uri->segment(2) ?: $this->uri->segment(1);
?>
      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <!-- Left navbar links -->
        <ul class="navbar-nav ml-md-3">
          <li class="nav-item">
            <a href="<?= base_url() ?>#top" class="nav-link js-scroll-top <?= (uri_string() == '') ? 'active' : '' ?>">Home</a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url() ?>#peta-kuliner" class="nav-link">Map</a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('katalog') ?>" class="nav-link <?= (uri_string() == 'katalog') ? 'active' : '' ?>">Katalog</a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('profile') ?>" class="nav-link <?= (uri_string() == 'profile') ? 'active' : '' ?>">Profile</a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('contact') ?>" class="nav-link <?= (uri_string() == 'contact') ? 'active' : '' ?>">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <!-- /.navbar -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">