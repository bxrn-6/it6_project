<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>Stock In </title>
</head>
<body>
    <div class = "container">
        <h1>Edit Stock</h1>
        <form action="/stocks/{{ $stock->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class = "form-group">
                <label for="ProductName">Product Name</label>
                <input type="text" class="form-control" id="ProductName" name="ProductName" value="{{ $stock->ProductName }}" required>
            </div>
            <div class = "form-group">
                <label for="SupplierName">Supplier Name</label>
                <input type="text" class="form-control" id="SupplierName" name="SupplierName" value="{{ $stock->SupplierName }}" required>
            </div>
            <div class = "form-group">
                <label for="Date">Date</label>
                <input type="date" class="form-control" id="Date" name="Date" value="{{ $stock->Date }}" required>
            </div>
            <div class = "form-group">
                <label for="Quantity">Quantity</label>
                <input type="number" class="form-control" id="Quantity" name="Quantity" value="{{ $stock->Quantity }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</body>
</html>