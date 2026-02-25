@extends('layouts.main')

@section('page-title')
    {{ __('Dashboard') }}
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
    <script>
        (function() {
            var chartBarOptions = {
                series: [{
                    name: '{{ __('Order') }}',
                    data: {!! json_encode($chartData['data']) !!},
                }],

                chart: {
                    height: 400,
                    type: 'area',
                    dropShadow: {
                        enabled: true,
                        color: '#000',
                        top: 18,
                        left: 7,
                        blur: 10,
                        opacity: 0.2
                    },
                    toolbar: {
                        show: false
                    }
                },

                dataLabels: {
                    enabled: false
                },

                stroke: {
                    width: 2,
                    curve: 'smooth'
                },

                xaxis: {
                    categories: {!! json_encode($chartData['label']) !!},
                    title: {
                        text: '{{ __('Months') }}'
                    }
                },

                colors: ['#6fd944'],

                grid: {
                    strokeDashArray: 4,
                },

                legend: {
                    show: false,
                },

                yaxis: {
                    title: {
                        text: '{{ __('Order') }}'
                    },
                }
            };

            var arChart = new ApexCharts(document.querySelector("#chart-sales"), chartBarOptions);
            arChart.render();
        })();
    </script>
@endpush


@section('content')
<div class="row row-gap mb-4">
    <div class="col-xxl-6 col-12 d-xxl-flex">
        <div class="d-flex flex-wrap w-100 row-gap">
            <div class="col-md-9 col-12">
                <div class="dashboard-card">
                    <img src="{{ asset('assets/images/layer.png')}}" class="dashboard-card-layer" alt="layer">

                    <div class="card-inner">
                        <div class="card-content">
                            <h2>{{ auth()->user()->name }}</h2>
                            <p>
                                {{ __('The keys to the kingdom are in your hands – welcome to your Super Admin Dashboard!') }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
