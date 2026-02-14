<?php include 'header.php'; ?>

<?php include 'navbar.php'; ?>

<div class="main">
<h2>Monitoring Jacketing Tank</h2>

<!-- STATUS TANK -->

<div class="card">
<div class="ahu-grid">

<div class="panel off" id="tank1" onclick="openTank(1)">
Tank 1<br>
<span id="temp1">-- °C</span>
</div>

<div class="panel off" id="tank2" onclick="openTank(2)">
Tank 2<br>
<span id="temp2">-- °C</span>
</div>

<div class="panel off" id="tank3" onclick="openTank(3)">
Tank 3<br>
<span id="temp3">-- °C</span>
</div>

</div>
</div>

<!-- DETAIL -->

<div class="card">
<h3 id="tankTitle">Detail Tank</h3>
<canvas id="tankChart"></canvas>

<table border="1" width="100%" id="tankTable">
<tr>
<th>Waktu</th>
<th>Suhu (°C)</th>
</tr>
</table>

<button onclick="exportExcel()">Export Excel</button>

</div>

</div>

<script>
let currentTank = 1;
let chart;

// Buka tank
function openTank(id){
currentTank = id;
document.getElementById("tankTitle").innerText = "Tank " + id;
loadTankData();
}

// Load data dari PHP
function loadTankData(){
fetch("api/get_jacketing.php?tank_id=" + currentTank)
.then(r => r.json())
.then(data => {

let labels=[], temps=[];
let table = document.getElementById("tankTable");

table.innerHTML = `
<tr>
<th>Waktu</th>
<th>Suhu (°C)</th>
</tr>`;

// Ambil data
data.forEach(d=>{
labels.push(d.waktu);
temps.push(d.temperature);

table.innerHTML += `
<tr>
<td>${d.waktu}</td>
<td>${d.temperature}</td>
</tr>`;
});

// Update kartu suhu terakhir
if(data.length > 0){
let last = data[data.length-1].temperature;
document.getElementById("temp"+currentTank).innerText = last + " °C";

// Status warna
let panel = document.getElementById("tank"+currentTank);
panel.classList.remove("on","off","trip");

if(last < 50) panel.classList.add("off");       // Low
else if(last > 80) panel.classList.add("trip"); // High
else panel.classList.add("on");                 // Normal
}

// Grafik
if(chart) chart.destroy();
chart = new Chart(document.getElementById("tankChart"),{
type:'line',
data:{
labels:labels,
datasets:[{
label:'Temperature (°C)',
data:temps,
fill:true,
tension:0.3
}]
}
});

});
}

// Update semua tank status (overview)
function updateOverview(){
for(let i=1;i<=3;i++){
fetch("api/get_jacketing.php?tank_id="+i)
.then(r=>r.json())
.then(data=>{
if(data.length>0){
let last=data[data.length-1].temperature;
document.getElementById("temp"+i).innerText=last+" °C";

let panel=document.getElementById("tank"+i);
panel.classList.remove("on","off","trip");

if(last<50) panel.classList.add("off");
else if(last>80) panel.classList.add("trip");
else panel.classList.add("on");
}
});
}
}

// Export Excel
function exportExcel(){
let wb = XLSX.utils.book_new();
let ws = XLSX.utils.table_to_sheet(document.getElementById("tankTable"));
XLSX.utils.book_append_sheet(wb, ws, "Tank");
XLSX.writeFile(wb, "jacketing_tank.xlsx");
}

// Auto refresh
openTank(1);
updateOverview();
setInterval(loadTankData,5000);
setInterval(updateOverview,5000);
</script>

<?php include 'footer.php'; ?>
