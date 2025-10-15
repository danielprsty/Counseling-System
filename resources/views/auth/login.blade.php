<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="{{ asset('assets/css/material-dashboard.css?v=3.0.0') }}">
</head>
<body class="bg-gray-200">

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div class="card p-4" style="width: 400px;">
    <h4 class="text-center mb-3">Login Sistem Konseling</h4>

    @if ($errors->any())
      <div style="color: red;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="form-group mb-3">
        <label for="nis">NIS</label>
        <input type="text" name="nis" id="nis" class="form-control" required>
      </div>
      <div class="form-group mb-3">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
  </div>
</div>

</body>
</html>
