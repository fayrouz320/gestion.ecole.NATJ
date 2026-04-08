<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->optional()->phoneNumber(),
            'birth_date' => $this->faker->date('Y-m-d', '-10 years'),
            'address' => $this->faker->address(),
            'registration_number' => strtoupper($this->faker->unique()->bothify('STU###')),
            'class_id' => ClassModel::factory(),
            'enrollment_date' => $this->faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
            'status' => $this->faker->randomElement(['active', 'inactive', 'graduated']),
        ];
    }
}
