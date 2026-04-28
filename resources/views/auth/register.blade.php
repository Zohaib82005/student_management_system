  @extends('layouts/layout')
 @section('styles')
  <style>
  .register-card {
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 15px;
            background: #ffffff;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
			    margin-left: 34%;
        }

        .register-card h3 {
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #4e73df;
        }

        .btn-custom {
            background: #4e73df;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            transition: 0.3s;
        }

        .btn-custom:hover {
            background: #2e59d9;
        }

        .login-link {
            font-size: 14px;
        }
    </style>
@stop
 @section('content')
  
</head>

<body>

<div class="register-card">
    <h3>Create Account</h3>

    <form method="POST" action="{{ url('student/create') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Full Name"
                   class="form-control @error('name') is-invalid @enderror"
                   required>

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Email Address"
                   class="form-control @error('email') is-invalid @enderror"
                   required>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <input type="password"
                   name="password"
                   placeholder="Password"
                   class="form-control @error('password') is-invalid @enderror"
                   required>

            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <input type="password"
                   name="password_confirmation"
                   placeholder="Confirm Password"
                   class="form-control"
                   required>
        </div>
		 
     <div class="mb-3">
     

    <select name="grade"
            id="grade"
            class="form-select @error('grade') is-invalid @enderror"
            required>

        <option value="">-- Select Class --</option>
        
		 
		 <option value="1">
          Grade 1
        </option>
         <option value="2">
          Grade 2
        </option>
		 <option value="3">
          Grade 3
        </option>
			 
		 <option value="4">
          Grade 4
        </option>
       <option value="5">
          Grade 5
        </option>
		
    </select>

    @error('role')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>       

            <!-- Role Selection -->
<div class="mb-3">
     

    <select name="role"
            id="role"
            class="form-select @error('role') is-invalid @enderror"
            required>

        <option value="">-- Select Status --</option>
        
		 
		 <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>
            Active
        </option>
        <option value="2" {{ old('role') == '0' ? 'selected' : '' }}>
            InActive
        </option>
		 
			 
		 
       
		
    </select>

    @error('role')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
      
<div class="mb-3">
@if(auth()->check() && auth()->user()->is_admin)
    <label for="status" class="form-label">Status</label>

    <select name="status"
            id="role"
            class="form-select @error('status') is-invalid @enderror"
            required>

        <option value="">-- Select Status --</option>
        
		
		 <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>
            Active
        </option>
        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>
            InActive
        </option>
		 </select> 	
			@else
			 <input type="hidden"
                   name="status"
                   value="0"
                   class="form-control"
                    > 
		 @endif
       
		
   

    @error('role')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
	  
        <!-- Button -->
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-custom text-white">
                Register
            </button>
        </div>

        <div class="text-center">
            <a href="{{ route('login') }}" class="login-link text-decoration-none">
                Already have an account?
            </a>
        </div>

    </form>
</div>
@stop