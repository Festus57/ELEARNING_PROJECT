<?php 
include 'connection.php';
$id_user=$_GET['eleteuserid'];
$sqluser=mysqli_query($conn,"DELETE FROM signup WHERE id='$id_user'");
if($sqluser){
        echo "<script>alert('User is deleted');
        window.location.href='exercise.php';
        </script>";
}
?>