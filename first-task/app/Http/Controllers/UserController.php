<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        // $users = DB::table('users')->get();
        $users = User::all();

        return view('users', compact('users'));
    }

    public function create(Request $Request)
    {
        $validated = $Request->validate([
            'name' => 'required|max:10|min:3',
            'email' => 'required|email|unique:users,email',
        ]);

        $user_name = $Request->name;
        $user_email = $Request->email;

        // DB::table('users')->insert(['name' => $user_name, 'email' => $user_email]);
        $user = new User;
        $user->name = $user_name;
        $user->email = $user_email;
        $user->password = bcrypt('12345678');
        $user->save();

        return redirect()->back();
    }

    public function destroy($id)
    {
        DB::table('users')->where('id', $id)->delete();

        return redirect()->back();
    }

    public function edit($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        $users = DB::table('users')->get();

        return view('users', compact('user', 'users'));
    }

    public function update()
    {
        $id = $_POST['id'];

        DB::table('users')->where('id', '=', $id)->update([
            'name' => $_POST['name'],
            'email' => $_POST['email'],
        ]);

        return redirect('users');
    }
}
