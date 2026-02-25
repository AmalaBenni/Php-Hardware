{!! Form::open(['route' => ['category.subcategory.store', $category->id], 'method' => 'post']) !!}

<div class="modal-body">
    <div class="form-group">
        {!! Form::label('name', __('Sub Category Name'), ['class' => 'form-label']) !!}
        {!! Form::text('name', null, [
            'class' => 'form-control',
            'required' => true,
            'placeholder' => __('Enter sub category name')
        ]) !!}
    </div>

    <div class="form-group mt-3">
        {!! Form::label('color', __('Sub Category Color'), ['class' => 'form-label']) !!}
        <input type="color"
               name="color"
               class="form-control form-control-color"
               value="{{ old('color', '#ff0000') }}">
        <small class="text-muted">{{ __('For chart representation') }}</small>
    </div>
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
        {{ __('Cancel') }}
    </button>
    {!! Form::submit(__('Create'), ['class' => 'btn btn-primary']) !!}
</div>

{!! Form::close() !!}
