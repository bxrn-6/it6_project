<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;
use App\Models\Stocks;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>Stock In</title>
</head>
<body>
    <div class = container>
        <h1> Stock In </h1>
        <form action = "/stocks" method = "POST" class = "Stocks-form">
            @csrf
            <div class = "form-group">
                <label for="ProductName">Product Name</label>
                <input type="text" class="form-control" id="ProductName" name="ProductName" required>
            </div>
            <div class = "form-group">
                <label for="SupplierName">Supplier Name</label>
                <input type="text" class="form-control" id="SupplierName" name="SupplierName" required>
            </div>
            <div class = "form-group">
                <label for="Date">Date</label>
                <input type="date" class="form-control" id="Date" name="Date" required>
            </div>
            <div class = "form-group">
                <label for="Quantity">Quantity</label>
                <input type="number" class="form-control" id="Quantity" name="Quantity" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
        <hr>

        <table class="table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Supplier Name</th>
                    <th>Date</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stocks as $stock)
                <tr>
                    <td>{{ $stock->ProductName }}</td>
                    <td>{{ $stock->SupplierName }}</td>
                    <td>{{ $stock->Date }}</td>
                    <td>{{ $stock->Quantity }}</td>
                    <td>
                        <a href="/stocks/{{ $stock->id }}/edit" class="btn btn-secondary">Edit</a>
                        <form action="/stocks/{{ $stock->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>