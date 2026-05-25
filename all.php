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

<div class="container my-4 " style="display:flex; justify-content:center;">
    <div id="search" class="bg-danger  rounded p-1">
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
    SELECT id, name, description, video, 'Lesson' AS source FROM lesson 
    WHERE $whereClause

    UNION

    SELECT id, name, description, video, 'Exercise' AS source FROM exercise 
    WHERE $whereClause

    UNION

    SELECT id, name, description, video, 'Speak' AS source FROM speak 
    WHERE $whereClause
    ";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        echo "<div class='text-success mb-3'>
                <b>".mysqli_num_rows($result)." results found</b>
              </div>";

        while($row = mysqli_fetch_assoc($result)){
$video_id = "";

// Normal watch link
if (preg_match("/v=([^&]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Short youtu.be link
elseif (preg_match("/youtu\.be\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Embed link
elseif (preg_match("/embed\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Shorts link
elseif (preg_match("/shorts\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Live link
elseif (preg_match("/live\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Construct the full YouTube URL
$youtubeLink = "https://www.youtube.com/watch?v=" . $video_id;
?>
<!-- RESULT CARD -->

<div class="col-md-3 mb-4">
  <div class="card shadow h-100">

    <iframe width="100%" height="150"
      src="https://www.youtube.com/embed/<?php echo $video_id; ?>"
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
<button onclick="openShare('<?php echo $video_id; ?>')" 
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
<button onclick="openComment('<?php echo $video_id; ?>')" 
        class="btn btn-outline-dark btn-sm"> comment</button>
</div>
<!-- COMMENT BOX -->
<div id="commentBox-<?php echo $video_id; ?>" 
     style="display:none;" class="mt-2">

    <form method="POST" action="save_comment.php">
        <input type="hidden" name="video_id" 
               value="<?php echo $video_id; ?>">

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
                <h4>No content found containing: $search</h4>
              </div>";
    }
}
?>

</div>
</div>


   
<hr>
  <div class="container">
    <div class="container">
      <label><b>English languege is most Useful</b></label><br><br>
      <p class="form-text">Practicing <b class="text-primary">English</b> speaking through these exercises is essential 
        for building fluency and confidence, moving beyond just studying grammar 
        to actively using the language. In this lesson, we will focus on interactive 
        communication, allowing you to improve your pronunciation and vocabulary in 
        real-world contexts. By participating in these speaking tasks, you will learn to
         think faster in English and reduce hesitation, 
        transforming your language knowledge into natural conversation skills.</p>
      
      <p class="form-text"><b>Key Focus for Today:</b><br>
   Active Engagement: Use new vocabulary to express ideas.<br>
   Fluency First: Focus on communicating meaning rather than perfect grammar.<br>
   Interactive Practice: Participate in discussions, role-plays, or storytelling.</p>  
    </div>
    <hr>
    <div class="container my-2">
      <b>Learn english here</b><br><br>
      <div class="row">
        <?php  
        include 'connection.php';
        $sql=mysqli_query($conn,"SELECT * FROM lesson ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($sql)) {

$video_id = "";

// Normal watch link
if (preg_match("/v=([^&]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Short youtu.be link
elseif (preg_match("/youtu\.be\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Embed link
elseif (preg_match("/embed\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Shorts link
elseif (preg_match("/shorts\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Live link
elseif (preg_match("/live\/([^?]+)/", $row['video'], $matches)) {
    $video_id = $matches[1];
}

// Construct the full YouTube URL
$youtubeLink = "https://www.youtube.com/watch?v=" . $video_id;
?>

        <div class="col-md-3 md-4 mb-5">
          <div class="card shadow h-100" id="lesson_video">
               <iframe width="100%" height="110" id="lesson_videos"
                  src="https://www.youtube.com/embed/<?php echo $video_id; ?>" 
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
<button onclick="openShare('<?php echo $video_id; ?>')" 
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
<button onclick="openComment('<?php echo $video_id; ?>')" 
        class="btn btn-outline-dark btn-sm"> comment</button>
</div>
<!-- COMMENT BOX -->
<div id="commentBox-<?php echo $video_id; ?>" 
     style="display:none;" class="mt-2">

    <form method="POST" action="save_comment.php">
        <input type="hidden" name="video_id" 
               value="<?php echo $video_id; ?>">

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
</div>        </div>
          </div>
        </div>
        <?php } ?>  
    </div>      
  </div>
</div>
</div>
        <hr>
    <div class="container my-2">
      <b>Learn english here & make exercises</b><br><br>
      <div class="row">
        
        <?php 
        
//THE PHP CODE TO DISPLAY THE EXERCISE VIDEO

  $exer=mysqli_query($conn,"SELECT * FROM exercise ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($exer)) {

$video_idex = "";

// Normal watch link
if (preg_match("/v=([^&]+)/", $row['video'], $matches)) {
   $video_idex = $matches[1];
}

// Short youtu.be link
elseif (preg_match("/youtu\.be\/([^?]+)/", $row['video'], $matches)) {
    $video_idex = $matches[1];
}

// Embed link
elseif (preg_match("/embed\/([^?]+)/", $row['video'], $matches)) {
    $video_idex = $matches[1];
}

// Shorts link
elseif (preg_match("/shorts\/([^?]+)/", $row['video'], $matches)) {
    $video_idex = $matches[1];
}

// Live link
elseif (preg_match("/live\/([^?]+)/", $row['video'], $matches)) {
    $video_idex = $matches[1];
}

// Construct the full YouTube URL
$youtubeLink = "https://www.youtube.com/watch?v=" . $video_idex;
?>
        <div class="col-md-3 md-4 mb-5">
          <div class="card shadow h-100" id="lesson_video">
               <iframe width="100%" height="110" id="lesson_videos"
                  src="https://www.youtube.com/embed/<?php echo $video_idex; ?>" 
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
<button onclick="openShare('<?php echo $video_idex; ?>')" 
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
<button onclick="openComment('<?php echo $video_idex; ?>')" 
        class="btn btn-outline-dark btn-sm"> comment</button>
</div>
<!-- COMMENT BOX -->
<div id="commentBox-<?php echo $video_idex; ?>" 
     style="display:none;" class="mt-2">

    <form method="POST" action="save_comment.php">
        <input type="hidden" name="video_id" 
               value="<?php echo $video_idex; ?>">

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
         WHERE video_id='$video_idex' 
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





          <hr>
    <div class="container my-2">
      <b>Learn english here & make exercises</b><br><br>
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
      <div class="top">
        <a href="#">Top</a>
    </div>
         <div class="copy-right">
        <label>Copyright © 2025 E-Learning. All rights reserved.</label>
     </div>
  <script src="inde.js"></script>
</body>
</html>