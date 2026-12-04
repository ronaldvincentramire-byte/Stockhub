<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function showLogin(){ return view('auth.login'); }
    public function login(Request $request){ $c=$request->validate(['email'=>'required|email','password'=>'required']); if(Auth::attempt($c)){ $request->session()->regenerate(); return redirect()->route('dashboard'); } return back()->withErrors(['email'=>'Invalid credentials']); }
    public function showRegister(){ return view('auth.register'); }
    public function register(Request $request){ $d=$request->validate(['name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:6']); User::create(['name'=>$d['name'],'email'=>$d['email'],'password'=>Hash::make($d['password'])]); return redirect()->route('login')->with('success','Account created! Please login.'); }
    public function logout(Request $request){ Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('login'); }
}