<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
 public function login(){return view('auth.login');}
 public function authenticate(Request $r){
  $data=$r->validate(['email'=>'required|email','password'=>'required']);
  if(Auth::attempt($data)){ $r->session()->regenerate(); return redirect()->route('dashboard');}
  return back()->withErrors(['email'=>'Identifiants incorrects.'])->onlyInput('email');
 }
 public function register(){return view('auth.register');}
 public function store(Request $r){
  $d=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|unique:users','phone'=>'nullable|string|max:30','address'=>'nullable|string|max:255','password'=>'required|min:8|confirmed']);
  $d['role']='user'; $u=User::create($d); Auth::login($u); return redirect()->route('dashboard');
 }
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');}
}
