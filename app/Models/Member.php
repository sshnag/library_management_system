<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'membership_date',
        'status',
        'total_fines',
    ];
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
    public function fines()
    {
        return $this->hasMany(Fine::class);
    }
}
