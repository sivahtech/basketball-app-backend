<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function SaveImage(Request $request)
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
    
            // Store in storage/app/public/chat
            $file->storeAs('chat', $filename, 'public');
    
            // Get public URL
            $imageUrl = 'storage/chat/' . $filename;
        }

        return response()->json([
            'status' => 'success',
            'image_url' => asset($imageUrl)
        ], 201);

    }
}