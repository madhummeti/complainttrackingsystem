
<?php include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM complaints WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Complaint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2>Edit Complaint</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="mb-3">
<label>Customer Name</label>
<input type="text" name="customer_name" class="form-control"
value="<?php echo $row['customer_name']; ?>">
</div>

<div class="mb-3">
<label>Complaint Category</label>
<select name="complaint_category" class="form-select">
<option <?php if($row['complaint_category']=="Hardware") echo "selected"; ?>>Hardware</option>
<option <?php if($row['complaint_category']=="Software") echo "selected"; ?>>Software</option>
<option <?php if($row['complaint_category']=="Network") echo "selected"; ?>>Network</option>
<option <?php if($row['complaint_category']=="Billing") echo "selected"; ?>>Billing</option>
<option <?php if($row['complaint_category']=="Other") echo "selected"; ?>>Other</option>
</select>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"><?php echo $row['description']; ?></textarea>
</div>

<div class="mb-3">
<label>Date</label>
<input type="date" name="date" class="form-control" value="<?php echo $row['date']; ?>">
</div>

<div class="mb-3">
<label>Status</label>
<select name="status" class="form-select">
<option <?php if($row['status']=="Open") echo "selected"; ?>>Open</option>
<option <?php if($row['status']=="Closed") echo "selected"; ?>>Closed</option>
</select>

</div>

<button class="btn btn-primary">Update Complaint</button>
<button class="btn btn-secondary" onclick="window.location='dashboard.php';">cancel</button>

</form>

</div>

</body>
</html>