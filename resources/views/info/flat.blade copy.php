@extends('layouts.app')
@section('panel')
    <div class="row gy-4">
        @if (isset($flats) && $flats != null)
            @foreach ($flats as $item)
                <div class="col-sm-4">
                    <div class="card prod-p-card background-pattern-white"
                        style="background-color: {{ $item->client_id != null ? ($item->dueAmount == 0 && $item->paidAmount == 0 ? 'red' : ($item->dueAmount > 0 ? 'red' : '#1ac35f')) : 'red' }}">
                        <div class="card-body">
                            <div class="row m-b-0">
                                <!-- English Section -->
                                <div class="col align-items-center">
                                    <h6 class="m-b-5 text-white">{{ $item->house?->title }}</h6>
                                    <h3 class="m-b-0 text-white">{{ $item->title }}</h3>
                                    <h6 class="m-b-0 text-white"><strong>Name: </strong> {{ $item->client?->title ?? '---' }}
                                    </h6>
                                    <h6 class="m-b-0 text-white"><strong>Phone: </strong>
                                        {{ $item->client?->phone ?? '---' }}</h6>
                                    <p class="mb-1 text-white"><strong>Paid: </strong> {{ $item->paidAmount }}</p>
                                    <p class="mb-3 text-white"><strong>Due: </strong> {{ $item->dueAmount }}</p>
                                </div>
                                <div class="col-auto w-100 d-flex justify-content-between">
                                    <a href="{{ route('clientinfo', $item->id) }}"
                                        class="text-white border border-white rounded-3 px-3 py-1">Client Info</a>
                                    <a href="#" class="text-white border border-white rounded-3 px-3 py-1"
                                        data-bs-toggle="{{ $item->client_id ? 'modal' : '' }}"
                                        data-bs-target="{{ $item->client_id ? '#exampleModal' : '' }}"
                                        onclick="paymentBtn(
                                            {{ $item->id }},
                                            {{ $item->client_id }},
                                            {{ $item->dueAmount }},
                                            {{ $item->paidAmount }},
                                            {{ $item->total_amount ?? $item->dueAmount }}
                                        )">
                                        Payment
                                    </a>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Payment Receive</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('client.payment.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="flat_id" id="flatId">
                            <input type="hidden" name="client_id" id="clientId">
                            <input type="hidden" name="transaction_type" value="cash-in">

                            <input type="hidden" name="other_amount" id="other_amount">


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
                                        @if (isset($bankaccounts))
                                            @foreach ($bankaccounts as $item)
                                                <option value="{{ $item->id }}">@lang($item->account_name)</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="month_id" class="font-weight-bold">@lang('Payment Paid Month')</label>
                                    <input type="date" name="month_id" id="month_id"
                                        value="{{ old('month_id', now()->toDateString()) }}" class="form-control">
                                </div>
                            </div>
                            <!-- Total Amount -->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="total_amount" class="font-weight-bold">@lang('Total Amount')</label>
                                    <input type="text" name="total_amount" id="total_amount" class="form-control"
                                        placeholder="0.00" readonly>
                                </div>
                            </div>
                            <!-- Paid Amount -->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="paid_amount" class="font-weight-bold">@lang('Paid Amount')</label>
                                    <input type="text" name="paid_amount" id="paid_amount" class="form-control"
                                        placeholder="0.00" readonly>
                                </div>
                            </div>
                            <!-- Due Amount -->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="due_amount" class="font-weight-bold">@lang('Due Amount')</label>
                                    <input type="text" name="due_amount" id="due_amount" class="form-control"
                                        placeholder="0.00" readonly>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="pay_amount" class="font-weight-bold">@lang('Pay Amount')</label>
                                    <input type="text" name="pay_amount" id="pay_amount" class="form-control"
                                        placeholder="0.00">
                                </div>
                            </div>
                            <!-- Description -->
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="description" class="font-weight-bold">@lang('Description')</label>
                                    <input type="text" name="description" id="description" class="form-control"
                                        placeholder="@lang('Description')">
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
@push('script')
    <script>
        function paymentBtn(flat_id, client_id, due_amount, paid_amount, total_amount) {
            const inputIds = [
                'flatId', 'clientId',
                'due_amount', 'paid_amount', 'total_amount', 'pay_amount'
            ];
            let missingElements = [];
            inputIds.forEach(id => {
                if (!document.getElementById(id)) {
                    missingElements.push(id);
                }
            });
            if (missingElements.length > 0) {
                console.error("Missing elements in DOM:", missingElements);
                return;
            }

            document.getElementById('flatId').value = flat_id;
            document.getElementById('clientId').value = client_id;

            const total = parseFloat(total_amount).toFixed(2);

            document.getElementById('total_amount').value = total;

            // Reset paid to 0 and due = total
            document.getElementById('paid_amount').value = (0).toFixed(2);
            document.getElementById('due_amount').value = total;
            document.getElementById('due_amount').dataset.original = total;
            document.getElementById('other_amount').value = total_amount;
            // Reset pay amount as well
            document.getElementById('pay_amount').value = '';

            document.getElementById('pay_amount').addEventListener('input', updateDueAmount);
        }


        function updateDueAmount() {
            const payAmount = parseFloat(document.getElementById('pay_amount').value) || 0;
            const originalDueAmount = parseFloat(document.getElementById('due_amount').dataset.original) || 0;
            const newDueAmount = originalDueAmount - payAmount;
            document.getElementById('due_amount').value = newDueAmount.toFixed(2);

            if (newDueAmount < 0) {
                alert("Pay Amount cannot be greater than Due Amount!");
                document.getElementById('pay_amount').value = originalDueAmount.toFixed(2);
                document.getElementById('due_amount').value = 0;
            }
            // Check if payAmount is negative
            if (payAmount < 0) {
                alert("Payment amount cannot be negative. Please enter a valid amount.");
                document.getElementById('pay_amount').value = 0;
                return;
            }
        }


        document.querySelector('form').addEventListener('submit', function(event) {
            const payAmountInput = document.getElementById('pay_amount');
            const dueAmountInput = document.getElementById('due_amount');
            const paidAmountInput = document.getElementById('paid_amount');

            if (!payAmountInput || !dueAmountInput || !paidAmountInput) {
                console.error("One or more input elements are missing in the DOM!");
                return;
            }

            const payAmount = parseFloat(payAmountInput.value) || 0;
            const dueAmount = parseFloat(dueAmountInput.value) || 0;
            // Update paid and due amounts
            const paidAmount = parseFloat(paidAmountInput.value) || 0;
            const newPaidAmount = paidAmount + payAmount;
            const newDueAmount = dueAmount - payAmount;
            paidAmountInput.value = newPaidAmount.toFixed(2);
            dueAmountInput.value = newDueAmount.toFixed(2);

            alert("Payment saved successfully!");
        });


    </script>
@endpush
