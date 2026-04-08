<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->optional()->phoneNumber(),
            'birth_date' => $this->faker->date(),
            'qualification' => $this->faker->randomElement(['Licence', 'Master', 'Doctorat']),
            'specialization' => $this->faker->randomElement(['Mathématiques', 'Physique', 'Littérature', 'Anglais']),
            'hire_date' => $this->faker->dateTimeBetween('-10 years', 'now'),
            'status' => 'active',
        ];
    }
}
