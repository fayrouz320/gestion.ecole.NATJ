<?php

namespace Database\Factories;

use App\Models\Subject;
use App\Models\ClassModel;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['Mathématiques', 'Physique', 'Français', 'Anglais', 'Histoire']),
            'code' => strtoupper($this->faker->unique()->lexify('SUB??')),
            'coefficient' => $this->faker->numberBetween(1, 5),
            'teacher_id' => Teacher::factory(),
            'class_id' => ClassModel::factory(),
        ];
    }
}
