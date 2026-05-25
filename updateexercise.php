<?php
include 'connection.php';
$id=$_GET['updateexerciseid'];
$sql=mysqli_query($conn,"SELECT * FROM exercise WHERE id='$id'");
$row=mysqli_fetch_assoc($sql);
    $video=$row['video'];
    $name=$row['name'];
    $description=$row['description'];

if(isset($_POST['updatelesson'])){
    $video=$_POST['video'];
    $name=$_POST['name'];
    $description = mysqli_real_escape_string($conn, $_POST['detail']);
    
    $sql=mysqli_query($conn,"UPDATE exercise SET video='$video',
     name='$name',description='$description' WHERE id='$id'");
    if($sql){
        echo "<script>alert('Update video successfull');
        window.location.href='exercise.php';
        </script>";
    }else{
        echo "<script>alert('Update video failed');</script>";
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
<div class="container p-2 text-center shadow-lg pb-5" id="lesson" style="margin-top:80px;margin-bottom:70px;" >
    <h5 class="text-primary "><b>Update Exercise Video</b></h5>
<form method="post" enctype="multipart/form-data">
    <input type="text" class="form-control" placeholder="Youtube-links" name="video" 
    value="<?php echo $row['video']?>"><br>
    <input type="text" class="form-control" placeholder="Name of video" name="name"
    value="<?php echo $row['name']?>"><br>
    <input type="test" class="form-control" placeholder="Describe video" name="detail" value="<?php echo $row['description'] ?>"><br>
    <button type="submit" name="updatelesson" class="btn btn-primary w-100">Update</button><br><br>
      <a href="displayexercise.php" class="btn btn-primary btn-sm w-100">Back</a>
 </form>
</div>
      <div class="copy-right">
      <label>Copyright © 2025 E-Learning. All rights reserved.</label>
    </div>

      <script src="inde.js"></script>
</body>
</html>