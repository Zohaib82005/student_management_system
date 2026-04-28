
  @extends('layouts/layout')
 @section('styles')
  <style>
        

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
			    margin-left: 35%;

        }

        .login-card .card-body {
            padding: 40px;
        }

        .login-title {
            font-weight: 700;
            color: #4e73df;
        }

        .btn-custom {
            background: #4e73df;
            border: none;
            padding: 10px;
        }

        .btn-custom:hover {
            background: #2e59d9;
        }
    </style>
@stop
 @section('content')

    
</head>
 

<div class="card login-card">
    <div class="card-body">
        <h3 class="text-center mb-4 login-title">E-Learning Login</h3>

        <form method="POST" action="{{ url('admin/login')  }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label>Email Address</label>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       required
                       autofocus>

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
				@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required>

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

             

             

            <!-- Login Button -->
            <div class="d-grid">
                <button type="submit" class="btn btn-custom text-white">
                    Login
                </button>
            </div>

            <!-- Register Link -->
            

        </form>
    </div>
</div>

 
@stop