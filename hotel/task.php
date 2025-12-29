<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Task</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="mt-5">Log Task</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="room_number">Room Number:</label>
                <input type="text" class="form-control" id="room_number" name="room_number" required>
            </div>
            <div class="form-group">
                <label for="task">Task:</label>
                <textarea class="form-control" id="task" name="task" required></textarea>
            </div>
            <div class="form-group">
                <label for="status">Room Status:</label>
                <select class="form-control" id="status" name="status">
                    <option value="clean">Clean</option>
                    <option value="dirty">Dirty</option>
                    <option value="in_progress">In Progress</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Log Task</button>
        </form>
    </div>
</body>
</html>
