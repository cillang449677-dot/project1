<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Monitoring System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>

<style>
body{margin:0;font-family:Arial;background:#f4f6f9}
.logo-box{
 text-align:center;
 margin-bottom:10px;
}
.sidebar-logo{
  width:90px;     /* ukuran utama */
  max-width:100%;
  height:auto;
}

.sidebar{
position:fixed;left:0;top:0;height:100%;width:200px;
background:#111827;color:#fff;padding:15px
}

.sidebar a{
 margin-top:10px;
 font-size:15px;
 text-align:center;
 letter-spacing:.5px;
}
.sidebar h3{
 margin-top:10px;
 font-size:15px;
 text-align:center;
 letter-spacing:.5px;
}
.sidebar a{display:block;color:#fff;padding:10px;text-decoration:none}
.sidebar a:hover{background:#2563eb}

.main{margin-left:220px;padding:20px}
.card{background:#f8fafc;padding:15px;border-radius:10px;margin-bottom:15px}
.ahu-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(160px,1fr));
gap:10px
}
.ahu-panel{
background:#1f2933;color:#fff;padding:15px;text-align:center;border-radius:8px;cursor:pointer
}
.main{
    margin-left:220px;
    padding:20px;
    min-height:100vh;
    background:linear-gradient(135deg,#eef2f7,#f8fafc);
}

.card{
    background:#fff;
    border-radius:10px;
    padding:15px;
    box-shadow:0 2px 6px rgba(0,0,0,0.08);
}
.main::before{
    content:"";
    position:fixed;
    left:220px;
    right:0;
    top:0;
    bottom:0;
    background:rgba(255,255,255,0.85);
    z-index:-1;
}
.main{
    margin-left:220px;
    padding:20px;
    min-height:100vh;
    background:url('utility.jpg') no-repeat center center;
    background-size:cover;
}
/* TEXT GLOBAL */
h1,h2, h3, h4 {
    font-weight:700;
    color:#fff;
}
  h2,{
    font-weight:700;
    color:#e5e7eb;

  }

/* Judul halaman */
.page-title{
    font-size:22px;
    font-weight:700;
    color:#0f172a;
}

/* Nilai angka monitoring */
.value{
    font-size:26px;
    font-weight:800;
    color:#2563eb;
}

/* Label */
.label{
    font-size:13px;
    font-weight:600;
    color:#6b7280;
}
/* STATUS WARNA */
.text-normal{
    color:#16a34a;
    font-weight:700;
}

.text-warning{
    color:#ca8a04;
    font-weight:700;
}

.text-alarm{
    color:#dc2626;
    font-weight:700;
}

</style>

</head>
<body>
