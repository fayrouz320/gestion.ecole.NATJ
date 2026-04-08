<?php

namespace Database\Factories;

use App\Models\ClassModel;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassModelFactory extends Factory
{
    protected $model = ClassModel::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word() . ' ' . $this->faker->randomElement(['A', 'B', 'C', 'D']),
            'code' => strtoupper($this->faker->unique()->lexify('CL???')),
            'section' => $this->faker->randomElement(['Science', 'Lettres', 'Économie', 'Informatique']),
            'capacity' => $this->faker->numberBetween(20, 40),
            'teacher_id' => Teacher::factory(),
        ];
    }
}
