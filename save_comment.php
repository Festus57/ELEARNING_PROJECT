<?php
include 'connection.php';

if(isset($_POST['video_id']) && isset($_POST['username']) && isset($_POST['comment'])){

    $video_id = mysqli_real_escape_string($conn, $_POST['video_id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $comment  = mysqli_real_escape_string($conn, $_POST['comment']);

    $sql = "INSERT INTO comments (video_id, username, comment)
            VALUES ('$video_id', '$username', '$comment')";

    if(mysqli_query($conn, $sql)){
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error saving comment";
    }
}
?>