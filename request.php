<?php 
include 'connection.php';
if(isset($_POST['request'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $topic=$_POST['topic'];

    $sql=mysqli_query($conn,"INSERT INTO request(name,email,phone,topic)
     VALUES('$name','$email','$phone','$topic')");
     if($sql){
        ?>
        <script>
            alert("Request is submited");
            window.location.href="all.php";
        </script>
        <?php
     }else{
                ?>
        <script>
            alert("Request is not submited try again");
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
  <div class="container my-5">
    <div class="card-md text-center shadow p-4">
        <form method="post">
            <div class="card-header pb-3 text-primary">
               <b> Request the lesson or topic you need to teach you</b>
             </div>
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Full name" name="name" required><br><br>
                <input type="email" class="form-control" placeholder="Email" name="email" required><br><br>
                <input type="number" class="form-control" placeholder="Phone number" name="phone" required><br><br>
                <textarea class="form-control" placeholder="Topic of lesson" name="topic" required></textarea><br><br>
                <button type="submit" class="form-control btn btn-primary" name="request" >Request<button>
            </div>
        </form>
    </div>
  </div>

   <hr>
    <div class="row shadow-lg p-5 bg-secondary text-light d-flex">
        <div class="col-sm container">
            <li><b>Following us:</b></li>
             <p class="form-text">
                Easy to following us with use this platform
             </p>
            <a href="">
                <img src="IMG/Modern badge logo instagram icon _ Premium Vector.jpeg" id="follow" alt="">
            </a>
            <a href="">
                <img src="IMG/what;sup.jpeg" id="follow" alt="">
            </a>
            <a href="">
                <img src="IMG/x.jpeg" id="follow" alt="">
            </a>
            <a href=""><img src="IMG/Facebook logo.jpeg" id="follow" alt="">
        </a>
        </div>
                <div class=" col-sm container">
            <li><b>E-learning Web easy to access:</b></li>
            <p class="form-text">
                An E-learning Web is a website that allows
                 users to learn online easily from anywhere.
                  It provides quick access to learning materials like 
                  courses, books, and videos.
            </p>
  
        </div>

                <div class="col-sm container">
            <li><b>Developer Designer:</b></li>
            <b>Name:</b>Festus Nawuyizere<br>
            <b>Potiflio:</b>https://Festus.n.com,
            <b>Profile:</b><img src="IMG/fesus.jpg" id="follow" alt="">
        </div>
    </div>
     <div class="copy-right">
        
        <label>Copyright © 2025 E-Learning. All rights reserved.</label>
     </div>
  <script src="inde.js"></script>
</body>
</html>