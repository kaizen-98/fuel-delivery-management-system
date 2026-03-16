<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Delivery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f4f4f4;
        }
        .container {
            max-width: 700px;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }
        h1 {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 16px;
            background: #222;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-secondary {
            background: #666;
        }
        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Delivery</h1>

        <form action="/deliveries/{{ $delivery->id }}" method="POST">
            @csrf
            @method('PUT')

            <label for="customer_id">Customer</label>
            <select name="customer_id">
                <option value="">Select Customer</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id', $delivery->customer_id) == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }} - {{ $customer->company_name }}
                    </option>
                @endforeach
            </select>
            @error('customer_id') <div class="error">{{ $message }}</div> @enderror

            <label for="fuel_type">Fuel Type</label>
            <select name="fuel_type">
                <option value="Diesel" {{ old('fuel_type', $delivery->fuel_type) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                <option value="Kerosene" {{ old('fuel_type', $delivery->fuel_type) == 'Kerosene' ? 'selected' : '' }}>Kerosene</option>
                <option value="Petrol" {{ old('fuel_type', $delivery->fuel_type) == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                <option value="Lubricant" {{ old('fuel_type', $delivery->fuel_type) == 'Lubricant' ? 'selected' : '' }}>Lubricant</option>
            </select>
            @error('fuel_type') <div class="error">{{ $message }}</div> @enderror

            <label for="quantity_litres">Quantity (Litres)</label>
            <input type="number" name="quantity_litres" value="{{ old('quantity_litres', $delivery->quantity_litres) }}">
            @error('quantity_litres') <div class="error">{{ $message }}</div> @enderror

            <label for="delivery_date">Delivery Date</label>
            <input type="date" name="delivery_date" value="{{ old('delivery_date', $delivery->delivery_date) }}">
            @error('delivery_date') <div class="error">{{ $message }}</div> @enderror

            <label for="status">Status</label>
            <select name="status">
                <option value="Pending" {{ old('status', $delivery->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Scheduled" {{ old('status', $delivery->status) == 'Scheduled' ? 'selected' : '' }}>Scheduled</option>
                <option value="Delivered" {{ old('status', $delivery->status) == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="Cancelled" {{ old('status', $delivery->status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            @error('status') <div class="error">{{ $message }}</div> @enderror

            <button type="submit" class="btn">Update Delivery</button>
            <a href="/deliveries" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>
</html>