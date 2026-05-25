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
    <div class="links">
        <a href="index.php">Home</a>
        <a href="index.php#about">About us</a>
        <a href="index.php#service">Our Service</a>
        <a href="index.php#lesson">Our Lesson</a>
        <a href="index.php#contact">Contact</a>
        <button type="submit" onclick=" check()" class="btn btn-primary btn-sm">Go started</button>

    </div>
    <hr>
    <div class="top">
        <a href="#">Top</a>
    </div>
    <div class="word-welcome">
        <h1>Welcome to English Learning</h1>
    </div>
    <div class="contain-image">
        <figure>
            <div class="contain-image-slide">
                <img src="IMG/student2_1.png">
            </div>
            <div class="contain-image-slide">
                <img src="IMG/student2.jpeg">
            </div>
            <div class="contain-image-slide">
                <img src="IMG/student3_1 (1).png">
            </div>
            <div class="contain-image-slide">
                <img src="IMG/student3.jpeg">
            </div>
            <div class="contain-image-slide">
                <img src="IMG/student5.jpeg">
            </div>
            <div class="contain-image-slide">
                <img src="IMG/student7.jpeg">
            </div>
        </figure>
    </div>
    <div class="container about-us "id="about">
        <h2>About Us</h2>
        <label>We are a team of English learners who are passionate about learning English.</label><br>
        <label>Our goal is to help students learn English through fun and interactive lessons.</label><br>
        <label>We believe that learning should be enjoyable and engaging.</label><br>
        <label>We are committed to providing high-quality education to our students.</label><br>
        <label>We are dedicated to making English learning accessible and enjoyable for everyone.</label><br>
        <label>Join us and become a part of our community.</label>
        
    </div>
    <div class=" container  contact-ourservice form-text">
        <div class=" row gap-3">
      <div class=" col-sm  contact"id="contact">
        <h2><b>Contact Us</b></h2> 
        <label>Email: eng@festus.com</label><br>
        <label>Phone: +207-98713792</label><br>
        <label>Address: 123 Main Street,<br> Byumba Rwanda</label><br>
        <label>Website: www.festus.com</label><br>
        <label>Social Media: www.facebook.com</label><br>
        <label>Instagram: www.instagram.com</label><br>
        <label>Youtube: www.youtube.com</label><br>
        <label>Whatsapp: +207-98713792</label>
      </div>
      <div class="col-sm some-lesson"id="lesson">
        <h2>Some of our lessons</h2>
          <label>Lesson 1: Introduction to English</label><br>
          <label>Lesson 2: Basic Vocabulary</label><br>
          <label>Lesson 3: Basic Grammar</label><br>
          <label>Lesson 4: Advanced Vocabulary</label><br>
          <label>Lesson 5: Advanced Grammar</label><br>
          <label>Lesson 6: Conversational English</label><br>
          <label>Lesson 7: Writing and Reading</label><br>
          <label>Lesson 8: Pronunciation and Listening</label>
       </div>
       <div class=" col-sm our-service"id="service">
         <h2>Our Service</h2>
         <label>this is a website that used to learn english in simple way.
            where help all levels such as students learn in university,
            secondary ,primary
            and nursery schools.also in this website you will be
             able to speak english and even write it
            iam sure and I hope you yhat after using and 
            join this website you will solve all problems
            about speaking and write well english</label>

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