@extends('layouts.app')

@section('content')

<h1>Customers</h1>

<div style="margin-bottom: 20px;">
    <a href="/customers/create" class="btn btn-dark">Add Customer</a>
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
            <th>Name</th>
            <th>Company Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($customers as $customer)
            <tr>
                <td>{{ $customer->id }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->company_name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->address }}</td>
                <td>
                    <a href="/customers/{{ $customer->id }}/edit" class="btn btn-primary">Edit</a>

                    <form action="/customers/{{ $customer->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this customer?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="border:none; cursor:pointer;">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No customers found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection