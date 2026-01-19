<nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
  <div class="container-fluid py-1 px-3 d-flex justify-content-between align-items-center">
    
    <!-- Left: Breadcrumb -->
    <div class="d-flex align-items-center">
      <nav aria-label="breadcrumb" class="d-none d-sm-block">
        <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
          <li class="breadcrumb-item text-sm">
            <a class="opacity-5 text-dark" href="javascript:;">Pages</a>
          </li>
          <li class="breadcrumb-item text-sm text-dark active" aria-current="page"><?php echo $__env->yieldContent('title'); ?></li>
        </ol>
        <h6 class="font-weight-bolder mb-0"><?php echo $__env->yieldContent('subtitle'); ?></h6>
      </nav>
      <!-- Tampilkan Judul Saja di HP -->
      <h6 class="font-weight-bolder mb-0 d-sm-none"><?php echo $__env->yieldContent('subtitle'); ?></h6>
    </div>

    <!-- Right: Nav Controls -->
    <div class="d-flex align-items-center">
      <!-- Search -->
      <!-- Tombol Sidebar (Mobile) -->
      <a href="javascript:;" class="nav-link text-body p-0 d-xl-none d-lg-none me-3" id="iconNavbarSidenav">
        <div class="sidenav-toggler-inner">
          <i class="sidenav-toggler-line"></i>
          <i class="sidenav-toggler-line"></i>
          <i class="sidenav-toggler-line"></i>
        </div>
      </a>

      <!-- Icon Settings -->
      <a href="javascript:;" class="nav-link text-body p-0 me-3">
        <i class="fa fa-cog fixed-plugin-button-nav cursor-pointer"></i>
      </a>

      <!-- Icon Notification -->
      <div class="nav-item dropdown pe-2 d-flex align-items-center">
        <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="fa fa-bell cursor-pointer"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
          <li class="mb-2">
            <a class="dropdown-item border-radius-md" href="javascript:;">
              <div class="d-flex py-1">
                <div class="my-auto">
                  <img src="<?php echo e(asset('assets/img/team-2.jpg')); ?>" class="avatar avatar-sm me-3">
                </div>
                <div class="d-flex flex-column justify-content-center">
                  <h6 class="text-sm font-weight-normal mb-1">
                    <span class="font-weight-bold">New message</span> from Laur
                  </h6>
                  <p class="text-xs text-secondary mb-0">
                    <i class="fa fa-clock me-1"></i>
                    13 minutes ago
                  </p>
                </div>
              </div>
            </a>
          </li>
        </ul>
      </div>

      <!-- Tombol Logout -->
      <a href="javascript:;" class="nav-link text-body font-weight-bold px-0 ms-2 d-flex align-items-center">
        <i class="material-icons opacity-10 me-2">account_circle</i>
        <span class="d-none d-sm-inline"><?php echo e(Session::get('session')[0]['nama'] ?? 'User'); ?></span>
      </a>

    </div>
  </div>
</nav>

<style>
  @media (max-width: 768px) {
  #navbarBlur .breadcrumb {
    display: none !important;
  }

  #navbarBlur .input-group {
    display: none !important;
  }

  #navbarBlur h6 {
    font-size: 1rem;
  }
}

</style>

<script>
  // Pastikan script ini ada di bawah sebelum </body>
document.addEventListener('DOMContentLoaded', function () {
  const sidenavToggler = document.getElementById('iconNavbarSidenav');
  if (sidenavToggler) {
    sidenavToggler.addEventListener('click', function () {
      document.body.classList.toggle('g-sidenav-show');
      document.body.classList.toggle('g-sidenav-pinned');
    });
  }
});

</script>
<?php /**PATH C:\laragon\www\konseling-system\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>