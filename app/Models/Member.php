<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Member extends Model
{
    use HasFactory;
    protected $fillable = ['nim', 'name', 'email', 'no_telp', 'alamat', 'status'];
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}