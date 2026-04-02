<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('anggota.index', compact('users'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return redirect('/anggota');
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('anggota.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::find($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return redirect('/anggota');
    }

    public function destroy($id)
    {
        User::destroy($id);
        return redirect('/anggota');
    }
}
