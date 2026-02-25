@extends('layouts.main')

@section('page-title')
    {{ __('GRN List') }}
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <a href="{{ route('grn.create') }}" class="btn btn-primary mb-3">
            Create GRN
        </a>

        <table class="table">
            <thead>
                <tr>
                    <th>GRN No</th>
                    <th>Received Date</th>
                    <th>Total Received</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grns as $grn)
                    <tr>
                        <td>{{ $grn->grn_number }}</td>

                        <td>
                            {{ $grn->received_date 
                                ? \Carbon\Carbon::parse($grn->received_date)->format('d-m-Y') 
                                : '-' }}
                        </td>

                        <td>{{ $grn->total_received_qty }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No GRN found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
