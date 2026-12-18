<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    // To get expenses belonging to a user
    public function scopeForUser(Builder $builder , int $userId): Builder
    {
        return $builder->where('expenses.user_id' , $userId);
    }

    // To get expenses for particular month and year
    public function scopeInMonth(Builder $builder , int $month , int $year): Builder
    {
        return $builder->whereMonth('expenses.added_date' , $month)
                       ->whereYear('expenses.added_date' , $year);
    }

    // To get expenses for a particular year
    public function scopeInYear(Builder $builder , int $year): Builder
    {
        return $builder->whereYear('expenses.added_date' , $year);
    }

    // To get expense for a particular date
    public function scopeOnDate(Builder $builder , $date): Builder
    {
        return $builder->whereDate('expenses.added_date' , $date);
    }

    // To get expenses for a particular payment mode
    public function scopePaymentMode(Builder $builder , string $mode): Builder
    {
        return $builder->where('expenses.payment_mode' , $mode);
    }

    public function getBadgeAttribute(): string
    {
        return '<span class="badge rounded-pill p-2 text-bg-primary">Inactive</span>';
    }
}
