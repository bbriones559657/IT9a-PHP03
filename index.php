<!DOCTYPE html>
<html>
<head>
    <title>Transaction Form</title>

    <!-- BOOTSTRAP CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width:500px;">

        <div class="card-header text-center bg-primary text-white">
            <h4>Transaction System</h4>
        </div>

        <div class="card-body">

            <form action="process.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Item Name</label>
                    <input type="text" name="item" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" step="0.01" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Process Transaction
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>