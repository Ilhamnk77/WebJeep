<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        $data = [
            'title' => 'User Page',
            'users' => User::all()
        ];
        return view('admin.user',$data);
    }

    public function store(Request $request){
        $validated = $request->validate(([
            'username'  => 'required|string|max:255',
            'password' => 'required|string|min:4',
            'nama' => 'required|string|max:255',
        ]));
        $existingUser = User::where('username', $request->username)->first();
        if ($existingUser) {
            return redirect()->back()->with([
                'alert' => 'Username already used, use another username',
                'icon' => 'error',
            ]);
        }
        $user = new User();
        $user->username = $validated['username'];
        $user->nama = $validated['nama'];
        $user->password = Hash::make($validated['password']);
        $user->save();
        return redirect()->route('user')->with([
            'alert'   => 'User add successfully',
            'icon'    => 'success'
        ]);
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user')->with([
            'alert'   => 'User has been deleted',
            'icon'    => 'success'
        ]);
    }

    public function update(Request $request, $id){
        // Ambil data user berdasarkan ID
        $user = User::findOrFail($id);
        // Update data user
        $user->username = $request->input('username');
        $user->nama = $request->input('nama');
        $user->save(); // Simpan perubahan
        return redirect()->route('user')->with([
            'alert'   => 'User updated successfully',
            'icon'    => 'success'
        ]);
    }
}
