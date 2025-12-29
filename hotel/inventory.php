<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="mt-5">Room Inventory</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="room_number">Room Number:</label>
                <input type="text" class="form-control" id="room_number" name="room_number" required>
            </div>
            <div class="form-group">
                <label for="blankets">Number of Blankets:</label>
                <input type="number" class="form-control" id="blankets" name="blankets" required>
            </div>
            <div class="form-group">
                <label for="pillows">Number of Pillows:</label>
                <input type="number" class="form-control" id="pillows" name="pillows" required>
            </div>
            <div class="form-group">
                <label for="chairs">Number of Chairs:</label>
                <input type="number" class="form-control" id="chairs" name="chairs" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Inventory</button>
        </form>
    </div>
</body>
</html>
