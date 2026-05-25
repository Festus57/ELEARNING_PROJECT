<?php 
include 'connection.php';

// COUNT TOTAL USERS
$count_query = mysqli_query($conn, "SELECT COUNT(*) AS total_users FROM signup");
$count_result = mysqli_fetch_assoc($count_query);
$total_users = $count_result['total_users'];

// FETCH ALL USERS
$sql = mysqli_query($conn,"SELECT * FROM signup");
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
    <div class=" menu container shadow-lg p-2">
    <div id="alink" class="d-flex ms-1  mb-1 gap-2">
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
        <div class="top">
        <a href="#">Top</a>
    </div>
  <div class="container my-5">
    <div class="container  p-5 shadow-lg">
      <div class="container my-5">

    <!-- ✅ DASHBOARD CARD -->
     
    <div class="row mb-4">
        <div class="">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5>Total Users</h5>
                    <h1><?php echo $total_users; ?></h1>
                    <p>Registered Users</p>
                </div>
            </div>
        </div>
    </div>

        <b>Speak videos on speak page</b>
        <p class="form-text">Here you can  delete the Requested</p>
        <a href="admin.php" class="btn btn-primary">Back on Dashboard</a>
    </div>
    <div class="container text-center">
      <b>All  Users access <label class="text-primary">E-learning</label> website</b>
      <?php 
      include 'connection.php';
      $sql=mysqli_query($conn,"SELECT * FROM signup");
      
      ?>
      <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>S1 no</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created_at</th>
            <th>Optionality</th>
          </tr>
        </thead>
        <?php  while($row=mysqli_fetch_assoc($sql)){?>
        <tbody>
          <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td><?php echo $row['role'] ?></td>
            <td><?php echo $row['created_at'] ?></td>
            <td>
              <a href="deleteuser.php?deleteuserid=<?php echo$row['id'] ?>" class="btn btn-danger">Delete</a>
            </td>
          </tr>
        </tbody>
        <?php } ?>
      </table>
     </div>
    </div>
  </div>
</body>
</html>