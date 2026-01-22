<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Members;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /* ================= USER REGISTER ================= */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = Members::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);
        session([
            'user_id' => $user->id,
            'role' => 'user'
        ]);

        return view("profileuser", compact('user'));
    }

    /* ================= ADMIN REGISTER ================= */
    public function registeradmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $admin = Members::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        session([
            'user_id' => $admin->id,
            'role' => 'admin'
        ]);

        $users = Members::where('role', 'user')->get();
        return redirect()->route('admin.dashboard');
        // return view("profileadmin", compact('admin', 'users'));
    }

    /* ================= USER LOGIN ================= */
    public function loginuser(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = Members::where('email', $request->email)
            ->where('role', 'user')
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'user_id' => $user->id,
                'role' => 'user'
            ]);

            // return view("profileuser", compact('user'));
            return redirect()->route('profileuser', $user->id);
        }

        return back()->withErrors(['login' => 'Invalid email or password']);
    }
 /* ================= USER LOGIN Directly ================= */
public function profileuser($id)
    {
        $user = Members::find($id);
        if ($user && $user->role === 'user') {
            return view("profileuser", compact('user'));
        }
        return redirect('/loginuser');
    }   

    /* ================= ADMIN LOGIN ================= */
    public function loginadmin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Members::where('email', $request->email)
            ->where('role', 'admin')
            ->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            session([
                'user_id' => $admin->id,
                'role' => 'admin'
            ]);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Invalid admin credentials']);
    }
    public function adminDashboard()
    {
        if (session('role') !== 'admin') {
            return redirect('/loginadmin');
        }

        $admin = Members::find(session('user_id'));

        $users = Members::where('role', 'user')->paginate(2);

        return view('profileadmin', compact('admin', 'users'));
    }
    /* ================= Delete ================= */
    public function deleteuser($id)
    {
        $user = Members::find($id);
        if ($user) {
            $user->delete();
        }
        return redirect()->route('admin.dashboard');
    }
    /* ================= Edit ================= */
    public function edituser($id)
    {
        $user = Members::find($id);
        if ($user) {
            return view('edituser', compact('user'));
        }
    }
    /* ================= Update ================= */
    public function updateuser(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user = Members::find($id);
        if ($user) {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        }
        return redirect()->route('admin.dashboard');
    }
    /* ================= LOGOUT ================= */
    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}
