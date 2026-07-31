<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        User::create([
            'ID_USER' => uniqid('USR'),
            'NAMA_USER' => $request->NAMA_USER,
            'USERNAME' => $request->USERNAME,
            'PASSWORD' => Hash::make($request->PASSWORD),
            'EMAIL' => $request->EMAIL,
            'NO_HP' => $request->NO_HP,
            'WA' => $request->WA,
            'PIN' => $request->PIN,
            'ID_JENIS_USER' => $request->ID_JENIS_USER,
            'STATUS_USER' => '1',
            'DELETE_MARK' => '0',
            'CREATE_DATE' => now()
        ]);

        return redirect()->route('users.index');
    }

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'NAMA_USER' => $request->NAMA_USER,
            'USERNAME' => $request->USERNAME,
            'EMAIL' => $request->EMAIL,
            'NO_HP' => $request->NO_HP,
            'WA' => $request->WA,
            'PIN' => $request->PIN,
            'UPDATE_DATE' => now()
        ]);

        return redirect()->route('users.index');
    }

    public function destroy(string $id)
    {
        User::destroy($id);
        return back();
    }
}