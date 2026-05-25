<?php 
include 'connection.php';
$id_request=$_GET['deleterequestid'];
$sqlrequest=mysqli_query($conn,"DELETE FROM request WHERE id='$id_request'");
if($sqlrequest){
        echo "<script>alert('User request is deleted');
        window.location.href='displayrequest.php';
        </script>";
}
?>