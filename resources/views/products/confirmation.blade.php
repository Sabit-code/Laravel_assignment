<!DOCTYPE html>
<html>
<head>
    <title>Confirmation</title>
</head>
<body>

@if(session('success'))
    <h3 style="color:green;">
        {{ session('success') }}
    </h3>
@endif

<h2>Submitted Product Information</h2>

<p>
    <strong>Name:</strong>
    {{ $product['name'] }}
</p>

<p>
    <strong>Price:</strong>
    ${{ $product['price'] }}
</p>

<p>
    <strong>Stock:</strong>
    {{ $product['stock'] }}
</p>

</body>
</html>