<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'SAVK')</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .card-soft { border: 0; border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,.08); }
    .dropzone {
      border: 2px dashed #cbd5e1; border-radius: 14px; padding: 18px;
      display:flex; gap:14px; align-items:center; cursor:pointer;
      background: #f8fafc;
    }
    .dropzone:hover { background: #f1f5f9; }
    .dropzone .icon {
      width:42px; height:42px; border-radius: 12px; display:flex; align-items:center; justify-content:center;
      background: #e2e8f0;
      font-weight: 700;
    }
    .text-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; }
  </style>

  @stack('head')
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="#">SAVK</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/vouchers/create">Input Voucher</a></li>
        <li class="nav-item"><a class="nav-link" href="/reports">Laporan</a></li>
        <li class="nav-item"><a class="nav-link" href="/approvals">Approval</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <span class="badge text-bg-secondary">User: Demo</span>
        <button class="btn btn-outline-secondary btn-sm" type="button">Logout</button>
      </div>
    </div>
  </div>
</nav>

<main class="container py-4">
  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
