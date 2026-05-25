<?php 
include 'connection.php';
$id=$_GET['updatebookid'];
$sql=mysqli_query($conn,"SELECT * FROM book WHERE id='$id'");
$row=mysqli_fetch_assoc($sql);
    $name = $row['name'];
    $detail = $row['detail'];
    $link = $row['link'];
    $file_name =$row['file'];


if(isset($_POST['updatebook'])){
    $name = $_POST['name'];
    $detail = $_POST['detail'];
    $link = $_POST['link'];
    $file_name = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
    $Newfile = time() . "_" . $file_name; // keep same variable
    $folder = "images/" . $Newfile;

    $allowed = array("jpg","jpeg","png");
    $ext = pathinfo($Newfile, PATHINFO_EXTENSION);

    if(in_array(strtolower($ext), $allowed)){

        // Use the correct variable here
        $sql = mysqli_query($conn, "UPDATE book SET  file='$Newfile', name='$name',
        detail='$detail',link='$link' WHERE id='$id'");

        if($sql){ // ✅ check if query succeeded
            if(move_uploaded_file($tempname, $folder)){
                echo "<script>alert('Update Book successfully');
                window.location.href='books.php';
                </script>";
            } else {
                echo "<script>alert('Update book failed');</script>";
            }
        } else {
            echo "Database error: " . mysqli_error($conn);
        }

    } else {
        ?>
        <script>
            alert("Image must be have extension of this (JPG,JPEG,PNG)");
        </script>
        <?php
    }
}









?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="inde.css">
  <title>E-Learning</title>
  <link rel="icon" href="IMG/Logo-E.jpg">
</head>

<body>

    <div class="header">
        <div class="">
        <label>E-Learning</label>
     </div>
     <div class="">
        <button class="login" onclick="login()">Login</button>
        <button class="login" onclick="signUp()">Sign Up</button>
        <button onclick="changetoggle()" class="men"><img src="IMG/Menu-removebg-preview.png"></button> 
     </div>
     </div>
    </div>
    <div class=" menu  shadow-lg p-2">
    <div class="d-flex mb-3 gap-2">
    <a href="index.php">Home</a>
    <a href="all.php">All</a>
    <a href="lesson.php">Lesson</a>
    <a href="exercise.php">Exercise</a>
    <a href="books.php">Book</a>
    <a href="speak-eng.php">Speak English</a>
        </div>
        <div class=" container d-flex gap-2">
        <a href="request.php" class="btn btn-primary text-light btn-sm">Ask lesson</a>
        <button  onclick="login()" class="btn btn-primary text-light btn-sm">Login</button>
        <button  onclick="signUp()" class="btn btn-primary text-light btn-sm">Sign Up</button>
        <button onclick="darkmode()" class="btn btn-primary text-light btn-sm">Dark mode</button>
        </div>
    </div>
  <div class="links">
    <a href="index.php">Home</a>
    <a href="all.php">All</a>
    <a href="lesson.php">Lesson</a>
    <a href="exercise.php">Exercise</a>
    <a href="books.php">Book</a>
    <a href="speak-eng.php">Speak English</a>
    <a href="request.php">Request lesson</a>
  </div>
  <hr>
<div class="container p-2 text-center shadow-lg mt-5 mb-5 pb-5" id="book" >
    <h5 class="text-primary "><b>Upload Books</b></h5>
<form method="post" enctype="multipart/form-data">
    <input type="file" class="form-control" placeholder="Image of books" name="image" 
    value="<?php echo $row['file']?>" ><br>
    <input type="text" class="form-control" placeholder="Name of book" name="name"
    value="<?php echo $row['name']?>"><br>
    <input type="text" class="form-control" placeholder="Details of books" name="detail"
    value="<?php echo $row['detail']?>"><br>
    <input type="text" class="form-control" placeholder="Link of books" name="link"
    value="<?php echo $row['link']?>"><br>
    <button type="submit" name="updatebook" class="btn btn-primary w-100">Upload</button><br><br>
    <a href="displaybook.php" class="btn btn-primary btn-sm w-100">Back</a>
 </form>
</div>

      <div class="copy-right">
      <label>Copyright © 2025 E-Learning. All rights reserved.</label>
    </div>

      <script src="inde.js"></script>
</body>
</html>