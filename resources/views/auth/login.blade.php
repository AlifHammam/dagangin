<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | DagangIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh">
<div class="container" style="max-width: 400px">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="text-center mb-1" style="color:#1F3A5F">DagangIN</h4>
            <p class="text-center text-muted mb-4">Urus Dagang Jadi Gampang</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                           value="{{ old('username') }}" autofocus required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn w-100 text-white" style="background:#1F3A5F">Masuk</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
