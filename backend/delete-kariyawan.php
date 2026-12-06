<?php
  include('../database/config.php');
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }
  if (empty($_SESSION['id_admin'])) {
    header('Location:../index.php');
    exit;
  }
  $id = $_GET['id'];
  if ($mysqli->query("DELETE FROM tb_kariyawan WHERE id_kariyawan='$id'")) {
    header("Location:../admin/master-user.php");
  } else {
    echo "gagal menghapus!";
  }
 ?>
