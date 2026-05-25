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

     <div class="container">
      <div class="row" style=" display:flex; justify-content:center;">

<div class="container my-4" style="display:flex; justify-content:center;">
    <div id="search" class="bg-danger rounded p-1">
        <form method="POST" class="d-flex gap-2">
            <input type="text" 
                   name="search" 
                   class="form-control" 
                   placeholder="Search anything..." 
                   required>
            <button type="submit" 
                    name="searchbtn" 
                    class="btn btn-light">
                Search
            </button>
        </form>
    </div>
</div>

<hr>

<div class="container">
<div class="row">

<?php
include 'connection.php';

if(isset($_POST['searchbtn'])){

    $search_input = mysqli_real_escape_string($conn, $_POST['search']);

    // Break sentence into words
    $keywords = explode(" ", $search_input);

    // Build dynamic WHERE condition
    $conditions = [];

    foreach($keywords as $word){
        $word = trim($word);
        if(!empty($word)){
            $conditions[] = "name LIKE '%$word%' 
                             OR detail LIKE '%$word%'";
        }
    }

    // Join conditions with OR
    $whereClause = implode(" OR ", $conditions);

    // Final SQL
    $sql = "
    SELECT id, name, detail, file,link, 'book' AS source FROM book 
    WHERE $whereClause
    ";
     
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        echo "<div class='text-success mb-3'>
                <b>".mysqli_num_rows($result)." results found</b>
              </div>";

        while($row = mysqli_fetch_assoc($result)){
          ?>
                <div class="col-md-3 md-4 mb-5">
       <div class="card shadow h-100 text-center">

       <img src="images/<?php echo $row['file'] ?>" id="openbook" class="">

         <div class="container form-text pb-2">
           <label class=""><b><?php echo $row['name']; ?></b></label>
           <p class=""><?php echo $row['detail']; ?></p>
          <div class="">
           <a href="download.php?url=<?php echo urlencode($row['link']); ?>" 
            class="btn btn-outline-danger btn-sm me-5">
            Download
           </a>
           <a href="<?php echo $row['link']; ?>" class="btn btn-outline-success btn-sm">Read</a>
        </div>
          </div>
        </div>
        <?php
             }
    } else {
        echo "<div class='text-center text-danger'>
                <h4>Your seach are not complety!<br> try again to search meaningfully Sentences</h4>
              </div>";
    }
}
?>
      </div>
</div>
</div>
</div>

  <div class="row container d-flex " style="">
<div class="col-sm ms-5">
    <b>English grammar Books</b><br>
    <label class="form-text">those are contain many difference grammar books with helping every<br> one who is interesited
      by this E-learning to increase thier skills and <br> knowledge in english </label>
</div>
    <div class="book-image col-sm w-100 mt-2">
    <img src="IMG/cover book.jpeg" style="    height: 100px;
    width: 230px;">
</div>
  </div>
  <hr>
  <div class="container">
  <label> <b>Category of English Books :</b></label>
               
   <div class="container my-2">
      <b>Story english books here</b><br><br>
      <div class="row">
        <?php  
        include 'connection.php';
        $sql=mysqli_query($conn,"SELECT * FROM book ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($sql)) {

    ?>

      <div class="col-md-3 md-4 mb-5">
       <div class="card shadow h-100 text-center">

       <img src="images/<?php echo $row['file'] ?>" id="openbook" class="">

         <div class="container form-text pb-2">
           <label class=""><b><?php echo $row['name']; ?></b></label>
           <p class=""><?php echo $row['detail']; ?></p>
           <div class="">
           <a href="download.php?url=<?php echo urlencode($row['link']); ?>" 
            class="btn btn-outline-danger btn-sm me-5">
            Download
           </a>
           <a href="<?php echo $row['link']; ?>" class="btn btn-outline-success btn-sm">Read</a>
           </div>
        </div>
          </div>
        </div>
        <?php } ?>
      </div>
</div>
  
</div>
      <div class="top">
        <a href="#">Top</a>
    </div>
    <div class="copy-right">
      <label>Copyright © 2025 E-Learning. All rights reserved.</label>
    </div>

    <script src="inde.js"></script>
</body>

</html>