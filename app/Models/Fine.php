<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    protected $fillable = [
        'member_id',
        'amount',
        'date_issued',
        'status',
        'transaction_detail_id',
        'paid_date',
    ];
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
    public function transactionDetail()
    {
        return $this->belongsTo(TransactionDetail::class);
    }
}
