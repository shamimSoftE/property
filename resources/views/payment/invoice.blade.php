@extends('layouts.app')
@section('panel')
    <style>
        /* Example styles for the fixed div */
        #fixedDiv {
            position: relative;
            top: 50px;
            left: 20px;
            width: 330px;
            padding: 20px;
        }

        .invoice-border {
            /*background-color:#e0e0e0;*/
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 15px;
            padding: 5px;
            border-top: 1px dotted #454545;
            border-bottom: 1px dotted #454545;
        }

        table th,
        table td {
            padding: 4px 8px !important;
        }

        table tr:nth-child(odd) {
            background-color: transparent;
        }

        .table-responsive table {
            background-color: transparent !important;
        }

        /* Ensure only the fixed div is printed */
        @media print {
            body * {
                visibility: hidden;
            }

            #fixedDiv,
            #fixedDiv * {
                visibility: visible;
            }

            #fixedDiv {
                position: static;
                margin: auto;
                text-align: center;
            }
        }
    </style>
    <div class="row gy-4">
        <div class="col-sm-4">
            <button type="button" class="" onclick="window.print()">Pirnt</button>
            <div class="print-area" id="fixedDiv">
                <div class="text-center">
                    <h5>{{ $payment?->flat?->house?->title }}</h5>
                    <p>{{ $payment?->flat?->house?->phone }}</p>
                    <p>{{ $payment?->flat?->house?->address }}</p>
                </div>
                <div class="invoice-border text-center">Invoice</div>
                <div class="invo-info">
                    <p><strong>Date : </strong>{{ \Carbon\Carbon::parse($payment->created_at)->format('d-m-Y H:i:s a') }}
                    </p>
                    <p><strong>Name : </strong>{{ $payment?->client?->title }}</p>
                    <p><strong>Phone : </strong>{{ $payment?->client?->phone }}</p>
                    <p><strong>Payment Paid Month : </strong>{{ $payment?->month?->title }} {{ $payment?->month?->year }}
                    </p>
                    <p><strong>Elc Metter Number : </strong>{{ $payment?->flat?->elc_metter_number }}</p>
                </div>

                <div class="content">
                    <div class="table-responsive mt-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">SL.</th>
                                    <th scope="col">Dscription</th>
                                    <th scope="col">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">1</th>
                                    <td>{{ $payment?->flat?->title }}</td>
                                    <td>{{ $payment?->flat?->amount }}/=</td>
                                </tr>

                                <tr>
                                    <td colspan="2" class="text-end">Electricity Bill : </td>
                                    <td>{{ $payment?->flat?->electricty_bill }}/=</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end">Gas Bill : </td>
                                    <td>{{ $payment?->flat?->gas_bill }}/=</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end">Water Bill : </td>
                                    <td>{{ $payment?->flat?->water_bill }}/=</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end">Service charge : </td>
                                    <td>{{ $payment?->flat?->service_charge}}/=</td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end"> Parking Bill : </td>
                                    <td>{{ $payment?->flat?->parking_bill}}/=</td>
                                </tr>
                                {{-- <tr>
                                    <td colspan="2" class="text-end">Rent Amount : </td>
                                    <td>{{ $payment?->amount }}/=</td>
                                </tr> --}}
                                <tr style="border-bottom:2px solid #ccc">
                                    <td colspan="2" class="text-end"><strong>Total Amount: </strong></td>
                                    <td></strong>{{ $payment?->total_amount }}/= <strong></td>
                                </tr>

                                <tr>
                                    <td colspan="2" class="text-end"><strong>Paid Amount : </strong></td>
                                    <td></strong>{{ $payment?->paid_amount }}/= <strong></td>
                                </tr>
                                <tr>
                                    <td colspan="2" class="text-end"><strong>Due Amount : </strong></td>
                                    <td></strong>{{ $payment?->due_amount }}/= <strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


            </div>
        </div>
    </div>
@endsection
@push('script')
    <script></script>
@endpush
