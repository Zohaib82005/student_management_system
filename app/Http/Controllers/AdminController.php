<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
 
use Illuminate\Support\Facades\Redirect;
class AdminController extends Controller
{
  public function approve($id)
{
    $user = User::findOrFail($id);
	if($user->status == 1){
		$user->status = 0;
	}else{
	$user->status = 1;	
	}
    
    $user->save();

    return back();
}
 public function adminLogin(Request $request)
{
    

    if (Auth::guard('admin')->attempt(
        $request->only('email', 'password'),
        $request->boolean('remember')
    )) {
      		
       $request->session()->regenerate();
 
       return redirect('/'); 
    }

    return back()->withErrors([
        'email' => 'Invalid email or password',
    ]);
}
 

public function adminLogOut(Request $request)
{ 
    Auth::guard('admin')->logout(); // Log out the admin

    $request->session()->invalidate(); // Invalidate the session
    $request->session()->regenerateToken(); // Regenerate CSRF token

    return redirect('/admin/login'); // Redirect to login page
}

    public function getallusers() 
    {
        
		
		 $users = User::where('id','!=',1)->get();
    return view('showusers', compact('users'));
    }
}
