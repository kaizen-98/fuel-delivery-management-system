@extends('layouts.app')

@section('content')

<h1>Dashboard</h1>

<div style="display: flex; gap: 20px; margin-top: 30px; flex-wrap: wrap;">

    <div style="background: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Total Customers</h3>
        <p>{{ $customerCount }}</p>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Total Deliveries</h3>
        <p>{{ $deliveryCount }}</p>
    </div>

    <div style="background: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Pending Deliveries</h3>
        <p>{{ $pendingDeliveries }}</p>
    </div>

</div>

@endsection