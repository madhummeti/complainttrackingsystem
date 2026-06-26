
<?php include("db.php");

$id = $_POST['id'];
$customer_name = $_POST['customer_name'];
$complaint_category = $_POST['complaint_category'];
$description = $_POST['description'];
$date = $_POST['date'];
$status = $_POST['status'];

$sql = "UPDATE complaints SET customer_name='$customer_name',complaint_category='$complaint_category',description='$description',
date='$date',status='$status' WHERE id='$id'";

if(mysqli_query($conn,$sql))
{
    echo "<script>
    alert('Complaint Updated Successfully!');
    window.location='dashboard.php';
    </script>";
}
else
{
    echo mysqli_error($conn);
}

?>