<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h1>Edit Product</h1>

<form action="/products/{{ $product->id }}" method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="product_name"
           value="{{ $product->product_name }}"><br><br>

    <input type="text"
           name="category"
           value="{{ $product->category }}"><br><br>

    <input type="text"
           name="description"
           value="{{ $product->description }}"><br><br>

    <input type="number"
           name="price"
           value="{{ $product->price }}"><br><br>

    <input type="number"
           name="quantity"
           value="{{ $product->quantity }}"><br><br>

    <input type="text"
           name="status"
           value="{{ $product->status }}"><br><br>

    <button type="submit" class="update-btn">Update Product</button>

</form>

</div>

</body>
</html>