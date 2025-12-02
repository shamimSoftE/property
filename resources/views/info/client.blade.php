@extends('layouts.app')
@section('panel')

    <div class="row mb-none-30">
        <div class="col-lg-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('flat.update', request()->id) }}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                        @csrf

                        <div class="row">
                            @if (isset($client) && $client != null)
                                <div class="col-lg-12 mb-3">
                                    <img src="{{ asset($client->nid_image) }}" class="img-thumbnail" alt="client" style="width:150px;">
                                </div>

                                <div class="info col-lg-12 mb-4">
                                    <p><strong>Client Name : </strong> {{ $client->title }}</p>
                                    <p><strong>Phone : </strong> {{ $client->phone }}</p>
                                    <p><strong>Address : </strong> {{ $client->address }}</p>
                                    <p><strong>Description : </strong> {!! $client->description !!}</p>
                                    <p><strong>Advance Amount : </strong> {{ $client->amount ?? 0 }} tk.</p>
                                </div>
                            @endif

                            @if (isset($payments) && $payments->count())
                                <div class="col-lg-12 mb-4">
                                    <h5 class="mb-3">Monthly Payment History</h5>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Month</th>
                                                <th>Paid Amount (tk)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($payments as $payment)
                                                <tr>
                                                    <td>{{ $payment->month->title ?? 'N/A' }}</td>
                                                    <td>{{ $payment->paid_amount }} tk</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">No payment history found.</p>
                            @endif


                        </div>

                    </form>
                </div>
            </div>
        </div>

    @endsection

    @push('breadcrumb-plugins')
        <a href="{{ route('flatinfo', $houseId) }}" class="btn btn-sm btn--primary box--shadow1 text--small"><i
                class="las la-angle-double-left"></i>@lang('Go Back')</a>
    @endpush


    @push('style')
        <style>
            .ck-placeholder {
                height: 190px !important;
            }
        </style>
    @endpush
