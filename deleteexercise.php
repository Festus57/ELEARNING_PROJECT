<?php 
include 'connection.php';
$id_exercise=$_GET['deleteexerciseid'];
$sqlexercise=mysqli_query($conn,"DELETE FROM exercise WHERE id='$id_exercise'");
if($sqlexercise){
        echo "<script>alert('Exercise video is deleted');
        window.location.href='displayexercise.php';
        </script>";
}
?>