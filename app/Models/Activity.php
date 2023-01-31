<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $with = ['author'];
    public function scopeFilter($query, array $filters){
        // activity search
        $query->when($filters['search'] ?? false , fn ($query, $search) => $query
                ->where('title' , 'like' , '%' . $search . '%')
                ->orWhere('description' , 'like' , '%' . $search . '%'));

        // club filter
        $query->when($filters['club'] ?? false , fn ($query, $club) =>
          $query->whereHas('club', fn ($query) =>
             $query->where('shortcut' , $club)
          )
        );


        // university filter
        $query->when($filters['university'] ?? false , fn ($query, $university) =>
            $query->whereHas('university', fn ($query) =>
             $query->where('shortcut' , $university)
            )
        );
    }
    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class , 'user_id');
    }
    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
