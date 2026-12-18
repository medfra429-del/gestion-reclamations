<?php
namespace App\Http\Controllers;
use App\Models\Complaint;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ComplaintController extends Controller {
 private function ownedQuery(){ $q=Complaint::query(); if(Auth::user()->role!=='admin')$q->where('user_id',Auth::id()); return $q; }
 public function index(Request $r){
  $q=$this->ownedQuery()->with('user')->latest();
  if($r->filled('status'))$q->where('status',$r->status);
  if($r->filled('search'))$q->where(fn($x)=>$x->where('subject','like','%'.$r->search.'%')->orWhere('city','like','%'.$r->search.'%'));
  $complaints=$q->paginate(10)->withQueryString(); return view('complaints.index',compact('complaints'));
 }
 public function create(){return view('complaints.create');}
 public function store(Request $r){
  $d=$r->validate(['city'=>'required|string|max:120','subject'=>'required|string|max:180','description'=>'required|string|min:10']);
  $d['user_id']=Auth::id(); $c=Complaint::create($d);
  return redirect()->route('complaints.index')->with('success','Réclamation envoyée avec succès.');
 }
 public function show(Complaint $complaint){$this->authorizeComplaint($complaint);$complaint->load('user');return view('complaints.show',compact('complaint'));}
 public function edit(Complaint $complaint){$this->authorizeComplaint($complaint); if(Auth::user()->role==='admin')abort(403); return view('complaints.edit',compact('complaint'));}
 public function update(Request $r, Complaint $complaint){
  $this->authorizeComplaint($complaint); if(Auth::user()->role==='admin')abort(403);
  $d=$r->validate(['city'=>'required|string|max:120','subject'=>'required|string|max:180','description'=>'required|string|min:10']);$complaint->update($d);
  return redirect()->route('complaints.index')->with('success','Réclamation modifiée.');
 }
 public function destroy(Complaint $complaint){$this->authorizeComplaint($complaint); if(Auth::user()->role==='admin')abort(403);$complaint->delete();return redirect()->route('complaints.index')->with('success','Réclamation supprimée.');}
 public function status(Request $r, Complaint $complaint){
  abort_unless(Auth::user()->role==='admin',403);
  $d=$r->validate(['status'=>'required|in:Nouvelle,En cours,Résolue,Rejetée','admin_note'=>'nullable|string|max:1000']);
  $complaint->update($d); Notification::create(['user_id'=>$complaint->user_id,'complaint_id'=>$complaint->id,'message'=>'Le statut de votre réclamation #'.$complaint->id.' est : '.$d['status']]);
  return back()->with('success','Statut mis à jour et utilisateur notifié.');
 }
 private function authorizeComplaint($c){abort_unless(Auth::user()->role==='admin'||$c->user_id===Auth::id(),403);}
}
