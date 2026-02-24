<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feature;   

class FeatureSeeder extends Seeder
{
    public function run()
    {
        Feature::create([
            'id' => '1',
            'name' => 'Model',
            'description' => 'Represents database tables and handles data logic using Eloquent ORM.'
        ]);

        Feature::create([
            'name' => 'View',
            'description' => 'Responsible for displaying the user interface using Blade templates.'
        ]);

        Feature::create([
            'name' => 'Controller',
            'description' => 'Handles application logic and processes user requests.'
        ]);

        Feature::create([
            'name' => 'Routes',
            'description' => 'Defines URL endpoints and maps them to controllers.'
        ]);

        Feature::create([
            'name' => 'Middleware',
            'description' => 'Filters HTTP requests entering the application.'
        ]);

        Feature::create([
            'name' => 'Blade Templates',
            'description' => 'Laravel’s templating engine for building dynamic views.'
        ]);

        Feature::create([
            'name' => 'Migrations',
            'description' => 'Version control system for database schema.'
        ]);

        Feature::create([
            'name' => 'Seeders',
            'description' => 'Used to insert sample or default data into the database.'
        ]);

        Feature::create([
            'name' => 'Database',
            'description' => 'Provides database connection and query building support.'
        ]);

        Feature::create([
            'name' => 'Eloquent ORM',
            'description' => 'Object Relational Mapping system for interacting with database records.'
        ]);
    }
}