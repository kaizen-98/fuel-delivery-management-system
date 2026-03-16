@extends('layouts.app')

@section('content')

<h1>Deliveries</h1>

<div style="margin-bottom: 20px;">
    <a href="/deliveries/create" class="btn btn-dark">Add Delivery</a>
</div>

@if(session('success'))
    <div class="alert">
        {{ session('success') }}
    </div>
@endif

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Fuel Type</th>
            <th>Quantity (Litres)</th>
            <th>Delivery Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($deliveries as $delivery)
            <tr>
                <td>{{ $delivery->id }}</td>
                <td>{{ $delivery->customer->name ?? 'No Customer' }}</td>
                <td>{{ $delivery->fuel_type }}</td>
                <td>{{ $delivery->quantity_litres }}</td>
                <td>{{ $delivery->delivery_date }}</td>
                <td>{{ $delivery->status }}</td>
                <td>
                    <a href="/deliveries/{{ $delivery->id }}/edit" class="btn btn-primary">Edit</a>

                    <form action="/deliveries/{{ $delivery->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this delivery?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="border:none; cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No deliveries found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection