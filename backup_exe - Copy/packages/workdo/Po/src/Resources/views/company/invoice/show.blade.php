@extends('layouts.main')

@section('page-title')
    {{ __('Invoice') }}
@endsection

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">{{ __('Invoice') }} - {{ $invoice->invoice_no }}</h5>
            <small class="text-muted">
                {{ __('Date') }}: {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}
            </small>
        </div>

        <a href="{{ route('company.invoice.download', $invoice->id) }}" class="btn btn-primary">
            {{ __('Download') }}
        </a>
    </div>

    <div class="card-body">

        {{-- Seller / Buyer --}}
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 border rounded">
                    <h6>{{ __('Seller (Vendor)') }}</h6>
                    <p class="mb-1"><b>{{ $vendor->name }}</b></p>
                    <p>{{ $vendor->email }} | {{ $vendor->contact }}</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 border rounded">
                    <h6>{{ __('Buyer (Company)') }}</h6>
                    <p class="mb-1"><b>{{ $company->name }}</b></p>
                    <p>{{ $company->email }} | {{ $company->mobile_no }}</p>
                </div>
            </div>
        </div>

        {{-- Items --}}
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Product') }}</th>
                        <th class="text-center">{{ __('Qty') }}</th>
                        <th class="text-end">{{ __('Rate') }}</th>
                        <th class="text-end">{{ __('Taxable') }}</th>
                        <th class="text-end">{{ __('GST') }}</th>
                        <th class="text-end">{{ __('Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $it)
                        @php
                            $gst = ($invoice->gst_type == 'IGST') ? $it->igst : ($it->cgst + $it->sgst);
                        @endphp
                        <tr>
                            <td>{{ $it->product_name }}</td>
                            <td class="text-center">{{ number_format($it->qty, 2) }}</td>
                            <td class="text-end">{{ number_format($it->price, 2) }}</td>
                            <td class="text-end">{{ number_format($it->taxable, 2) }}</td>
                            <td class="text-end">{{ number_format($gst, 2) }}</td>
                            <td class="text-end">{{ number_format($it->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="row mt-3">
            <div class="col-md-6"></div>
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-end"><b>Subtotal</b></td>
                        <td class="text-end">{{ number_format($invoice->subtotal, 2) }}</td>
                    </tr>

                    @if($invoice->gst_type == 'CGST_SGST')
                        <tr>
                            <td class="text-end"><b>CGST</b></td>
                            <td class="text-end">{{ number_format($invoice->cgst_total, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end"><b>SGST</b></td>
                            <td class="text-end">{{ number_format($invoice->sgst_total, 2) }}</td>
                        </tr>
                    @else
                        <tr>
                            <td class="text-end"><b>IGST</b></td>
                            <td class="text-end">{{ number_format($invoice->igst_total, 2) }}</td>
                        </tr>
                    @endif

                    <tr>
                        <td class="text-end border-top"><b>Grand Total</b></td>
                        <td class="text-end border-top"><b>{{ number_format($invoice->grand_total, 2) }}</b></td>
                    </tr>
                </table>
            </div>
        </div>

    </div>
</div>

@endsection
