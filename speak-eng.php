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
                             OR description LIKE '%$word%'";
        }
    }

    // Join conditions with OR
    $whereClause = implode(" OR ", $conditions);

    // Final SQL
    $sql = "
    SELECT id, name, description, video, 'speak' AS source FROM speak 
    WHERE $whereClause
    ";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        echo "<div class='text-success mb-3'>
                <b>".mysqli_num_rows($result)." results found</b>
              </div>";

        while($row = mysqli_fetch_assoc($result)){
$video_idspeak = "";

// Normal watch link
if (preg_match("/v=([^&]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Short youtu.be link
elseif (preg_match("/youtu\.be\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Embed link
elseif (preg_match("/embed\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Shorts link
elseif (preg_match("/shorts\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Live link
elseif (preg_match("/live\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Construct the full YouTube URL
$youtubeLink = "https://www.youtube.com/watch?v=" . $video_idspeak;
?>
<!-- RESULT CARD -->

<div class="col-md-3 mb-4">
  <div class="card shadow h-100">

    <iframe width="100%" height="150"
      src="https://www.youtube.com/embed/<?php echo $video_idspeak; ?>"
      frameborder="0" allowfullscreen>
    </iframe>

    <div class=" text-center">

    <span class="btn btn-primary btn-sm mt-1 px-3">
      <?php echo $row['source']; ?>
    </span>
</div>
<div class="container text-center form-text pb-2">
           <label class=""><b><?php echo $row['name']; ?></b></label>
           <p class=""><?php echo $row['description']; ?></p>
<div class="text-center">

<!-- DOWNLOAD -->
<a href="#" 
   onclick="downloadVideo('<?php echo $youtubeLink; ?>')" 
   class="btn btn-outline-danger btn-sm">
   Download
</a>

<!-- SHARE -->
<button onclick="openShare('<?php echo $video_idspeak; ?>')" 
        class="btn btn-outline-primary btn-sm">Share</button>


        <!-- SHARE MODAL -->
<div id="shareModal">
    <div class="">
    <h5>Share this video</h5>
    <div id="share2" class="">
    <a id="shareWhatsapp" target="_blank" class="btn btn-success btn-sm">WhatsApp</a>
    <a id="shareFacebook" target="_blank" class="btn btn-primary btn-sm">Facebook</a>
    <a id="shareTwitter" target="_blank" class="btn btn-info btn-sm">Twitter</a>
    <a id="shareInstagram" class="btn btn-danger btn-sm">Instagram</a>
    <button id="copyLink" class="btn btn-secondary btn-sm">Copy Link</button>
    <br><br>
    <button onclick="closeShare()" class="btn btn-danger btn-sm">Close</button>
</div>
</div>
</div>

<!-- COMMENT -->

<!-- COMMENT BOX -->
 <!-- COMMENT BUTTON -->
<button onclick="openComment('<?php echo $video_idspeak; ?>')" 
        class="btn btn-outline-dark btn-sm"> comment</button>
</div>
<!-- COMMENT BOX -->
<div id="commentBox-<?php echo $video_idspeak; ?>" 
     style="display:none;" class="mt-2">

    <form method="POST" action="save_comment.php">
        <input type="hidden" name="video_id" 
               value="<?php echo $video_idspeak; ?>">

        <input type="text" name="username" 
               class="form-control mb-1" 
               placeholder="Your name..." required>

        <textarea name="comment" 
                  class="form-control mb-1" 
                  placeholder="Write comment..." required></textarea>

        <button type="submit" 
                class="btn btn-success btn-sm w-100">Submit</button>
    </form>

    <!-- SHOW COMMENTS -->
     <div class="text-start pt-2"  style="overflow-y: scroll; height:20vh">
        <b class="text-success">Comments for people</b>
    <?php
    $comments = mysqli_query($conn,
        "SELECT * FROM comments 
         WHERE video_id='$video_id' 
         ORDER BY id DESC");

    while($c = mysqli_fetch_assoc($comments)){
    ?>
        <div class="border p-2 mt-2 rounded bg-light text-start">
            <b><?php echo $c['username']; ?></b><br>
            <?php echo $c['comment']; ?><br>
            <small class="text-muted">
                <?php echo $c['created_at']; ?>
            </small>
        </div>
    <?php } ?>
</div>
</div>
                </div>
          </div>
        </div>

<?php
        }

    } else {
        echo "<div class='text-center text-danger'>
                <h4>Something you want is not found</h4>
              </div>";
    }
}
?>

</div>
</div>





    <div class="">
        <div class="container">
            <div class="speak-back">
             <b class="">Learn here to speaking English</b>
            </div>
        <div>
            <div class="container my-5">
        <label><b>Speak English</b></label>
        <p>
        <label>In this part, we will be seen the many difference 
            section part inorder to get <br>the many skills about to speak english. </label> 
</p>
        </div>
        </div>
            
    </div>

    <div class="container">
        <div class="container">
        <label><b>Introduction on how you can know to speak English well for easy way</b></label>
        <p class="form-text">
        <label>In this section, we will be helping you to know how to speak English well.<br>
            On this video can help you to know the way you start this section of  knowing how to speak English well.
        <br>it contain the all steps you need to know to speak English well.</label>
        </p>
        
        </div>
            <hr>
            <div class="container ">
            <label><b>Volcabulary that you need to know to speak English well</b></label>
            <p class="form-text">
            <label>In this section, we will be helping you to know the vocabulary that you 
                need to know to speak English well in your daily life.</label>
            </p>
    </div>
    <div class="volcablary my-5" style="overflow-y: scroll; height:80vh;">
              <div class="row">
        <?php  
        include 'connection.php';
        $sql=mysqli_query($conn,"SELECT * FROM image ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($sql)) {

    ?>

      <div class="col-md-3 md-4 mb-5">
       <div class="card shadow h-100 text-center pb-2" style="border: 3px solid red;">

      <img src="images/<?php echo $row['file']; ?>" 
     onclick="showImage('images/<?php echo $row['file']; ?>')"
     style="cursor:pointer; height:150px;"
     class="img-fluid">

         <div class="container form-text pb-2">
           <label class="mb-2"><b><?php echo $row['name']; ?></b></label>
         </div>
           <div class="">
            <button 
    onclick="showImage('images/<?php echo $row['file']; ?>')" 
    class="btn btn-danger btn-sm w-75 mt-2">
    View image
</button>
           </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>

    <div id="imageViewer" style="
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.9);
    justify-content:center;
    align-items:center;
    z-index:9999;
">

    <span onclick="closeImage()" style="
        position:absolute;
        top:20px;
        right:30px;
        color:white;
        font-size:35px;
        cursor:pointer;
    ">&times;</span>

    <img id="fullImage" style="max-width:90%; max-height:90%;">
</div>

    <img id="fullImage" style="max-width:90%; max-height:90%;">
</div>

              <hr>
    <div class="container my-2">
      <b>Learn to speak english in easy way</b><br><br>
      <div class="row">
        
        <?php 
        
//THE PHP CODE TO DISPLAY THE EXERCISE VIDEO

  $speak=mysqli_query($conn,"SELECT * FROM speak ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($speak)) {

$video_idspeak = "";

// Normal watch link
if (preg_match("/v=([^&]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Short youtu.be link
elseif (preg_match("/youtu\.be\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Embed link
elseif (preg_match("/embed\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Shorts link
elseif (preg_match("/shorts\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Live link
elseif (preg_match("/live\/([^?]+)/", $row['video'], $matches)) {
    $video_idspeak = $matches[1];
}

// Construct the full YouTube URL
$youtubeLink = "https://www.youtube.com/watch?v=" . $video_idspeak;
?>

        <div class="col-md-3 md-4 mb-5">
          <div class="card shadow h-100" id="lesson_video">
               <iframe width="100%" height="110" id="lesson_videos"
                  src="https://www.youtube.com/embed/<?php echo $video_idspeak; ?>" 
                    frameborder="0" allowfullscreen>
                </iframe>
                <div class="container form-text pb-2">
                  <label class=""><b><?php echo $row['name']; ?></b></label>
                  <p class="pb-1" style="font-size:12px;"><?php echo $row['description']; ?></p>
<div class="text-center">

<!-- DOWNLOAD -->
<a href="#" 
   onclick="downloadVideo('<?php echo $youtubeLink; ?>')" 
   class="btn btn-outline-danger btn-sm">
   Download
</a>

<!-- SHARE -->
<button onclick="openShare('<?php echo $video_idspeak; ?>')" 
        class="btn btn-outline-primary btn-sm">Share</button>

        <!-- SHARE MODAL -->
<div id="shareModal">
    <div class="">
    <h5>Share this video</h5>
    <div id="share2" class="">
    <a id="shareWhatsapp" target="_blank" class="btn btn-success btn-sm">WhatsApp</a>
    <a id="shareFacebook" target="_blank" class="btn btn-primary btn-sm">Facebook</a>
    <a id="shareTwitter" target="_blank" class="btn btn-info btn-sm">Twitter</a>
    <a id="shareInstagram" class="btn btn-danger btn-sm">Instagram</a>
    <button id="copyLink" class="btn btn-secondary btn-sm">Copy Link</button>
    <br><br>
    <button onclick="closeShare()" class="btn btn-danger btn-sm">Close</button>
</div>
</div>
</div>


<!-- COMMENT BOX -->
 <!-- COMMENT BUTTON -->
<button onclick="openComment('<?php echo $video_idspeak; ?>')" 
        class="btn btn-outline-dark btn-sm"> comment</button>
</div>
<!-- COMMENT BOX -->
<div id="commentBox-<?php echo $video_idspeak; ?>" 
     style="display:none;" class="mt-2">

    <form method="POST" action="save_comment.php">
        <input type="hidden" name="video_id" 
               value="<?php echo $video_idspeak; ?>">

        <input type="text" name="username" 
               class="form-control mb-1" 
               placeholder="Your name..." required>

        <textarea name="comment" 
                  class="form-control mb-1" 
                  placeholder="Write comment..." required></textarea>

        <button type="submit" 
                class="btn btn-success btn-sm w-100">Submit</button>
    </form>

    <!-- SHOW COMMENTS -->
     <div class="text-start pt-2"  style="overflow-y: scroll; height:20vh">
        <b class="text-success">Comments for people</b>
    <?php
    $comments = mysqli_query($conn,
        "SELECT * FROM comments 
         WHERE video_id='$video_idspeak' 
         ORDER BY id DESC");

    while($c = mysqli_fetch_assoc($comments)){
    ?>
        <div class="border p-2 mt-2 rounded bg-light text-start">
            <b><?php echo $c['username']; ?></b><br>
            <?php echo $c['comment']; ?><br>
            <small class="text-muted">
                <?php echo $c['created_at']; ?>
            </small>
        </div>
    <?php } ?>
</div>
</div>
                </div>
          </div>
        </div>
        <?php } ?>  
    </div>      
  </div>
</div>
</div>
</div>
</div>

          <div class="top">
        <a href="#">Top</a>
    </div>
         <div class="copy-right">
        <label>Copyright © 2025 E-Learning. All rights reserved.</label>
     </div>
     <script>
function showImage(src){
    document.getElementById("imageViewer").style.display = "flex";
    document.getElementById("fullImage").src = src;
}

function closeImage(){
    document.getElementById("imageViewer").style.display = "none";
}
</script>
    <script src="inde.js"></script>
    </body>
    </html>