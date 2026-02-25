@extends('layouts.main')

@section('page-title', __('Edit Organisation'))

@section('content')
<div class="card">
    <div class="card-body">

        <form action="{{ route('organisations.update', $org->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('Name') }}</label>
                    <input type="text" name="name" value="{{ old('name', $org->name) }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" value="{{ old('email', $org->email) }}" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('Mobile') }}</label>
                    <input type="text" name="mobile_no" value="{{ old('mobile_no', $org->mobile_no) }}" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('New Password (optional)') }}</label>
                    <input type="password" name="password" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">{{ __('Status') }}</label>
                    <select name="is_disable" class="form-control">
    <option value="0" {{ ($org->is_disable ?? 0) == 0 ? 'selected' : '' }}>Active</option>
    <option value="1" {{ ($org->is_disable ?? 0) == 1 ? 'selected' : '' }}>Disabled</option>
</select>

                </div>
            </div>

            <div class="text-end">
                <a href="{{ route('organisations.index') }}" class="btn btn-light">{{ __('Back') }}</a>
                <button class="btn btn-primary" type="submit">{{ __('Update') }}</button>
            </div>
        </form>

    </div>
</div>
@endsection
