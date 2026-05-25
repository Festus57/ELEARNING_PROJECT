<?php 
session_start();
include 'connection.php';
if(isset($_POST['signup'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirm=$_POST['confirm'];
    $role=$_POST['role'];
$sql=mysqli_query($conn,"INSERT INTO signup (email,password,confirm,role)
VALUES ('$email','$password','$confirm','$role')");
if($sql){
    ?>
    <script>
        alert("Sign Up successfull")
        window.location.href="login.php";
    </script>
    <?php
}else{
    echo"Failed try again";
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
    <div class=" menu  shadow-lg p-2">
    <div class="d-flex mb-3 gap-2">
        <a href="index.php">Home</a>
        <a href="index.php#about">About </a>
        <a href="index.php#service"> Service</a>
        <a href="index.php#lesson"> Lesson</a>
        <a href="index.php#contact">Contact</a>
        </div>
        <div class=" container d-flex  gap-2">
        <button type="submit" onclick=" check()" class="btn btn-primary text-light btn-sm">Go started</button>
        <button  onclick="login()" class="btn btn-primary text-light btn-sm">Login</button>
        <button  onclick="signUp()" class="btn btn-primary text-light btn-sm">Sign Up</button>
        <button onclick="darkmode()" class="btn btn-primary text-light btn-sm">Dark mode</button>
        </div>
    </div>
    <div class="links mb-5">
        <a href="index.php">Home</a>
        <a href="index.php#about">About us</a>
        <a href="index.php#service">Our Service</a>
        <a href="index.php#lesson">Our Lesson</a>
        <a href="index.php#contact">Contact</a>
        <button type="submit" onclick=" check()" class="btn btn-primary btn-sm">Go started</button>

    </div>

    <div class="">
        <div id="signup2" class=" container mt-5  shadow-lg p-4 text-center" style="height:90vh;">
         <div class="c" style=" text-align: center;">
        <img src="IMG/signup2.jpeg">
       </div>
            <h1>Sign Up</h1>
            <form id="signupForm" method="post">

                <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email" required><br>
                <input type="password" class="form-control" id="password" placeholder="Enter your password" name="password" required><br>

                <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm your password" name="confirm" required><br>
                
                <select required class="form-control" name="role">
                    <option>--- choose role---</option>
                    <option>User</option>
                    <option>Admin</option>
                </select><br>
                <button type="submit" name="signup" class="btn btn-primary">Sign Up</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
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