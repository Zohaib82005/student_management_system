<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Support\Facades\Redirect;
class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }
	//edit student data
     public function edit($id) 
    { 
		$user = Student::where('id',$id)->first();
		return view('profile.edit', compact('user'));
	 
    }
	
	/**
     * Update the student's profile information.
     */
	 public function update(Request $request, $id)
	 {
			$student = Student::findOrFail($id);

			$student->update([
				'name'=> $request->name,		 
				'status'=> $request->status,
				'email'=> $request->email  
			]);

			return back()->with('success', 'Student updated successfully');
	 }
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
	 //student register function
    public function store(Request $request): RedirectResponse
    {  
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
			 
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Student::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Student::create([
            'name' => $request->name,
			'role' =>  $request->grade,
			'status' => $request->status,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        
		return Redirect::to('/');
      }
	//student delete function
	public function destroy($id)
    {   $user = Student::where('id',$id)->delete();
 
        return Redirect::to('/');
    }
}
