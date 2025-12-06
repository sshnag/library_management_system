<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'member_id',
        'admin_id',
        'transaction_date',

    ];
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
