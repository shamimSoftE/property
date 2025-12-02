@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{route('client.payment.store')}}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                    @csrf
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="transaction_type" class="font-weight-bold">@lang('Transaction Type')</label>
                                <select id="transaction_type" class="form-control" name="transaction_type">
                                    <option value="cash-in">@lang('Receive')</option>
                                    <option value="cash-out">@lang('Payment')</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="transaction_by" class="font-weight-bold">@lang('Payment Type')</label>
                                <select id="transaction_by" class="form-control" name="transaction_by">
                                    <option value="cash">@lang('Cash')</option>
                                    <option value="bank">@lang('Bank')</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6" id="bank-selection" style="display: none;">
                            <div class="form-group">
                                <label for="account_id" class="font-weight-bold">@lang('Bank')</label>
                                <select id="account_id" class="form-control" name="account_id">
                                    <option value="">@lang('---Choose---')</option>
                                    @if(isset($bankaccounts))
                                    @foreach($bankaccounts as $item)
                                    <option value="{{$item->id}}">@lang($item->account_name)</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="transaction_id" class="font-weight-bold">@lang('Account')</label>
                                <select id="transaction_id" class="form-control" name="transaction_id">
                                    <option value="">@lang('---Choose---')</option>
                                    @if(isset($transactions))
                                    @foreach($transactions as $item)
                                    <option value="{{$item->id}}">@lang($item->title)</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="client_id" class="font-weight-bold">@lang('Client Name')</label>
                                <select id="client_id" class="form-control" name="client_id">
                                    <option value="">@lang('---Choose---')</option>
                                    @if(isset($clients))
                                    @foreach($clients as $item)
                                    <option value="{{$item->id}}">@lang($item->title)</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="date_time" class="font-weight-bold">@lang('Date')</label>
                                <input type="date" name="date_time" id="date_time" value="{{old('date_time')}}" class="form-control" placeholder="">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="amount" class="font-weight-bold">@lang('Amount')</label>
                                <input type="text" name="amount" id="amount" value="{{old('amount')}}" class="form-control" placeholder="0.00">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="description" class="font-weight-bold">@lang('Description')</label>
                                <input type="text" name="description" id="description" value="{{old('description')}}" class="form-control" placeholder="@lang('Description')">
                            </div>
                        </div>

                        <div class="col-lg-12 ">
                            <div class="form-group float-end">
                                <button type="submit" class="btn btn--primary btn-block btn-lg"> @lang('Create')</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>

    @endsection

    @push('breadcrumb-plugins')
    <a href="{{route('client.payment.index')}}" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="las la-angle-double-left"></i>@lang('Go Back')</a>
    @endpush


    @push('style')
    <style>
        .ck-placeholder {
            height: 190px !important;
        }
    </style>
    @endpush


    @push('script')
    <script>
        document.getElementById('transaction_by').addEventListener('change', function() {
            const bankSelection = document.getElementById('bank-selection');
            if (this.value === 'bank') {
                bankSelection.style.display = 'block';
            } else {
                bankSelection.style.display = 'none';
            }
        });
    </script>
    @endpush