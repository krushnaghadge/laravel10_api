<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
 public function index()
    {
       
        $users = User::all();

        return response()->json([
            'message' => count($users) . ' users found',
            'data'    => $users,
            'status'  => true
        ]);
    }



// Get single user by id
    public function show($id)
    {
        $user = User::find($id);

        if ($user) {
            return response()->json([
                'message' => 'User found',
                'data'    => $user,
                'status'  => true
            ]);
        } else {
            return response()->json([
                'message' => 'User not found',
                'data'    => null,
                'status'  => false
            ], 404);
        }
    }

public function store(Request $request)
{
    // Validation
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|string|email|unique:users,email',
        'password' => 'required|string|min:6',
    ]);

    // User create
    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => bcrypt($request->password), // Encrypt password
    ]);

    return response()->json([
        'message' => 'User created successfully',
        'data'    => $user,
        'status'  => true
    ], 201);
}


public function update(Request $request, $id)
{
    // User शोध
    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'message' => 'User not found',
            'status'  => false
        ], 404);
    }

    // Validation
    $request->validate([
        'name'     => 'sometimes|string|max:255',
        'email'    => 'sometimes|string|email|unique:users,email,' . $id,
        'password' => 'sometimes|string|min:6',
    ]);

    // Data update
    if ($request->has('name')) {
        $user->name = $request->name;
    }
    if ($request->has('email')) {
        $user->email = $request->email;
    }
    if ($request->has('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save();

    return response()->json([
        'message' => 'User updated successfully',
        'data'    => $user,
        'status'  => true
    ]);
}


public function destroy($id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'message' => 'User not found',
            'status'  => false
        ], 404);
    }

    $user->delete();

    return response()->json([
        'message' => 'User deleted successfully',
        'status'  => true
    ]);
}


public function uploadImage(Request $request, $id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'message' => 'User not found',
            'status'  => false
        ], 404);
    }

    // Validate image
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048'
    ]);

    // Upload image
    if ($request->hasFile('image')) {
        $file      = $request->file('image');
        $fileName  = time() . '.' . $file->getClientOriginalExtension();
        $filePath  = $file->storeAs('uploads', $fileName, 'public');

        // Save path in database (तुझ्या users टेबलमध्ये image field असायला पाहिजे)
        $user->image = '/storage/' . $filePath;
        $user->save();

        return response()->json([
            'message' => 'Image uploaded successfully',
            'image_url' => $user->image,
            'status' => true
        ]);
    }

    return response()->json([
        'message' => 'Image upload failed',
        'status'  => false
    ], 400);
}










}
