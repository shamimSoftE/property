@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{route('bank.account.store')}}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                    @csrf
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="account_name" class="font-weight-bold">@lang('Account Name')</label>
                                <input type="text" name="account_name" id="account_name" value="{{old('account_name')}}" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="account_number" class="font-weight-bold">@lang('Account No.')</label>
                                <input type="text" name="account_number" id="account_number" value="{{old('account_number')}}" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="account_type" class="font-weight-bold">@lang('Account Type')</label>
                                <input type="text" name="account_type" id="account_type" value="{{old('account_type')}}" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="bank_name" class="font-weight-bold">@lang('Bank Name')</label>
                                <input type="text" name="bank_name" id="bank_name" value="{{old('bank_name')}}" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="branch_name" class="font-weight-bold">@lang('Branch Name')</label>
                                <input type="text" name="branch_name" id="branch_name" value="{{old('branch_name')}}" class="form-control" placeholder="" required>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="description" class="font-weight-bold">@lang('Description')</label>
                                <input type="text" name="description" id="description" value="{{old('description')}}" class="form-control" placeholder="" required>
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
<a href="{{route('bank.account.index')}}" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="las la-angle-double-left"></i>@lang('Go Back')</a>
@endpush


@push('style')
<style>
    .ck-placeholder{
        height: 190px !important;
    }
</style>
@endpush




