<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Reports</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2 class="mt-5">Generate Reports</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="report_type">Select Report Type:</label>
                <select class="form-control" id="report_type" name="report_type">
                    <option value="inventory">Inventory Report</option>
                    <option value="laundry">Laundry Report</option>
                    <option value="guests">List of Guests</option>
                    <option value="staff">Staff in Charge</option>
                    <option value="lost_found">Lost & Found</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Generate Report</button>
        </form>
    </div>
</body>
</html>
