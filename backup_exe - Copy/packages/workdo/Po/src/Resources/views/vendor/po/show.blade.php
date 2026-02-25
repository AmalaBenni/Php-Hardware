@extends('layouts.main')

@section('page-title')
    {{ __('View PO') }}
@endsection

@section('content')

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">
            {{ __('Purchase Order') }} - {{ $po->po_number }}
        </h5>

        {{-- Action Buttons --}}
        @if($po->status == 'Sent')
            <div class="d-flex gap-2">
                
                {{-- Accept --}}
                <form action="{{ route('vendor.po.accept', $po->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                        class="btn btn-success"
                        onclick="return confirm('Are you sure you want to accept this PO?')">
                        {{ __('Accept PO') }}
                    </button>
                </form>

                {{-- Reject --}}
                <form action="{{ route('vendor.po.reject', $po->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                        class="btn btn-danger"
                        onclick="return confirm('Are you sure you want to reject this PO?')">
                        {{ __('Reject PO') }}
                    </button>
                </form>

            </div>
        @endif
    </div>

    <div class="card-body">

        {{-- Company & PO Info --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <h6 class="mb-2">{{ __('Company Details') }}</h6>
                <p class="mb-1"><b>{{ __('Name') }}:</b> {{ $company->name ?? '-' }}</p>
                <p class="mb-1"><b>{{ __('Email') }}:</b> {{ $company->email ?? '-' }}</p>
                <p class="mb-1"><b>{{ __('Contact') }}:</b> {{ $company->mobile_no ?? '-' }}</p>
            </div>

            <div class="col-md-6 text-md-end">
                <p class="mb-1">
                    <b>{{ __('Date') }}:</b> 
                    {{ $po->created_at ? $po->created_at->format('d-m-Y') : '-' }}
                </p>

                <p class="mb-1">
                    <b>{{ __('Status') }}:</b> 

                    @if($po->status == 'Sent')
                        <span class="badge bg-warning text-dark">{{ $po->status }}</span>
                    @elseif($po->status == 'Accepted')
                        <span class="badge bg-primary">{{ $po->status }}</span>
                    @elseif($po->status == 'Rejected')
                        <span class="badge bg-danger">{{ $po->status }}</span>
                    @else
                        <span class="badge bg-secondary">{{ $po->status }}</span>
                    @endif
                </p>

                <p class="mb-1">
                    <b>{{ __('Total') }}:</b> 
                    {{ number_format($po->total, 2) }}
                </p>
            </div>
        </div>

        <hr>

        {{-- Items --}}
        <h6 class="mb-2">{{ __('Items') }}</h6>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Product') }}</th>
                        <th class="text-center">{{ __('Qty') }}</th>
                        <th class="text-end">{{ __('Price') }}</th>
                        <th class="text-end">{{ __('Subtotal') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($po->items as $item)
                        <tr>
                            <td>
                                {{ $productsMap[$item->product_id] ?? ('Product #'.$item->product_id) }}
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->price, 2) }}</td>
                            <td class="text-end">{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                    @endforeach

                    <tr>
                        <td colspan="3" class="text-end">
                            <b>{{ __('Total') }}</b>
                        </td>
                        <td class="text-end">
                            <b>{{ number_format($po->total, 2) }}</b>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Notes --}}
        @if(!empty($po->notes))
            <div class="mt-3">
                <h6>{{ __('Notes') }}</h6>
                <p class="mb-0">{{ $po->notes }}</p>
            </div>
        @endif
          {{-- Create Invoice only if Accepted --}}
        @if($po->status == 'Accepted')
            <a href="{{ route('vendor.invoice.create', $po->id) }}"
               class="btn btn-sm btn-primary">
                {{ __('Create Invoice') }}
            </a>
        @endif

    </div>
</div>

@endsection
