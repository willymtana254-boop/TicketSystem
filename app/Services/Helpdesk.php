<?php

namespace App\Services;

use App\Models\{Department, Rotation, User};
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Helpdesk
{
    /** Officers posted to the department today and not on leave. */
    public function onDuty(int $departmentId): Collection
    {
        $away = User::where('on_leave_until','>=',today())->pluck('id');

        return
        Rotation::where('department_id',$departmentId)
        ->whereDate('starts_on','<=',today())
        ->whereDate('ends_on','>=',today())
        ->whereNotIn('user_Id',$away)
        ->pluck('user_id');
    }
    public function pickOfficer(int $departmentId): ?int
    {
        $ids =$this->onDuty($departmentId);

        $load = DB::table('tickets')
            ->whereIn('officer_id', $ids)
            ->where('status', '!=', 'resolved')
            ->selectRaw('officer_id, count(*) as n')
            ->groupBy('officer_id')
            ->pluck('n', 'officer_id');

        return $ids->sortBy(fn ($id) => $load[$id] ?? 0)->first();
    }

    /** Each new rotation moves every officer to the next department. */
    public function generateRotation(Carbon $start, int $weeks): void
    {
        $departments = Department::orderBy('id')->pluck('id');
        abort_if($departments->isEmpty(), 422, 'Add departments first.');

        $end = $start->copy()->addWeeks($weeks)->subDay();

        if (Rotation::whereDate('starts_on', '<=', $end)
            ->whereDate('ends_on', '>=', $start)->exists()) {
            $last = Carbon::parse(Rotation::max('ends_on'));

            throw ValidationException::withMessages([
                'starts_on' => "These dates overlap a rotation. The last one ends on {$last}."
                    
            ]);
        }

        $turn = Rotation::distinct()->count('starts_on');

        DB::transaction(function () use ($departments, $start, $end, $turn) {

            foreach (User::where('role','officer')->orderBy('id')->pluck('id') as $i => $userId) {
                Rotation::create([
                    'user_id' => $userId,
                    'department_id' => $departments[($i + $turn) % $departments->count()],
                    'starts_on' => $start,
                    'ends_on' => $end,
                ]);
            }
        });
    }
}