<?php

namespace App\Models;

// ▼ この1行を追加する ▼
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Memo extends Model
{
    use HasFactory;

    
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    protected $fillable = ['content', 'category_id', 'user_id'];
}