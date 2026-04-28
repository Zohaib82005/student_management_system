 <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="{{url('/')}}" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h4 class="m-0 text-primary"><i class="fa fa-book"></i>School Management System</h4>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="{{url('/')}}" class="nav-item nav-link active">Home</a>
						 
 
			 
				 @if(Auth::guard('admin')->check())
				 <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Students</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ route('admin.students.create') }}" class="dropdown-item">Add Student</a>
                        <a href="{{ route('admin.students.index') }}" class="dropdown-item">Manage Students</a>
                         
                    </div>
                </div>
			 <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Courses</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ route('admin.courses.create') }}" class="dropdown-item">Add Course</a>
                        <a href="{{ route('admin.courses.index') }}" class="dropdown-item">Manage Courses</a>
                        <a href="{{ route('admin.departments.index') }}" class="dropdown-item">Departments</a>
                        <a href="{{ route('admin.course-allocations.index') }}" class="dropdown-item">Course Allocation</a>
                    </div>
                </div>
			 <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Enrollments</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ route('admin.enrollments.create') }}" class="dropdown-item">Add Enrollment</a>
                        <a href="{{ route('admin.enrollments.index') }}" class="dropdown-item">Manage Enrollments</a>
                    </div>
                </div>
			 <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Teachers</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ route('admin.teachers.create') }}" class="dropdown-item">Register Teacher</a>
                        <a href="{{ route('admin.teachers.index') }}" class="dropdown-item">Manage Teachers</a>
                        <a href="{{ route('admin.teaching-assignments.index') }}" class="dropdown-item">Teaching Loads</a>
                    </div>
                </div>
			 <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Fees</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ route('admin.fee-structures.index') }}" class="dropdown-item">Fee Structures</a>
                        <a href="{{ route('admin.fee-payments.index') }}" class="dropdown-item">Fee Payments</a>
                    </div>
                </div>
			 <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Schedules</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="{{ route('admin.schedules.create') }}" class="dropdown-item">Create Timetable</a>
                        <a href="{{ route('admin.schedules.index') }}" class="dropdown-item">Manage Timetable</a>
                    </div>
                </div>
			@endif
			 
           
                </div>
		 @if(Auth::guard('admin')->check())
			  <a href="{{ route('admin.logout') }}" class="btn btn-primary py-2 px-lg-3 d-none d-lg-block"> Log Out<i class="fa fa-arrow-right ms-3"></i></a>
           
			
			@else 
            <a href="{{ route('admin.login') }}" class="btn btn-primary py-4 px-lg-5 d-none d-lg-block">Admin Login<i class="fa fa-arrow-right ms-3"></i></a>
        
		 @endif
		</div>
    </nav>
    <!-- Navbar End -->