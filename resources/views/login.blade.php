<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; margin: 0; background: linear-gradient(135deg, #0f172a, #2563eb); color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { width: 100%; max-width: 400px; background: white; color: #1f2937; padding: 24px; border-radius: 18px; box-shadow: 0 16px 40px rgba(0,0,0,0.25); }
        h1 { margin-top: 0; font-size: 24px; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input, button { padding: 10px 12px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 14px; }
        button { background: #2563eb; color: white; border: none; cursor: pointer; }
        .error { color: #dc2626; margin-top: 10px; font-weight: 600; }
        .small { color: #64748b; font-size: 13px; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Login Admin</h1>
        <form method="POST" action="/login">
            @csrf
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Masuk</button>
        </form>
        @if(session('error'))
            <div class="error">{{ session('error') }}</div>
            <div class="small">Password: admin, admin123</div>
        @endif
    </div>
</body>
</html>
