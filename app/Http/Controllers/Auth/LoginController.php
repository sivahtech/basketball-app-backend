<?php
namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle the login attempt.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validate the incoming data
        $credentials = $request->only('email', 'password');
    
        // Validate the login form data
        $validator = Validator::make($credentials, [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
    
        // If validation fails, redirect back with errors
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        // Attempt to authenticate the user
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Authentication was successful, check user role
            $user = Auth::user();
    
            // Redirect based on user role
            if ($user->role == 'admin') {
                // Redirect admin to the admin dashboard
                return redirect()->route('admin.dashboard');
            }
    
            // If the user is not an admin, redirect to the user dashboard
            return redirect()->route('user.dashboard');
        }
    
        // Authentication failed, redirect back with an error message
        return redirect()->back()->with('error', 'Invalid login credentials');
    }

    /**
     * Logout the user.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout()
    {
        Auth::logout();
        return redirect('/login');  // Redirect after logout
    }
}
