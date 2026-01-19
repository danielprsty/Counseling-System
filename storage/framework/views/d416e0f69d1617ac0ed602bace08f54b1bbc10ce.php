 <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3   bg-gradient-dark" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-white opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" target="_blank">
        <img src="<?php echo e(asset('assets/img/logo-ct.png')); ?>" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold text-white">HALO BEKA</span>
      </a>
    </div>
    <hr class="horizontal light mt-0 mb-2">
<div class="collapse navbar-collapse w-auto max-height-vh-100" id="sidenav-collapse-main">
  <ul class="navbar-nav">
    <?php if(Session::get('session')[0]['role'] == 'admin'): ?>
    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link text-white <?php echo e(Route::is('dashboard') ? 'active bg-gradient-primary' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
          <i class="material-icons opacity-10">dashboard</i>
        </div>
        <span class="nav-link-text ms-1">Dashboard</span>
      </a>
    </li>
     <li class="nav-item">
      <a class="nav-link text-white" href="../pages/dashboard.html">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
          <i class="material-icons opacity-10">dashboard</i>
        </div>
        <span class="nav-link-text ms-1">Informasi</span>
      </a>
    </li>

    <!-- Tables (with submenu) -->
    <li class="nav-item">
      <a class="nav-link text-white d-flex align-items-center justify-content-between 
          <?php echo e(Route::is('siswa.index', 'guru.index', 'bidang-konseling.index', 'komponen-layanan.index', 'jenis-layanan.index', 'fungsi-layanan.index', 'tindak-lanjut.index') 
          ? 'active bg-gradient-primary' : ''); ?>" 
          data-bs-toggle="collapse" 
          href="#tablesMenu" 
          role="button" 
          aria-expanded="<?php echo e(Route::is('siswa.index', 'guru.index', 'bidang-konseling.index', 'komponen-layanan.index', 'jenis-layanan.index', 'tindak-lanjut.index') ? 'true' : 'false'); ?>" 
          aria-controls="tablesMenu">

          <div class="d-flex align-items-center">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">table_view</i>
            </div>
            <span class="nav-link-text ms-1">Master</span>
          </div>

          <!-- Panah satu-satunya -->
          <i class="material-icons ms-auto transition-transform">
            chevron_left
          </i>
        </a>


      <!-- Submenu -->
      <div class="collapse <?php echo e(Route::is('siswa.index', 'guru.index', 'bidang-konseling.index', 'komponen-layanan.index', 'jenis-layanan.index', 'fungsi-layanan.index', 'tindak-lanjut.index') ? 'show' : ''); ?>" id="tablesMenu">
        <ul class="nav ms-4">
          <li class="nav-item">
            <a class="nav-link text-white <?php echo e(Route::is('siswa.index') ? 'active bg-gradient-success' : ''); ?>" href="<?php echo e(route('siswa.index')); ?>">
              <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                <i class="material-icons opacity-10">table_view</i>
              </div>
              <span class="sidenav-normal"> Siswa </span>
            </a>
          </li>
            <li class="nav-item">
            <a class="nav-link text-white <?php echo e(Route::is('guru.index') ? 'active bg-gradient-success' : ''); ?>" href="<?php echo e(route('guru.index')); ?>">
              <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                <i class="material-icons opacity-10">table_view</i>
              </div>
              <span class="sidenav-normal"> Guru BK </span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white <?php echo e(Route::is('bidang-konseling.index') ? 'active bg-gradient-success' : ''); ?>" href="<?php echo e(route('bidang-konseling.index')); ?>">
              <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                <i class="material-icons opacity-10">table_view</i>
              </div>
              <span class="sidenav-normal"> Bidang Konseling </span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white <?php echo e(Route::is('komponen-layanan.index') ? 'active bg-gradient-success' : ''); ?>" href="<?php echo e(route('komponen-layanan.index')); ?>">
              <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                <i class="material-icons opacity-10">table_view</i>
              </div>
              <span class="sidenav-normal"> Komponen Layanan </span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white <?php echo e(Route::is('jenis-layanan.index') ? 'active bg-gradient-success' : ''); ?>" href="<?php echo e(route('jenis-layanan.index')); ?>">
              <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                <i class="material-icons opacity-10">table_view</i>
              </div>
              <span class="sidenav-normal"> Jenis Layanan </span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white <?php echo e(Route::is('fungsi-layanan.index') ? 'active bg-gradient-success' : ''); ?>" href="<?php echo e(route('fungsi-layanan.index')); ?>">
              <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                <i class="material-icons opacity-10">table_view</i>
              </div>
              <span class="sidenav-normal"> Fungsi Layanan </span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white <?php echo e(Route::is('tindak-lanjut.index') ? 'active bg-gradient-success' : ''); ?>" href="<?php echo e(route('tindak-lanjut.index')); ?>">
              <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
                <i class="material-icons opacity-10">table_view</i>
              </div>
              <span class="sidenav-normal"> Tindak Lanjut </span>
            </a>
          </li>
        </ul>
      </div>
    </li>
    <?php endif; ?>
      <li class="nav-item">
      <a class="nav-link text-white <?php echo e(Route::is('daftar-konseling.index') ? 'active bg-gradient-primary' : ''); ?>" href="<?php echo e(route('daftar-konseling.index')); ?>">
        <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
          <i class="material-icons opacity-10">table_view</i>
        </div>
        <span class="nav-link-text ms-1">Daftar Konseling</span>
      </a>
    </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs text-white font-weight-bolder opacity-8">Account pages</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white " href="../pages/profile.html">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">person</i>
            </div>
            <span class="nav-link-text ms-1">Profile</span>
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link text-white" 
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">logout</i>
            </div>
            <span class="nav-link-text ms-1">Log Out</span>
          </a>

          <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
            <?php echo csrf_field(); ?>
          </form>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link text-white " href="../pages/sign-up.html">
            <div class="text-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">assignment</i>
            </div>
            <span class="nav-link-text ms-1">Sign Up</span>
          </a>
        </li> -->
      </ul>
    </div>

  </aside>
<?php /**PATH C:\laragon\www\konseling-system\resources\views/layouts/sidebar.blade.php ENDPATH**/ ?>