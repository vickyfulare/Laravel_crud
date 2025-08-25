<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Add User Function
    public function addUser(Request $request)
    {
        // ✅ Validate incoming request
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'age'      => 'required|integer|min:1',
            'address'  => 'required|string|max:255',
            'password' => 'required|min:4',
            'path'     => 'required|mimes:jpg,jpeg,png,gif|max:2048', // Image file only
        ]);

        // ✅ Handle file upload properly
        // $pathname = $request->file('path')->store('/');
        // $pathArray = explode("/", $pathname);
        // $imgPath = end($pathArray); // ✅ Get only the file name

         // ✅ Handle file upload properly (Store in public/uploads folder)

           // Store the new file
        $file      = $request->file('path');
        $fileName  = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('storage'), $fileName);


        // ✅ Save user to database
        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->age      = $request->age;
        $user->address  = $request->address;
        $user->password = Hash::make($request->password);
        $user->path     = $fileName;

        if ($user->save()) {
            return redirect('list')->with('success', 'User Added Successfully...');
        } else {
            return redirect()->back()->with('error', 'User Not Added!');
        }
        //return $imgPath;
    }

    // List of users 
     function showUsers()
{
    $usersList = User::all(); // Fetch all users
    return view('list-users', compact('usersList'));
    
}

// Edit User
public function editUser($id)
{
    $user = User::findOrFail($id);
    return view('edit-user', compact('user'));
}


//
// Update User
public function updateUser(Request $request, $id)
{
    // Validate input fields
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email,' . $id,
        'age'      => 'required|numeric|min:1',
        'address'  => 'required|string|max:255',
        'path'     => 'nullable|mimes:jpg,jpeg,png,gif|max:2048'
    ]);

    // Find the user by ID
    $user = User::findOrFail($id);

    // Update basic fields
    $user->name    = $request->name;
    $user->email   = $request->email;
    $user->age     = $request->age;
    $user->address = $request->address;

    // If a new file is uploaded, handle it
    if ($request->hasFile('path')) {
        // Delete old image if exists
        if ($user->path && file_exists(public_path('storage/' . $user->path))) {
            unlink(public_path('storage/' . $user->path));
        }

        // Store the new file
        $file      = $request->file('path');
        $fileName  = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('storage'), $fileName);

        // Update file path in DB
        $user->path = $fileName;
    }

    // Save updated data
    $user->save();

    // Redirect back with success message
    return redirect('list')->with('success', 'User updated successfully!');
}


// Delete User
public function deleteUser($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect('list')->with('success', 'User deleted successfully!');
}
 


}
