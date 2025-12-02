<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPayment extends Model
{
    protected $fillable = [
        'transaction_id',
        'date_time',
        'transaction_type',
        'transaction_by',
        'account_id',
        'flat_id',
        'client_id',
        'month_id',
        'amount',
        'other_amount',
        'paid_amount',
        'due_amount',
        'total_amount',
        'pay_amount',
        'description',
        'status'
    ];

    public function statusBadge($status){
        $html = '';
        if($this->status == 1){
            $html = '<span class="badge badge--success">'.trans('Active').'</span>';
        }else{
            $html = '<span class="badge badge--warning">'.trans('Inactive').'</span>';
        }

        return $html;
    }

    public function account()
    {
        return $this->belongsTo(BankAccount::class, 'account_id', 'id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id', 'id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }

    public function flat()
    {
        return $this->belongsTo(Flat::class, 'flat_id', 'id');
    }

    public function month()
    {
        return $this->belongsTo(Month::class, 'month_id', 'id');
    }

    

}
