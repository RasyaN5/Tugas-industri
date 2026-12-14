<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }
    public function login(LoginRequest $r){
        $siswa = Siswa::where('email', $r['email'])->first();
        if(!$siswa){
            return redirect()->route('showlogin');
        }
            return view('siswa.login.loginsiswa', compact('siswa'));
    }
    public function logout(Request $request){
        Auth::logout();
        return redirect()->route('siswa.index');
    }
}
