<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | SRJ Heat Exchangers</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { background: white; width: 100%; max-width: 400px; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header h2 { color: #0f172a; font-size: 1.5rem; margin-bottom: 5px; }
        .login-header p { color: #64748b; font-size: 0.9rem; }
        
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 0.9rem; color: #334155; }
        .form-control { width: 100%; padding: 10px 15px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 1rem; transition: border-color 0.2s; }
        .form-control:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        
        .btn-login { width: 100%; padding: 12px; background: #3b82f6; color: white; border: none; border-radius: 4px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-login:hover { background: #2563eb; }
        
        .error { color: #ef4444; font-size: 0.85rem; margin-top: 5px; display: block; text-align: center; background: #fee2e2; padding: 10px; border-radius: 4px; margin-bottom: 20px;}
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <h2>SRJ Admin</h2>
            <p>Enter your credentials to access the panel</p>
        </div>
        
        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.authenticate') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="admin@srj.co.in" required autofocus>
            </div>
            
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-login">Login to Dashboard</button>
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('home') }}" style="color: #64748b; font-size: 0.85rem; text-decoration: none;">&larr; Back to Website</a>
        </div>
    </div>

</body>
</html>
