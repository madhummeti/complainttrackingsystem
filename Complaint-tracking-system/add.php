<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AddComplaint</title>
    <link href="style.css" rel="stylesheet">
</head>
<body>

<h2>Add New Complaint</h2>


<div class="Formcard">
<form action="insert.php" method="POST">
<div class="mb-3">
<label class="form-label">Complaint ID</label>
<input type="text" name="complaint_id" class="form-control" placeholder="Enter Complaint ID" required>
</div>

<div class="mb-3">
<label class="form-label">Customer Name</label>
<input type="text" name="customer_name" class="form-control" placeholder="Enter Customer Name" required>
</div>

<div class="mb-3">
<label class="form-label">Complaint Category</label>

<select name="complaint_category" class="form-select" required>
<option value="">Select Category</option>
<option>Hardware</option>
<option>Software</option>
<option>Network</option>
<option>Other</option>
</select>

</div>

<div class="mb-3">
<label class="form-label">Complaint Description</label>
<textarea name="description" class="form-control" rows="4" placeholder="Enter Complaint Description" required></textarea>

</div>

<div class="mb-3">
<label class="form-label">Date</label>
<input type="date" name="date" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Status</label>
<select name="status" class="form-select">
<option>Open</option>
<option>Closed</option>
</select>
</div>

<button type="submit" class="btn btn-primary">Save Complaint</button>
<button type="reset" class="btn btn-secondary" onclick="window.location='dashboard.php';">cancel</button>
</form>
</div>
 
</body>
</html>