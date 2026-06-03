<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Formation;
use App\Models\Groupe;
use App\Models\Stagiaire;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@traincenter.com'],
            ['name' => 'Admin', 'email' => 'admin@traincenter.com', 'password' => Hash::make('password')]
        );

        $formations = [
            ['intitule' => 'Web Development',           'duree' => 120],
            ['intitule' => 'Data Science & Analytics',  'duree' => 160],
            ['intitule' => 'Network Administration',    'duree' => 80],
            ['intitule' => 'Cybersecurity Fundamentals','duree' => 100],
        ];

        foreach ($formations as $data) {
            $formation = Formation::create($data);

            foreach (['A', 'B'] as $letter) {
                $groupe = Groupe::create([
                    'nom'          => "Group {$letter}",
                    'formation_id' => $formation->id,
                ]);

                for ($i = 1; $i <= 5; $i++) {
                    Stagiaire::create([
                        'nom'       => "Trainee{$i}",
                        'prenom'    => "Name{$i}",
                        'email'     => "trainee{$i}.{$formation->id}.{$letter}@example.com",
                        'groupe_id' => $groupe->id,
                    ]);
                }
            }
        }
    }
}
