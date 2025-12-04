<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jeep Travel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        html,
        body {
            height: 100%;
            /* wajib agar flex bisa hitung full tinggi */
        }

        body {
            min-height: 100vh;
            /* jaga-jaga supaya selalu full layar */
            display: flex;
            justify-content: center;
            align-items: center;
            background: url("https://images.pexels.com/photos/3218133/pexels-photo-3218133.jpeg?auto=compress&cs=tinysrgb&w=1600") no-repeat center center/cover;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            /* sama dengan top:0; right:0; bottom:0; left:0 */
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .auth-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        .auth-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px 25px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.4);
            text-align: center;
            border-top: 6px solid #f1c40f;
        }

        .auth-title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #111;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #f1c40f;
            outline: none;
            box-shadow: 0px 0px 6px rgba(241, 196, 15, 0.4);
        }

        .btn-auth {
            background: #f1c40f;
            color: #111;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-auth:hover {
            background: #d4ac0d;
        }

        .auth-footer {
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }

        .auth-footer a {
            color: #111;
            font-weight: bold;
            text-decoration: none;
        }

        .auth-footer a:hover {
            color: #f1c40f;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 20px 15px;
            }

            .auth-title {
                font-size: 22px;
            }

            .btn-auth {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2 class="auth-title">Login</h2>

            {{-- Alert Laravel --}}
            @if(session('alert'))
                <div class="alert alert-{{ session('icon') == 'success' ? 'success' : 'danger' }} alert-dismissible fade show"
                    role="alert">
                    {{ session('alert') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="auth-form">
                @csrf
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                    @error('username')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                        required>
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn-auth btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>

    <!-- jQuery -->
    <script src="{{ asset('lte/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('lte/dist/js/adminlte.min.js?v=3.2.0') }}"></script>

    {{-- Sweetalert jika ada alert --}}
    @if(session('alert'))
        <script>
            Swal.fire({
                title: 'Informasi',
                text: '{{ session('alert') }}',
                icon: '{{ session('icon') }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
</body>


</html>