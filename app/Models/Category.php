<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'status'
    ];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // To get only active categories
    public function scopeActive(Builder $builder): Builder
    {
        return $builder->where('status', 1);
    }

    // To get the categories belonging to a user
    public function scopeForUser(Builder $builder, int $userId): Builder
    {
        return $builder->where('user_id', $userId);
    }

    public function getBadgeAttribute(): string
    {
        if ($this->status) {
            return '<span class="badge rounded-pill p-2 text-bg-success">Active</span>';
        }

        return '<span class="badge rounded-pill p-2 text-bg-danger">Inactive</span>';
    }
    
}
