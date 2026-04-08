<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Level;
use App\Models\Group;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Attendance;
use App\Models\Grade;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $maternelle_levels = [
            ['name' => 'PS', 'full_name' => 'Petite Section', 'cycle' => 'maternelle', 'order' => 1],
            ['name' => 'MS', 'full_name' => 'Moyenne Section', 'cycle' => 'maternelle', 'order' => 2],
            ['name' => 'GS', 'full_name' => 'Grande Section', 'cycle' => 'maternelle', 'order' => 3],
        ];

        $primaire_levels = [
            ['name' => 'CP', 'full_name' => 'Cours Préparatoire', 'cycle' => 'primaire', 'order' => 4],
            ['name' => 'CE1', 'full_name' => 'Cours Élémentaire 1', 'cycle' => 'primaire', 'order' => 5],
            ['name' => 'CE2', 'full_name' => 'Cours Élémentaire 2', 'cycle' => 'primaire', 'order' => 6],
            ['name' => 'CM1', 'full_name' => 'Cours Moyen 1', 'cycle' => 'primaire', 'order' => 7],
            ['name' => 'CM2', 'full_name' => 'Cours Moyen 2', 'cycle' => 'primaire', 'order' => 8],
            ['name' => '6ème', 'full_name' => 'Sixième', 'cycle' => 'primaire', 'order' => 9],
        ];

        $all_levels = array_merge($maternelle_levels, $primaire_levels);
        foreach ($all_levels as $level_data) {
            Level::create($level_data);
        }

        $levels = Level::all();
        foreach ($levels as $level) {
            if ($level->cycle === 'maternelle') {
                Group::create(['name' => 'Unique', 'level_id' => $level->id, 'capacity' => 10, 'current_students' => 0]);
            } else {
                Group::create(['name' => 'A', 'level_id' => $level->id, 'capacity' => 20, 'current_students' => 0]);
                Group::create(['name' => 'B', 'level_id' => $level->id, 'capacity' => 20, 'current_students' => 0]);
            }
        }

        $teachers = [
            ['first_name' => 'Fatima', 'last_name' => 'Benali', 'email' => 'fatima.benali@natij.ma', 'phone' => '0612345678', 'birth_date' => '1985-03-15', 'qualification' => 'Master en Éducation', 'specialization' => 'Éducation Maternelle', 'hire_date' => '2015-09-01', 'status' => 'active'],
            ['first_name' => 'Khadija', 'last_name' => 'El Amrani', 'email' => 'khadija.elamrani@natij.ma', 'phone' => '0612345679', 'birth_date' => '1987-07-22', 'qualification' => 'Licence en Éducation', 'specialization' => 'Pédagogie Maternelle', 'hire_date' => '2016-09-01', 'status' => 'active'],
            ['first_name' => 'Nadia', 'last_name' => 'Tazi', 'email' => 'nadia.tazi@natij.ma', 'phone' => '0612345680', 'birth_date' => '1983-11-10', 'qualification' => 'Master en Éducation', 'specialization' => 'Développement de l\'enfant', 'hire_date' => '2014-09-01', 'status' => 'active'],
            ['first_name' => 'Mohammed', 'last_name' => 'Fassi', 'email' => 'mohammed.fassi@natij.ma', 'phone' => '0612345681', 'birth_date' => '1980-05-20', 'qualification' => 'Master en Éducation', 'specialization' => 'Français', 'hire_date' => '2010-09-01', 'status' => 'active'],
            ['first_name' => 'Amina', 'last_name' => 'Chraibi', 'email' => 'amina.chraibi@natij.ma', 'phone' => '0612345682', 'birth_date' => '1982-09-18', 'qualification' => 'Licence en Éducation', 'specialization' => 'Mathématiques', 'hire_date' => '2012-09-01', 'status' => 'active'],
            ['first_name' => 'Rachid', 'last_name' => 'Benjelloun', 'email' => 'rachid.benjelloun@natij.ma', 'phone' => '0612345683', 'birth_date' => '1978-12-05', 'qualification' => 'Master en Éducation', 'specialization' => 'Arabe', 'hire_date' => '2008-09-01', 'status' => 'active'],
            ['first_name' => 'Samira', 'last_name' => 'Lahlou', 'email' => 'samira.lahlou@natij.ma', 'phone' => '0612345684', 'birth_date' => '1984-04-12', 'qualification' => 'Licence en Éducation', 'specialization' => 'Sciences', 'hire_date' => '2011-09-01', 'status' => 'active'],
            ['first_name' => 'Youssef', 'last_name' => 'Mernissi', 'email' => 'youssef.mernissi@natij.ma', 'phone' => '0612345685', 'birth_date' => '1979-08-25', 'qualification' => 'Doctorat en Éducation', 'specialization' => 'Français', 'hire_date' => '2009-09-01', 'status' => 'active'],
            ['first_name' => 'Leila', 'last_name' => 'Guedira', 'email' => 'leila.guedira@natij.ma', 'phone' => '0612345686', 'birth_date' => '1986-02-14', 'qualification' => 'Master en Éducation', 'specialization' => 'Mathématiques', 'hire_date' => '2013-09-01', 'status' => 'active'],
            ['first_name' => 'Karim', 'last_name' => 'Sefrioui', 'email' => 'karim.sefrioui@natij.ma', 'phone' => '0612345687', 'birth_date' => '1981-10-30', 'qualification' => 'Master en Éducation', 'specialization' => 'Histoire-Géographie', 'hire_date' => '2010-09-01', 'status' => 'active'],
            ['first_name' => 'Hassan', 'last_name' => 'Zniber', 'email' => 'hassan.zniber@natij.ma', 'phone' => '0612345688', 'birth_date' => '1977-06-08', 'qualification' => 'Licence en Éducation', 'specialization' => 'Arabe', 'hire_date' => '2007-09-01', 'status' => 'active'],
            ['first_name' => 'Nadia', 'last_name' => 'Bennani', 'email' => 'nadia.bennani@natij.ma', 'phone' => '0612345689', 'birth_date' => '1985-01-19', 'qualification' => 'Master en Éducation', 'specialization' => 'Français', 'hire_date' => '2012-09-01', 'status' => 'active'],
            ['first_name' => 'Omar', 'last_name' => 'Belkhayat', 'email' => 'omar.belkhayat@natij.ma', 'phone' => '0612345690', 'birth_date' => '1982-07-23', 'qualification' => 'Master en Éducation', 'specialization' => 'Mathématiques', 'hire_date' => '2011-09-01', 'status' => 'active'],
            ['first_name' => 'Salima', 'last_name' => 'Kabbaj', 'email' => 'salima.kabbaj@natij.ma', 'phone' => '0612345691', 'birth_date' => '1984-12-02', 'qualification' => 'Doctorat en Éducation', 'specialization' => 'Sciences', 'hire_date' => '2010-09-01', 'status' => 'active'],
            ['first_name' => 'Mehdi', 'last_name' => 'Berrada', 'email' => 'mehdi.berrada@natij.ma', 'phone' => '0612345692', 'birth_date' => '1980-04-17', 'qualification' => 'Master en Éducation', 'specialization' => 'Anglais', 'hire_date' => '2012-09-01', 'status' => 'active'],
        ];

        foreach ($teachers as $teacher) {
            Teacher::create($teacher);
        }

        $groups = Group::with('level')->get();
        $teachers_list = Teacher::all();

        $teacher_index = 0;
        foreach ($groups as $group) {
            if ($group->level->cycle == 'maternelle') {
                if ($teacher_index < $teachers_list->count()) {
                    $group->teachers()->attach($teachers_list[$teacher_index]->id, ['subject' => 'Éducation Maternelle', 'is_main' => true, 'level_id' => $group->level_id]);
                    $teacher_index++;
                }
            } else {
                if ($teacher_index + 1 < $teachers_list->count()) {
                    $group->teachers()->attach($teachers_list[$teacher_index]->id, ['subject' => 'Français/Arabe', 'is_main' => true, 'level_id' => $group->level_id]);
                    $group->teachers()->attach($teachers_list[$teacher_index + 1]->id, ['subject' => 'Mathématiques/Sciences', 'is_main' => false, 'level_id' => $group->level_id]);
                    $teacher_index += 2;
                }
            }
        }

        $class_by_group = [];
        foreach ($groups as $group) {
            $class_by_group[$group->id] = ClassModel::create([
                'name' => $group->level->name . ' ' . $group->name,
                'code' => strtoupper($group->level->name . '_' . $group->name),
                'section' => $group->level->cycle,
                'capacity' => $group->capacity,
                'school_name' => 'Groupe Scolaire NATIJ',
                'city' => 'Berrechid',
                'academic_year' => '2025/2026',
                'level_id' => $group->level_id,
                'group_id' => $group->id,
            ]);
        }

        $first_names_masc = ['Mohammed', 'Ahmed', 'Youssef', 'Omar', 'Karim', 'Rachid', 'Hassan', 'Mehdi', 'Amine', 'Said'];
        $first_names_fem = ['Fatima', 'Amina', 'Khadija', 'Nadia', 'Samira', 'Leila', 'Salma', 'Imane', 'Sara', 'Hajar'];
        $last_names = ['Benali', 'El Amrani', 'Tazi', 'Fassi', 'Chraibi', 'Benjelloun', 'Lahlou', 'Mernissi', 'Guedira', 'Sefrioui', 'Zniber', 'Bennani', 'Belkhayat', 'Kabbaj', 'Berrada'];

        $student_counter = 1;

        foreach ($groups as $group) {
            $capacity = $group->capacity;
            $students_in_group = 0;

            while ($students_in_group < $capacity) {
                $is_male = rand(0, 1);
                $first_name = $is_male ? $first_names_masc[array_rand($first_names_masc)] : $first_names_fem[array_rand($first_names_fem)];
                $last_name = $last_names[array_rand($last_names)];

                Student::create([
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'email' => strtolower($first_name . '.' . $last_name . $student_counter . '@etudiant.natij.ma'),
                    'phone' => '06' . rand(10000000, 99999999),
                    'birth_date' => Carbon::now()->subYears(rand(3, 12))->subDays(rand(0, 365)),
                    'address' => rand(1, 100) . ' Rue ' . ['Mohammed V', 'Hassan II', 'Allal Fassi', 'Oued Oum Rabia'][array_rand(['Mohammed V', 'Hassan II', 'Allal Fassi', 'Oued Oum Rabia'])] . ', Berrechid',
                    'registration_number' => 'NAT-' . date('Y') . '-' . str_pad($student_counter, 4, '0', STR_PAD_LEFT),
                    'class_id' => $class_by_group[$group->id]->id,
                    'group_id' => $group->id,
                    'level_id' => $group->level_id,
                    'enrollment_date' => Carbon::now()->subMonths(rand(1, 9)),
                    'status' => 'active',
                    'parent_name' => $last_names[array_rand($last_names)] . ' ' . $first_names_masc[array_rand($first_names_masc)],
                    'parent_phone' => '06' . rand(10000000, 99999999),
                ]);

                $students_in_group++;
                $student_counter++;
            }

            $group->update(['current_students' => $capacity]);
        }
    }
}
