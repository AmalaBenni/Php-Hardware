@extends('layouts.main')

@section('page-title')
    {{ __('Create Invoice') }}
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h5>Create Invoice - PO {{ $po->po_number }}</h5>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('vendor.invoice.store', $po->id) }}">
            @csrf

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>PO Qty</th>
                        <th>Price</th>
                        <th>Invoice Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($po->items as $item)
                        @php
                            $productName = DB::table('product_services')
                                ->where('id', $item->product_id)
                                ->value('name');
                        @endphp
                        <tr>
                            <td>{{ $productName }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price,2) }}</td>
                            <td>
                                <input type="number"
                                       name="qty[{{ $item->id }}]"
                                       value="{{ $item->quantity }}"
                                       max="{{ $item->quantity }}"
                                       min="0"
                                       class="form-control">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" class="btn btn-success">
                Generate Invoice
            </button>

        </form>

    </div>
</div>

@endsection
