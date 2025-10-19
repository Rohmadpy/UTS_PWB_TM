<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Halaman Login Websiteku">
    <meta name="author" content="">

    <title>Login Websiteku</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .card {
            border-radius: 1rem;
            overflow: hidden;
        }

        .btn-user {
            font-weight: 600;
            border-radius: 50rem;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .btn-user:hover {
            background-color: #2e59d9;
        }

        .form-control-user {
            border-radius: 10rem;
            padding: 1rem;
        }

        .text-gray-900 {
            font-weight: 700;
        }

        .alert ul {
            margin-bottom: 0;
            padding-left: 1.25rem;
        }
    </style>
</head>

<body class="bg-gradient-primary d-flex align-items-center justify-content-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-8 col-md-9">
                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body p-5">

                        <div class="text-center mb-4">
                            <h1 class="h4 text-gray-900 mb-2">Selamat Datang di Websiteku</h1>
                            <p class="text-muted small mb-4">Silakan Daftar Akun Baru</p>
                        </div>

                        {{-- ✅ Menampilkan error validasi --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- ✅ Form Login --}}
                        <form class="user" action="/register" method="POST">
                            @csrf
                            @method('POST')

                            {{-- nama --}}
                            <div class="form-group">
                                <input type="text" class="form-control form-control-user" id="inputName"
                                    name="name" placeholder="Masukkan name..." value="{{ old('name') }}" required>
                                @error('name')
                                    <small class="text-danger ml-2">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Input Email --}}
                            <div class="form-group">
                                <input type="email" class="form-control form-control-user" id="inputEmail"
                                    name="email" aria-describedby="emailHelp" placeholder="Masukkan Email..."
                                    value="{{ old('email') }}" required>
                                @error('email')
                                    <small class="text-danger ml-2">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Input Password --}}
                            <div class="form-group">
                                <input type="password" class="form-control form-control-user" id="inputPassword"
                                    name="password" placeholder="Password" required>
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div class="form-group">
                                <input type="password" class="form-control form-control-user"
                                    id="inputPasswordConfirmation" name="password_confirmation"
                                    placeholder="Konfirmasi Password" required>
                            </div>
                            @error('password_confirmation')
                                <small class="text-danger ml-2">{{ $message }}</small>
                            @enderror



                            {{-- Tombol Login --}}
                            <button type="submit" class="btn btn-primary btn-user btn-block">
                                Simpan
                            </button>
                        </form>

                        <hr>
                        <div class="text-center">
                            <a class="small text-black fw-bold" href="/">Login</a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('template/js/sb-admin-2.min.js') }}"></script>

</body>

</html>
