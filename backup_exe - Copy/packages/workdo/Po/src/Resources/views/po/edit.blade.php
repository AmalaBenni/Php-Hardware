@extends('layouts.main')

@section('page-title')
    {{ __('Edit PO') }}
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <h4>Edit PO ID: {{ $id }}</h4>
        </div>
    </div>
@endsection
