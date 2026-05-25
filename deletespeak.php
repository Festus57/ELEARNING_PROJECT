<?php 
include 'connection.php';
$id_speak=$_GET['deletespeakid'];
$sqlspeak=mysqli_query($conn,"DELETE FROM speak WHERE id='$id_speak'");
if($sqlspeak){
        echo "<script>alert('Speaking English video is deleted');
        window.location.href='displayspeak.php';
        </script>";
}
?>