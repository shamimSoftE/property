@extends('layouts.app')
@section('panel')
    <div class="filter">
        <form action="">
            <div class="row">
                <div class="col-lg-5">
                    <div class="form-group">
                        <label for="house_id" class="font-weight-bold">@lang('House Name')</label>
                        <select id="house_id" class="form-control select2-search" name="house_id">
                            <option value="null">@lang('---Choose---')</option>
                            @if (isset($houses))
                                @foreach ($houses as $item)
                                    <option value="{{ $item->id }}"
                                        {{ request('house_id') == $item->id ? 'selected' : '' }}>
                                        @lang($item->title)
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="form-group">
                        <label for="client_id" class="font-weight-bold">@lang('Client Name')</label>
                        <select id="client_id" class="form-control select2-search" name="client_id">
                            <option value="null">@lang('---Choose---')</option>
                            @if (isset($clients))
                                @foreach ($clients as $item)
                                    <option value="{{ $item->id }}"
                                        {{ request('client_id') == $item->id ? 'selected' : '' }}>
                                        @lang($item->title)
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>
                <div class="col-lg-1 d-flex align-items-end">
                    <div class="form-group float-end">
                        <button type="submit" class="btn btn--primary btn-block btn-lg"><i
                                class="fas fa-search text--white"></i></button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <button class="btn btn-primary" onclick="printTable()">Print</button>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">

                    <div class="table-responsive--sm table-responsive custom-data-table" id="printTable">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th class="translate" data-en="Date" data-bn="তারিখ">@lang('Date')</th>
                                    {{-- <th class="translate" data-en="Transaction Type" data-bn="লেনদেনের ধরন"> @lang('Transaction Type')</th> --}}
                                    <th class="translate" data-en="Payment Type" data-bn="পেমেন্ট ধরন">@lang('Payment Type')
                                    </th>
                                    <th class="translate" data-en="Bank" data-bn="ব্যাংক">@lang('Bank')</th>
                                    <th class="translate" data-en="Account" data-bn="অ্যাকাউন্ট">@lang('Account')</th>
                                    <th class="translate" data-en="Description" data-bn="বিবরণ">@lang('Description')</th>
                                    <th class="translate" data-en="Advance" data-bn="অগ্রিম">@lang('Advance')</th>
                                    <th class="translate" data-en="Bill" data-bn="বিল">@lang('Bill')</th>
                                    <th class="translate" data-en="Balance" data-bn="ব্যালেন্স">@lang('Balance')</th>
                                    <th class="translate" data-en="Due" data-bn="বাকি">@lang('Due')</th>

                                    <th class="translate" data-en="Balance" data-bn="অ্যাকশন">@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>


                                @if (isset($reports))
                                    @php $runningTotal = $advance ?? 0; @endphp
                                    @foreach ($reports as $item)
                                        @php
                                            $amount =
                                                $item->transaction_type === 'cash-in'
                                                    ? $item->amount ?? 0
                                                    : -($item->amount ?? 0);
                                            $runningTotal += $amount;
                                            $totalAmount = $item->total_amount ?? 0;
                                            $paidAmount = $item->paid_amount ?? 0;
                                            $dueAmount = $totalAmount - $paidAmount;
                                        @endphp
                                        <tr>
                                            <td>{{ $item->created_at?->format('d M, Y') ?? 'N/A' }}</td>
                                            {{-- <td>{{ $item->transaction_type === 'cash-in' ? 'Receive' : 'Payment' }}</td> --}}
                                            <td>{{ $item->transaction_by ?? 'N/A' }}</td>
                                            <td>{{ $item->transaction?->title ?? 'N/A' }}</td>
                                            <td>{{ $item->account?->account_name ?? 'N/A' }}</td>
                                            <td>{{ $item->description ?? 'N/A' }}</td>
                                            <td>{{ $item->transaction_type === 'cash-in' ? $item->amount ?? 0 : 0 }}</td>
                                            <td>{{ $totalAmount }}</td>
                                            <td>{{ $paidAmount }}</td>
                                            <td>{{ $dueAmount }}</td>
                                            <td>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#transactionModal{{ $item->id }}">
                                                    <i class="fa-solid fa-eye text-primary"></i>
                                                </a>
                                                <a href="{{ route('payment.invoice', $item->id) }}">
                                                    <i class="fa-solid fa-file"></i>
                                                </a>
                                                <a href="javascript:void(0)" onclick="confirmDelete('{{ $item->id }}')">
                                                    <i class="fa-solid fa-trash text-danger"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif

                            </tbody>
                        </table><!-- table end -->
                    </div>

                </div>
            </div><!-- card end -->
        </div>
    </div>

   <!-- Modal -->
<div class="modal fade" id="transactionModal{{ $item->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content rounded-3 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalLabel{{ $item->id }}">Transaction Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-bordered">
                    <tbody>
                        <tr>
                            <th scope="row">Date</th>
                            <td>{{ $item->created_at?->format('d M, Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Transaction By</th>
                            <td>{{ $item->transaction_by ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Transaction Type</th>
                            <td>{{ $item->transaction_type === 'cash-in' ? 'Receive' : 'Payment' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Account</th>
                            <td>{{ $item->account?->account_name ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Description</th>
                            <td>{{ $item->description ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Amount</th>
                            <td>{{ $item->amount ?? 0 }} Tk</td>
                        </tr>
                        <tr>
                            <th scope="row">Total Amount</th>
                            <td>{{ $item->total_amount ?? 0 }} Tk</td>
                        </tr>
                        <tr>
                            <th scope="row">Paid Amount</th>
                            <td>{{ $item->paid_amount ?? 0 }} Tk</td>
                        </tr>
                        <tr>
                            <th scope="row">Due Amount</th>
                            <td>{{ ($item->total_amount ?? 0) - ($item->paid_amount ?? 0) }} Tk</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <a href="{{ route('payment.invoice', $item->id) }}" class="btn btn-outline-info">
                    <i class="fa-solid fa-file-invoice"></i> Invoice
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<script>
    function printTable() {
        var printContents = document.getElementById('printTable').innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>


@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#house_id').change(function() {
                var houseId = $(this).val();

                if (houseId) {
                    $.ajax({
                        url: "{{ url('/reports/get-clients-by-house') }}/" + houseId,
                        type: "GET",
                        success: function(data) {
                            console.log(data);

                            $('#client_id').empty();
                            $('#client_id').append('<option value="">---Choose---</option>');

                            $.each(data, function(key, value) {
                                $('#client_id').append('<option value="' + value.id +
                                    '">' + value.title + '</option>');
                            });
                        }
                    });
                } else {
                    $('#client_id').empty();
                    $('#client_id').append('<option value="">---Choose---</option>');
                }
            });
        });

        //
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this?")) {
                $.ajax({
                    url: "{{ url('/customer_ledger_destroy') }}/" + id,
                    type: "GET",
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        alert("Transaction deleted successfully.");
                        location.reload();
                    },
                    error: function(xhr) {
                        alert("An error occurred while deleting the transaction.");
                    }
                });
            }
        }
    </script>
@endpush
