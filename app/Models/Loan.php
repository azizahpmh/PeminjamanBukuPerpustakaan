<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_code',
        'user_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'is_extended',
    ];

    protected $casts = [
        'borrow_date' => 'datetime',
        'due_date'    => 'datetime',
        'return_date' => 'datetime',
        'is_extended' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(LoanItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
