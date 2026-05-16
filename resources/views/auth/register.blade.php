<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qeydiyyat - ADNSU SHOP</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .card {
            background: #fff;
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        h1 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #1a1f2e;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        p.subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.2s ease;
            background: #fbfcfd;
        }
        input:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .btn {
            width: 100%;
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 0.85rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 1rem;
            transition: background 0.2s;
        }
        .btn:hover { background: #1d4ed8; }
        
        .error-text {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 4px;
            display: block;
        }
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #64748b;
        }
        .login-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Hesab yarat</h1>
    <p class="subtitle">ADNSU Shop ailəsinə xoş gəlmisiniz.</p>

    <form action="{{ route('register.post') }}" method="POST">
        @csrf
        
        <!-- Ad Soyad -->
        <div class="form-group">
            <label>Ad Soyad</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Məs: Nurlan Amanov" required>
            @error('name') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label>Email ünvanı</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="student@asoiu.edu.az" required>
            @error('email') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <!-- Şifrə -->
        <div class="form-group">
            <label>Şifrə</label>
            <input type="password" name="password" placeholder="••••••••" required>
            @error('password') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <!-- Şifrə Təkrarı -->
        <div class="form-group">
            <label>Şifrəni təkrarla</label>
            <input type="password" name="password_confirmation" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn">Qeydiyyatı tamamla</button>
    </form>

    <div class="login-link">
        Artıq hesabınız var? <a href="{{ route('login') }}">Giriş edin</a>
    </div>
</div>

</body>
</html>