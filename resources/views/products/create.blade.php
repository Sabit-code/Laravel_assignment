<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
</head>
<body>

<h2>Create Product</h2>

<form action="{{ route('products.store') }}" method="POST">

    @csrf

    <label>Product Name</label>
    <br>
    <input type="text" name="name" required>
    <br><br>

    <label>Price</label>
    <br>
    <input type="number" name="price" required>
    <br><br>

    <label>Stock</label>
    <br>
    <input type="number" name="stock" required>
    <br><br>

    <button type="submit">
        Save Product
    </button>

</form>

</body>
</html>