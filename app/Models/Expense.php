<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'user_id',
        'exp_name',
        'amount',
        'payment_mode',
        'details',
        'added_date',
        'bill_upload',
    ];

    protected $casts = [
        'added_date' => 'date',
        'amount' => 'decimal:2',    
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
