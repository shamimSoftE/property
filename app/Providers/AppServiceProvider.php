<?php

namespace App\Providers;

use Carbon\Carbon;
use App\Models\Flat;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $viewShare['emptyMessage'] = 'No data';
        view()->share($viewShare);
    }

    // public function boot(): void
    // {
    //     $viewShare['emptyMessage'] = 'No data';
    //     view()->share($viewShare);

    //     view()->composer('admin.flat.index', function ($view) {
    //         $flats = Flat::with(['client', 'house', 'clientPayments'])->get();

    //         $flats->map(function ($flat) {
    //             $payments = $flat->clientPayments;

    //             $flat->totalPaidAmount = $payments->sum('pay_amount');

    //             // ✅ সবার শেষে payment করা month_id খুঁজে বের করা
    //             $latestPayment = $payments->sortByDesc('month_id')->first();

    //             if ($flat->client_id && $latestPayment) {
    //                 $latestMonth = $latestPayment->month_id;

    //                 // ✅ ঐ মাসে client কত টাকা pay করেছে
    //                 $latestMonthPaid = $payments
    //                     ->where('month_id', $latestMonth)
    //                     ->latest('pay_amount');

    //                 // ✅ ঐ মাসের due বের করা
    //                 $flat->dynamicDueAmount = max(($flat->total_amount ?? 0) - $latestMonthPaid, 0);
    //             } else {
    //                 // client নাই বা কোনো payment record নাই
    //                 $flat->dynamicDueAmount = $flat->total_amount ?? 0;
    //             }

    //             return $flat;
    //         });

    //         $view->with('flats', $flats);
    //     });

    // }
}
