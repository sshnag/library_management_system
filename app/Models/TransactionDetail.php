<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'book_id',
        'issue_date',
        'due_date',
        'return_date',
        'fine_amount',
    ];
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);

    }
    public function fine()
    {
        return $this->belongsTo(Fine::class);
    }
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
