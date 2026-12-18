<?php
namespace App\Http\Controllers;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller {
 public function index(){
  $q=Complaint::query(); if(Auth::user()->role!=='admin') $q->where('user_id',Auth::id());
  $stats=['total'=>(clone $q)->count(),'new'=>(clone $q)->where('status','Nouvelle')->count(),'progress'=>(clone $q)->where('status','En cours')->count(),'closed'=>(clone $q)->where('status','Résolue')->count()];
  $recent=(clone $q)->with('user')->latest()->take(6)->get();
  return view('dashboard',compact('stats','recent'));
 }
}
