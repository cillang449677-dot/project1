<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Utility Dashboard</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    background:#0f172a;
    color:#e2e8f0;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== Sidebar ===== */
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:220px;
    height:100%;
    background:#020617;
    padding-top:60px;
}

.sidebar a{
    display:block;
    padding:12px 20px;
    color:#94a3b8;
    text-decoration:none;
    font-weight:500;
}

.sidebar a:hover{
    background:#0ea5e9;
    color:white;
}

/* ===== Navbar ===== */
.navbar{
    background:#020617 !important;
    border-bottom:1px solid #1e293b;
}

/* ===== Main ===== */
.main{
    margin-left:220px;
    padding:20px;
}

/* ===== Card Parameter ===== */
.card-param{
    background:#020617;
    border-radius:12px;
    padding:15px;
    box-shadow:0 0 15px rgba(14,165,233,0.1);
    border:1px solid #1e293b;
}

.card-param h6{
    color:#94a3b8;
    font-size:13px;
}

.value{
    font-size:22px;
    font-weight:bold;
}

/* Glow colors */
.glow-blue{ box-shadow:0 0 10px #38bdf8; }
.glow-green{ box-shadow:0 0 10px #22c55e; }
.glow-yellow{ box-shadow:0 0 10px #facc15; }
.glow-purple{ box-shadow:0 0 10px #a855f7; }
.glow-orange{ box-shadow:0 0 10px #fb923c; }

/* ===== Chart Card ===== */
.chart-card{
    background:#020617;
    border-radius:12px;
    padding:20px;
    border:1px solid #1e293b;
    margin-top:20px;
}

/* ===== Table ===== */
.table-dark-custom{
    background:#020617;
    border-radius:12px;
    overflow:hidden;
    border:1px solid #1e293b;
}

.table-dark-custom thead{
    background:#0ea5e9;
    color:white;
}

.table-dark-custom tbody tr{
    border-bottom:1px solid #1e293b;
}

.table-dark-custom tbody tr:hover{
    background:#020617;
}

/* Export button */
.export-btn{
    float:right;
    margin-bottom:10px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark fixed-top">
<div class="container-fluid">
<span class="navbar-brand fw-bold">UTILITY MONITORING SYSTEM</span>
</div>
</nav>

<!-- Sidebar -->
<div class="sidebar">
<a href="#">Dashboard</a>
<a href="#">Monitoring AHU</a>
<a href="#">Turbidity</a>
<a href="#">Jacketing</a>
<a href="#">Logout</a>
</div>

<!-- Main -->
<div class="main">

<h4 class="mb-4">Dashboard Monitoring</h4>

<!-- Parameter Cards -->
<div class="row g-3">

<div class="col-md-2">
<div class="card-param glow-blue">
<h6>Tegangan</h6>
<div class="value">217.22 V</div>
</div>
</div>

<div class="col-md-2">
<div class="card-param glow-green">
<h6>Arus</h6>
<div class="value">116.27 mA</div>
</div>
</div>

<div class="col-md-2">
<div class="card-param glow-yellow">
<h6>Daya</h6>
<div class="value">16.05 W</div>
</div>
</div>

<div class="col-md-2">
<div class="card-param glow-purple">
<h6>Frekuensi</h6>
<div class="value">49.97 Hz</div>
</div>
</div>

<div class="col-md-2">
<div class="card-param glow-orange">
<h6>Energi</h6>
<div class="value">103.75 kWh</div>
</div>
</div>

<div class="col-md-2">
<div class="card-param">
<h6>Suhu</h6>
<div class="value">30°C</div>
</div>
</div>

</div>

<!-- Chart -->
<div class="chart-card">
<h6>Trend Data</h6>
<canvas id="chart"></canvas>
</div>

<!-- History Table -->
<div class="chart-card mt-4">

<button class="btn btn-success btn-sm export-btn">Export CSV</button>
<h6>Log Data Terbaru</h6>

<div class="table-responsive">
<table class="table table-dark-custom table-sm text-center">
<thead>
<tr>
<th>Waktu</th>
<th>Volt</th>
<th>Arus</th>
<th>Daya</th>
<th>Freq</th>
<th>Energi</th>
<th>Suhu</th>
</tr>
</thead>
<tbody>
<tr>
<td>15:21:54</td>
<td>217.22</td>
<td>116.27</td>
<td>16.05</td>
<td>49.97</td>
<td>103.75</td>
<td>30</td>
</tr>
</tbody>
</table>
</div>

</div>

</div>

<script>
let data=[];
new Chart(document.getElementById("chart"),{
type:'line',
data:{
labels:[],
datasets:[{
label:'Volt',
data:data,
borderColor:'#38bdf8',
borderWidth:2,
tension:0.3
}]
}
});

setInterval(()=>{
let val=(210+Math.random()*10).toFixed(2);
data.push(val);
if(data.length>20) data.shift();
},2000);
</script>

</body>
</html>
