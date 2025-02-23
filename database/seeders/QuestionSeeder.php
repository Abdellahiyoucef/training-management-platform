<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Choix;

class QuestionSeeder extends Seeder {
    public function run(): void {
        $questions = [
            [
                'question' => "Les locaux et l'organisation matérielle ont-ils fourni un environnement de qualité ?",
                'section' => 'Logistique',
                'choix' => ['Fortement en accord', 'D’accord', 'En désaccord', 'Fortement en désaccord']
            ],
            [
                'question' => "Les équipements étaient-ils adéquats ?",
                'section' => 'Logistique',
                'choix' => ['Fortement en accord', 'D’accord', 'En désaccord', 'Fortement en désaccord']
            ],
            [
                'question' => "L'animateur a-t-il bien préparé la formation ?",
                'section' => 'Animateur',
                'choix' => ['Fortement en accord', 'D’accord', 'En désaccord', 'Fortement en désaccord']
            ],
            [
                'question' => "La présentation de l'animateur était-elle claire ?",
                'section' => 'Animateur',
                'choix' => ['Excellente', 'Bonne', 'Acceptable', 'Insatisfaisante']
            ]
        ];

        foreach ($questions as $data) {
            $question = Question::firstOrCreate([
                'question' => $data['question'],
                'section' => $data['section']
            ]);

            $choixData = [];
            foreach ($data['choix'] as $text_choix) {
                $choixData[] = [
                    'question_id' => $question->id, 
                    'text_choix' => $text_choix
                ];
            }

            Choix::insert($choixData);
        }
    }
}
