@extends('layouts.main')

@section('page-title')
    {{ __('Sub Categories') }}
@endsection

{{-- Breadcrumb text only (theme renders li internally) --}}
@section('page-breadcrumb')
    {{ __('Category') }}, {{ $category->name }}, {{ __('Sub Categories') }}
@endsection

@section('action-btn')
    <div class="float-end">
        <a href="#"
           class="btn btn-sm btn-primary"
           data-ajax-popup="true"
           data-size="md"
           data-title="{{ __('Create Sub Category') }}"
           data-url="{{ route('category.subcategory.create', $category->id) }}">
            <i class="ti ti-plus"></i>
        </a>
    </div>
@endsection

{{-- 🔹 PAGE-SPECIFIC CSS --}}
@push('css')
<style>
    /* Category breadcrumb = green (same as Dashboard) */
    .breadcrumb-category-link {
        color: #40BA71 !important; /* dashboard green */
        text-decoration: none;
        font-weight: 500;
    }

    /* Hover = violet (same as Dashboard hover) */
    .breadcrumb-category-link:hover {
        color: #6f42c1 !important; /* dashboard violet */
    }
</style>
@endpush

@section('content')

    <div class="d-flex justify-content-end mb-3">
        <a href="#"
           class="btn btn-sm btn-primary"
           data-ajax-popup="true"
           data-size="md"
           data-title="{{ __('Create Sub Category') }}"
           data-url="{{ route('category.subcategory.create', $category->id) }}">
            <i class="ti ti-plus"></i>
        </a>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Color') }}</th>
                                <th class="text-end">{{ __('Action') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($subCategories as $sub)
                                <tr>
                                    <td>{{ $sub->name }}</td>

                                    <td>
                                        @if(!empty($sub->color))
                                            <span style="
                                                display:inline-block;
                                                width:18px;height:18px;
                                                border-radius:4px;
                                                background: {{ $sub->color }};
                                                border:1px solid #ddd;">
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">

                                            <a href="#"
                                               class="btn btn-sm btn-info"
                                               data-ajax-popup="true"
                                               data-size="md"
                                               data-title="{{ __('Edit Sub Category') }}"
                                               data-url="{{ route('category.subcategory.edit', [$category->id, $sub->id]) }}"
                                               data-bs-toggle="tooltip"
                                               title="{{ __('Edit') }}">
                                                <i class="ti ti-pencil"></i>
                                            </a>

                                            {!! Form::open([
                                                'method' => 'DELETE',
                                                'route' => ['category.subcategory.destroy', $category->id, $sub->id],
                                                'id' => 'delete-subcategory-form-' . $sub->id
                                            ]) !!}
                                            <button type="button"
                                                    class="btn btn-sm btn-danger show_confirm"
                                                    data-form="delete-subcategory-form-{{ $sub->id }}"
                                                    data-bs-toggle="tooltip"
                                                    title="{{ __('Delete') }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                            {!! Form::close() !!}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">
                                        {{ __('No Sub Categories found.') }}
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    // 🔹 Make "Category" breadcrumb clickable + styled
    const items = document.querySelectorAll('ol.breadcrumb li, ul.breadcrumb li');

    items.forEach(li => {
        if (li.textContent.trim() === 'Category') {
            li.innerHTML = `
                <a href="{{ url('/category') }}" class="breadcrumb-category-link">
                    Category
                </a>
            `;
        }
    });

    // Bootstrap tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        if (!bootstrap.Tooltip.getInstance(el)) {
            new bootstrap.Tooltip(el);
        }
    });
});

// SweetAlert delete confirmation
$(document).on('click', '.show_confirm', function (event) {
    event.preventDefault();

    var formId = $(this).data('form');
    var form = document.getElementById(formId);

    Swal.fire({
        title: "{{ __('Are You Sure?') }}",
        text: "{{ __('This action can not be undone. Do you want to continue?') }}",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "{{ __('Yes') }}",
        cancelButtonText: "{{ __('No') }}",
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@endpush
