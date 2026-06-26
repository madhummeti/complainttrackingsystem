<?php include("db.php"); ?>
<?php include("dashboard.php");?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"></head>
<body>

<div class="content">
<h2> Complaint tracking System</h2>
<br>
<div class="row">
<div class="col-md-3">
<div class="card bg-primary text-white p-3">
<h5>Total Complaints</h5>
<h2></h2>
</div>
</div>

<div class="col-md-3">
<div class="card bg-warning text-dark p-3">
<h5>Open</h5>
<h2></h2>
</div>
</div>

<div class="col-md-3">
<div class="card bg-success text-white p-3">
<h5>Closed</h5>
<h2></h2>
</div>
</div>

<div class="col-md-3">
<div class="card bg-info text-white p-3">
<h5>Categories</h5>
<h2></h2>
</div>
</div>
</div>
<br>

<div class="row">
<div class="col-md-6">
<div class="card p-3">
<h4>Complaint Summary</h4>
<hr>
<p>Total Complaints :</p>
<p>Open Complaints : </p>
<p>Closed Complaints :</p>
</div>
</div>


<div class="col-md-6">
<div class="card p-3">
<h4>Category-wise Report</h4>
<hr>
<p>Hardware : 5</p>
<p>Software : 7</p>
<p>Network : 4</p>
<p>Others : 4</p>
</div>
</div>
</div>
<br>

<?php
$conn = mysqli_connect("localhost","root","","track");

$result = mysqli_query($conn, "SELECT * FROM complaints");?>

<h3>Complaint Records</h3>

 <table class="table table-striped table-bordered">
 <tr>
  <th>ID</th>
  <th>Customer</th>
  <th>Category</th>
  <th>Description</th>
   <th>Date</th>
   <th>Status</th>
   <th>Edit</th>
   <th>Delete</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)){
    ?>
    <tr>
<td><?php echo $row['id']?></td>
<td><?php echo $row['customer_name']?></td>
<td><?php echo $row['complaint_category']?></td>
<td><?php echo $row['description']?></td>
<td><?php echo $row['date']?></td>
<td><?php echo $row['status']?></td>
<td><a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a></td>
<td><a href="delete.php?id=<?php echo $row['id']; ?>"class="btn btn-danger btn-sm" 
onclick="return confirm('confiormed?');"> Delete </a>
</td>
</tr>
<?php } ?>


</table>
</div>
</div>
</body>
</html>
