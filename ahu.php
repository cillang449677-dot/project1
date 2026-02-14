<?php include 'header.php'; ?>

<?php include 'navbar.php'; ?>

<div class="main">
<H2>Monitoring AHU</H2>

<div class="card">
<div class="ahu-grid">
<?php
for($i=1;$i<=18;$i++){
echo "<div class='ahu-panel' onclick='openAHU($i)'>AHU T-ROOM $i</div>";
}
?>
</div>
</div>

<div class="card">
<h3 id="title">Detail AHU</h3>
<canvas id="ahuChart"></canvas>
<table border="1" width="100%" id="ahuTable"></table>
<button onclick="exportExcel()">Export Excel</button>
</div>
</div>

<script>
let chart;

function openAHU(id){
document.getElementById("title").innerText="AHU T-ROOM "+id;

let labels=[],volt=[],amp=[],kw=[],kwh=[];
let table="<tr><th>Jam</th><th>Volt</th><th>Amp</th><th>kW</th><th>kWh</th></tr>";

for(let i=0;i<12;i++){
let v=(380+Math.random()*5).toFixed(1);
let a=(8+Math.random()*3).toFixed(1);
let p=(v*a/1000).toFixed(2);
let e=(p*0.5).toFixed(2);

labels.push((i+8)+":00");
volt.push(v); amp.push(a); kw.push(p); kwh.push(e);

table+=`<tr>
<td>${i+8}:00</td>
<td>${v}</td>
<td>${a}</td>
<td>${p}</td>
<td>${e}</td>
</tr>`;
}

document.getElementById("ahuTable").innerHTML=table;

if(chart) chart.destroy();
chart=new Chart(document.getElementById("ahuChart"),{
type:'line',
data:{labels,
datasets:[
{label:'Volt',data:volt},
{label:'Amp',data:amp},
{label:'kW',data:kw},
{label:'kWh',data:kwh}
]}
});
}

function exportExcel(){
let wb=XLSX.utils.book_new();
let ws=XLSX.utils.table_to_sheet(document.getElementById("ahuTable"));
XLSX.utils.book_append_sheet(wb,ws,"AHU");
XLSX.writeFile(wb,"ahu.xlsx");
}
</script>

<?php include 'footer.php'; ?>
