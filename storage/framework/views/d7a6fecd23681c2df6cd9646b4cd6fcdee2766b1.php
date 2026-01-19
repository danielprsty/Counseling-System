<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
   <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- penting -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('assets/img/favicon.png')); ?>">
  <title>HALO BeKa</title>

  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <link href="<?php echo e(asset('assets/css/nucleo-icons.css')); ?>" rel="stylesheet" />
  <link href="<?php echo e(asset('assets/css/nucleo-svg.css')); ?>" rel="stylesheet" />
 
  <!-- Font Awesome Icons -->
   
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script> -->
  <!-- Material Icons -->
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  
  
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/material-dashboard.css?v=3.0.0')); ?>">
  

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      <style>

      /* Hilangkan panah bawaan Bootstrap/Material Dashboard */
      .nav-link[data-bs-toggle="collapse"]::after {
        display: none !important;
        content: none !important;
      }

      .transition-transform {
        transition: transform 0.3s ease;
      }
      .nav-link[aria-expanded="true"] .transition-transform {
        transform: rotate(-90deg);
      }


    body {
      background-color: #f8f9fa;
      font-family: 'Inter', sans-serif;
    }

    .card {
      border-radius: 12px;
      overflow: hidden;
    }

    /* Header fix */
    .navbar {
      border-bottom: 1px solid #ddd;
      background-color: #fff;
    }

    /* Responsif container utama */
    .container-fluid {
      padding: 15px;
    }

    /* Gaya tombol pink */
    .btn-pink {
      background-color: #e91e63;
      border: none;
      color: white;
      transition: 0.3s;
    }
    .btn-pink:hover {
      background-color: #d81b60;
      color: white;
    }

    /* Responsive table wrapper */
    .table-responsive {
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
    }

    /* Hilangkan overflow di modal mobile */
    .modal-dialog {
      max-width: 900px;
      width: 95%;
    }

    @media (max-width: 768px) {
      .modal-dialog {
        max-width: 100%;
        margin: 10px;
      }
      .dataTables_wrapper .row:first-child,
      .dataTables_wrapper .row:last-child {
        flex-direction: column;
        align-items: stretch;
      }
      .dataTables_filter {
        width: 100%;
        text-align: left;
        margin-top: 10px;
      }
      .dataTables_filter input {
        width: 100%;
      }
    }

    /* Nav tabs scrollable */
    .nav-tabs {
      display: flex;
      overflow-x: auto;
      flex-wrap: nowrap;
      scrollbar-width: thin;
    }
    .nav-tabs::-webkit-scrollbar {
      height: 6px;
    }
    .nav-tabs::-webkit-scrollbar-thumb {
      background: #ff66a3;
      border-radius: 10px;
    }
  </style>
</head>
<body class="g-sidenav-show bg-gray-200">
  <?php echo $__env->make('layouts.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  <main class="main-content border-radius-lg ">
    <?php echo $__env->make('layouts.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="container-fluid py-4">
      <?php echo $__env->yieldContent('content'); ?>
    </div>
  </main>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\konseling-system\resources\views/layouts/app.blade.php ENDPATH**/ ?>