<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Customer</title>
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
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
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
        <h1>Edit Customer</h1>

        <form action="/customers/{{ $customer->id }}" method="POST">
            @csrf
            @method('PUT')

            <label for="name">Name</label>
            <input type="text" name="name" value="{{ old('name', $customer->name) }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <label for="company_name">Company Name</label>
            <input type="text" name="company_name" value="{{ old('company_name', $customer->company_name) }}">
            @error('company_name') <div class="error">{{ $message }}</div> @enderror

            <label for="email">Email</label>
            <input type="email" name="email" value="{{ old('email', $customer->email) }}">
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="phone">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}">
            @error('phone') <div class="error">{{ $message }}</div> @enderror

            <label for="address">Address</label>
            <textarea name="address">{{ old('address', $customer->address) }}</textarea>
            @error('address') <div class="error">{{ $message }}</div> @enderror

            <button type="submit" class="btn">Update Customer</button>
            <a href="/customers" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>
</html>