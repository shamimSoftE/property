@extends('layouts.app')
@section('panel')

<div class="row mb-none-30">
    <div class="col-lg-12 mb-30">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('client.payment.update',$record?->id) }}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                    @csrf
                    <input type="hidden" name="house_id" value="{{ $record?->house_id }}">
                    <div class="row">
                        <input type="hidden" name="flat_id" id="flatId" value="{{ old('flat_id', $record?->flat_id ?? '') }}">
                        <input type="hidden" name="client_id" id="clientId" value="{{ old('client_id', $record?->client_id ?? '') }}">
                        <input type="hidden" name="transaction_type" value="{{ old('transaction_type', $record?->transaction_type ?? '') }}">


                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="transaction_by" class="font-weight-bold">@lang('Payment Type')</label>
                                <select id="transaction_by" class="form-control" name="transaction_by">
                                    <option value="cash" {{ old('transaction_by', $record?->transaction_by ?? '') == 'cash' ? 'selected' : '' }}>
                                        @lang('Cash')
                                    </option>
                                    <option value="bank" {{ old('transaction_by', $record?->transaction_by ?? '') == 'bank' ? 'selected' : '' }}>
                                        @lang('Bank')
                                    </option>
                                </select>
                            </div>

                        </div>
                        <div class="col-lg-6" id="bank-selection" style="display: none;">
                            <div class="form-group">
                                <label for="account_id" class="font-weight-bold">@lang('Bank')</label>
                                <select id="account_id" class="form-control" name="account_id">
                                    <option value="">@lang('---Choose---')</option>
                                    @if (isset($bankaccounts))
                                    @foreach ($bankaccounts as $item)
                                    <option value="{{ $item->id }}"
                                        {{ (old('account_id', $record?->account_id ?? '') == $item->id) ? 'selected' : '' }}>
                                        @lang($item->account_name)
                                    </option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="month_id" class="font-weight-bold">@lang('Payment Paid Month')</label>
                                <select id="month_id" class="form-control" name="month_id">
                                    <option value="">@lang('---Choose---')</option>
                                    @if (isset($months))
                                    @foreach ($months as $item)
                                    <option value="{{ $item->id }}"
                                        {{ (old('month_id', $record?->month_id ?? '') == $item->id) ? 'selected' : '' }}>
                                        @lang($item->title), @lang($item->year)
                                    </option>
                                    @endforeach
                                    @endif
                                </select>

                            </div>
                        </div>
                        <!-- Total Amount -->
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="total_amount" class="font-weight-bold">@lang('Total Amount')</label>
                                <input type="text" name="total_amount" id="total_amount" class="form-control"
                                    value="{{ old('total_amount',$record?->total_amount) }}" placeholder="0.00" readonly>
                            </div>
                        </div>

                        <!-- Due Amount -->
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="due_amount" class="font-weight-bold">@lang('Due Amount')</label>
                                <input type="text" name="due_amount" id="due_amount" class="form-control"
                                    value="{{ old('due_amount',$record?->due_amount) }}" placeholder="0.00" readonly>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="pay_amount" class="font-weight-bold">@lang('Pay Amount')</label>
                                <input type="text" name="pay_amount" id="pay_amount" class="form-control"
                                    value="{{ old('pay_amount',$record?->pay_amount) }}" placeholder="0.00">
                            </div>
                        </div>
                        <!-- Description -->
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="description" class="font-weight-bold">@lang('Note')</label>
                                <input type="text" name="description" id="description" class="form-control"
                                    value="{{ old('description',$record?->description) }}" placeholder="@lang('Description')">
                            </div>
                        </div>
                        <!-- Submit Button -->
                        <div class="col-lg-12">
                            <div class="form-group">
                                <button type="submit"
                                    class="btn btn--primary btn-block btn-lg">@lang('Payment Save')</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<a href="{{route('flat.index')}}" class="btn btn-sm btn--primary box--shadow1 text--small"><i class="las la-angle-double-left"></i>@lang('Go Back')</a>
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
document.addEventListener('DOMContentLoaded', function () {
    const payInput = document.getElementById('pay_amount');
    const dueInput = document.getElementById('due_amount');
    const totalInput = document.getElementById('total_amount');

    if (!payInput || !dueInput) return;

    payInput.addEventListener('input', updateDueAmount);

    function updateDueAmount() {
        const totalAmount = parseFloat(totalInput.value) || 0;
        const payAmount = parseFloat(payInput.value) || 0;
        const newDue = totalAmount - payAmount;
        
        if (payAmount < 0) {
            alert("Payment amount cannot be negative!");
            payInput.value = 0;
            return;
        }


        dueInput.value = newDue.toFixed(2);
    }
});

</script>
@endpush