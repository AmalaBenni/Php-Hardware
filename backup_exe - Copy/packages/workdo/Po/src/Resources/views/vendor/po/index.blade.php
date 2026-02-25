@extends('layouts.main')

@section('page-title')
    {{ __('Vendor Purchase Orders') }}
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h5>{{ __('Vendor Purchase Orders') }}</h5>
    </div>

    <div class="card-body">

        @if($pos->count() == 0)
            <div class="text-center py-4">
                <p class="text-muted">{{ __('No Purchase Orders received.') }}</p>
            </div>
        @else

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('PO Number') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-end">{{ __('Total') }}</th>
                            <th class="text-center">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                   <tbody>
@foreach($pos as $po)
<tr>
    <td>
        <strong>{{ $po->po_number }}</strong>
    </td>

    <td>
        {{ $po->created_at ? $po->created_at->format('d-m-Y') : '-' }}
    </td>

    <td>
        @if($po->status == 'Sent')
            <span class="badge bg-info">
                {{ $po->status }}
            </span>

        @elseif($po->status == 'Accepted')
            <span class="badge bg-primary">
                {{ $po->status }}
            </span>

        @elseif($po->status == 'Partially Received')
            <span class="badge bg-warning">
                {{ $po->status }}
            </span>

        @elseif($po->status == 'Received')
            <span class="badge bg-info">
                {{ $po->status }}
            </span>

        @elseif($po->status == 'Rejected')
            <span class="badge bg-danger">
                {{ $po->status }}
            </span>

        @else
            <span class="badge bg-secondary">
                {{ $po->status }}
            </span>
        @endif
    </td>

    <td class="text-end">
        {{ number_format($po->total, 2) }}
    </td>

    <td class="text-center d-flex justify-content-center gap-2">

        {{-- View Button --}}
        <a href="{{ route('vendor.po.show', $po->id)}}"
           class="btn btn-sm btn-primary">
            {{ __('View') }}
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
