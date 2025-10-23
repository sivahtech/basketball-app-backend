<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Permission;
use App\Models\League;
use App\Models\Team;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
    public function dashboard()
    {
        
        return view('user.index');
    }

    // public function create()
    // {
    //     // Get all available permissions for the user to select from
    //     $permissions = Permission::all();
    //     return view('admin.users.create', compact('permissions'));
    // }


    // public function store(Request $request)
    // {
    //     // Validate the request data
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|max:255|unique:users,email',
    //         'phone' => 'required|string|max:15',
    //         'passport' => 'required|string|max:20',
    //         'password' => 'required|string|min:8|confirmed',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);

    //     // Create the user
    //     $user = new User();
    //     $user->name = $request->name;
    //     $user->email = $request->email;
    //     $user->phone = $request->phone;
    //     $user->passport = $request->passport;
    //     $user->password = Hash::make($request->password);

    //     // Handle image upload if provided
    //     if ($request->hasFile('image')) {
    //         $filename = time() . '.' . $request->image->extension();
    //         $request->image->storeAs('public/image', $filename);
    //         $user->image = 'image/' . $filename;
    //     }

    //     $user->save();

    //     // Redirect with success message
    //     return redirect()->route('users.index')->with('success', 'User created successfully');
    // }


    // Display all users
    // public function index()
    // {
    //     $users = User::where('role', 'user')->with('permissions')->get();
    //     return view('admin.users.index', compact('users'));
    // }

    // Show form to edit user role and permissions
    // public function edit(User $user)
    // {
    //     $permissions = Permission::all();
    //     return view('admin.users.edit', compact('user', 'permissions'));
    // }


    // public function update(Request $request, User $user)
    // {
    //     if ($request->has('changeprofile')) {

    //         // Validate the request data
    //         $request->validate([
    //             'name' => 'required|string|max:255',
    //             'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    //             'phone' => 'required|string|max:15',
    //             'passport' => 'required|string|max:20',
    //             'permissions' => 'array|exists:permissions,id',
    //         ]);

    //         // Update the user's personal information
    //         $user->update([
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'phone' => $request->phone,
    //             'passport' => $request->passport,
    //         ]);

    //         if ($request->hasFile('image')) {
    //             $filename = time() . '.' . $request->image->extension();

    //             // Store the file in 'public/image' folder
    //             $request->image->storeAs('image', $filename, 'public');

    //             // Save the relative path to the image (e.g., image/123456789.jpg)
    //             $user->image = 'image/' . $filename;
    //         }

    //         $user->save();

    //         // Update the user's permissions
    //         if ($request->has('permissions')) {
    //             $user->permissions()->sync($request->permissions);
    //         }
    //     }

    //     if ($request->has('changepassbtn')) {
    //         // 👉 Handle password update
    //         $request->validate([
    //             'password' => 'required|string|min:8|confirmed',
    //         ]);

    //         $user = auth()->user();
    //         $user->password = bcrypt($request->password);
    //         $user->save();
    //     }

    //     // Redirect back with success message
    //     return redirect()->route('users.index')->with('success', 'User updated successfully');
    // }


    // Show a user profile
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }
    public function myadminLeagues()
    {
        $user = auth()->user();

        $leagues = $user->leagues()->with([
            'teams.user',
            'draftPicks.player',
            'draftPicks.team.user',
        ])->get()->map(function ($league) use ($user) {
            // Find current user's team
            $userTeam = $league->teams->firstWhere('user_id', $user->id);

            // Get current user's picks
            $league->myPicks = $league->draftPicks
                ->where('team.user_id', $user->id)
                ->whereNotNull('player');

            return $league;
        });

        return view('admin.leagues.my', compact('leagues'));
    }

    public function myLeagues()
    {
        $user = auth()->user();

        $leagues = $user->leagues()->with([
            'teams.user',
            'draftPicks.player',
            'draftPicks.team.user',
        ])->get()->map(function ($league) use ($user) {
            // Find current user's team
            $userTeam = $league->teams->firstWhere('user_id', $user->id);

            // Get current user's picks
            $league->myPicks = $league->draftPicks
                ->where('team.user_id', $user->id)
                ->whereNotNull('player');

            return $league;
        });

        return view('user.leagues.my', compact('leagues'));
    }

    public function index()
    {
        $users = User::paginate(10);

        return view('admin.users.index', compact('users')); // Pass to view
    }

    public function store(Request $request)
    { 
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:8',
            'role' => 'required'
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();


         // Assign role after user is created
         $user->assignRole($request->role); 

        return redirect()->route('admin.users.index')->with('success', 'User has been added successfully.');
    }

    public function add()
    { 
        return view('admin.users.add');
    }

    public function profile($id)
    { 
        $roles = ['admin', 'user']; // All roles you support
        $user = User::findOrFail($id);
        $userRoles = $user->getRoleNames()->toArray(); // ['admin']

        return view('users.profile', compact('user', 'roles', 'userRoles'));
    }

    public function edit($id)
    { 
        // $roles = ['admin', 'user']; // All roles you support
        $user = User::findOrFail($id);
        // $userRoles = $user->getRoleNames()->toArray(); // ['admin']

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'nullable|min:8',
            'role' => 'required'
        ]);

        $user = User::find($request->user_id);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('users', 'public');
            $user->image = 'storage/' . $path; 
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

         // Assign role after user is created
        // $user->assignRole($request->role); 

        return redirect()->back()->with('success', 'Updated successfully.');
    
        
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();             

        return redirect()->route('users.index')->with('success', 'User has been deleted successfully.');
    }
}
