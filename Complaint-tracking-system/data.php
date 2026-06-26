<?php include("db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"></head>
 <style>
h3{
    text-align:center;
 }
  
 </style>
<body>
<?php
$conn = mysqli_connect("localhost","root","","track");

$result = mysqli_query($conn, "SELECT * FROM complaints");?>

<h3 class="mt-5 mb-3">Complaint Tracing System</h3>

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