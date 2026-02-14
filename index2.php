<!DOCTYPE html>
<html>
<head>
<title>SCADA Utility - Mayora Plant</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>UTILITY SCADA - MAYORA PLANT</h1>
    <div id="clock"></div>
</div>

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="#">Overview</a>
    <a href="#">AHU System</a>
    <a href="#">Chiller</a>
    <a href="#">Compressor</a>
    <a href="#">Power Monitoring</a>
    <a href="alarm.php">Alarm History</a>
</div>

<!-- CONTENT -->
<div class="content">

    <div class="alarm-bar" id="alarmBar">
        ⚠ ACTIVE ALARM DETECTED
    </div>

    <h2>AHU Overview (1 - 18)</h2>

    <div class="grid" id="ahuGrid"></div>

    <div class="footer">
        SCADA Web System | Realtime Industrial Monitoring
    </div>

</div>

<script>
function loadAHU(){
fetch("get_ahu.php")
.then(res=>res.json())
.then(data=>{

    let grid = document.getElementById("ahuGrid");
    grid.innerHTML="";
    let alarmActive = false;

    data.forEach(d=>{

        let statusClass="run";
        if(d.status=="STOP") statusClass="stop";
        if(d.status=="TRIP"){ 
            statusClass="trip";
            alarmActive=true;
        }

        grid.innerHTML += `
        <div class="card">
            <h3>AHU ${d.ahu_no}</h3>
            Temp : ${d.temperature} °C<br>
            Hum  : ${d.humidity} %<br>
            Curr : ${d.current} A<br>
            Volt : ${d.voltage} V<br>
            Status : <span class="${statusClass}">${d.status}</span>
        </div>
        `;
    });

    document.getElementById("alarmBar").style.display = alarmActive ? "block" : "none";
});
}

setInterval(loadAHU,2000);
loadAHU();

/* Clock */
setInterval(()=>{
let now = new Date();
document.getElementById("clock").innerHTML =
now.toLocaleDateString()+" "+now.toLocaleTimeString();
},1000);
</script>

</body>
</html>
