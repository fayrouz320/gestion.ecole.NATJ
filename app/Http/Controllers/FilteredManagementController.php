<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Group;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FilteredManagementController extends Controller
{
    public function getGroups(Request $request)
    {
        $level_id = $request->level_id;
        $groups = Group::where('level_id', $level_id)->get();

        $html = '<option value="">-- Sélectionnez un groupe --</option>';
        foreach ($groups as $group) {
            $html .= '<option value="' . $group->id . '">Groupe ' . $group->name . ' (' . $group->students->count() . '/' . $group->capacity . ' étudiants)</option>';
        }

        return response()->json($html);
    }

    public function index($type)
    {
        $levels = Level::with('groups')->orderBy('order')->get();

        $maternelle_levels = $levels->where('cycle', 'maternelle');
        $primaire_levels = $levels->where('cycle', 'primaire');

        return view('filtered.index', compact('type', 'maternelle_levels', 'primaire_levels'));
    }

    public function getStudents(Request $request)
    {
        $level_id = $request->level_id;
        $group_id = $request->group_id;

        $query = Student::with(['level', 'group', 'class']);

        if ($level_id) {
            $query->where('level_id', $level_id);
        }

        if ($group_id) {
            $query->where('group_id', $group_id);
        }

        $students = $query->orderBy('last_name')->get();
        $levels = Level::with('groups')->orderBy('order')->get();
        $selected_level = Level::find($level_id);
        $selected_group = Group::find($group_id);

        return view('filtered.students', compact(
            'students', 'levels', 'selected_level', 'selected_group', 'level_id', 'group_id'
        ));
    }

    public function attendance(Request $request)
    {
        $level_id = $request->level_id;
        $group_id = $request->group_id;
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $students = Student::with(['level', 'group'])
            ->when($level_id, function ($query) use ($level_id) {
                $query->where('level_id', $level_id);
            })
            ->when($group_id, function ($query) use ($group_id) {
                $query->where('group_id', $group_id);
            })
            ->orderBy('last_name')
            ->get();

        $attendances = Attendance::where('date', $date->format('Y-m-d'))
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $levels = Level::with('groups')->orderBy('order')->get();
        $selected_level = Level::find($level_id);
        $selected_group = Group::find($group_id);

        return view('filtered.attendance', compact(
            'students', 'attendances', 'date', 'levels',
            'selected_level', 'selected_group', 'level_id', 'group_id'
        ));
    }

    public function saveAttendance(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'attendances' => 'required|array',
        ]);

        foreach ($request->attendances as $student_id => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $student_id,
                    'date' => $request->date,
                ],
                [
                    'status' => $status,
                    'class_id' => $request->class_id ?? 1,
                    'remarks' => $request->remarks[$student_id] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Présences enregistrées avec succès!');
    }

    public function grades(Request $request)
    {
        $level_id = $request->level_id;
        $group_id = $request->group_id;
        $subject_id = $request->subject_id;

        $students = Student::with(['level', 'group', 'grades' => function ($query) use ($subject_id) {
            if ($subject_id) {
                $query->where('subject_id', $subject_id);
            }
        }])
            ->when($level_id, function ($query) use ($level_id) {
                $query->where('level_id', $level_id);
            })
            ->when($group_id, function ($query) use ($group_id) {
                $query->where('group_id', $group_id);
            })
            ->orderBy('last_name')
            ->get();

        $levels = Level::with('groups')->orderBy('order')->get();
        $subjects = Subject::all();
        $selected_level = Level::find($level_id);
        $selected_group = Group::find($group_id);
        $selected_subject = Subject::find($subject_id);

        return view('filtered.grades', compact(
            'students', 'levels', 'subjects', 'selected_level',
            'selected_group', 'selected_subject', 'level_id', 'group_id', 'subject_id'
        ));
    }

    public function saveGrades(Request $request)
    {
        $request->validate([
            'grades' => 'required|array',
            'subject_id' => 'required|exists:subjects,id',
            'exam_type' => 'required|string',
            'exam_date' => 'required|date',
        ]);

        foreach ($request->grades as $student_id => $grade_data) {
            Grade::updateOrCreate(
                [
                    'student_id' => $student_id,
                    'subject_id' => $request->subject_id,
                    'exam_type' => $request->exam_type,
                ],
                [
                    'grade' => $grade_data['value'] ?? null,
                    'max_grade' => $grade_data['max'] ?? 20,
                    'teacher_id' => auth()->user()->id ?? 1,
                    'exam_date' => $request->exam_date,
                    'remarks' => $grade_data['remarks'] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Notes enregistrées avec succès!');
    }
}
