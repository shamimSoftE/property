@extends('layouts.app')
@section('panel')

    <div class="row mb-none-30">
        <div class="col-lg-12 mb-30">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('cash.transaction.update', $transaction->id) }}" method="POST"
                        enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-lg-2 mb-4">
                                <label class="fw-bold">@lang('Status')</label>
                                <label class="switch m-0">
                                    <input type="checkbox" class="toggle-switch" name="status"
                                        {{ $transaction->status ? 'checked' : null }}>
                                    <span class="slider round"></span>
                                </label>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="cash_tran_id" class="font-weight-bold">@lang('Transaction Id')</label>
                                    <input type="text" name="cash_tran_id" id="cash_tran_id" value="{{ $transactionId }}"
                                        class="form-control" placeholder="" readonly required>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="type" class="font-weight-bold">@lang('Transaction Type')</label>
                                    <select id="type" class="form-control" name="transaction_type" required>
                                        <option value="cash-in">@lang('Receive')</option>
                                        <option value="cash-out">@lang('Payment')</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="transaction_by" class="font-weight-bold">@lang('Payment Type')</label>
                                    <select id="transaction_by" class="form-control" name="transaction_by" required>
                                        <option value="cash">@lang('Cash')</option>
                                        <option value="bank">@lang('Bank')</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6" id="bank-selection" style="display: none;">
                                <div class="form-group">
                                    <label for="account_id" class="font-weight-bold">@lang('Bank')</label>
                                    <select id="account_id" class="form-control" name="account_id">
                                        <option value="0">@lang('---Choose---')</option>
                                        @if (isset($bankaccounts))
                                            @foreach ($bankaccounts as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $transaction->account_id == $item->id ? 'selected' : '' }}>
                                                    @lang($item->account_name)
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="house_id" class="font-weight-bold">@lang('House')</label>
                                    <select id="house_id" class="form-control" name="house_id">
                                        <option value="0">@lang('---Choose House---')</option>
                                        @if (isset($house))
                                            @foreach ($house as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $transaction->house_id == $item->id ? 'selected' : '' }}>
                                                    @lang($item->title)
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="type" class="font-weight-bold">@lang('Account')</label>
                                    <select id="type" class="form-control" name="transaction_id">
                                        <option value="0">@lang('---Choose---')</option>
                                        @if (isset($transactions))
                                            @foreach ($transactions as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $transaction->transaction_id == $item->id ? 'selected' : '' }}>
                                                    @lang($item->title)
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="date_time" class="font-weight-bold">@lang('Date')</label>
                                    <input type="date" name="date_time" id="date_time"
                                        value="{{ old('date_time', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                                        class="form-control" placeholder="" required>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="amount" class="font-weight-bold">@lang('Amount')</label>
                                    <input type="text" name="amount" id="amount" value="{{ $transaction->amount }}"
                                        class="form-control" placeholder="0.00" required>
                                </div>
                            </div>


                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="type" class="font-weight-bold">@lang('Description')</label>
                                    <input type="text" name="description" id="description"
                                        value="{{$transaction->description }}" class="form-control"
                                        placeholder="@lang('Description')">
                                </div>

                            </div>

                            <div class="col-lg-12 ">
                                <div class="form-group float-end">
                                    <button type="submit" class="btn btn--primary btn-block btn-lg">
                                        @lang('Update')</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @endsection

    @push('breadcrumb-plugins')
        <a href="{{ route('cash.transaction.index') }}" class="btn btn-sm btn--primary box--shadow1 text--small"><i
                class="las la-angle-double-left"></i>@lang('Go Back')</a>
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
            document.addEventListener('DOMContentLoaded', function() {
                const transactionBy = document.getElementById('transaction_by');
                const bankSelection = document.getElementById('bank-selection');

                function toggleBankSelection() {
                    if (transactionBy.value === 'bank') {
                        bankSelection.style.display = 'block';
                    } else {
                        bankSelection.style.display = 'none';
                    }
                }

                transactionBy.addEventListener('change', toggleBankSelection);
                toggleBankSelection(); // Initial check
            });
        </script>
    @endpush
