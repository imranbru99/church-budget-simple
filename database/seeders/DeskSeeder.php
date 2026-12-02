<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\BudgetLine::query()->updateOrCreate(
            ['line_name' => 'Line 1'],
            [
                'line_name' => 'Line 1',
                'set_amount' => 18.50,
                'spent_amount' => 18.50,
                'ministry' => 'Ministry 1',
                'as_of' => '2026-12-02',
                'over' => true,
                'vestry_note' => 'Notes for vestry note on record 1.'
            ]
        );
        \App\Models\BudgetLine::query()->updateOrCreate(
            ['line_name' => 'Line 2'],
            [
                'line_name' => 'Line 2',
                'set_amount' => 36.50,
                'spent_amount' => 36.50,
                'ministry' => 'Ministry 2',
                'as_of' => '2026-12-03',
                'over' => false,
                'vestry_note' => 'Notes for vestry note on record 2.'
            ]
        );
        \App\Models\BudgetLine::query()->updateOrCreate(
            ['line_name' => 'Line 3'],
            [
                'line_name' => 'Line 3',
                'set_amount' => 54.50,
                'spent_amount' => 54.50,
                'ministry' => 'Ministry 3',
                'as_of' => '2026-12-04',
                'over' => true,
                'vestry_note' => 'Notes for vestry note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Stewardbox Ministry',
                'reach' => 'desk1@church-budget-simple.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Stewardbox Ministry',
                'reach' => 'desk2@church-budget-simple.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Stewardbox Ministry',
                'reach' => 'desk3@church-budget-simple.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
