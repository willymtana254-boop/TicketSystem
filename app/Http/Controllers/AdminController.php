<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function onlyAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
    }

    public function dashboard()
    {
     $this->onlyAdmin();
     return
     view('admin.dashboard', [
        'counts' => Ticket::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
        'departments' =>Department::orderBy('name')->get(),
        'open' => Ticket::where('status', '!=','resolved')
        ->selectRaw('department_id,count(*) as n')->groupBy('department_id')->pluck('n','department_id'),
    ]);   
    }

    public function people()
    {
        $this->onlyAdmin();

        return view('admin.people',[
            'users' => User::orderBy('name')->paginate(20),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function storeUser(Request $r)
    {
        $this->onlyAdmin();
        User::create($r->validate ([
            'name' => 'required|max:100',
            'email'=> 'required|email|unique:users',
            'password'=>'required|min:8',
            'role' => 'required|in:admin,officer,staff',
            'department_id' => 'nullable|exists:departments,id',
        ]));

        return back()->with('ok','user added.');
    }

    public function resetPassword(Request $r, User $user)
    {
        $this->onlyAdmin();
        $user->update($r->validate(['password' => 'required|min:8']));

        return back()->with ('ok',"password changed for {$user->name}.");
    }

    public function storeDepartment(Request $r)
    {
        $this->onlyAdmin();

     Department::create($r->validate([ 'name' => 'required|max:100|unique:departments']));
       return back()->with('ok','Department added.');

    }

    public function assign(Request $r, Ticket $ticket)
    {
        $this->onlyAdmin();

        $ticket->update($r->validate([
            'officer_id' => ['required',Rule::exists('users','id')->where('role','officer')],
        ]));

        return back()->with('ok','Ticket reassigned.');
    }
}