<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Group;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SchoolStructureController extends Controller
{
    public function index()
    {
        $levels = Level::with(['groups.students', 'groups.teachers'])->orderBy('order')->get();

        $statistics = [
            'total_students' => Student::count(),
            'total_teachers' => Teacher::count(),
            'total_groups' => Group::count(),
            'maternelle_students' => Student::whereHas('level', function($q) {
                $q->where('cycle', 'maternelle');
            })->count(),
            'primaire_students' => Student::whereHas('level', function($q) {
                $q->where('cycle', 'primaire');
            })->count(),
            'present_today' => Attendance::where('date', Carbon::today())
                ->where('status', 'present')
                ->count(),
        ];

        return view('school-structure.index', compact('levels', 'statistics'));
    }

    public function showLevel(Level $level)
    {
        $level->load(['groups.students', 'groups.teachers']);
        return view('school-structure.level', compact('level'));
    }

    public function showGroup(Group $group)
    {
        $group->load(['students', 'teachers', 'level']);
        $attendances = Attendance::where('class_id', $group->id)
            ->where('date', Carbon::today())
            ->get();

        return view('school-structure.group', compact('group', 'attendances'));
    }
}
