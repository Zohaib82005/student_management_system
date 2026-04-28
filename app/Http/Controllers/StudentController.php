<?php

namespace App\Http\Controllers;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student ;
use App\Models\Category;
 use App\Models\CourseProgress;
use Illuminate\Support\Facades\Validator;
 use Illuminate\Support\Facades\Storage;
class StudentController extends Controller
{
	
 
		public function showAll()
		{ 
			 $students = Student::get();
			 
			return view('welcome', compact('students'));
		}
     
	 
		
}
