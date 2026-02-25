@extends('layouts.main')

@section('page-title')
    {{ __('Vendor Invoices') }}
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">{{ __('Vendor Invoices') }}</h5>
    </div>

    <div class="card-body">

        @if($invoices->count() == 0)
            <div class="text-center py-4">
                <p class="text-muted">{{ __('No invoices received yet.') }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('PO ID') }}</th>
                            <th>{{ __('Invoice No') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Vendor') }}</th>
                            <th class="text-center">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $inv)
                            @php
                                $vendorName = \DB::table('vendors')->where('id', $inv->vendor_id)->value('name');
                            @endphp
                            <tr>
                                <td>{{ $inv->purchaseOrder->po_number ?? '-' }}</td>
                                <td><b>{{ $inv->invoice_no }}</b></td>
                                <td>{{ \Carbon\Carbon::parse($inv->invoice_date)->format('d-m-Y') }}</td>
                                <td>{{ $vendorName ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('company.invoice.show', $inv->id) }}" class="btn btn-sm btn-primary">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
</div>

@endsection
