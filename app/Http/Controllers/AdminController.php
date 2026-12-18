<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AdminController extends Controller {
 public function users(){abort_unless(Auth::user()->role==='admin',403);$users=User::withCount('complaints')->latest()->paginate(12);return view('admin.users',compact('users'));}
 public function promote(Request $r, User $user){abort_unless(Auth::user()->role==='admin',403);abort_if($user->id===Auth::id(),422);$r->validate(['role'=>'required|in:user,admin']);$user->update(['role'=>$r->role]);return back()->with('success','Rôle mis à jour.');}
 public function statistics(){abort_unless(Auth::user()->role==='admin',403);$total=Complaint::count();$statuses=Complaint::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status');$users=User::count();return view('admin.statistics',compact('total','statuses','users'));}
}
