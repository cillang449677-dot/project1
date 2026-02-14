<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<style>
.main{
    padding:20px;
    background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    min-height:100vh;
    color:#fff;
    font-weight:bold;
}

.card{
    background:#ffffff;
    color:#000;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.3);
    padding:15px;
    margin-bottom:20px;
}

.header-box{
    padding:10px;
    margin-bottom:10px;
    border:3px solid #0d6efd;
    border-radius:6px;
    background:#f8f9fa;
    font-size:18px;
    color:#000;
}

.border-success{ border:3px solid #198754; }
.border-info{ border:3px solid #0dcaf0; }

.value-box{
    font-size:32px;
    font-weight:bold;
    color:#0d6efd;
}

table{
    width:100%;
    border-collapse:collapse;
    font-weight:bold;
}

table th{
    background:#0d6efd;
    color:#fff;
    padding:8px;
}

table td{
    padding:6px;
    text-align:center;
    border:1px solid #ddd;
}

.btn{
    padding:8px 15px;
    background:#198754;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-weight:bold;
}
.btn:hover{
    background:#146c43;
}
</style>

<div class="main">
<h2>PDAM Turbidity Monitoring</h2>

<!-- Grafik -->
<div class="card">
    <div class="header-box border-info">
        Grafik Turbidity (NTU)
    </div>

    <p>Current Value: 
        <span id="ntuValue" class="value-box">0</span> NTU
    </p>

    <canvas id="chart"></canvas>
</div>

<!-- Table -->
<div class="card">
    <div class="header-box border-success">
        History Logging Turbidity
    </div>

<!-- Tombol -->
<button class="btn" onclick="exportExcel()">Export Manual</button>

<button class="btn" style="background:#dc3545; margin-left:10px;" onclick="resetHistory()">
    Reset / Hapus History
</button>

<label style="margin-left:20px; font-weight:bold;">
    <input type="checkbox" id="autoExportSwitch" onchange="toggleAutoExport()">
    Auto Export (≥ 50 Data)
</label>

<span id="autoStatus" style="margin-left:15px; color:gray;">
    Mode: Manual
</span>
<button class="btn" style="background:#0d6efd; margin-left:10px;" onclick="startLogging()">
    Start Logging
</button>

<br><br>


    <table id="historyTable">

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>NTU</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>

<script>
let data = [];
let chart;
let tableBody = document.querySelector("#historyTable tbody");

let autoExportMode = false;
let lastExportCount = 0;

// =======================
// INIT CHART
// =======================
chart = new Chart(document.getElementById("chart"), {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'NTU',
            data: [],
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

// =======================
// TOGGLE AUTO EXPORT
// =======================
function toggleAutoExport(){
    autoExportMode = document.getElementById("autoExportSwitch").checked;

    let status = document.getElementById("autoStatus");

    if(autoExportMode){
        status.innerText = "Mode: Auto";
        status.style.color = "green";
    }else{
        status.innerText = "Mode: Manual";
        status.style.color = "gray";
    }
}

// =======================
// RESET HISTORY
// =======================
function resetHistory(){

    if(!confirm("Yakin ingin menghapus semua data?")){
        return;
    }

    fetch("reset_turbidity.php?t=" + new Date().getTime())
    .then(res => res.text())
    .then(response => {

        if(response.trim() === "success"){

            // Reset tampilan langsung
            tableBody.innerHTML = "";
            chart.data.labels = [];
            chart.data.datasets[0].data = [];
            chart.update();

            document.getElementById("ntuValue").innerText = "No Data";
            document.getElementById("ntuValue").style.color = "#0d6efd";

            lastExportCount = 0;

            alert("History berhasil dihapus");

        }else{
            alert("Gagal menghapus data");
        }
    })
    .catch(err=>{
        console.log(err);
        alert("Connection Error");
    });
}

// =======================
// EXPORT EXCEL
// =======================
function exportExcel(){
    let table = document.getElementById("historyTable");
    let wb = XLSX.utils.table_to_book(table, {sheet:"Turbidity"});
    
    let date = new Date();
    let fileName = "Turbidity_" +
        date.getFullYear() + "-" +
        (date.getMonth()+1) + "-" +
        date.getDate() + "_" +
        date.getHours() + "-" +
        date.getMinutes() + ".xlsx";

    XLSX.writeFile(wb, fileName);
}

// =======================
// LOAD DATA FROM SERVER
// =======================
function loadTurbidity(){

    
     fetch("get_turbidity.php")
    .then(response => response.json())
    .then(res => {

        // =====================
        // Jika database kosong
        // =====================
        if(!res || res.length === 0){

            tableBody.innerHTML = "";

            chart.data.labels = [];
            chart.data.datasets[0].data = [];
            chart.update();

            document.getElementById("ntuValue").innerText = "No Data";
            document.getElementById("ntuValue").style.color = "#0d6efd";

            return;
        }

        // Reset tampilan
        tableBody.innerHTML = "";
        chart.data.labels = [];
        chart.data.datasets[0].data = [];

        res.forEach((d, i) => {

            let ntu = parseFloat(d.ntu);

            // Chart
            chart.data.labels.push(d.waktu);
            chart.data.datasets[0].data.push(ntu);

            // Table
            let row = tableBody.insertRow();
            row.insertCell(0).innerText = i + 1;
            row.insertCell(1).innerText = d.tanggal;
            row.insertCell(2).innerText = d.waktu;
            row.insertCell(3).innerText = ntu.toFixed(2);
        });

        // Current value
        let last = res[res.length - 1];
        document.getElementById("ntuValue").innerText = parseFloat(last.ntu).toFixed(2);

        if(parseFloat(last.ntu) > 10){
            document.getElementById("ntuValue").style.color = "red";
        }else{
            document.getElementById("ntuValue").style.color = "#0d6efd";
        }

        chart.update();

        // =====================
        // AUTO EXPORT
        // =====================
        if(autoExportMode && res.length >= 50 && res.length !== lastExportCount){
            lastExportCount = res.length;
            exportExcel();
        }

    })
    .catch(err=>{
        console.log(err);
        document.getElementById("ntuValue").innerText = "Connection Error";
    });
}

// Refresh tiap 5 detik
setInterval(loadTurbidity, 5000);
loadTurbidity();
function startLogging(){
    fetch("get_turbidity.php")
    .then(res => res.text())
    .then(r => {
        alert("Logging diaktifkan kembali");
    });
}

</script>



<?php include 'footer.php'; ?>
