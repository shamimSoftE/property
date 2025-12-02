<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Flat extends Model
{
    public function statusBadge($status)
    {
        $html = '';
        if ($this->status == 1) {
            $html = '<span class="badge badge--success">' . trans('Active') . '</span>';
        } else {
            $html = '<span class="badge badge--warning">' . trans('Inactive') . '</span>';
        }

        return $html;
    }

    public function house()
    {
        return $this->belongsTo(House::class, 'house_id', 'id');
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class, 'floor_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id', 'id');
    }



    public function getDynamicDueAmountAttribute()
    {
        $currentMonth = Carbon::now()->format('Y-m');

        // Get total amount for current month
        $currentMonthDue = $this->clientPayments()
            ->whereYear('month_id', now()->year)
            ->whereMonth('month_id', now()->month)
            ->sum('due_amount');

        return $currentMonthDue;
    }

    public function getTotalPaidAmountAttribute()
    {
        return $this->clientPayments()->sum('pay_amount');
    }


    public function clientPayments()
    {
        return $this->hasMany(ClientPayment::class, 'flat_id');
    }
}
