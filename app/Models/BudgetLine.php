<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetLine extends Model
{
    protected $table = 'budget_lines';

    protected $fillable = ['line_name', 'set_amount', 'spent_amount', 'ministry', 'as_of', 'over', 'vestry_note'];

    protected $casts = ['set_amount' => 'decimal:2', 'spent_amount' => 'decimal:2', 'as_of' => 'date', 'over' => 'boolean'];
}
