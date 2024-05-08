<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous" />
</head>
<body>
<div class="container mt-5">
    <h1>Admin Dashboard</h1>
    <table class="table">
        <thead class="thead-dark">
        <tr>
            <th>Page</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Category</td>
            <td><a href="add_category.php" class="btn btn-primary">Add Category</a></td>
        </tr>
        <tr>
            <td>Category</td>
            <td><a href="list_categories.php" class="btn btn-info">Edit & Delete Category</a></td>
        </tr>
        <tr>
            <td>Product</td>
            <td><a href="add_product.php" class="btn btn-primary">Add Product</a></td>
        </tr>
        <tr>
            <td>Product</td>
            <td><a href="list_products.php" class="btn btn-info">Edit & Delete Product</a></td>
        </tr>
        </tbody>
    </table>
</div>
<!-- Include Bootstrap JS and its dependencies -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
