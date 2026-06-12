<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $codingCategory = Category::where('slug', 'web-coding')->first();
        $cyberTag = Tag::where('slug', 'cybersecurity')->first();
        $laravelTag = Tag::where('slug', 'laravel')->first();
        $BladeTag = Tag::where('slug', 'laravel-blade')->first();
        $tailwindTag = Tag::where('slug', 'tailwindcss')->first();
        $mySqlTag = Tag::where('slug', 'mysql')->first();
        $crudTag = Tag::where('slug', 'crud')->first();
        $htmlTag = Tag::where('slug', 'html5')->first();
        $cssTag = Tag::where('slug', 'css3')->first();
        $javascriptTag = Tag::where('slug', 'javascript')->first();

        $title_en = "Game Library : Single Model CRUD";

        $post = Post::create([
            'category_id' => $codingCategory->id,
            'title_en' => $title_en,
            'slug' => Str::slug($title_en),
            'status' => 'published',
            'published_at' => now(),
            // Trilingual Content
            'content_en' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Part 1 - Creating the Application, Environmental Setup & Data Structure']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 1: Creating the Laravel Application', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'You can initialize your project according to the development environment you use:']]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Option A - With XAMPP (and the Laravel installer):', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Open your terminal and run:']
                                        ]
                                    ],
                                    [
                                        'type' => 'codeBlock',
                                        'attrs' => ['language' => 'php'],
                                        'content' => [['type' => 'text', 'text' => 'laravel new games']]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Option B - With Laravel Herd:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Open the Herd interface, navigate to the '],
                                            ['type' => 'text', 'text' => 'Sites', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' tab, then click on '],
                                            ['type' => 'text', 'text' => 'New app.', 'marks' => [['type' => 'bold']]]
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 2: Opening & Starting the Server', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Open the folder of your new project ('],
                            ['type' => 'text', 'text' => 'games', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ') in VS Code.']
                        ]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'If using XAMPP:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Open the VS Code integrated terminal and launch the development server with:']
                                        ]
                                    ],
                                    [
                                        'type' => 'codeBlock',
                                        'content' => [['type' => 'text', 'text' => 'php artisan serve']]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'If using Herd:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Simply click the application link provided in the Herd interface.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 3: Configuring the Database', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'At the root of your project, open the '],
                            ['type' => 'text', 'text' => '.env', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' file and update the database section with the following credentials:']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "DB_CONNECTION=mysql\nDB_HOST=127.0.0.1\nDB_PORT=3306\nDB_DATABASE=games-db\nDB_USERNAME=root\nDB_PASSWORD=root"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 4: Generating the MVC Architecture', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'To save time, generate all files necessary for the '],
                            ['type' => 'text', 'text' => 'Game', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' entity in one command:']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => 'php artisan make:model Game -a']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Note: The '],
                            ['type' => 'text', 'text' => '-a', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' (all) flag is a powerful shortcut that asks Laravel to simultaneously generate the Model, Migration file, Seeder, and associated Controller.']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 5: Defining the DB Schema', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Navigate to '],
                                            ['type' => 'text', 'text' => 'database/migrations/', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' and open the newly created '],
                                            ['type' => 'text', 'text' => '..._create_games_table.php', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' file.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Modify the '],
                                            ['type' => 'text', 'text' => 'up()', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' method to define your table columns:']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "Schema::create('games', function (Blueprint \$table) {\n    \$table->id();\n    \$table->string('name')->unique();\n    \$table->string('image')->nullable();\n    \$table->string('console');\n    \$table->integer('release_year');\n    \$table->boolean('is_online')->default(false);\n    \$table->timestamps();\n});"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 6: Setting up the Game Seeder', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'To insert test data into your database, open the '],
                            ['type' => 'text', 'text' => 'database/seeders/GameSeeder.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' file and add the following code:']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "use App\\Models\\Game;\n\npublic function run(): void\n{\n    Game::create([\n        'name' => \"Romance of the Three Kingdoms XIV\",\n        'console' => \"PC\",\n        'release_year' => 2020,\n        'is_online' => true,\n    ]);\n}"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 7: Registering the Main Seeder', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Laravel needs to be instructed to run your '],
                            ['type' => 'text', 'text' => 'GameSeeder', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '. Open the '],
                            ['type' => 'text', 'text' => 'database/seeders/DatabaseSeeder.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' file and update the '],
                            ['type' => 'text', 'text' => 'run()', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' method as follows:']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function run(): void\n{\n    \$this->call(GameSeeder::class);\n}"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 8: Running Migrations & Seeders', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'All that remains is to send this information to your MySQL database. In your terminal, run the following command:']]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => 'php artisan migrate --seed']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'If the terminal indicates that the database does not exist and asks if you would like to create it, answer '],
                            ['type' => 'text', 'text' => 'Yes', 'marks' => [['type' => 'bold']]],
                            ['type' => 'text', 'text' => '.']
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Understanding the Process']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Running this command performs two main operations in one step:']]
                    ],
                    [
                        'type' => 'orderedList',
                        'attrs' => ['start' => 1],
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Migrations:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It creates the tables in your database based on the schema definitions you have written in your migration files.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Seeding:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It executes the '],
                                            ['type' => 'text', 'text' => 'DatabaseSeeder', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ', which in turn triggers your '],
                                            ['type' => 'text', 'text' => 'GameSeeder', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ', populating your newly created tables with the test data you defined.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'If you need to reset the database later (wiping everything clean and re-running the seeders), use the following command in your terminal:']]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => 'php artisan migrate:refresh --seed']]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [
                            ['type' => 'text', 'text' => 'Important Note on '],
                            ['type' => 'text', 'text' => 'migrate:refresh', 'marks' => [['type' => 'code']]]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'This command is a powerful tool during development, but '],
                            ['type' => 'text', 'text' => 'use it with caution', 'marks' => [['type' => 'bold']]],
                            ['type' => 'text', 'text' => '. It performs the following actions in order:']
                        ]
                    ],
                    [
                        'type' => 'orderedList',
                        'attrs' => ['start' => 1],
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Rollback:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It rolls back all of your database migrations (dropping the tables).']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Migrate:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It re-runs all your migration files to recreate the tables from scratch.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Seed:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It executes your seeders to populate the fresh tables with your initial data.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Part 2 — Route Configuration and Data Security']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 1: Defining Routes (CRUD Operations)', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Routes determine how your application responds to different HTTP requests (URLs). Open the '],
                            ['type' => 'text', 'text' => 'routes/web.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' file to add the routes for your '],
                            ['type' => 'text', 'text' => 'Game', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' entity.']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'You can define each route manually to better understand the operations for Read, Create (Post), Update (Put), and Delete:']]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "use App\\Http\\Controllers\\GameController;\nuse Illuminate\\Support\\Facades\\Route;\n\n// READ: Display the list of games or a specific game\nRoute::get('/games', [GameController::class, 'index'])->name('games.index');\nRoute::get('/games/{game}', [GameController::class, 'show'])->name('games.show');\n\n// CREATE: Display the form and save the data (POST)\nRoute::get('/games/create', [GameController::class, 'create'])->name('games.create');\nRoute::post('/games', [GameController::class, 'store'])->name('games.store');\n\n// UPDATE: Display the edit form and update the data (PUT/PATCH)\nRoute::get('/games/{game}/edit', [GameController::class, 'edit'])->name('games.edit');\nRoute::put('/games/{game}', [GameController::class, 'update'])->name('games.update');\n\n// DELETE: Remove the data\nRoute::delete('/games/{game}', [GameController::class, 'destroy'])->name('games.destroy');"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Laravel Tip (Shortcut)']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Since you used the '],
                            ['type' => 'text', 'text' => '-a', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' flag in Part 1 to create a "Resource" controller, Laravel allows you to replace all the lines above with a single equivalent line:']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "Route::resource('games', GameController::class);"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 2: Model Configuration and Protection with $fillable', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Navigate to '],
                            ['type' => 'text', 'text' => 'app/Models/Game.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '. You must inform Laravel which database columns are permitted to be filled automatically.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "class Game extends Model\n{\n    protected \$fillable = [\n        'name', 'image', 'console', 'release_year', 'is_online'\n    ];\n}"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [
                            ['type' => 'text', 'text' => 'In brief: What is the purpose of '],
                            ['type' => 'text', 'text' => '$fillable', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '?']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'It acts as a security shield (a "whitelist").']]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Without ', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => '$fillable', 'marks' => [['type' => 'code'], ['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ':', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' A malicious user could potentially tamper with a request by adding extra fields to the form (e.g., adding '],
                                            ['type' => 'text', 'text' => 'is_admin = 1', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => '). By default, Laravel might attempt to save all data it receives, which could lead to unauthorized data changes.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'With ', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => '$fillable', 'marks' => [['type' => 'code'], ['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ':', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Laravel will '],
                                            ['type' => 'text', 'text' => 'only', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' accept the specific fields you have explicitly authorized. Any unexpected or unauthorized data sent in the request will be ignored. This ensures that users can only modify the fields you have intentionally exposed.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    // --- START OF PART 3 ---
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Part 3 — External Validation and Controller Implementation']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Before touching the controller, we will configure the validation rules in the request files that were generated in the '],
                            ['type' => 'text', 'text' => 'app/Http/Requests/', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' directory.']
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [
                            ['type' => 'text', 'text' => '3.1. Configuring Validation for Creation ('],
                            ['type' => 'text', 'text' => 'Store', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ')']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Open the '],
                            ['type' => 'text', 'text' => 'app/Http/Requests/StoreGameRequest.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' file. Remember to set the '],
                            ['type' => 'text', 'text' => 'authorize()', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' method to '],
                            ['type' => 'text', 'text' => 'true', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ', otherwise, the request will be blocked.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function authorize(): bool\n{\n    return true; // Set to 'true' to authorize the action\n}\n\npublic function rules(): array\n{\n    return [\n        'name' => 'required|string|max:255|unique:games',\n        'console' => 'required|string|max:255',\n        'release_year' => 'required|integer',\n        'image' => 'nullable|string',\n        'is_online' => 'boolean'\n    ];\n}"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [
                            ['type' => 'text', 'text' => '3.2. Configuring Validation for Update ('],
                            ['type' => 'text', 'text' => 'Update', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ')']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Open the '],
                            ['type' => 'text', 'text' => 'app/Http/Requests/UpdateGameRequest.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' file.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function authorize(): bool\n{\n    return true; // Set to 'true' to authorize the action\n}\n\npublic function rules(): array\n{\n    return [\n        // We ignore the current game's ID for the uniqueness rule\n        'name' => 'required|string|max:255|unique:games,name,' . \$this->game->id,\n        'console' => 'required|string|max:255',\n        'release_year' => 'required|integer',\n        'image' => 'nullable|string',\n        'is_online' => 'boolean'\n    ];\n}"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Note: Here, the unique rule for the name must ignore the ID of the game being edited; otherwise, Laravel will display an error if you submit the form without changing the name.', 'marks' => [['type' => 'italic']]]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => '3.3. Implementing the Controller']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Now, open your '],
                            ['type' => 'text', 'text' => 'app/Http/Controllers/GameController.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '. Thanks to Form Requests, your '],
                            ['type' => 'text', 'text' => 'store', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' and '],
                            ['type' => 'text', 'text' => 'update', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' methods become incredibly clean and concise. Laravel handles the data validation before even entering the method.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function index()\n{\n    \$games = Game::all();\n    return view('games.index', compact('games'));\n}"]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Role:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Display the complete list of all games.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Action:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It fetches all entries in the '],
                                            ['type' => 'text', 'text' => 'games', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' table ('],
                                            ['type' => 'text', 'text' => 'Game::all()', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ') and returns the '],
                                            ['type' => 'text', 'text' => 'games.index', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' view, passing the data via '],
                                            ['type' => 'text', 'text' => "compact('games')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => '.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function show(Game \$game)\n{\n    return view('games.show', compact('game'));\n}"]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Role:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Display details of a specific game.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Action:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Using the model passed as a parameter (Laravel\'s Route Model Binding automatically finds the game via its ID in the URL), it returns the '],
                                            ['type' => 'text', 'text' => 'games.show', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' view with that game\'s information.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function create()\n{\n    return view('games.create');\n}"]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Role:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Display the creation form.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Action:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It performs no database operations. Its only goal is to load and display the '],
                                            ['type' => 'text', 'text' => 'games.create', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' HTML view (the page where the user enters the new game\'s info).']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function store(StoreGameRequest \$request)\n{\n    // Data is already validated at this point\n    Game::create(\$request->validated());\n    return redirect()->route('games.index')->with('success', 'Game added successfully!');\n}"]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Role:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Save the new game to the database.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Action:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' This is the target of the '],
                                            ['type' => 'text', 'text' => 'create()', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' form. It receives the data, ensures it is valid (thanks to '],
                                            ['type' => 'text', 'text' => 'StoreGameRequest', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => '), creates the new row in the database, and redirects the user to the list ('],
                                            ['type' => 'text', 'text' => 'index', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ') with a success message.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function edit(Game \$game)\n{\n    return view('games.edit', compact('game'));\n}"]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Role:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Display the edit form.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Action:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Similar to '],
                                            ['type' => 'text', 'text' => 'create()', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ', but for an existing game. It loads the '],
                                            ['type' => 'text', 'text' => 'games.edit', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' view and sends the existing game\'s data to pre-fill the form fields.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function update(UpdateGameRequest \$request, Game \$game)\n{\n    // Data is already validated\n    \$game->update(\$request->validated());\n    return redirect()->route('games.index')->with('success', 'Game updated successfully!');\n}"]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Role:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Save changes to the database.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Action:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' This is the target of the '],
                                            ['type' => 'text', 'text' => 'edit()', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' form. It validates the new submitted data, updates the corresponding row in the database, and redirects the user to the list with a success message.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "public function destroy(Game \$game)\n{\n    \$game->delete();\n    return redirect()->route('games.index')->with('success', 'Game deleted successfully!');\n}"]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Role:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' Delete a game.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Action:', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ' It takes the game specified by the URL, permanently deletes it from the database ('],
                                            ['type' => 'text', 'text' => '\$game->delete()', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => '), and redirects the user to the main page with a confirmation message.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],

                    // --- START OF PART 4 ---
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Part 4 — Creating Views with Blade & TailwindCSS']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 1: Creating the Main Layout (The Template)', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'To avoid repeating the basic HTML boilerplate (head, body, menus) on every page, we will create a master layout file.']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Create a file at '],
                            ['type' => 'text', 'text' => 'resources/views/layout.blade.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' and add the following code:']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n    <title>Game Management</title>\n    <script src=\"https://cdn.tailwindcss.com\"></script>\n</head>\n<body class=\"bg-gray-100 text-gray-800\">\n\n    <nav class=\"bg-blue-600 p-4 text-white shadow-md\">\n        <div class=\"container mx-auto font-bold text-xl\">\n            <a href=\"{{ route('games.index') }}\">My Game Library</a>\n        </div>\n    </nav>\n\n    <main class=\"container mx-auto mt-8 p-4 bg-white shadow rounded-lg\">\n        @yield('content')\n    </main>\n\n</body>\n</html>"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Key Concepts in this Layout:', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => "@yield('content')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': This is a placeholder. It tells Laravel where the specific content from your individual pages (like the list of games or the edit form) should be injected when they extend this layout.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Tailwind CSS', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ': The '],
                                            ['type' => 'text', 'text' => '<script>', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' tag in the '],
                                            ['type' => 'text', 'text' => '<head>', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' loads Tailwind directly from the CDN, allowing you to use utility classes like '],
                                            ['type' => 'text', 'text' => 'bg-blue-600', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' or '],
                                            ['type' => 'text', 'text' => 'shadow-md', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' immediately to style your components.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 2: The Index View (List of Games)', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'First, ensure you have a '],
                            ['type' => 'text', 'text' => 'games', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' folder inside '],
                            ['type' => 'text', 'text' => 'resources/views/', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '. Then, create the file '],
                            ['type' => 'text', 'text' => 'resources/views/games/index.blade.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '.']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'This view inherits the layout we created in the previous step and iterates through your game data to display it in a table.']]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "@extends('layout')\n\n@section('content')\n    <div class=\"flex justify-between items-center mb-6\">\n        <h1 class=\"text-2xl font-bold\">List of Games</h1>\n        <a href=\"{{ route('games.create') }}\" class=\"bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded\">\n            + Add a Game\n        </a>\n    </div>\n\n    @if (session('success'))\n        <div class=\"bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4\">\n            {{ session('success') }}\n        </div>\n    @endif\n\n    <table class=\"min-w-full bg-white border\">\n        <thead>\n            <tr class=\"bg-gray-200 text-left\">\n                <th class=\"py-2 px-4 border-b\">Name</th>\n                <th class=\"py-2 px-4 border-b\">Console</th>\n                <th class=\"py-2 px-4 border-b\">Year</th>\n                <th class=\"py-2 px-4 border-b\">Actions</th>\n            </tr>\n        </thead>\n        <tbody>\n            @foreach (\$games as \$game)\n                <tr>\n                    <td class=\"py-2 px-4 border-b\">{{ \$game->name }}</td>\n                    <td class=\"py-2 px-4 border-b\">{{ \$game->console }}</td>\n                    <td class=\"py-2 px-4 border-b\">{{ \$game->release_year }}</td>\n                    <td class=\"py-2 px-4 border-b flex space-x-2\">\n                        <a href=\"{{ route('games.show', \$game) }}\" class=\"text-blue-500\">View</a>\n                        <a href=\"{{ route('games.edit', \$game) }}\" class=\"text-yellow-500\">Edit</a>\n                        <form action=\"{{ route('games.destroy', \$game) }}\" method=\"POST\" onsubmit=\"return confirm('Are you sure you want to delete this?');\">\n                            @csrf\n                            @method('DELETE')\n                            <button type=\"submit\" class=\"text-red-500\">Delete</button>\n                        </form>\n                    </td>\n                </tr>\n            @endforeach\n        </tbody>\n    </table>\n@endsection"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Key Elements of this View:', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => "@extends('layout')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Tells Laravel to wrap this code inside the '],
                                            ['type' => 'text', 'text' => 'layout.blade.php', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' template we created earlier.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => "@section('content')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Defines the specific block of code that will be injected into the '],
                                            ['type' => 'text', 'text' => "@yield('content')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' placeholder in your master layout.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => '@foreach (\$games as \$game)', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': This is the Blade directive that loops through the collection of games passed from your '],
                                            ['type' => 'text', 'text' => 'GameController', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' and generates a row for each one.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => "@method('DELETE')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Since HTML forms only support '],
                                            ['type' => 'text', 'text' => 'GET', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' and '],
                                            ['type' => 'text', 'text' => 'POST', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' methods, this directive tells Laravel to treat this specific form request as a '],
                                            ['type' => 'text', 'text' => 'DELETE', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' request, matching your route definition.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 3: The Create View (Add Form)', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Create the file '],
                            ['type' => 'text', 'text' => 'resources/views/games/create.blade.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '.']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Security Note:', 'marks' => [['type' => 'bold']]],
                            ['type' => 'text', 'text' => ' Notice the use of the '],
                            ['type' => 'text', 'text' => '@csrf', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' directive. It generates a unique token to protect the application against Cross-Site Request Forgery (CSRF) attacks.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "@extends('layout')\n\n@section('content')\n    <h1 class=\"text-2xl font-bold mb-6\">Add a New Game</h1>\n\n    <form action=\"{{ route('games.store') }}\" method=\"POST\" class=\"max-w-lg\">\n        @csrf\n        <div class=\"mb-4\">\n            <label class=\"block text-gray-700 text-sm font-bold mb-2\">Game Name</label>\n            <input type=\"text\" name=\"name\" class=\"border rounded w-full py-2 px-3\" value=\"{{ old('name') }}\" required>\n        </div>\n\n        <div class=\"mb-4\">\n            <label class=\"block text-gray-700 text-sm font-bold mb-2\">Console</label>\n            <input type=\"text\" name=\"console\" class=\"border rounded w-full py-2 px-3\" value=\"{{ old('console') }}\" required>\n        </div>\n\n        <div class=\"mb-4\">\n            <label class=\"block text-gray-700 text-sm font-bold mb-2\">Release Year</label>\n            <input type=\"number\" name=\"release_year\" class=\"border rounded w-full py-2 px-3\" value=\"{{ old('release_year') }}\" required>\n        </div>\n\n        <div class=\"mb-4\">\n            <label class=\"flex items-center\">\n                <input type=\"hidden\" name=\"is_online\" value=\"0\">\n                <input type=\"checkbox\" name=\"is_online\" value=\"1\" class=\"mr-2\" {{ old('is_online') ? 'checked' : '' }}>\n                <span class=\"text-gray-700 font-bold\">Online Multiplayer Mode?</span>\n            </label>\n        </div>\n\n        <button type=\"submit\" class=\"bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded\">\n            Save\n        </button>\n    </form>\n@endsection"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Key Features of this View:', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => '@csrf', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': As mentioned, this adds a hidden field to your form containing a token that Laravel verifies, preventing unauthorized third parties from submitting forms on behalf of your users.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => "old('field_name')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': This is a very useful helper that repopulates the input field with the data the user previously entered if validation fails. This prevents the user from having to re-type everything if they make a mistake.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Checkbox Logic', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ': By including a hidden input with the value '],
                                            ['type' => 'text', 'text' => '0', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' before the checkbox, we ensure that if the checkbox is left unchecked, the server still receives a '],
                                            ['type' => 'text', 'text' => '0', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' value for the '],
                                            ['type' => 'text', 'text' => 'is_online', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' field, avoiding potential null errors.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 4: The Edit View (Update Form)', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Create the file '],
                            ['type' => 'text', 'text' => 'resources/views/games/edit.blade.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '.']
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'In standard HTML, forms only support two actions: '],
                            ['type' => 'text', 'text' => 'GET', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' (read) and '],
                            ['type' => 'text', 'text' => 'POST', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' (send). They do not natively support '],
                            ['type' => 'text', 'text' => 'PUT', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' (update). To bypass this limitation, Laravel uses a technique called '],
                            ['type' => 'text', 'text' => 'Form Method Spoofing', 'marks' => [['type' => 'bold']]],
                            ['type' => 'text', 'text' => '. By adding '],
                            ['type' => 'text', 'text' => "@method('PUT')", 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ', we disguise our request as a standard '],
                            ['type' => 'text', 'text' => 'POST', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' request, but Laravel intercepts it and treats it as a true '],
                            ['type' => 'text', 'text' => 'PUT', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' update.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "@extends('layout')\n\n@section('content')\n    <h1 class=\"text-2xl font-bold mb-6\">Edit: {{ \$game->name }}</h1>\n\n    <form action=\"{{ route('games.update', \$game) }}\" method=\"POST\" class=\"max-w-lg\">\n        @csrf\n        @method('PUT')\n\n        <div class=\"mb-4\">\n            <label class=\"block text-gray-700 text-sm font-bold mb-2\">Game Name</label>\n            <input type=\"text\" name=\"name\" class=\"border rounded w-full py-2 px-3\" value=\"{{ old('name', \$game->name) }}\" required>\n        </div>\n\n        <div class=\"mb-4\">\n            <label class=\"block text-gray-700 text-sm font-bold mb-2\">Console</label>\n            <input type=\"text\" name=\"console\" class=\"border rounded w-full py-2 px-3\" value=\"{{ old('console', \$game->console) }}\" required>\n        </div>\n\n        <div class=\"mb-4\">\n            <label class=\"block text-gray-700 text-sm font-bold mb-2\">Release Year</label>\n            <input type=\"number\" name=\"release_year\" class=\"border rounded w-full py-2 px-3\" value=\"{{ old('release_year', \$game->release_year) }}\" required>\n        </div>\n\n        <div class=\"mb-4\">\n            <label class=\"flex items-center\">\n                <input type=\"hidden\" name=\"is_online\" value=\"0\">\n                <input type=\"checkbox\" name=\"is_online\" value=\"1\" class=\"mr-2\" {{ old('is_online', \$game->is_online) ? 'checked' : '' }}>\n                <span class=\"text-gray-700 font-bold\">Online Multiplayer Mode?</span>\n            </label>\n        </div>\n\n        <button type=\"submit\" class=\"bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded\">\n            Update\n        </button>\n    </form>\n@endsection"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Key Differences from the Create View:', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => "@method('PUT')", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ": This is essential for routing the form submission to your controller's "],
                                            ['type' => 'text', 'text' => 'update', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' method.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => "old('field', \$game->field)", 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Here, we use the '],
                                            ['type' => 'text', 'text' => 'old()', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => " helper with a second parameter. If validation fails (due to errors), it will show the user's last input; if the page is loaded normally, it will display the current data from the "],
                                            ['type' => 'text', 'text' => '\$game', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' object, ensuring the form is pre-filled correctly.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Step 5: The Show View (Element Details)', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Create the file '],
                            ['type' => 'text', 'text' => 'resources/views/games/show.blade.php', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => '. This page is dedicated to displaying detailed information in a read-only format.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'content' => [['type' => 'text', 'text' => "@extends('layout')\n\n@section('content')\n    <div class=\"max-w-lg mx-auto bg-gray-50 p-6 rounded-lg shadow-sm border\">\n        <h1 class=\"text-3xl font-bold mb-4\">{{ \$game->name }}</h1>\n        \n        <ul class=\"mb-6 space-y-2\">\n            <li><strong>Console:</strong> {{ \$game->console }}</li>\n            <li><strong>Release Year:</strong> {{ \$game->release_year }}</li>\n            <li><strong>Online:</strong> \n                @if(\$game->is_online)\n                    <span class=\"text-green-600 font-bold\">Yes</span>\n                @else\n                    <span class=\"text-red-600 font-bold\">No</span>\n                @endif\n            </li>\n        </ul>\n\n        <div class=\"flex space-x-4\">\n            <a href=\"{{ route('games.index') }}\" class=\"bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded\">\n                Back\n            </a>\n            <a href=\"{{ route('games.edit', \$game) }}\" class=\"bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded\">\n                Edit\n            </a>\n        </div>\n    </div>\n@endsection"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Key Logic in this View:', 'marks' => [['type' => 'bold']]]]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Conditional Display', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ': The '],
                                            ['type' => 'text', 'text' => '@if(\$game->is_online)', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' directive checks the boolean value of the '],
                                            ['type' => 'text', 'text' => 'is_online', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' attribute and outputs "Yes" or "No" accordingly, wrapped in specific Tailwind classes for visual feedback (green for true, red for false).']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'Read-Only Context', 'marks' => [['type' => 'bold']]],
                                            ['type' => 'text', 'text' => ': Unlike the '],
                                            ['type' => 'text', 'text' => 'create', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' or '],
                                            ['type' => 'text', 'text' => 'edit', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' views, there are no '],
                                            ['type' => 'text', 'text' => '<form>', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' elements or input fields here. It is strictly for presenting the record retrieved via Route Model Binding.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'blockquote',
                        'content' => [
                            [
                                'type' => 'paragraph',
                                'content' => [['type' => 'text', 'text' => 'You have now completed the core setup for your CRUD application! You have defined your routes, models, controller logic, validation rules, and all the necessary Blade views.']]
                            ]
                        ]
                    ]
                ]
            ],
            'thumbnail' => 'posts/thumbnails/01KGCZN31W7QHQG5J4YG82FD7C.png',
        ]);
        $post->tags()->attach([$laravelTag->id, $BladeTag->id, $tailwindTag->id, $mySqlTag->id, $crudTag->id]);



        $title_en_2 = "Scroll to Top Button with Tailwind CSS and JavaScript";
        $post2 = Post::create([
            'category_id' => $codingCategory->id,
            'title_en' => $title_en_2,
            'slug' => Str::slug($title_en_2),
            'status' => 'published',
            'content_en' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Building a Scroll to Top Button']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'A scroll-to-top button significantly improves the user experience on long webpages. Here is how to build a clean, responsive button using Tailwind CSS and vanilla JavaScript.']]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 1: Adding Tailwind CSS']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'First, ensure Tailwind CSS is loaded in your project. For a quick setup without a build process, you can use the official Tailwind v4 CDN script in the '],
                            ['type' => 'text', 'text' => '<head>', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' of your HTML document.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'html'],
                        'content' => [['type' => 'text', 'text' => '<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>']]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 2: The HTML Structure']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Next, we need a page long enough to scroll, and the button itself. We use a container with a minimum height of '],
                            ['type' => 'text', 'text' => '200vh', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' to simulate a long page. Place the button near the end of your '],
                            ['type' => 'text', 'text' => '<body>', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' tag.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'html'],
                        'content' => [['type' => 'text', 'text' => "\n<div class=\"min-h-[200vh]\"></div>\n\n\n<button id=\"scrollToTopBtn\" class=\"cursor-pointer fixed bottom-5 right-5 hidden bg-[#FF0000] text-white w-8 h-8 rounded-full shadow-lg hover:bg-red-600 transition duration-300\">\n    ↑\n</button>"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 3: Understanding the Tailwind Classes']]
                    ],
                    [
                        'type' => 'bulletList',
                        'content' => [
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'min-h-[200vh]', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Forces the body to be at least twice the height of the viewport, ensuring the browser\'s scrollbar appears.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'fixed bottom-5 right-5', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Positions the button securely at the bottom right corner of the screen, regardless of where the user scrolls.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'hidden', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Hides the button by default. We only want it visible after the user has started scrolling downwards.']
                                        ]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'listItem',
                                'content' => [
                                    [
                                        'type' => 'paragraph',
                                        'content' => [
                                            ['type' => 'text', 'text' => 'w-8 h-8 rounded-full bg-[#FF0000]', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ': Creates a perfect circle of a fixed size. Notice the use of square brackets '],
                                            ['type' => 'text', 'text' => '[#FF0000]', 'marks' => [['type' => 'code']]],
                                            ['type' => 'text', 'text' => ' which allows us to pass a custom, arbitrary hex color directly into Tailwind.']
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 4: The JavaScript Logic']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Finally, we need a small script to monitor the scroll position. It will reveal the button when the user scrolls past 200 pixels, and trigger a smooth scroll animation back to the top when clicked.']]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'javascript'],
                        'content' => [['type' => 'text', 'text' => "const scrollToTopBtn = document.getElementById(\"scrollToTopBtn\");\n\n// 1. Show the button when scrolled down 200px from the top\nwindow.onscroll = function() {\n    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {\n        scrollToTopBtn.classList.remove(\"hidden\");\n    } else {\n        scrollToTopBtn.classList.add(\"hidden\");\n    }\n};\n\n// 2. Scroll to top smoothly when clicked\nscrollToTopBtn.addEventListener(\"click\", function() {\n    window.scrollTo({\n        top: 0,\n        behavior: \"smooth\"\n    });\n});"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'That\'s it! You now have a fully functional, highly responsive scroll-to-top button styled with Tailwind CSS.', 'marks' => [['type' => 'bold']]]
                        ]
                    ]
                ]
            ],
            'published_at' => now(),
            'thumbnail' => 'posts/thumbnails/01KTVS6HJAQ1TPF4BCEH4ZD741.png',
        ]);
        $post2->tags()->attach([$cssTag->id, $htmlTag->id, $tailwindTag->id, $javascriptTag->id]);



        $title_en_3 = "Building a responsive navbar";
        $post3 = Post::create([
            'category_id' => $codingCategory->id,
            'title_en' => $title_en_3,
            'slug' => Str::slug($title_en_3),
            'status' => 'published',
            'content_en' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Building a Responsive Navbar with HTML5, CSS3 & JavaScript']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'A responsive navigation bar is the backbone of any modern website. In this tutorial, we will build a sleek, mobile-friendly navbar with a dedicated hamburger menu for opening and a close button for hiding the menu on smaller screens.']]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 1: The HTML5 Structure']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'We will start by defining the semantic '],
                            ['type' => 'text', 'text' => '<nav>', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' container. This includes our logo, the navigation links, a close icon inside the menu, and the hamburger icon outside of it.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'html'],
                        'content' => [['type' => 'text', 'text' => "<nav class=\"navbar\">\n    \n    <div class=\"logo\">DHAD Hackers</div>\n\n    \n    <ul class=\"nav-links\">\n        <li class=\"close-btn\" id=\"closeBtn\">&times;</li>\n        <li><a href=\"#\">Home</a></li>\n        <li><a href=\"#\">CTFs</a></li>\n        <li><a href=\"#\">Academy</a></li>\n        <li><a href=\"#\">Contact</a></li>\n    </ul>\n\n    \n    <div class=\"burger\" id=\"burgerBtn\">\n        &#9776;\n    </div>\n</nav>"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 2: Styling with CSS3']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Now, we apply CSS to position the elements using Flexbox. We will also use media queries to hide the standard menu on mobile devices and transform it into a sliding side-drawer.']]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'css'],
                        'content' => [['type' => 'text', 'text' => "/* Reset & Base Styles */\n* {\n    margin: 0;\n    padding: 0;\n    box-sizing: border-box;\n}\n\nbody {\n    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;\n}\n\n/* Desktop Navbar */\n.navbar {\n    display: flex;\n    justify-content: space-between;\n    align-items: center;\n    background-color: #1a1a1a;\n    color: #ffffff;\n    padding: 15px 30px;\n}\n\n.logo {\n    font-size: 24px;\n    font-weight: bold;\n    letter-spacing: 2px;\n    color: #FF0000;\n}\n\n.nav-links {\n    list-style: none;\n    display: flex;\n    gap: 25px;\n}\n\n.nav-links a {\n    color: #ffffff;\n    text-decoration: none;\n    transition: color 0.3s ease;\n}\n\n.nav-links a:hover {\n    color: #00ffcc;\n}\n\n/* Hide mobile controls on desktop */\n.burger, .close-btn {\n    display: none;\n    cursor: pointer;\n    font-size: 28px;\n}\n\n/* Mobile Responsive Styles */\n@media (max-width: 768px) {\n    /* Convert menu to a side drawer */\n    .nav-links {\n        position: fixed;\n        top: 0;\n        right: -100%; /* Hide off-screen by default */\n        height: 100vh;\n        width: 250px;\n        background-color: #111111;\n        flex-direction: column;\n        padding: 60px 20px;\n        transition: right 0.4s ease-in-out;\n        z-index: 999;\n    }\n\n    /* The class we will trigger with JS to show the menu */\n    .nav-links.active {\n        right: 0;\n    }\n\n    /* Show mobile controls */\n    .burger {\n        display: block;\n    }\n\n    .close-btn {\n        display: block;\n        position: absolute;\n        top: 15px;\n        right: 25px;\n        color: #ffffff;\n    }\n\n    .close-btn:hover {\n        color: #ff3333;\n    }\n}"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 3: Vanilla JavaScript Interaction']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Finally, we need a lightweight JavaScript snippet to listen for click events on our burger icon and our close button. When clicked, we simply add or remove the active class.']]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'javascript'],
                        'content' => [['type' => 'text', 'text' => "const burgerBtn = document.getElementById('burgerBtn');\nconst closeBtn = document.getElementById('closeBtn');\nconst navLinks = document.querySelector('.nav-links');\n\n// 1. Listen for click on the Burger Icon to OPEN the menu\nburgerBtn.addEventListener('click', () => {\n    navLinks.classList.add('active');\n});\n\n// 2. Listen for click on the 'X' Icon to CLOSE the menu\ncloseBtn.addEventListener('click', () => {\n    navLinks.classList.remove('active');\n});"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'And there you have it! You have successfully built a robust, responsive navigation bar from scratch.', 'marks' => [['type' => 'bold']]]
                        ]
                    ]
                ]
            ],
            'published_at' => now(),
            'thumbnail' => 'posts/thumbnails/01KTW1M0GWCHZHRBGKEMPPFBHQ.png',
        ]);
        $post3->tags()->attach([$cssTag->id, $htmlTag->id, $javascriptTag->id]);



        $title_en_4 = "Using Fontawesome";
        $post4 = Post::create([
            'category_id' => $codingCategory->id,
            'title_en' => $title_en_4,
            'slug' => Str::slug($title_en_4),
            'status' => 'published',
            'content_en' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Getting Started with Font Awesome Icons']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Font Awesome is the web\'s most popular icon set and toolkit. Adding scalable vector icons to your project is incredibly simple, and because they are treated as text fonts, they can be styled easily with CSS.']]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 1: Include the Font Awesome CDN']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'The fastest way to get started without downloading any files is by including the free Font Awesome CDN link inside the '],
                            ['type' => 'text', 'text' => '<head>', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' of your HTML document.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'html'],
                        'content' => [['type' => 'text', 'text' => '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">']]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 2: Add an Icon to Your HTML']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'To use an icon, place an '],
                            ['type' => 'text', 'text' => '<i>', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' tag in your HTML. The '],
                            ['type' => 'text', 'text' => 'fa-solid', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' class dictates the style (solid, regular, light), and the second class selects the specific icon.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'html'],
                        'content' => [['type' => 'text', 'text' => "\n<i class=\"fa-solid fa-user\"></i>\n\n\n<i class=\"fa-solid fa-user-secret dhad-icon\"></i>\n\n\n<i class=\"fa-solid fa-terminal dhad-icon\"></i>"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 3: Styling with the DHAD Hackers Brand Color']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Because Font Awesome icons behave like text, we can use standard CSS properties like '],
                            ['type' => 'text', 'text' => 'color', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' and '],
                            ['type' => 'text', 'text' => 'font-size', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' to customize them. Here, we will apply the signature DHAD Hackers red ('],
                            ['type' => 'text', 'text' => '#ff0000', 'marks' => [['type' => 'code'], ['type' => 'bold']]],
                            ['type' => 'text', 'text' => ') and add a smooth zoom effect on hover.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'css'],
                        'content' => [['type' => 'text', 'text' => ".dhad-icon {\n    color: #ff0000;\n    font-size: 48px; /* Make the icon larger */\n    transition: transform 0.3s ease, text-shadow 0.3s ease;\n}\n\n.dhad-icon:hover {\n    transform: scale(1.2);\n    text-shadow: 0px 0px 10px rgba(255, 0, 0, 0.5); /* Add a glowing red effect */\n}"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'You can now drop these customized icons into your navigation menus, buttons, or feature highlights to give your interface a distinct, professional look!', 'marks' => [['type' => 'bold']]]
                        ]
                    ]
                ]
            ],
            'published_at' => now(),
            'thumbnail' => 'posts/thumbnails/01KTW3GWB6GZB3MXS164082DQ7.png',
        ]);
        $post4->tags()->attach([$cssTag->id, $htmlTag->id, $javascriptTag->id]);



        $title_en_5 = "Smooth Circle Cursor Follower";
        $post5 = Post::create([
            'category_id' => $codingCategory->id,
            'title_en' => $title_en_5,
            'slug' => Str::slug($title_en_5),
            'status' => 'published',
            'content_en' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Creating a Smooth Circle Cursor Follower']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [['type' => 'text', 'text' => 'Adding a custom cursor effect is a fantastic way to make your portfolio or academy site feel highly interactive and modern. In this tutorial, we will create a sleek, hollow circle that smoothly follows your mouse pointer without replacing the default cursor.']]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 1: The HTML Element']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'The HTML for this effect is incredibly simple. All we need is a single empty '],
                            ['type' => 'text', 'text' => '<div>', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' placed anywhere inside your '],
                            ['type' => 'text', 'text' => '<body>', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' tag.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'html'],
                        'content' => [['type' => 'text', 'text' => "\n<div class=\"cursor-circle\" id=\"cursorCircle\"></div>"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 2: The CSS Styling & Smoothness']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'We need to make this div a perfect circle and fix it to the screen. Crucially, we must add '],
                            ['type' => 'text', 'text' => 'pointer-events: none', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' so the circle does not block you from clicking links or buttons underneath it. We will also use a CSS transition to create the smooth "lag" effect.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'css'],
                        'content' => [['type' => 'text', 'text' => ".cursor-circle {\n    width: 40px;\n    height: 40px;\n    border: 2px solid #ff0000; /* DHAD Hackers Red */\n    border-radius: 50%;\n    position: fixed;\n    top: 0;\n    left: 0;\n    \n    /* Centers the circle exactly over the tip of the mouse */\n    transform: translate(-50%, -50%);\n    \n    /* Ensures the circle doesn't interfere with clicking */\n    pointer-events: none;\n    z-index: 9999;\n    \n    /* This transition creates the smooth following animation */\n    transition: top 0.1s ease-out, left 0.1s ease-out;\n}"]]
                    ],
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 3],
                        'content' => [['type' => 'text', 'text' => 'Step 3: The JavaScript Logic']]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Finally, we use JavaScript to listen to the '],
                            ['type' => 'text', 'text' => 'mousemove', 'marks' => [['type' => 'code']]],
                            ['type' => 'text', 'text' => ' event on the document. Every time the mouse moves, we grab its X and Y coordinates and update the circle\'s position.']
                        ]
                    ],
                    [
                        'type' => 'codeBlock',
                        'attrs' => ['language' => 'javascript'],
                        'content' => [['type' => 'text', 'text' => "const cursorCircle = document.getElementById('cursorCircle');\n\ndocument.addEventListener('mousemove', (e) => {\n    // e.clientX and e.clientY get the current mouse coordinates\n    cursorCircle.style.left = e.clientX + 'px';\n    cursorCircle.style.top = e.clientY + 'px';\n});"]]
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'And that\'s it! Because we added the transition in CSS, the JavaScript will instantly update the coordinates, but the CSS will force the circle to smoothly glide to that new location, creating a beautiful follower effect.', 'marks' => [['type' => 'bold']]]
                        ]
                    ]
                ]
            ],
            'published_at' => now(),
            'thumbnail' => 'posts/thumbnails/01KTW1M0GWCHZHRHFDEMPPFBHQ.png',
        ]);
        $post5->tags()->attach([$cssTag->id, $htmlTag->id, $javascriptTag->id]);

    }
}
