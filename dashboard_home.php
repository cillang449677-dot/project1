<link rel="stylesheet" href="sidebar.css">
<link rel="stylesheet" href="dashboard.css">


<h2 class="page-title">UTILITY SCADA DASHBOARD</h2>

<!-- KPI -->
<div class="kpi-grid">

  <div class="kpi-card">
    <h4>Voltage</h4>
    <p id="kpiVolt">--</p>
    <span>V</span>
  </div>

  <div class="kpi-card">
    <h4>Current</h4>
    <p id="kpiAmp">--</p>
    <span>A</span>
  </div>

  <div class="kpi-card">
    <h4>Power</h4>
    <p id="kpiKW">--</p>
    <span>kW</span>
  </div>

  <div class="kpi-card">
    <h4>Energy</h4>
    <p id="kpiKWH">--</p>
    <span>kWh</span>
  </div>

  <div class="kpi-card">
    <h4>Running Hours</h4>
    <p id="kpiRH">--</p>
    <span>h</span>
  </div>

</div>

<!-- MAIN GRID -->
<div class="dashboard-grid">

  <!-- TREND -->
  <div class="card large">
    <h3>Energy Trend</h3>
    <canvas id="energyChart"></canvas>
  </div>

  <!-- ALARM -->
  <div class="card">
    <h3>Active Alarm</h3>
    <ul id="alarmList" class="alarm-list">
      <li class="alarm-high">⚠ Over Current AHU TROOM 2</li>
      <li class="alarm-med">⚠ High Power SDP AHU</li>
    </ul>
  </div>

</div>

<!-- AHU OVERVIEW -->
<h3 class="section-title">AHU STATUS</h3>

<div class="ahu-overview">

<?php for($i=1;$i<=6;$i++): ?>
  <div class="ahu-box running">
     AHU TROOM <?=$i?><br>
     <span>RUN</span>
  </div>
<?php endfor; ?>

</div>
