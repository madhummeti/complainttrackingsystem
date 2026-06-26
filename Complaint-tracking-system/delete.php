<?php include("db.php");

$id = $_GET['id'];

$sql = "DELETE FROM complaints WHERE id='$id'";

if(mysqli_query($conn, $sql))
{
    echo "<script>
            alert('Complaint Deleted Successfully!');
            window.location='dashboard.php';
          </script>";
}
else
{
    echo "Error: " . mysqli_error($conn);
}
?>