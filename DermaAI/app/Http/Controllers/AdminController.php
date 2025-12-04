<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin dashboard with user list.
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('users'));
    }

    /**
     * Show user details.
     */
    public function showUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user-details', compact('user'));
    }

    /**
     * Delete user.
     */
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return redirect()->route('admin.dashboard')->with('success', 'Đã xóa user thành công!');
    }
}
