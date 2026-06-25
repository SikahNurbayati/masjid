<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    public const SCOPE_MASJID = 'masjid';

    public const SCOPE_CONSTRUCTION = 'construction';

    protected $fillable = [
        'title',
        'amount',
        'expense_date',
        'notes',
        'scope',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }
}
