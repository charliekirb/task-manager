<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Create a demo user if none exists
        $user = User::firstOrCreate(
            ['email' => 'demo@taskflow.com'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );

        $tasks = [
            [
                'title'       => 'Design system architecture',
                'description' => 'Plan the overall system architecture for the new platform including database schema, API design, and microservices breakdown.',
                'status'      => 'done',
                'deadline'    => now()->subDays(5)->format('Y-m-d'),
            ],
            [
                'title'       => 'Implement user authentication',
                'description' => 'Set up Laravel Breeze for authentication including login, registration, and password reset.',
                'status'      => 'done',
                'deadline'    => now()->subDays(2)->format('Y-m-d'),
            ],
            [
                'title'       => 'Build task CRUD endpoints',
                'description' => 'Create all necessary controller methods and routes for task management.',
                'status'      => 'in_progress',
                'deadline'    => now()->addDays(2)->format('Y-m-d'),
            ],
            [
                'title'       => 'Write database migrations',
                'description' => 'Create migrations for tasks, audit logs tables with all indexes, stored procedures, triggers and views.',
                'status'      => 'in_progress',
                'deadline'    => now()->addDays(1)->format('Y-m-d'),
            ],
            [
                'title'       => 'Design Blade UI components',
                'description' => 'Build responsive Blade views for index, create, edit, show pages with professional blue theme.',
                'status'      => 'pending',
                'deadline'    => now()->addDays(4)->format('Y-m-d'),
            ],
            [
                'title'       => 'Write unit and feature tests',
                'description' => 'Cover all controller methods, stored procedures, and model relationships with PHPUnit tests.',
                'status'      => 'pending',
                'deadline'    => now()->addDays(7)->format('Y-m-d'),
            ],
            [
                'title'       => 'Setup CI/CD pipeline',
                'description' => 'Configure GitHub Actions for automated testing and deployment to production server.',
                'status'      => 'pending',
                'deadline'    => now()->addDays(10)->format('Y-m-d'),
            ],
            [
                'title'       => 'Overdue: Update API documentation',
                'description' => 'Document all REST API endpoints using Swagger/OpenAPI specification.',
                'status'      => 'pending',
                'deadline'    => now()->subDays(3)->format('Y-m-d'),
            ],
        ];

        foreach ($tasks as $taskData) {
            // Use stored procedure for each task
            DB::statement('CALL sp_create_task(?, ?, ?, ?, @task_id, @error)', [
                $user->id,
                $taskData['title'],
                $taskData['description'],
                $taskData['deadline'],
            ]);

            $result = DB::select('SELECT @task_id AS task_id, @error AS error')[0];

            // Update status if not pending (SP defaults to pending)
            if ($result->task_id && $taskData['status'] !== 'pending') {
                DB::statement('CALL sp_update_task(?, ?, ?, ?, ?, ?, @affected, @error)', [
                    $result->task_id,
                    $user->id,
                    $taskData['title'],
                    $taskData['description'],
                    $taskData['status'],
                    $taskData['deadline'],
                ]);
            }
        }

        $this->command->info('✅ TaskSeeder completed — ' . count($tasks) . ' tasks created for ' . $user->email);
    }
}