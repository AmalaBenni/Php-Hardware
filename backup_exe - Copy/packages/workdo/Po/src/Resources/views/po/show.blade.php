@extends('layouts.main')

@section('page-title')
    {{ __('View PO') }}
@endsection

@php
    // Treat these as "already sent / progressed" => button should be hidden
    $hideSendStatuses = ['Sent', 'Accepted', 'Rejected', 'Received'];

    // Badge color for each status
    $statusBadge = [
        'Draft'    => 'secondary',
        'Sent'     => 'success',
        'Accepted' => 'primary',
        'Rejected' => 'danger',
        'Received' => 'info',
    ];

    $badgeClass = $statusBadge[$po->status] ?? 'secondary';
@endphp

@section('action-btn')
    <div class="float-end d-flex gap-2">
        <a href="{{ route('po.download', $po->id) }}" class="btn btn-sm btn-primary">
            <i class="ti ti-download"></i> {{ __('Download') }}
        </a>

        @if(!in_array($po->status, $hideSendStatuses))
            <a href="{{ route('po.send', $po->id) }}" class="btn btn-sm btn-warning">
                <i class="ti ti-send"></i> {{ __('Send PO') }}
            </a>
        @else
            <span class="badge bg-{{ $badgeClass }} align-self-center">
                {{ __($po->status) }}
            </span>
        @endif
    </div>
@endsection

@section('content')

    {{-- (optional) If you don't want the success message, remove this block --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">

            {{-- Remove this whole top buttons section if you only want header action-btn.
                 If you want it here too, keep it but same logic: --}}
            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="{{ route('po.download', $po->id) }}" class="btn btn-sm btn-primary">
                    <i class="ti ti-download"></i> Download
                </a>

                @if(!in_array($po->status, $hideSendStatuses))
                    <a href="{{ route('po.send', $po->id) }}" class="btn btn-sm btn-warning">
                        <i class="ti ti-send"></i> Send PO
                    </a>
                @else
                    <span class="badge bg-{{ $badgeClass }} align-self-center">
                        {{ $po->status }}
                    </span>
                @endif
            </div>

            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h4 class="mb-1">{{ __('Purchase Order') }}</h4>
                    <div><strong>{{ __('PO No') }}:</strong> {{ $po->po_number }}</div>

                    <div>
                        <strong>{{ __('Status') }}:</strong>
                        <span class="badge bg-{{ $badgeClass }}">{{ $po->status }}</span>
                    </div>
                </div>

                <div class="text-end">
                    <div><strong>{{ __('Date') }}:</strong> {{ optional($po->created_at)->format('d-m-Y') }}</div>
                    <div><strong>{{ __('Total') }}:</strong> {{ number_format($po->total, 2) }}</div>
                </div>
            </div>

            <hr>

            <h5 class="mb-2">{{ __('Vendor Details') }}</h5>
            <div class="row">
                <div class="col-md-6">
                    <div><strong>{{ __('Name') }}:</strong> {{ $vendor->name ?? '-' }}</div>
                    <div><strong>{{ __('Email') }}:</strong> {{ $vendor->email ?? '-' }}</div>
                </div>
            </div>

            <hr>

            <h5 class="mb-2">{{ __('Items') }}</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('Product') }}</th>
                            <th class="text-end">{{ __('Qty') }}</th>
                            <th class="text-end">{{ __('Price') }}</th>
                            <th class="text-end">{{ __('Subtotal') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($po->items as $item)
                            <tr>
                                <td>{{ $productsMap[$item->product_id] ?? ('#'.$item->product_id) }}</td>
                                <td class="text-end">{{ $item->quantity }}</td>
                                <td class="text-end">{{ number_format($item->price, 2) }}</td>
                                <td class="text-end">{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">{{ __('Total') }}</th>
                            <th class="text-end">{{ number_format($po->total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if(!empty($po->notes))
                <hr>
                <h6>{{ __('Notes') }}</h6>
                <p class="mb-0">{{ $po->notes }}</p>
            @endif

        </div>
    </div>
@endsection
