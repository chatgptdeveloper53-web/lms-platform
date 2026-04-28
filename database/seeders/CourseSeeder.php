<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Enseignant;
use App\Models\Categorie;
use App\Models\Cours;
use App\Models\Section;
use App\Models\Contenu;
use App\Models\ContenuVideo;
use App\Models\ContenuTexte;
use App\Models\ContenuPdf;
use App\Enums\Role;
use App\Enums\NiveauDifficulte;
use App\Enums\StatutCours;
use App\Enums\TypeContenu;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create instructor users
        $instructors = $this->createInstructors();

        // Create categories
        $categories = $this->createCategories();

        // Create courses
        $this->createCourses($instructors, $categories);
    }

    /**
     * Create instructor users
     */
    private function createInstructors(): array
    {
        $instructors = [];

        $instructorData = [
            [
                'nom' => 'Dr. Ahmed Karim',
                'email' => 'ahmed.karim@edureussite.fr',
                'specialite' => 'Web Development',
                'bio' => 'Experienced web developer with 10+ years in Laravel and PHP'
            ],
            [
                'nom' => 'Fatima Bennani',
                'email' => 'fatima.bennani@edureussite.fr',
                'specialite' => 'Data Science',
                'bio' => 'Data scientist passionate about Python and machine learning'
            ],
            [
                'nom' => 'Mohamed Ali',
                'email' => 'mohamed.ali@edureussite.fr',
                'specialite' => 'Mobile Development',
                'bio' => 'Mobile app developer specializing in React Native and Flutter'
            ],
            [
                'nom' => 'Leila Aziz',
                'email' => 'leila.aziz@edureussite.fr',
                'specialite' => 'UI/UX Design',
                'bio' => 'Creative designer with expertise in user experience and interface design'
            ],
            [
                'nom' => 'Hassan Omar',
                'email' => 'hassan.omar@edureussite.fr',
                'specialite' => 'Cloud Computing',
                'bio' => 'Cloud architect specializing in AWS and DevOps'
            ],
        ];

        foreach ($instructorData as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'nom' => $data['nom'],
                    'password' => bcrypt('password'),
                    'role' => Role::Enseignant,
                    'active' => true,
                    'date_inscription' => now()->subMonths(rand(1, 12)),
                ]
            );

            // Update enseignant record
            $user->enseignant()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'specialite' => $data['specialite'],
                    'bio' => $data['bio']
                ]
            );

            $instructors[] = $user;
        }

        return $instructors;
    }

    /**
     * Create course categories
     */
    private function createCategories(): array
    {
        $categories = [];

        $categoryData = [
            ['nom' => 'Web Development', 'description' => 'Learn web development technologies'],
            ['nom' => 'Mobile Development', 'description' => 'Develop mobile applications'],
            ['nom' => 'Data Science', 'description' => 'Analyze data and build models'],
            ['nom' => 'Design', 'description' => 'UI/UX and graphic design'],
            ['nom' => 'Cloud Computing', 'description' => 'Learn cloud platforms and DevOps'],
        ];

        foreach ($categoryData as $data) {
            $category = Categorie::updateOrCreate(
                ['nom' => $data['nom']],
                ['description' => $data['description']]
            );
            $categories[] = $category;
        }

        return $categories;
    }

    /**
     * Create courses with sections and content
     */
    private function createCourses($instructors, $categories): void
    {
        $coursesData = [
            // Web Development Courses
            [
                'titre' => 'Laravel 11 Masterclass',
                'description' => 'Apprenez Laravel 11 de zéro à expert. Création d\'applications web robustes et scalables.',
                'objectifs' => 'Maîtriser Laravel 11, Eloquent ORM, authentification, API RESTful',
                'niveau' => NiveauDifficulte::Intermediaire,
                'duree_estimee' => 40,
                'enseignant_id' => 1,
                'categorie_id' => 1,
                'sections' => [
                    ['titre' => 'Introduction à Laravel', 'ordre' => 1],
                    ['titre' => 'Eloquent ORM', 'ordre' => 2],
                    ['titre' => 'Authentification et Authorization', 'ordre' => 3],
                ]
            ],
            [
                'titre' => 'PHP pour Débutants',
                'description' => 'Maîtrisez les bases de PHP et créez vos premières applications web.',
                'objectifs' => 'Comprendre PHP, variables, fonctions, bases de données',
                'niveau' => NiveauDifficulte::Debutant,
                'duree_estimee' => 25,
                'enseignant_id' => 1,
                'categorie_id' => 1,
                'sections' => [
                    ['titre' => 'Introduction à PHP', 'ordre' => 1],
                    ['titre' => 'Variables et Types', 'ordre' => 2],
                ]
            ],
            [
                'titre' => 'React.js Avancé',
                'description' => 'Créez des interfaces modernes et performantes avec React.js.',
                'objectifs' => 'Hooks, Redux, Next.js, performance optimization',
                'niveau' => NiveauDifficulte::Avance,
                'duree_estimee' => 50,
                'enseignant_id' => 1,
                'categorie_id' => 1,
                'sections' => [
                    ['titre' => 'Hooks et State Management', 'ordre' => 1],
                    ['titre' => 'Redux', 'ordre' => 2],
                    ['titre' => 'Next.js', 'ordre' => 3],
                ]
            ],

            // Data Science Courses
            [
                'titre' => 'Python pour Data Science',
                'description' => 'Apprenez Python et les bibliothèques principales pour l\'analyse de données.',
                'objectifs' => 'NumPy, Pandas, Scikit-learn, visualisation',
                'niveau' => NiveauDifficulte::Intermediaire,
                'duree_estimee' => 45,
                'enseignant_id' => 2,
                'categorie_id' => 3,
                'sections' => [
                    ['titre' => 'Introduction à Python', 'ordre' => 1],
                    ['titre' => 'NumPy et Pandas', 'ordre' => 2],
                    ['titre' => 'Machine Learning Basics', 'ordre' => 3],
                ]
            ],
            [
                'titre' => 'Machine Learning Masterclass',
                'description' => 'Maîtrisez les algorithmes de machine learning et leurs applications.',
                'objectifs' => 'Classification, Regression, Clustering, Deep Learning',
                'niveau' => NiveauDifficulte::Avance,
                'duree_estimee' => 60,
                'enseignant_id' => 2,
                'categorie_id' => 3,
                'sections' => [
                    ['titre' => 'Fondamentaux du ML', 'ordre' => 1],
                    ['titre' => 'Supervised Learning', 'ordre' => 2],
                    ['titre' => 'Deep Learning', 'ordre' => 3],
                ]
            ],

            // Mobile Development Courses
            [
                'titre' => 'Flutter pour Débutants',
                'description' => 'Créez des applications mobiles cross-platform avec Flutter.',
                'objectifs' => 'Widgets, State Management, APIs',
                'niveau' => NiveauDifficulte::Debutant,
                'duree_estimee' => 35,
                'enseignant_id' => 3,
                'categorie_id' => 2,
                'sections' => [
                    ['titre' => 'Introduction à Flutter', 'ordre' => 1],
                    ['titre' => 'Widgets et Layouts', 'ordre' => 2],
                ]
            ],
            [
                'titre' => 'React Native Avancé',
                'description' => 'Développez des applications mobiles natives avec React Native.',
                'objectifs' => 'Navigation, State Management, Native Modules',
                'niveau' => NiveauDifficulte::Avance,
                'duree_estimee' => 50,
                'enseignant_id' => 3,
                'categorie_id' => 2,
                'sections' => [
                    ['titre' => 'React Native Fundamentals', 'ordre' => 1],
                    ['titre' => 'Navigation et Routing', 'ordre' => 2],
                ]
            ],

            // Design Courses
            [
                'titre' => 'UI/UX Design Masterclass',
                'description' => 'Apprenez les principes du design d\'interface utilisateur et l\'expérience utilisateur.',
                'objectifs' => 'Wireframing, Prototyping, User Research, Accessibility',
                'niveau' => NiveauDifficulte::Intermediaire,
                'duree_estimee' => 40,
                'enseignant_id' => 4,
                'categorie_id' => 4,
                'sections' => [
                    ['titre' => 'Fondamentaux du Design', 'ordre' => 1],
                    ['titre' => 'Wireframing et Prototyping', 'ordre' => 2],
                ]
            ],
            [
                'titre' => 'Figma pour Designers',
                'description' => 'Maîtrisez Figma pour créer des designs professionnels.',
                'objectifs' => 'Components, Prototyping, Collaboration',
                'niveau' => NiveauDifficulte::Debutant,
                'duree_estimee' => 20,
                'enseignant_id' => 4,
                'categorie_id' => 4,
                'sections' => [
                    ['titre' => 'Interface de Figma', 'ordre' => 1],
                    ['titre' => 'Design Basics', 'ordre' => 2],
                ]
            ],

            // Cloud Computing Courses
            [
                'titre' => 'AWS Cloud Fundamentals',
                'description' => 'Découvrez les services Amazon Web Services et le cloud computing.',
                'objectifs' => 'EC2, S3, RDS, Lambda, CloudFront',
                'niveau' => NiveauDifficulte::Intermediaire,
                'duree_estimee' => 45,
                'enseignant_id' => 5,
                'categorie_id' => 5,
                'sections' => [
                    ['titre' => 'Introduction à AWS', 'ordre' => 1],
                    ['titre' => 'Services Principaux', 'ordre' => 2],
                ]
            ],
            [
                'titre' => 'DevOps et Docker',
                'description' => 'Maîtrisez Docker et les pratiques DevOps modernes.',
                'objectifs' => 'Docker, Kubernetes, CI/CD, Infrastructure as Code',
                'niveau' => NiveauDifficulte::Avance,
                'duree_estimee' => 55,
                'enseignant_id' => 5,
                'categorie_id' => 5,
                'sections' => [
                    ['titre' => 'Docker Fundamentals', 'ordre' => 1],
                    ['titre' => 'Kubernetes Orchestration', 'ordre' => 2],
                ]
            ],
        ];

        foreach ($coursesData as $courseData) {
            $sections = $courseData['sections'] ?? [];
            unset($courseData['sections']);

            // Create course
            $cours = Cours::updateOrCreate(
                [
                    'titre' => $courseData['titre'],
                    'enseignant_id' => $courseData['enseignant_id'],
                ],
                [
                    'description' => $courseData['description'],
                    'objectifs' => $courseData['objectifs'],
                    'niveau' => $courseData['niveau'],
                    'duree_estimee' => $courseData['duree_estimee'],
                    'categorie_id' => $courseData['categorie_id'],
                    'statut' => StatutCours::Publie,
                    'nombre_vues' => rand(50, 500),
                    'taux_completion' => rand(10, 100),
                    'date_creation' => now()->subMonths(rand(1, 6)),
                    'date_publication' => now()->subMonths(rand(0, 3)),
                ]
            );

            // Create sections with content
            foreach ($sections as $sectionData) {
                $section = Section::updateOrCreate(
                    [
                        'cours_id' => $cours->id,
                        'titre' => $sectionData['titre'],
                    ],
                    [
                        'description' => 'Contenu de ' . $sectionData['titre'],
                        'ordre' => $sectionData['ordre'],
                    ]
                );

                // Add different types of content
                $contentTypes = [
                    [
                        'type' => TypeContenu::Video,
                        'titre' => 'Vidéo: ' . $sectionData['titre'],
                        'description' => 'Une vidéo pédagogique sur ' . $sectionData['titre'],
                        'duree' => rand(15, 60),
                    ],
                    [
                        'type' => TypeContenu::Texte,
                        'titre' => 'Notes: ' . $sectionData['titre'],
                        'description' => 'Notes de cours détaillées',
                        'duree' => 5,
                    ],
                    [
                        'type' => TypeContenu::PDF,
                        'titre' => 'Guide: ' . $sectionData['titre'],
                        'description' => 'Guide complet en PDF',
                        'duree' => 10,
                    ],
                ];

                foreach ($contentTypes as $ordre => $contentData) {
                    $contenu = Contenu::updateOrCreate(
                        [
                            'section_id' => $section->id,
                            'titre' => $contentData['titre'],
                        ],
                        [
                            'type' => $contentData['type'],
                            'description' => $contentData['description'],
                            'ordre' => $ordre + 1,
                            'duree' => $contentData['duree'],
                            'nombre_vues' => rand(20, 200),
                        ]
                    );

                    // Add specific content based on type
                    if ($contentData['type'] === TypeContenu::Video) {
                        ContenuVideo::updateOrCreate(
                            ['contenu_id' => $contenu->id],
                            [
                                'url' => 'https://example.com/video/' . rand(1000, 9999),
                                'duree' => $contentData['duree'],
                                'resolution' => '1080p',
                                'sous_titres' => true,
                            ]
                        );
                    } elseif ($contentData['type'] === TypeContenu::PDF) {
                        ContenuPdf::updateOrCreate(
                            ['contenu_id' => $contenu->id],
                            [
                                'url_fichier' => 'storage/pdfs/' . str()->slug($contentData['titre']) . '.pdf',
                                'nombre_pages' => rand(5, 50),
                                'taille_fichier' => rand(100, 5000),
                            ]
                        );
                    } elseif ($contentData['type'] === TypeContenu::Texte) {
                        ContenuTexte::updateOrCreate(
                            ['contenu_id' => $contenu->id],
                            [
                                'contenu_html' => '<h2>' . $contentData['titre'] . '</h2><p>Contenu textuel détaillé pour ' . $contentData['titre'] . '. ' .
                                    str_repeat('Lorem ipsum dolor sit amet, consectetur adipiscing elit. ', 3) . '</p>',
                                'est_riche' => true,
                            ]
                        );
                    }
                }
            }
        }

        $this->command->info('Courses seeded successfully!');
    }
}
