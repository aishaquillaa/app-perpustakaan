<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Book extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'author', 'publisher', 'year', 'isbn', 'kategori_id', 'sampul'];
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }
}