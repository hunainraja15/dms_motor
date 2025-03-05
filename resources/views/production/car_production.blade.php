@extends('layouts.app')

@section('content')
<div class="container">
    @foreach ($phases as $phase)
        @if($phase->cars->isNotEmpty())  
            <div class="card mb-4">
                <div class="card-header">
                    <h3>{{ $phase->name }}</h3>
                </div>
                <div class="card-body">
                    <table class="table dataTable" > 
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Car Name</th>
                                <th>Model</th>
                                <th>Fuel Type</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($phase->cars as $index => $car)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $car->model->name ?? 'N/A' }}</td>
                                    <td>{{ $car->trimLevel->name ?? 'N/A' }}</td>
                                    <td>{{ $car->fuel_type }}</td>
                                    <td>€{{ number_format($car->price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    @endforeach
</div>

<script>

</script>

@endsection
