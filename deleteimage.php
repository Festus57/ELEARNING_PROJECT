<?php 
include 'connection.php';
$id_book=$_GET['deleteimageid'];
$sqlbook=mysqli_query($conn,"DELETE FROM image WHERE id='$id_book'");
if($sqlbook){
        echo "<script>alert('Image is deleted');
        window.location.href='displayimage.php';
        </script>";    
}
?>
