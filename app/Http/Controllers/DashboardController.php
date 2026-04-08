<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassModel;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalClasses = ClassModel::count();

        $presentToday = Attendance::where('date', Carbon::today())
            ->where('status', 'present')
            ->count();

        $recentStudents = Student::with('class')
            ->latest()
            ->take(5)
            ->get();

        $attendanceRate = $totalStudents > 0
            ? round(($presentToday / $totalStudents) * 100, 2)
            : 0;

        return view('dashboard.index', compact(
            'totalStudents', 'totalTeachers', 'totalClasses',
            'presentToday', 'recentStudents', 'attendanceRate'
        ));
    }
}
