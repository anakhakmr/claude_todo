<?php

namespace Database\Seeders;

use App\Models\Todo;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder
{
    public function run(): void
    {
        $todos = [
            [
                'title'       => 'Review morning correspondence',
                'description' => 'Go through emails and flag anything requiring action today.',
                'category'    => 'work',
                'priority'    => 'high',
                'status'      => 'completed',
                'due_date'    => now()->subDays(1),
            ],
            [
                'title'       => 'Prepare quarterly report draft',
                'description' => 'Compile Q1 numbers and write the executive summary section.',
                'category'    => 'work',
                'priority'    => 'high',
                'status'      => 'in_progress',
                'due_date'    => now()->addDays(2),
            ],
            [
                'title'       => 'Evening walk in the park',
                'description' => 'At least 30 minutes to clear the head.',
                'category'    => 'health',
                'priority'    => 'medium',
                'status'      => 'pending',
                'due_date'    => now(),
            ],
            [
                'title'       => 'Call with the design team at 3pm',
                'description' => 'Review the new component library and align on spacing tokens.',
                'category'    => 'work',
                'priority'    => 'medium',
                'status'      => 'pending',
                'due_date'    => now()->addDays(1),
            ],
            [
                'title'       => 'Read 30 pages of current book',
                'description' => null,
                'category'    => 'personal',
                'priority'    => 'low',
                'status'      => 'pending',
                'due_date'    => now()->addDays(3),
            ],
            [
                'title'       => 'Finish chapter 4 of system design course',
                'description' => 'Cover load balancing and database sharding modules.',
                'category'    => 'study',
                'priority'    => 'high',
                'status'      => 'in_progress',
                'due_date'    => now()->addDays(4),
            ],
            [
                'title'       => 'Grocery run — weekly essentials',
                'description' => 'Fruits, vegetables, oats, eggs, and coffee.',
                'category'    => 'personal',
                'priority'    => 'medium',
                'status'      => 'pending',
                'due_date'    => now()->addDays(1),
            ],
            [
                'title'       => 'Morning yoga session',
                'description' => '20-minute flow to start the day.',
                'category'    => 'health',
                'priority'    => 'low',
                'status'      => 'completed',
                'due_date'    => now()->subDays(1),
            ],
            [
                'title'       => 'Update project roadmap in Notion',
                'description' => 'Add next sprint milestones and remove closed items.',
                'category'    => 'work',
                'priority'    => 'medium',
                'status'      => 'pending',
                'due_date'    => now()->addDays(5),
            ],
            [
                'title'       => 'Submit tax documents',
                'description' => 'Upload all receipts and complete the online form.',
                'category'    => 'other',
                'priority'    => 'high',
                'status'      => 'pending',
                'due_date'    => now()->subDays(2),
            ],
            [
                'title'       => 'Practice flashcards — French vocabulary',
                'description' => 'Target 50 new words using Anki.',
                'category'    => 'study',
                'priority'    => 'low',
                'status'      => 'completed',
                'due_date'    => now()->subDays(3),
            ],
            [
                'title'       => 'Schedule dentist appointment',
                'description' => null,
                'category'    => 'health',
                'priority'    => 'medium',
                'status'      => 'pending',
                'due_date'    => now()->addDays(7),
            ],
        ];

        foreach ($todos as $todo) {
            Todo::create($todo);
        }
    }
}
