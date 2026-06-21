<!DOCTYPE html>
<html>
<head>
    <title>Query Builder Practice</title>
</head>
<body>

<h2>Product List</h2>

<h3>Total Products: {{ $totalProducts }}</h3>

<form method="GET" action="{{ route('products.query') }}">

    <input
        type="text"
        name="search"
        placeholder="Search Product"
        value="{{ request('search') }}"
    >

    <select name="sort">
        <option value="">Sort Price</option>

        <option value="asc"
            {{ request('sort')=='asc' ? 'selected' : '' }}>
            Low to High
        </option>

        <option value="desc"
            {{ request('sort')=='desc' ? 'selected' : '' }}>
            High to Low
        </option>
    </select>

    <button type="submit">
        Search
    </button>

</form>

<br>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Category ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
    </tr>

    @foreach($productList as $product)

    <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->category_id }}</td>
        <td>{{ $product->name }}</td>
        <td>${{ $product->price }}</td>
        <td>{{ $product->stock }}</td>
    </tr>

    @endforeach

</table>

</body>
</html>