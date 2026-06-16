<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h1>Add Product</h1>

<form action="/products" method="POST">
    @csrf

    <input type="text" name="product_name" placeholder="Product Name"><br><br>

    <input type="text" name="category" placeholder="Category"><br><br>

    <input type="text" name="description" placeholder="Description"><br><br>

    <input type="number" name="price" placeholder="Price"><br><br>

    <input type="number" name="quantity" placeholder="Quantity"><br><br>

    <input type="text" name="status" placeholder="Status"><br><br>

    <button type="submit">Save Product</button>
</form>

</div>

</body>
</html>