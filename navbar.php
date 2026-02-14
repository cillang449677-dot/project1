<!-- navbar.php -->

<!doctype html>

<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Custom style navbar */
.navbar-brand img{
    height:40px;
}

.navbar{
    box-shadow:0 2px 6px rgba(0,0,0,0.2);
}

.nav-link{
    font-weight:bold;
}

.nav-link:hover{
    color:#0d6efd !important;
}

/* Content agar tidak ketutup navbar */
.main{
    padding:20px;
}
</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">

```
<!-- Logo -->
<a class="navbar-brand d-flex align-items-center" href="dashboard.php">
  <img src="mayora.png" alt="Logo" class="me-2">
  <span class="fw-bold">MONITORING SYSTEM</span>
</a>

<!-- Button mobile -->
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMonitoring">
  <span class="navbar-toggler-icon"></span>
</button>

<!-- Menu -->
<div class="collapse navbar-collapse" id="navbarMonitoring">
  <ul class="navbar-nav me-auto mb-2 mb-lg-0">

    <li class="nav-item">
      <a class="nav-link" href="dashboard.php">&#128187; Dashboard</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="ahu.php">❄ Monitoring AHU</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="turbidity.php">💧 PDAM Turbidity</a>
    </li>

    <li class="nav-item">
      <a class="nav-link" href="jacketing.php">🔥 Jacketing Candy 5</a>
    </li>

  </ul>

  <!-- Logout button -->
  <a href="logout.php" class="btn btn-danger fw-bold">Logout</a>
</div>
```

  </div>
</nav>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
