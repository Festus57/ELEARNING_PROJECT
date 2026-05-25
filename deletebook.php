<?php 
include 'connection.php';
$id_book=$_GET['deletebookid'];
$sqlbook=mysqli_query($conn,"DELETE FROM book WHERE id='$id_book'");
if($sqlbook){
        echo "<script>alert('Book is deleted');
        window.location.href='displaybook.php';
        </script>";    
}
?>
