<?php
// app/Http/Controllers/ProfileController.php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Hash;

class ProfileController extends Controller
{
    public function show()
    {
        return view('user.profile.show', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
       
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'zip' => 'nullable|string|max:20',
            'nationality' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            
        ]);

        $imageUrl='';

        if($request->profile_image)
        {
            $file = $request->file('profile_image');

            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
    
            // Store in storage/app/public/users
            $file->storeAs('users', $filename, 'public');
    
            // Get public URL
            $imageUrl = 'storage/users/' . $filename;
        }

        

        $user->name = $request->post('name');
        $user->email = $request->post('email');
        $user->phone = $request->post('phone');
        $user->address = $request->post('address');
        $user->city = $request->post('city');
        $user->state = $request->post('state');
        $user->country = $request->post('country');
        $user->zip = $request->post('zip');
        $user->nationality = $request->post('nationality');
        $user->contact = $request->post('contact');
        $user->image = $imageUrl;
        $user->save();
       // $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }
    public function settings()
    {
        return view('user.settings', ['user' => Auth::user()]);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|max:255|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }
}
