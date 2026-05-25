<?php 
include 'connection.php';
$id_lesson=$_GET['deleteid'];
$sqllesson=mysqli_query($conn,"DELETE FROM lesson WHERE id='$id_lesson'");
if($sqllesson){
        echo "<script>alert('Lesson video is deleted');
        window.location.href='displaylesson.php';
        </script>";
}
?>