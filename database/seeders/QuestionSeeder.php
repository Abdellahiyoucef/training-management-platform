<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question; 
use App\Models\Choix;    

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
//  Ajouter des questions logistiques
        $logistique_questions = [
            [
                'section' => 'Logistique',
                'question' => 'Les locaux et l\'organisation matérielle ont fourni un environnement de qualité propice à soutenir l\'effort de formation',
                'Choix' => [
                    'Fortement d\'accord',
                    'D\'accord',
                    'En désaccord',
                    'Fortement en désaccord',
                ]
            ],
            [
                'section' => 'Logistique', 
                'question' => 'Les équipements étaient adéquats.',
                'Choix' => [
                    'Fortement d\'accord',
                    'D\'accord',
                    'En désaccord',
                    'Fortement en désaccord',
                ]
            ],
            [
                'section' => 'Logistique',
                'question' => 'La documentation remise lors de la session était.',
                'Choix' => [
                    'Excellent',
                    'Bonne',
                    'Pauvre',
                    'Insatisfaisante',
                ]
                ],
           
        ];
    
//  Ajouter des questions de contenu
        $contenu_questions = [
            
            [
                'section' => 'Contenu',
                'question' => 'Le contenu de la formation a répondu à mes besoins de formation.',
                'Choix' => [
                    'Totalement',
                    'Beaucoup',
                    'Un peu',
                    'Très peu',
                ]
            ],
            [
                'section' => 'Contenu',
                'question' => 'La formation améliorera-t-elle mes tâches actuelles ?.',
                'Choix' => [
                    'Fortement d\'accord',
                    'D\'accord',
                    'En désaccord',
                    'Fortement en désaccord',
                ]
            ],
            [
                'section' => 'Contenu',
                'question' => 'Les méthodes pédagogiques (tels que exposés, simulations, étude de cas, exemples pratiques, ...) 
            utilisés pour favoriser la compréhension et l\'apprentissage ont été.',
                'Choix' => [
                    'Très utiles',
                    'Utiles',
                    'Peu utile',
                    'Inutiles',
                ]
            ],
            [
                'section' => 'Contenu',
                'question' => 'La durée de la formation a été',
                'Choix' => [
                    'Trop longue',
                    'Suffisante',
                    'Courte',
                    'Trop courte',
                ]
            ],
            [
                'section' => 'Contenu',
                'question' => 'Le temps consacré aux questions des participants a été.',
                'Choix' => [
                    'Trop long',
                    'Suffisant',
                    'Court',
                    'Trop court',
                ]
            ],
            [
                'section' => 'Contenu',
                'question' => 'Les contenus des thèmes ont-ils été entièrement développés ?',
                'Choix' => [],  
                'is_text' => true, 
            ],
        ];
    
//  Ajouter des questions au formateur
        $animateur_questions = [
            [
                'section' => 'Animateur',
                'question' => 'L\'animateur a-t-il bien préparé la formation ?.',
                'Choix' => [
                    'Fortement d\'accord',
                    'D\'accord',
                    'En désaccord',
                    'Fortement en désaccord',
                ]
            ],
            [
                'section' => 'Animateur',
                'question' => 'La maîtrise de connaissances du contenu par l\'animateur était-elle ?',
                'Choix' => [
                    'Excellente',
                    'Bonne',
                    'Acceptable',
                    'Insatisfaisante',
                ]
            ],
            [
                'section' => 'Animateur',
                'question' => 'La présentation de l\'animateur était-elle ?',
                'Choix' => [
                    'Excellente',
                    'Bonne',
                    'Acceptable',
                    'Insatisfaisante',
                ]
                ],
                [
                    'section' => 'Animateur',
                    'question' => 'L\'interactivité (débat et dialogue) de la formation était-elle ?',
                    'Choix' => [
                        'Excellente',
                        'Bonne',
                        'Acceptable',
                        'Insatisfaisante',
                    ]
                ],
        ];
    
//  Ajouter des questions et des choix à la base de données
        foreach (array_merge($logistique_questions, $contenu_questions, $animateur_questions) as $data) {
// Ajouter une question
            $question = Question::create([
                'section' => $data['section'],
                'question' => $data['question'],
            ]);
    
// Ajouter des choix pour chaque question
            foreach ($data['Choix'] as $choix) {
                Choix::create([
                    'question_id' => $question->id,
                    'text_choix' => $choix, // Utiliser la nouvelle colonne text_choix
                ]);
            }
        }
    }
}
