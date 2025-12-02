@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{route('bank.transaction.store')}}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                    @csrf
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="bank_tran_id" class="font-weight-bold">@lang('Transaction Id')</label>
                                <input type="text" name="bank_tran_id" id="bank_tran_id" value="{{old('bank_tran_id')}}" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="type" class="font-weight-bold">@lang('Transaction Type')</label>
                                <select id="type" class="form-control" name="transaction_type" required>
                                    <option value="deposit">@lang('Deposit')</option>
                                    <option value="withdraw">@lang('Withdraw')</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="type" class="font-weight-bold">@lang('Account')</label>
                                <select id="type" class="form-control" name="transaction_id" required>
                                    <option value="null">@lang('---Choose---')</option>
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
                                <label for="date_time" class="font-weight-bold">@lang('Date')</label>
                                <input type="date" name="date_time" id="date_time" value="{{old('date_time')}}" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="amount" class="font-weight-bold">@lang('Amount')</label>
                                <input type="text" name="amount" id="amount" value="{{old('amount')}}" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="description" class="font-weight-bold">@lang('Description')</label>
                                <input type="text" name="description" id="description" value="{{old('description')}}" class="form-control" placeholder="@lang('Description')" required>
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
    <a href="{{route('bank.transaction.index')}}" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="las la-angle-double-left"></i>@lang('Go Back')</a>
    @endpush


    @push('style')
    <style>
        .ck-placeholder {
            height: 190px !important;
        }
    </style>
    @endpush