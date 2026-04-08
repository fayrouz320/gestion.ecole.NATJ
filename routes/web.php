<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\SchoolStructureController;
use App\Http\Controllers\FilteredManagementController;

// Route principale
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Structure scolaire
Route::prefix('school')->group(function () {
    Route::get('/structure', [SchoolStructureController::class, 'index'])->name('school.structure');
    Route::get('/level/{level}', [SchoolStructureController::class, 'showLevel'])->name('school.level');
    Route::get('/group/{group}', [SchoolStructureController::class, 'showGroup'])->name('school.group');
});

// Routes pour la gestion filtrée
Route::prefix('filtered')->group(function () {
    Route::get('/students', [FilteredManagementController::class, 'index'])->name('filtered.students')->defaults('type', 'students');
    Route::get('/attendance', [FilteredManagementController::class, 'index'])->name('filtered.attendance.index')->defaults('type', 'attendance');
    Route::get('/grades', [FilteredManagementController::class, 'index'])->name('filtered.grades.index')->defaults('type', 'grades');

    Route::post('/get-groups', [FilteredManagementController::class, 'getGroups'])->name('filtered.getGroups');

    Route::get('/students/show', [FilteredManagementController::class, 'getStudents'])->name('filtered.students.show');
    Route::get('/attendance/show', [FilteredManagementController::class, 'attendance'])->name('filtered.attendance.show');
    Route::get('/grades/show', [FilteredManagementController::class, 'grades'])->name('filtered.grades.show');

    Route::post('/attendance/save', [FilteredManagementController::class, 'saveAttendance'])->name('filtered.attendance.save');
    Route::post('/grades/save', [FilteredManagementController::class, 'saveGrades'])->name('filtered.grades.save');
});

// Routes d'alias compatibles avec les views héritées
Route::get('/attendance', [FilteredManagementController::class, 'attendance'])->name('attendance.index');
Route::post('/attendance/store', [FilteredManagementController::class, 'saveAttendance'])->name('attendance.store');

// Ressources CRUD classiques
Route::resources([
    'students' => StudentController::class,
    'teachers' => TeacherController::class,
    'classes' => ClassController::class,
    'attendances' => AttendanceController::class,
    'grades' => GradeController::class,
]);
