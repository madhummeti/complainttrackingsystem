<?php include ("db.php");?>

<?php
$conn = mysqli_connect("localhost","root","","track");

$customer_name = $_POST['customer_name'];
$category = $_POST['complaint_category'];
$description = $_POST['description'];
$date_raised = $_POST['date'];
$status = $_POST['status'];

$sql = "INSERT INTO complaints VALUES('$id','$customer_name','$complaint_category','$description','$date','$status')";

if(mysqli_query($conn,$sql))
{
     echo "<script>
   alert('Complaint added Successfully!')
     window.location='dashboard.php';
  </script>";
}
mysqli_close($conn);

?>