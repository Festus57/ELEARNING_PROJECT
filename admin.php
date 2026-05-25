<?php 
include 'connection.php';
if(isset($_POST['uploadimage'])){
    $name=$_POST['name'];
    $file_name=$_FILES['image']['name'];
    $tempname= $_FILES['image']['tmp_name'];
    $Newfile= time(). "_" .$file_name;
    $folder= "images/" .$Newfile;

    $allowed = array("jpg","jpeg","png");
    $ext = pathinfo($Newfile, PATHINFO_EXTENSION);

    if(in_array(strtolower($ext), $allowed)){

        // Use the correct variable here
        $sql = mysqli_query($conn, "INSERT INTO image(file, name)
                                    VALUES('$Newfile', '$name')");

        if($sql){ // ✅ check if query succeeded
            if(move_uploaded_file($tempname, $folder)){
                echo "<script>alert('Image uploaded successfully');</script>";
            } else {
                echo "<script>alert('Upload image failed');</script>";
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
if(isset($_POST['uploadbook'])){
    $name = $_POST['name'];
    $detail =mysqli_real_escape_string($conn, $_POST['detail']);
    $link = $_POST['link'];
    $file_name = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
    $Newfile = time() . "_" . $file_name; // keep same variable
    $folder = "images/" . $Newfile;

    $allowed = array("jpg","jpeg","png");
    $ext = pathinfo($Newfile, PATHINFO_EXTENSION);

    if(in_array(strtolower($ext), $allowed)){

        // Use the correct variable here
        $sql = mysqli_query($conn, "INSERT INTO book(file, name, detail, link)
                                    VALUES('$Newfile', '$name', '$detail', '$link')");

        if($sql){ // ✅ check if query succeeded
            if(move_uploaded_file($tempname, $folder)){
                echo "<script>alert('Image uploaded successfully');</script>";
            } else {
                echo "<script>alert('Upload image failed');</script>";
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



//THE PHP ON UPLOAD LESSON

if(isset($_POST['uploadlesson'])){
    $video=$_POST['video'];
    $name=$_POST['name'];
    $description=$_POST['detail'];
    
    $sql=mysqli_query($conn,"INSERT INTO lesson(video,name,description)
    VALUES('$video','$name','$description')");
    if($sql){
        echo "<script>alert('Upload video successfull');</script>";
    }else{
        echo "<script>alert('Upload video failed');</script>";
    }
}



//THE PHP ON UPLOAD EXERCISES
if(isset($_POST['uploadexercise'])){
    $video = mysqli_real_escape_string($conn, $_POST['video']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['detail']);

    $sql = mysqli_query($conn,"INSERT INTO exercise(video,name,description)
        VALUES('$video','$name','$description')");

    if($sql){
        echo "<script>alert('Upload video successful');</script>";
    }else{
        echo "<script>alert('Upload video failed');</script>";
    }
}




//THE PHP ON UPLOAD SPEAK
if(isset($_POST['uploadspeak'])){
    $video = mysqli_real_escape_string($conn, $_POST['video']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['detail']);

    $sql = mysqli_query($conn,"INSERT INTO speak(video,name,description)
        VALUES('$video','$name','$description')");

    if($sql){
        echo "<script>alert('Upload video successful');</script>";
    }else{
        echo "<script>alert('Upload video failed');</script>";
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
  <div class="admin-query ">
     <div id="" class=" container   p-3 " style="background-color:white;">
    <h5 class="text-primary">Dashboard of Admin</h5>
    <label class="form-text">The action of on E-learning </label>
    <div class="">
        <div class="row gap-2 p-2">
         
        <a href="displaylesson.php" class="btn btn-primary btn-sm">View lesson</a>
        <a href="displayexercise.php" class="btn btn-primary btn-sm">View exercise</a>
        <a href="displayimage.php" class="btn btn-primary btn-sm">View image</a>
        <a href="displaybook.php" class="btn btn-primary btn-sm">View book</a>
        <a href="displayspeak.php" class="btn btn-primary btn-sm">View speak</a> 

        <a href="displayrequest.php" class="btn btn-primary btn-sm">View request</a>
        <a href="displayuser.php" class="btn btn-primary btn-sm">View user</a>
        <a href="admin.php#image" class="btn btn-primary btn-sm">Upload images</a>
        <a href="admin.php#book" class="btn btn-primary btn-sm">Upload books</a>
        <a href="admin.php#lesson" class="btn btn-primary btn-sm">Upload lesson</a>
        <a href="admin.php#exercise" class="btn btn-primary btn-sm">Upload exercise</a>
        <a href="admin.php#speak" class="btn btn-primary btn-sm">Upload to speak english</a>

                </div>
    </div>
  </div>
</div>
<hr>
    <div class="top">
        <a href="#">Top</a>
    </div>

  <div  class="d-flex"  style="background-color:white;">
    <div id="admin" class=" container w-25  p-3 shadow-lg" style="background-color:white;">
    <h5 class="text-primary">Dashboard of Admin</h5>
    <label class="form-text">The action of on E-learning </label>
    <div class="">
        <div class="row gap-2 p-3">
        <a href="displaylesson.php" class="btn btn-primary btn-sm">View lesson</a>
        <a href="displayexercise.php" class="btn btn-primary btn-sm">View exercise</a>
        <a href="displayimage.php" class="btn btn-primary btn-sm">View image</a>
        <a href="displaybook.php" class="btn btn-primary btn-sm">View book</a>
        <a href="displayspeak.php" class="btn btn-primary btn-sm">View speak</a> 
        <a href="displayrequest.php" class="btn btn-primary btn-sm">View request</a>
        <a href="displayuser.php" class="btn btn-primary btn-sm">View user</a>
        <a href="admin.php#image" class="btn btn-primary btn-sm">Upload images</a>
        <a href="admin.php#book" class="btn btn-primary btn-sm">Upload books</a>
        <a href="admin.php#lesson" class="btn btn-primary btn-sm">Upload lesson</a>
        <a href="admin.php#exercise" class="btn btn-primary btn-sm">Upload exercise</a>
        <a href="admin.php#speak" class="btn btn-primary btn-sm">Upload to speak english</a>
                </div>
    </div>
   </div>
   <div class="container mb-2 p-5" style="
   overflow-y: scroll; height:80vh;
   ">
    <div class="p-1">
   <h5><b>Admin Activities</b></h5>
   <div class="form-text">
      <p>The <b class="text-primary">Admin Page</b> is a private dashboard where the administrator controls 
        and manages everything in the system. It is not accessible to normal users or students.
         Only someone with the role of “admin” can log in and see this page. It acts like the control
         room of your E-Learning platform, where all content and users are managed.</p>

         <p><b class="primary">Upload lessons (videos)</b> means the admin can add new lesson videos to the website.
            For example, if you create a grammar lesson about present tense, 
            the admin uploads the video file, adds a title and description, and saves it to the
             database. Once uploaded, students can view that lesson on the lesson page.</p>

           <p><b class="text-primary">Upload exercises</b> means the admin can add practice materials related to lessons. 
            These can be exercise videos, quizzes, or practice activities. This allows students 
            to test what they have learned after watching lessons. 
            The admin controls what exercises appear on the exercises page.</p>

            <p><b class="text-primary">Add books</b> means the admin can upload book information to the platform.
                 This may include the book title, image (cover), price, and possibly a PDF file. 
                These books are then displayed on the books page for students to view.</p>

            <p><b class="text-primary">Add speaking videos</b> means the admin can upload videos specifically for speaking
                 and pronunciation practice. These videos help students improve their fluency and 
                 confidence in speaking English. 
                The admin decides which speaking materials are available on the speaking page.</p>

            <p><b class="text-primary">Manage users</b> means the admin can see all registered users in the system.
                 The admin can check their information, change their role (for example, from student to admin),
                 or monitor their activity. This helps keep the system organized and secure.</p>

            <p><b class="text-primary">Delete or edit content</b> means the admin can modify or remove any lesson,
                 exercise, book, or speaking video. If there is a mistake in a lesson title or a wrong 
                 video is uploaded, the admin can edit it.
                 If content is no longer needed, the admin can delete it completely from the system.</p>
   </div>
</div>
<div class="container p-2 text-center shadow-lg" id="image" >
    <h5 class="text-primary "><b>Upload Images</b></h5>
<form method="post" enctype="multipart/form-data">
    <input type="file" class="form-control" placeholder="Image of books" name="image" required><br>
    <input type="text" class="form-control" placeholder="Name of book" name="name" required><br>
    <button type="submit" name="uploadimage" class="btn btn-primary w-100" >Upload</button>
 </form>
</div>
<div class="container p-2 text-center shadow-lg" id="book" >
    <h5 class="text-primary "><b>Upload Books</b></h5>
<form method="post" enctype="multipart/form-data">
    <input type="file" class="form-control" placeholder="Image of books" name="image" required><br>
    <input type="text" class="form-control" placeholder="Name of book" name="name" required><br>
    <input type="text" class="form-control" placeholder="Details of books" name="detail" required><br>
    <input type="text" class="form-control" placeholder="Link of books" name="link" required><br>
    <button type="submit" name="uploadbook" class="btn btn-primary w-100" >Upload</button>
 </form>
</div>
<div class="container p-2 text-center shadow-lg mt-5" id="lesson" >
    <h5 class="text-primary "><b>Upload Lessons Video</b></h5>
<form method="post" enctype="multipart/form-data">
    <input type="text" class="form-control" placeholder="Youtube-links" name="video" required><br>
    <input type="text" class="form-control" placeholder="Name of video" name="name" required><br>
    <textarea class="form-control" placeholder="Describe video" name="detail" required></textarea><br>
    <button type="submit" name="uploadlesson" class="btn btn-primary w-100" >Upload</button>
 </form>
</div>
<div class="container p-2 text-center shadow-lg mt-5" id="exercise" >
    <h5 class="text-primary "><b>Upload Exercises Video</b></h5>
<form method="post" enctype="multipart/form-data">
    <input type="text" class="form-control" placeholder="Youtube-links" name="video" required><br>
    <input type="text" class="form-control" placeholder="Name of video" name="name" required><br>
    <textarea class="form-control" placeholder="Describe video" name="detail" required></textarea><br>
    <button type="submit" name="uploadexercise" class="btn btn-primary w-100">Upload</button>
 </form>
</div>
<div class="container p-2 text-center shadow-lg mt-5" id="speak" >
    <h5 class="text-primary "><b>Upload Speak English </b></h5>
<form method="post" enctype="multipart/form-data">
    <input type="text" class="form-control" placeholder="Youtube-links" name="video" required><br>
    <input type="text" class="form-control" placeholder="Name of vieo" name="name" required><br>
    <textarea class="form-control" placeholder="Describe video" name="detail" required></textarea><br>
    <button type="submit" name="uploadspeak" class="btn btn-primary w-100">Upload</button>
 </form>
</div>
   </div>
  </div>
      <div class="copy-right">
      <label>Copyright © 2025 E-Learning. All rights reserved.</label>
    </div>

      <script src="inde.js"></script>
</body>
</html>