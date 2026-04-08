<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Group;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StudentManagementController extends Controller
{
    public function students(Request $request)
    {
        $levels = Level::with('groups')->orderBy('order')->get();

        $selectedLevel = $request->level_id ? Level::find($request->level_id) : null;
        $selectedGroup = $request->group_id ? Group::find($request->group_id) : null;

        $students = Student::with(['level', 'group'])
            ->when($request->level_id, function ($query) use ($request) {
                return $query->where('level_id', $request->level_id);
            })
            ->when($request->group_id, function ($query) use ($request) {
                return $query->where('group_id', $request->group_id);
            })
            ->orderBy('last_name')
            ->get();

        return view('students.management', compact('levels', 'students', 'selectedLevel', 'selectedGroup'));
    }

    public function grades(Request $request)
    {
        $levels = Level::with('groups')->orderBy('order')->get();

        $selectedLevel = $request->level_id ? Level::find($request->level_id) : null;
        $selectedGroup = $request->group_id ? Group::find($request->group_id) : null;

        $students = Student::with(['level', 'group', 'grades'])
            ->when($request->level_id, function ($query) use ($request) {
                return $query->where('level_id', $request->level_id);
            })
            ->when($request->group_id, function ($query) use ($request) {
                return $query->where('group_id', $request->group_id);
            })
            ->orderBy('last_name')
            ->get();

        $statistics = [
            'total_students' => $students->count(),
            'average_grade' => $students->avg(function ($student) {
                return $student->grades->avg('grade');
            }) ?? 0,
            'top_student' => $students->sortByDesc(function ($student) {
                return $student->grades->avg('grade');
            })->first(),
            'subjects' => ['Mathématiques', 'Français', 'Arabe', 'Sciences', 'Anglais']
        ];

        return view('grades.management', compact('levels', 'students', 'selectedLevel', 'selectedGroup', 'statistics'));
    }

    public function attendance(Request $request)
    {
        $levels = Level::with('groups')->orderBy('order')->get();

        $selectedLevel = $request->level_id ? Level::find($request->level_id) : null;
        $selectedGroup = $request->group_id ? Group::find($request->group_id) : null;
        $selectedDate = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $students = Student::with(['level', 'group', 'attendances' => function ($query) use ($selectedDate) {
            $query->where('date', $selectedDate);
        }])
            ->when($request->level_id, function ($query) use ($request) {
                return $query->where('level_id', $request->level_id);
            })
            ->when($request->group_id, function ($query) use ($request) {
                return $query->where('group_id', $request->group_id);
            })
            ->orderBy('last_name')
            ->get();

        $statistics = [
            'present' => $students->filter(function ($student) {
                $attendance = $student->attendances->first();
                return $attendance && $attendance->status == 'present';
            })->count(),
            'absent' => $students->filter(function ($student) {
                $attendance = $student->attendances->first();
                return $attendance && $attendance->status == 'absent';
            })->count(),
            'late' => $students->filter(function ($student) {
                $attendance = $student->attendances->first();
                return $attendance && $attendance->status == 'late';
            })->count(),
            'total' => $students->count(),
        ];

        return view('attendance.management', compact('levels', 'students', 'selectedLevel', 'selectedGroup', 'selectedDate', 'statistics'));
    }

    public function storeAttendance(Request $request)
    {
        foreach ($request->attendance as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $request->date,
                ],
                [
                    'class_id' => $request->class_id,
                    'status' => $status,
                    'remarks' => $request->remarks[$studentId] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Présences enregistrées avec succès!');
    }

    public function storeGrades(Request $request)
    {
        foreach ($request->grades as $studentId => $grades) {
            foreach ($grades as $subject => $grade) {
                if ($grade !== null && $grade !== '') {
                    Grade::updateOrCreate(
                        [
                            'student_id' => $studentId,
                            'subject_id' => 1,
                            'exam_type' => $request->exam_type,
                        ],
                        [
                            'teacher_id' => auth()->user()->id ?? 1,
                            'grade' => $grade,
                            'max_grade' => 20,
                            'exam_date' => $request->exam_date,
                            'remarks' => $request->remarks[$studentId] ?? null,
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Notes enregistrées avec succès!');
    }
}
