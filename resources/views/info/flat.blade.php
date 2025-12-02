@extends('layouts.app')
@section('panel')
    <div class="row gy-4">
        @if (isset($flats) && $flats != null)
            @foreach ($flats as $item)
                <div class="col-sm-4">
                    <div class="card prod-p-card background-pattern-white" style="background-color: #1ac35f">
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
                                </div>
                                <div class="col-auto w-100 d-flex justify-content-between">
                                    <a href="{{ route('clientinfo', $item->id) }}"
                                        class="text-white border border-white rounded-3 px-3 py-1">Client Info</a>
                                    <a href="#" class="text-white border border-white rounded-3 px-3 py-1"
                                        @if ($item->paidThisMonth != $item->total_amount) data-bs-toggle="modal"
                                        data-bs-target="#exampleModal"
                                        onclick="paymentBtn(
                                            {{ $item->id ?? 0 }},
                                            {{ $item->client_id ?? 0 }},
                                            {{ $item->dynamicDueAmount ?? 0 }},
                                            {{ $item->total_amount ?? ($item->dynamicDueAmount ?? 0) }}
                                        )" @endif>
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
                    <form action="{{ route('client.payment.store') }}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                        @csrf
                        <input type="hidden" name="house_id" value="{{ request()->id }}">
                        <div class="row">
                            <input type="hidden" name="flat_id" id="flatId">
                            <input type="hidden" name="client_id" id="clientId">
                            <input type="hidden" name="transaction_type" value="cash-in">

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
                                    <select id="month_id" class="form-control" name="month_id">
                                        <option value="">@lang('---Choose---')</option>
                                        @if (isset($months))
                                            @foreach ($months as $item)
                                                <option value="{{ $item->id }}">@lang($item->title), @lang($item->year)</option>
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
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="description" class="font-weight-bold">@lang('Note')</label>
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
        function paymentBtn(flat_id, client_id, due_amount, total_amount) {
            // Set the form values
            document.getElementById('flatId').value = flat_id;
            document.getElementById('clientId').value = client_id;

            // Calculate amounts
            const total = parseFloat(total_amount || 0);
            const due = parseFloat(due_amount || total);

            // Set the form fields
            document.getElementById('total_amount').value = total.toFixed(2);
            document.getElementById('due_amount').value = due.toFixed(2);
            document.getElementById('due_amount').dataset.original = due.toFixed(2);

            // Reset pay amount
            document.getElementById('pay_amount').value = '';

            // Update event listener
            const payInput = document.getElementById('pay_amount');
            payInput.removeEventListener('input', updateDueAmount); // Remove old listener
            payInput.addEventListener('input', updateDueAmount); // Add new listener
        }

        function updateDueAmount() {
            const payInput = document.getElementById('pay_amount');
            const dueInput = document.getElementById('due_amount');

            const payAmount = parseFloat(payInput.value) || 0;
            const originalDue = parseFloat(dueInput.dataset.original) || 0;
            const newDue = originalDue - payAmount;

            if (payAmount < 0) {
                alert("Payment amount cannot be negative!");
                payInput.value = '';
                dueInput.value = originalDue.toFixed(2);
                return;
            }

            if (newDue < 0) {
                alert("Payment cannot exceed due amount!");
                payInput.value = originalDue.toFixed(2);
                dueInput.value = '0.00';
                return;
            }

            dueInput.value = newDue.toFixed(2);
        }

        // Form submission handler
        document.querySelector('form').addEventListener('submit', function(e) {
            const payAmount = parseFloat(document.getElementById('pay_amount').value) || 0;
            const dueAmount = parseFloat(document.getElementById('due_amount').value) || 0;

            if (payAmount <= 0) {
                alert("Please enter a valid payment amount!");
                e.preventDefault();
                return;
            }

            if (payAmount > parseFloat(document.getElementById('due_amount').dataset.original)) {
                alert("Payment amount cannot be greater than due amount!");
                e.preventDefault();
                return;
            }

            // Update the paid amount for display (actual update should happen server-side)
            const paidInput = document.getElementById('paid_amount');
            const currentPaid = parseFloat(paidInput.value) || 0;
            paidInput.value = (currentPaid + payAmount).toFixed(2);
        });
        document.getElementById('transaction_by').addEventListener('change', function() {
            const bankSelection = document.getElementById('bank-selection');
            bankSelection.style.display = (this.value == 'bank') ? 'block' : 'none';
        });
    </script>
@endpush
