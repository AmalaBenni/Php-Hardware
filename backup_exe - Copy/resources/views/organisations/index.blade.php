@extends('layouts.main')

@section('page-title', __('Organisation'))

@section('content')
<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">{{ __('Organisation') }}</h5>

            <a href="{{ route('organisations.create') }}" class="btn btn-sm btn-primary">
                <i class="ti ti-plus"></i> {{ __('Add ') }}
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Mobile') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-end">{{ __('Action') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($organisations as $org)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $org->name }}</td>
                            <td>{{ $org->email }}</td>
                            <td>{{ $org->mobile_no }}</td>
                            <td>
                                @if(($org->is_disable ?? 0) == 1)
                                    <span class="badge bg-danger">{{ __('Disabled') }}</span>
                                @else
                                    <span class="badge bg-success">{{ __('Active') }}</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <a href="{{ route('organisations.edit', $org->id) }}" class="btn btn-sm btn-info">
                                    <i class="ti ti-edit"></i>
                                </a>

                                {{-- ✅ SweetAlert Delete --}}
                                <form id="delete-form-{{ $org->id }}"
                                      action="{{ route('organisations.destroy', $org->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="confirmDelete({{ $org->id }})">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">{{ __('No organisations found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    {{-- ✅ SweetAlert2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
function confirmDelete(id) {
    Swal.fire({
        title: "Are You Sure?",
        text: "This action can not be undone. Do you want to continue?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes",
        cancelButtonText: "No",
        buttonsStyling: false,
        customClass: {
            confirmButton: 'btn btn-success mx-2',
            cancelButton: 'btn btn-danger mx-2'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@endpush