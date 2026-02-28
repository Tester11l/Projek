<?php
session_start();
if($_SESSION['role']=='admin'){
    header("Location: dashboard_admin.php");
}else{
    header("Location: dashboard_user.php");
}
