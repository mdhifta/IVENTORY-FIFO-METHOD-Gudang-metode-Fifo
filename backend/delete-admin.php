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
  if ($mysqli->query("DELETE FROM tb_admin WHERE id_admin='$id'")) {
    header("Location:../admin/master-admin.php");
  } else {
    echo "gagal menghapus!";
  }
 ?>
