<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ProfileController extends Controller {
 public function edit(){return view('profile');}
 public function update(Request $r){$u=Auth::user();$d=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|unique:users,email,'.$u->id,'phone'=>'nullable|string|max:30','address'=>'nullable|string|max:255']);$u->update($d);return back()->with('success','Profil mis à jour.');}
}
