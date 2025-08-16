<?php
session_start();
require 'header.php';
$get_Username = $_SESSION['username'];
$result = mysqli_query($conn, "SELECT * FROM user WHERE username ='$get_Username'") or die(mysqli_error($conn));
$data = mysqli_fetch_assoc($result);

if(@$_SESSION['status']!="login")
{
  header("location:login.php");
}

?>

  <?php 
  if(isset($_GET['page'])){
    $page = $_GET['page'];

    switch ($page) {
      case 'home':
        include "halaman/home.php";
        break;
        case 'job':
        include "halaman/job.php";
        break;
        case 'profile':
        include "halaman/profile.php";
        break;  
        case 'editprofile':
        include "halaman/edit.php";
        break;   
        case 'keamanan_akun':
        include "halaman/keamanan_akun.php";
        break;   
        case 'logout':
        include "halaman/logout.php";
        break; 
        case 'start_ehm':
        include "halaman/start_job.php";
        break; 
        case 'stop_ehm':
        include "halaman/stop_ehm.php";
        break;     
        default:
    }
  }else{
    include "halaman/home.php";
  }

  ?>

<!-- Bottom Navbar -->
<nav class="navbar navbar-light bg-white navbar-expand d-md-none d-lg-none d-xl-none fixed-bottom">
  <ul class="navbar-nav nav-justified w-100 ul">
    <li class="nav-item">
      <a href="?page=home" class="nav-link <?php echo ($page == "home" ? "active text-danger fw-bolder" : "-")?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
          <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
        </svg>
        <span class="small d-block">Home</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="?page=job" class="nav-link <?php echo ($page == "job" ? "active text-danger fw-bolder" : "-")?>">
        <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" fill="currentColor" class="bi bi-broadcast-pin" viewBox="0 0 16 16">
          <path d="M3.05 3.05a7 7 0 0 0 0 9.9.5.5 0 0 1-.707.707 8 8 0 0 1 0-11.314.5.5 0 0 1 .707.707m2.122 2.122a4 4 0 0 0 0 5.656.5.5 0 1 1-.708.708 5 5 0 0 1 0-7.072.5.5 0 0 1 .708.708m5.656-.708a.5.5 0 0 1 .708 0 5 5 0 0 1 0 7.072.5.5 0 1 1-.708-.708 4 4 0 0 0 0-5.656.5.5 0 0 1 0-.708m2.122-2.12a.5.5 0 0 1 .707 0 8 8 0 0 1 0 11.313.5.5 0 0 1-.707-.707 7 7 0 0 0 0-9.9.5.5 0 0 1 0-.707zM6 8a2 2 0 1 1 2.5 1.937V15.5a.5.5 0 0 1-1 0V9.937A2 2 0 0 1 6 8"/>
        </svg>
        <span class="small d-block">Job</span>
      </a>
    </li>
    <li class="nav-item">
      <a href="?page=profile" class="nav-link <?php echo ($page == "profile" ? "active text-danger fw-bolder" : "-")?>"><svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" fill="currentColor" class="bi bi-person-check" viewBox="0 0 16 16">
        <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/>
        <path d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z"/>
      </svg>
      <span class="small d-block">Profile</span>
    </a>
  </li>
</ul>