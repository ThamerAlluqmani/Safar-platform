<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $with = ['author'];
    public function scopeFilter($query, array $filters){
        // post search
        $query->when($filters['search'] ?? false , fn ($query, $search) => $query
            ->where('title' , 'like' , '%' . $search . '%')
            ->orWhere('description' , 'like' , '%' . $search . '%'));

        // category filter
        $query->when($filters['category'] ?? false , fn ($query, $club) =>
        $query->whereHas('category', fn ($query) =>
        $query->where('shortcut' , $club)
        )
        );
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
