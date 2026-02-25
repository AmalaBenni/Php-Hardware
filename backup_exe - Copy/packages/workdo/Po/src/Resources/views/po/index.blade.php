@extends('layouts.main')

@section('page-title')
    {{ __('Purchase Orders') }}
@endsection

@section('content')
<div class="card">

    {{-- Card Header with Create Button --}}
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ __('Purchase Orders') }}</h5>

        <a href="{{ route('po.create') }}" class="btn btn-sm btn-primary">
            <i class="ti ti-plus"></i> {{ __('Create Purchase Order') }}
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>{{ __('PO Number') }}</th>
                        <th>{{ __('Vendor') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Total') }}</th>
                        <th>{{ __('Created') }}</th>
                        <th class="text-end">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pos as $po)
                        <tr>
                            <td>{{ $po->po_number }}</td>
                            <td>{{ $po->vendor?->name ?? '-' }}</td>

                            {{-- ✅ Dynamic Status Badge --}}
                            <td>
                                @php
                                    $status = strtolower(trim($po->status));

                                    $badgeClass = match ($status) {
                                        'draft'    => 'bg-secondary',
                                        'sent'     => 'bg-primary',
                                        'rejected' => 'bg-danger',
                                        'accepted' => 'bg-success',
                                        'received' => 'bg-info',
                                        default    => 'bg-light text-dark',
                                    };
                                @endphp

                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($po->status) }}
                                </span>
                            </td>

                            <td>{{ number_format($po->total, 2) }}</td>
                            <td>{{ $po->created_at?->format('d-m-Y') }}</td>

                            <td class="text-end">

                                {{-- View --}}
                                <a href="{{ route('po.show', $po->id) }}"
                                   class="btn btn-sm btn-info"
                                   title="View">
                                    <i class="ti ti-eye"></i>
                                </a>

                                {{-- Delete --}}
                                <button type="button"
                                        class="btn btn-sm btn-danger delete-po-btn"
                                        data-url="{{ route('po.destroy', $po->id) }}"
                                        title="Delete">
                                    <i class="ti ti-trash"></i>
                                </button>

                                {{-- Hidden delete form --}}
                                <form action="{{ route('po.destroy', $po->id) }}"
                                      method="POST"
                                      class="d-none">
                                    @csrf
                                    @method('DELETE')
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                {{ __('No Purchase Orders Found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const buttons = document.querySelectorAll('.delete-po-btn');

    buttons.forEach(btn => {
        btn.addEventListener('click', function () {

            const url = this.getAttribute('data-url');
            const form = document.querySelector('form[action="' + url + '"]');

            if (typeof Swal !== 'undefined') {

                Swal.fire({
                    title: "Are you sure?",
                    text: "This action can not be undone. Do you want to continue?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "No",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed && form) {
                        form.submit();
                    }
                });

            } else {

                if (confirm("Are you sure you want to delete this PO?") && form) {
                    form.submit();
                }

            }
        });
    });

});
</script>
@endpush
