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

        <div class="d-flex gap-2 align-items-center">
            {{-- Send / Sent --}}
            @if($invoice->status !== 'Sent')
                <form action="{{ route('vendor.invoice.send', $invoice->id) }}" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-primary" type="submit">{{ __('Send') }}</button>
                </form>
            @else
                <span class="badge bg-danger px-3 py-2">{{ __('Sent') }}</span>
            @endif

            {{-- Download --}}
            <a href="{{ route('vendor.invoice.download', $invoice->id) }}" class="btn btn-primary">
                 {{ __('Download') }}
            </a>
        </div>
    </div>

    <div class="card-body">

        {{-- Seller / Buyer block --}}
        <div class="row g-3 mb-4">
            {{-- Seller --}}
            <div class="col-md-6">
                <div class="p-3 border rounded">
                    <h6 class="mb-2">{{ __('Seller (Vendor)') }}</h6>

                    <p class="mb-1"><b>{{ $vendor->name ?? '-' }}</b></p>
                    <p class="mb-1">{{ $vendor->email ?? '-' }} | {{ $vendor->contact ?? '-' }}</p>

                    <p class="mb-0">
                        <b>{{ __('Address') }}:</b><br>
                        {{ $vendor->billing_address ?? '-' }}<br>
                        {{ $vendor->billing_city ?? '-' }}, {{ $vendor->billing_state ?? '-' }} - {{ $vendor->billing_zip ?? '-' }}<br>
                        {{ $vendor->billing_country ?? '-' }}
                    </p>
                </div>
            </div>

            {{-- Buyer --}}
            <div class="col-md-6">
                <div class="p-3 border rounded">
                    <h6 class="mb-2">{{ __('Buyer (Company)') }}</h6>

                    <p class="mb-1"><b>{{ $company->name ?? '-' }}</b></p>
                    <p class="mb-1">{{ $company->email ?? '-' }} | {{ $company->mobile_no ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Invoice meta --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><b>{{ __('Invoice No') }}:</b> {{ $invoice->invoice_no }}</p>
                <p class="mb-1"><b>{{ __('GST Type') }}:</b> {{ $invoice->gst_type }}</p>
                <p class="mb-1"><b>{{ __('GST %') }}:</b> {{ number_format($invoice->gst_percent, 2) }}%</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-1"><b>{{ __('Reference PO') }}:</b> {{ $invoice->po_id }}</p>
            </div>
        </div>

        {{-- Items table --}}
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Product') }}</th>
                        <th class="text-center">{{ __('Qty') }}</th>
                        <th class="text-end">{{ __('Rate') }}</th>
                        <th class="text-end">{{ __('Taxable') }}</th>
                        <th class="text-end">{{ __('GST Amount') }}</th>
                        <th class="text-end">{{ __('Line Total') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $it)
                        @php
                            $gstAmount = ($invoice->gst_type == 'IGST') ? $it->igst : ($it->cgst + $it->sgst);
                        @endphp
                        <tr>
                            <td>{{ $it->product_name ?? ('Product #'.$it->product_id) }}</td>
                            <td class="text-center">{{ number_format($it->qty, 2) }}</td>
                            <td class="text-end">{{ number_format($it->price, 2) }}</td>
                            <td class="text-end">{{ number_format($it->taxable, 2) }}</td>
                            <td class="text-end">{{ number_format($gstAmount, 2) }}</td>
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
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="text-end"><b>{{ __('Subtotal') }}</b></td>
                            <td class="text-end" style="width: 180px;">{{ number_format($invoice->subtotal, 2) }}</td>
                        </tr>

                        @if($invoice->gst_type == 'CGST_SGST')
                            <tr>
                                <td class="text-end"><b>{{ __('CGST') }}</b></td>
                                <td class="text-end">{{ number_format($invoice->cgst_total, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="text-end"><b>{{ __('SGST') }}</b></td>
                                <td class="text-end">{{ number_format($invoice->sgst_total, 2) }}</td>
                            </tr>
                        @else
                            <tr>
                                <td class="text-end"><b>{{ __('IGST') }}</b></td>
                                <td class="text-end">{{ number_format($invoice->igst_total, 2) }}</td>
                            </tr>
                        @endif

                        <tr>
                            <td class="text-end border-top"><b>{{ __('Grand Total') }}</b></td>
                            <td class="text-end border-top"><b>{{ number_format($invoice->grand_total, 2) }}</b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Signature --}}
        <div class="row mt-4">
            <div class="col-md-6">
                <p class="mb-0 text-muted">{{ __('This is a system generated invoice.') }}</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-5"><b>{{ __('Authorized Signature') }}</b></p>
                <p class="mb-0">________________________</p>
            </div>
        </div>

    </div>
</div>

@endsection
