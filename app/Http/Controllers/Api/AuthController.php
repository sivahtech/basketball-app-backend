<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Mail;
use Illuminate\Support\Arr;
use App\Models\UserFCMTokens;
use App\Models\Notification;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Validation
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8'], // 'confirmed' requires a password_confirmation field
                'firebaseUUid' => ['nullable']
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }
        

        // 2. User Creation
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password before saving
        ]);

        if ($request->filled('firebaseUUid')) {
            UserFCMTokens::updateOrCreate(
                ['user_id' => $user->id], // search by user_id
                ['fcm_token' => $request->firebaseUUid] // update or create with new token
            );
        }

        // 3. Token Generation
        // Create a new token for the newly registered user
        // 'AuthToken' is just a name for the token record in the database
        $token = $user->createToken('AuthToken')->plainTextToken;


        // 4. Return Response
        return response()->json([
            'status' => 'success',
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'Bearer',
            'message' => 'Registration successful.',
        ], 201); // 201 Created status
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'] 
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        
        $user = User::where('email', $request->email)->first(); 

        if(!$user)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'The email field is not exist.'
            ], 422);
        }    
        

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = $request->user();
            
            // Create a new token with a name (e.g., 'API Token')
            $token = $user->createToken('API Token')->plainTextToken; 
            
            return response()->json([
                'status' => 'success',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'expires_in' => 3600,
                'user' => $user
            ], 201);
        }
    
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    public function logout(Request $request)
    {
        $tokenString = $request->bearerToken(); // get token from Authorization header
        $token = PersonalAccessToken::findToken($tokenString);

        if ($token) {
            $token->delete();
        }
    
        return response()->json(['message' => 'Successfully logged out']);
    }

    public function changePassword(Request $request)
    {

        try {
            $request->validate([
                'password' => ['required', 'min:8', 'confirmed']
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $email = '';
        if(Auth::user())
        {
            $email= Auth::user()->email;
        }
        else
        {
            return  response()->json([
                'status' => 'error',
                'message' => 'Curent user email not exist',
            ], 422);
        }
        $user = User::where('email', $email)->firstOrFail();
        $user->update(['password' => Hash::make($request->password)]);

        return response()->json([
            'status' => 'success',
            'message' => 'Password has been reset',
        ]);
    }

    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $otp = rand(100000, 999999); // 6-digit OTP

        // Store or update OTP in password_resets table
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $otp,
                'created_at' => Carbon::now()
            ]
        );

        // Send email
        Mail::raw("Your password reset OTP is: $otp", function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Your Password Reset OTP');
        });

        return response()->json(['status' => 'success' , 'token' => $otp,  'message' => 'OTP sent to your email']);
    }

    public function reset(Request $request)
    {
        

        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'token' => 'required',
                'password' => 'required|min:6|confirmed',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $record = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$record) {
            return response()->json(['status' => 'error' ,'message' => 'Invalid OTP'], 400);
        }

        // Optional: Check if OTP is expired (e.g. older than 15 minutes)
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            return response()->json([ 'status' => 'error' , 'message' => 'OTP expired'], 400);
        }

        // Reset password
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete OTP record
        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json(['status' => 'success', 'message' => 'Password has been reset successfully']);
    }

    public function verifyOTP(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|exists:users,email',
                'token' => 'required',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $record = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$record) {
            return response()->json(['status' => 'error' ,'message' => 'Invalid OTP'], 400);
        }

        // Optional: Check if OTP is expired (e.g. older than 15 minutes)
        // if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
        //     return response()->json([ 'status' => 'error' , 'message' => 'OTP expired'], 400);
        // }

        $user = User::join('user_fcm_tokens', 'user_fcm_tokens.user_id', '=', 'users.id')
                    ->select('user_fcm_tokens.fcm_token')
                    ->where('users.email', $request->email)->first();

       
        
        return response()->json(['status' => 'success', 'message' => 'OTP verified', 'fcm_token' =>  $user->fcm_token ]);
    }

    public function update(Request $request)
    {
        // 1. Validation
        try {
            $request->validate([
                'name' => ['nullable', 'string', 'max:255'],
                'email' => ['nullable', 'string', 'email', 'max:255'],
                'password' => ['nullable', 'string', 'min:8'], // optionally add 'confirmed'
                'phone' => ['nullable', 'regex:/^\+?[0-9]{10,15}$/'],
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(', ', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors,
            ], 422);
        }

        // 2. Get current authenticated user
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Current user not authenticated',
            ], 422);
        }

        // 3. Prepare fields to update
        $updateData = [];

        if ($request->filled('name')) {
            $updateData['name'] = $request->name;
        }

        if ($request->filled('email')) {
            $updateData['email'] = $request->email;
        }

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        if ($request->filled('phone')) {
            $updateData['phone'] = $request->phone;
        }

        // 4. Update only provided fields
        $user->update($updateData);

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
        ], 200);
    }

    public function updateImage(Request $request)
    {

        try {
            $request->validate([
                'image'  =>   'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $imageUrl='';

        if($request->image)
        {
            $file = $request->file('image');

            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
    
            // Store in storage/app/public/users
            $file->storeAs('users', $filename, 'public');
    
            // Get public URL
            $imageUrl = 'storage/users/' . $filename;
        }

        $user = User::where('id', Auth::id())->firstOrFail();

        $user->update(['image' => $imageUrl]);

        return response()->json([
            'status' => 'success',
            'message' => 'Profile Image updated successfully',
            'image_url' => asset($imageUrl)
        ], 201);

    }

    public function Userdetails(Request $request)
    {
        $user = User::where('id', Auth::id())->first(); 

        if(!$user)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'The user is not exist.'
            ], 422);
        }    
            
        return response()->json([
            'status' => 'success',
            'user' => $user
        ], 201);

    }

    public function saveFCMToken(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
        ]);
    
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['status' => 'success', 'message' => 'Unauthenticated'], 422);
        }
    
        UserFCMTokens::updateOrCreate(
            ['user_id' => $user->id], // search by user_id
            ['fcm_token' => $request->fcm_token] // update or create with new token
        );

        return response()->json(['status' => 'success', 'message' => 'Token stored successfully']);
    }

    public function notifications(Request $request)
    {
        try {
            $request->validate([
                'users_id'  => 'required|array',
                'title'    => 'required',
                'content'  => 'required',
                'type'     => 'required'
            ]);
        } catch (ValidationException $e) {

            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $users = User::Join('user_fcm_tokens' , 'users.id' , '=' , 'user_fcm_tokens.user_id')
                ->whereIn('users.id', $request->users_id)
                ->get();

        if ($users->count()) {
            foreach ($users as $user) {
                $response = sendFirebaseNotification(
                    $user->fcm_token,
                    $request->title,
                    $request->content
                );

                Notification::create([
                    'user_id' => $user->user_id,
                    'title'   => $request->title,
                    'body'    => $request->content,
                    'type'    => $request->type,
                ]);
            }
        }


        return response()->json([
            'status' => 'success',
            'message' => 'Send notification to all users!',
        ]);
    }

    public function getnotifications(Request $request)
    {
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['status' => 'success', 'message' => 'Unauthenticated'], 422);
        }

        $notification = Notification::where('user_id', $user->id)->where('is_read', '=', 0)->orderBy('id','desc')->get();

        return response()->json([
            'status' => 'success',
            'notification' => $notification
        ]);

    }

    public function updateNotifications(Request $request)
    {
        try {
            $request->validate([
                'notify_id'  => 'required|array',
            ]);
        } catch (ValidationException $e) {

            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }


        Notification::whereIn('id', $request->notify_id)
            ->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Updated read status"
        ]);

    }
    
}

