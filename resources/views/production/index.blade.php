@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3>Production Phases</h3>
            <a href="{{ route('production_phases.create') }}" class="btn btn-primary">Add Phase</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Color</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($phases as $phase)
                        <tr>
                            <td>{{ $phase->phase_id }}</td>
                            <td>{{ $phase->name }}</td>
                            <td style="color: {{ $phase->color }}">{{ $phase->color }}</td>
                            <td>
                                <a href="{{ route('production_phases.edit', $phase->phase_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('production_phases.destroy', $phase->phase_id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
