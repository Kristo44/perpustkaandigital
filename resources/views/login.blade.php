<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 100%;
            padding: 40px;
            text-align: center;
        }
        .login-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        .login-header p {
            color: #666;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1> Perpustakaan Digital</h1>
            <p>Masuk ke akun Anda</p>
        </div>

        <form method="POST" action="{{ route('login.process') }}" style="margin-top: 30px;">
            @csrf
            @if(session('success'))
                <div style="background: #e6ffed; color: #126231; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div style="background: #fee; color: #c33; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required style="width: 100%; padding: 12px 14px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px;">
                    <option value=""{{ old('role') === null ? ' selected' : '' }}>Pilih Role</option>
                    <option value="admin"{{ old('role') === 'admin' ? ' selected' : '' }}>Admin</option>
                    <option value="member"{{ old('role') === 'member' ? ' selected' : '' }}>Member</option>
                </select>
                <p style="margin-top: 10px; color: #666; font-size: 13px;">
                    Untuk login admin gunakan <strong>admin@example.com</strong> dengan password <strong>password</strong>.
                </p>
            </div>

            <button type="submit" class="submit-btn">Masuk</button>
        </form>

        <p style="margin-top: 20px; color: #666; font-size: 14px;">
            Belum punya akun? <a href="{{ route('register.member') }}" style="color: #667eea; font-weight: 600;">Daftar sebagai member</a>
        </p>
    </div>
</body>
</html>
