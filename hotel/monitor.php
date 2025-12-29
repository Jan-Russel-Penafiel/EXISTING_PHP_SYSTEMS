<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Cleaning</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="mt-5">Monitor Cleaning</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="room_number">Room Number:</label>
                <input type="text" class="form-control" id="room_number" name="room_number" required>
            </div>
            <div class="form-group">
                <label for="time_in">Time In:</label>
                <input type="time" class="form-control" id="time_in" name="time_in" required>
            </div>
            <div class="form-group">
                <label for="time_out">Time Out:</label>
                <input type="time" class="form-control" id="time_out" name="time_out" required>
            </div>
            <button type="submit" class="btn btn-primary">Monitor</button>
        </form>
    </div>
</body>
</html>
