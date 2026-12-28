<?php

namespace App\Services;

use App\Models\{Department,Rotation,User};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Helpdesk
{
    /** Officer on duty in the department with the fewest unfinished tickets. */
    public function pickOfficer(int $departmentId): ?int
    {
        $ids = Rotation::where('deparment_id',$departmentId)
       
        ->whereDate('starts_on', '<=',today())
        ->whereDate('ends_on','>=',today())
        ->pluck('user_id');

        $load = DB::table('tickets')
        
        ->whereIn('officer_id',$ids)
        ->where('status','!=','resolved')
        ->selecRaw('officer_id, count(*) as n')
        ->groupBy('officer_id')->pluck('n','officer_id');
        
        return $ids->sortBy(fn($id) => $load[$id] ?? 0)->first();
    }

    /** Each new period moves every officer to the next department. */

    public function generateRotation(Carbon $start, int $weeks): void
    {
        $departments = Department::orderBy('id')->pluck('id');
        abort_if($departments->isEmpty(),422,'Add department first.');
        $end=$start->copy()->addWeeks($weeks)->subDay();
        abort_if(Rotation::whereDate('starts_on','<=',$end)
        ->whereDate('ends_on','>=',$start)->exists(), 422,'These dates overlap a rotation.');

        $turn = Rotation::distinct()->count('starts_on');
        DB::transaction(function () use ($departments, $start, $end,$turn) {
            foreach(User::where('role','officer')->orderBy('id')->pluck('id') as $i => $userId) {
                Rotation::create([
                    'user_id' => $userId,
                    'department_id' => $departments[($i + $turn) % $departments->count()],
                    'starts_on'  => $start,
                    'ends_on'  =>$end,
                ]);
            }
        });
    }
}