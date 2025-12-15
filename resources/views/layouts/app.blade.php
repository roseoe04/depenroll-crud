<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title','School MIS')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f5f7fb; }
    .card { border-radius:10px; }
    .table-hover tbody tr:hover { background:#f1f9ff; }
    .nav-brand { font-weight:700; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand nav-brand" href="{{ route('schooldatas.index') }}">School MIS</a>
    <div class="ms-auto">
      <a class="btn btn-outline-light btn-sm me-2" href="{{ route('schooldatas.index') }}">Schools</a>
      <a class="btn btn-outline-light btn-sm" href="{{ route('schoollevels.index') }}">School Levels</a>
    </div>
  </div>
</nav>

<div class="container mb-5">
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
