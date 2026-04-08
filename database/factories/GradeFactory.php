<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition()
    {
        $max = 20;
        $score = $this->faker->randomFloat(2, 0, $max);
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'grade' => $score,
            'max_grade' => $max,
            'exam_type' => $this->faker->randomElement(['Contrôle', 'DS', 'Examen']),
            'exam_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'remarks' => $this->faker->optional()->sentence(),
        ];
    }
}
