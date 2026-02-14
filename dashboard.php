<?php include 'header.php'; ?>
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login_process.php");
    exit;
}
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Monitoring</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Chart -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    font-weight:600;
    background:#e9eef3;
}

/* Navbar Logo */
.navbar-logo{
    height:40px;
    width:auto;
}

@media (max-width:576px){
    .navbar-logo{
        height:30px;
    }
}

/* Sidebar */
.sidebar{
    position:fixed;
    top:0;
    bottom:0;
    left:0;
    width:230px;
    padding-top:60px;
    background:#212529;
}

.sidebar a{
    color:#fff;
    padding:12px 20px;
    display:block;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.sidebar a:hover{
    background:#0d6efd;
    padding-left:25px;
}

/* Main content */
.main{
    margin-left:230px;
    padding:20px;
    min-height:100vh;
    background:linear-gradient(135deg,#f4f6f9,#dfe6ee);
}

/* Card indicator */
.card-indikator{
    border-left:6px solid #0d6efd;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
    border-radius:10px;
}

.card-indikator h3{
    font-weight:bold;
    color:#0d6efd;
}

/* Card header */
.card-header{
    font-weight:bold;
    font-size:16px;
    background:#fff;
}

/* Alarm table */
.table thead{
    background:#0d6efd;
    color:white;
    font-weight:bold;
}
</style>
</head>

<body>

<!-- Top Navbar -->
<nav class="navbar navbar-dark bg-dark fixed-top">
<div class="container-fluid">
    <img src="mayora1.png" alt="Logo" class="me-2 navbar-logo">
    <span class="navbar-brand fw-bold">UTILITY MONITORING SYSTEM</span>
</div>
</nav>
</div>
</div>
<!-- Sidebar -->
<div class="sidebar">
<h5 class="text-center text-white mb-3">MENU</h5>
<a href="dashboard.php">📊 Dashboard</a>
<a href="ahu.php">❄ Monitoring AHU</a>
<a href="turbidity.php">💧 PDAM Turbidity</a>
<a href="jacketing.php">🔥 Jacketing Candy 5</a>
<a href="logout.php">🚪 Logout</a>
</div>
</div>
<!-- Main Content -->
<div class="main">

<h3 class="mb-4 fw-bold">Dashboard Overview</h3>

<!-- Indicator Cards -->
<div class="row">

<div class="col-md-3 mb-3">
<div class="card card-indikator">
<div class="card-body">
<h6>AHU Status</h6>
<h3 id="ahuStatus" class="text-success">ON</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card card-indikator">
<div class="card-body">
<h6>Turbidity (NTU)</h6>
<h3 id="ntuValue">5</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card card-indikator">
<div class="card-body">
<h6>Tank 1 Temp</h6>
<h3 id="tank1">60°C</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-3">
<div class="card card-indikator">
<div class="card-body">
<h6>Tank 2 Temp</h6>
<h3 id="tank2">62°C</h3>
</div>
</div>
</div>

</div>

<!-- Chart -->
<div class="card mb-4">
<div class="card-header border-start border-4 border-primary">
Monitoring Trend Turbidity
</div>
<div class="card-body">
<canvas id="chart"></canvas>
</div>
</div>
<!-- Setpoint Alarm Panel -->
<div class="card mb-4">
<div class="card-header border-start border-4 border-warning">
Setpoint Alarm Setting
</div>

<div class="card-body">
<form method="post" action="save_setpoint.php">
<div class="row">

<div class="col-md-3">
<label class="fw-bold">Turbidity High (NTU)</label>
<input type="number" step="0.1" name="sp_turbidity" class="form-control">
</div>

<div class="col-md-3">
<label class="fw-bold">Tank 1 High (°C)</label>
<input type="number" step="0.1" name="sp_tank1" class="form-control">
</div>

<div class="col-md-3">
<label class="fw-bold">Tank 2 High (°C)</label>
<input type="number" step="0.1" name="sp_tank2" class="form-control">
</div>

<div class="col-md-3 d-flex align-items-end">
<button class="btn btn-warning w-100 fw-bold">
Save Setpoint
</button>
</div>

</div>
</form>
</div>
</div>

<!-- Alarm Report -->
<div class="card">
<div class="card-header border-start border-4 border-danger">
Alarm Report
</div>
<div class="card-body">

<table class="table table-bordered table-striped">
<thead>
<tr>
<th>No</th>
<th>Tanggal</th>
<th>Area</th>
<th>Parameter</th>
<th>Nilai</th>
<th>Status</th>
</tr>
</thead>
<tbody id="alarmTable">
<tr>
<td>1</td>
<td>2026-02-09 10:00</td>
<td>PDAM</td>
<td>Turbidity</td>
<td>15 NTU</td>
<td class="text-danger fw-bold">High</td>
</tr>
<tr>
<td>2</td>
<td>2026-02-09 10:05</td>
<td>Jacketing</td>
<td>Tank 1</td>
<td>85°C</td>
<td class="text-danger fw-bold">Overheat</td>
</tr>
</tbody>
</table>

</div>
</div>

</div>

<!-- Chart Script -->
<script>
let data=[];
let sp_turbidity = <?= $sp['turbidity'] ?? 10 ?>;
let sp_tank1 = <?= $sp['tank1'] ?? 80 ?>;
let sp_tank2 = <?= $sp['tank2'] ?? 80 ?>;

let chart=new Chart(document.getElementById("chart"),{
type:'line',
data:{
labels:[],
datasets:[{
label:'NTU',
data:data,
borderWidth:2
}]
}
});



// Alarm Detection
let alarmHTML="";

if(ntu > sp_turbidity){
alarmHTML += `<tr>
<td>*</td>
<td>${new Date().toLocaleString()}</td>
<td>PDAM</td>
<td>Turbidity</td>
<td>${ntu} NTU</td>
<td class="text-danger fw-bold">HIGH</td>
</tr>`;
}

if(tank1 > sp_tank1){
alarmHTML += `<tr>
<td>*</td>
<td>${new Date().toLocaleString()}</td>
<td>Jacketing</td>
<td>Tank 1</td>
<td>${tank1}°C</td>
<td class="text-danger fw-bold">OVERHEAT</td>
</tr>`;
}

if(tank2 > sp_tank2){
alarmHTML += `<tr>
<td>*</td>
<td>${new Date().toLocaleString()}</td>
<td>Jacketing</td>
<td>Tank 2</td>
<td>${tank2}°C</td>
<td class="text-danger fw-bold">OVERHEAT</td>
</tr>`;
}

if(alarmHTML!=""){
document.getElementById("alarmTable").innerHTML = alarmHTML;
}

// Chart update
data.push(ntu);
if(data.length>20) data.shift();
chart.data.labels=data.map((_,i)=>i+1);
chart.update();

},3000);
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'footer.php'; ?>
<script>
let data = [];
let chart;
let tableBody = document.getElementById("historyTableBody");

// Init Chart
chart = new Chart(document.getElementById("chart"), {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'Turbidity (NTU)',
            data: data,
            borderWidth: 2,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        animation: false,
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Function load data dari database
function loadTurbidity(){
    fetch("get_turbidity.php")
     
    .then(res => res.json())
    .then(res => {

        if(!res || res.length === 0) return;

        let last = res[res.length - 1];

        document.getElementById("ntuValue").innerText = last.ntu;

        if(parseFloat(last.ntu) > 10){
            document.getElementById("ntuValue").style.color = "red";
        }else{
            document.getElementById("ntuValue").style.color = "green";
        }
    });
}

setInterval(loadTurbidity,5000);
loadTurbidity();

</script>

</body>
</html>
