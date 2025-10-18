<?php $page_title = "Tableau de bord"; ?>
<?php
session_start(); // Toujours en premier
require_once __DIR__ . "/config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // chemin relatif
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page_title ?? "Atelier Couture"; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="d-flex flex-column flex-shrink-0 p-3 bg-white border-end" style="width: 260px; height: 100vh; position: fixed; left:0; top:0;">
  <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">
    <span class="fs-5 fw-bold">Atelier Couture</span>
  </a>
  <hr>
  <ul class="nav nav-pills flex-column mb-auto">
    <li class="nav-item"><a href="dashboard.php" class="nav-link active"><i class="bi bi-bar-chart"></i> Tableau de bord</a></li>
    <li class="nav-item"><a href="clients/list.php" class="nav-link"><i class="bi bi-people"></i> Clients</a></li>
    <li class="nav-item"><a href="commandes/list.php" class="nav-link"><i class="bi bi-receipt"></i> Commandes</a></li>
    <li class="nav-item"><a href="stock/list.php" class="nav-link"><i class="bi bi-box-seam"></i> Stock</a></li>
    <li class="nav-item"><a href="finances/bilan.php" class="nav-link"><i class="bi bi-currency-dollar"></i> Finances</a></li>
    <li class="nav-item"><a href="notifications/sms.php" class="nav-link"><i class="bi bi-phone"></i> SMS</a></li>
  </ul>
  <hr>
  <div>
    <span class="me-2"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['username'] ?? "Utilisateur"); ?></span>
    <a href="logout.php" class="btn btn-sm btn-outline-danger">Déconnexion</a>
  </div>
</nav>

<main style="margin-left:260px; min-height:100vh;">
  <div class="container-fluid py-4">
    <div class="row g-3">

      <!-- Clients -->
      <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-light">Clients</div>
              <?php $c = $pdo->query("SELECT COUNT(*) as n FROM clients")->fetch()['n'] ?? 0; ?>
              <div class="fs-4 fw-bold"><?= (int)$c; ?></div>
            </div>
            <i class="bi bi-people fs-2"></i>
          </div>
        </div>
      </div>

      <!-- Commandes en cours -->
      <div class="col-md-3">
        <div class="card text-white bg-info shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-light">Commandes en cours</div>
              <?php $c = $pdo->query("SELECT COUNT(*) as n FROM commandes WHERE statut='en_cours'")->fetch()['n'] ?? 0; ?>
              <div class="fs-4 fw-bold"><?= (int)$c; ?></div>
            </div>
            <i class="bi bi-arrow-repeat fs-2"></i>
          </div>
        </div>
      </div>

      <!-- Stock faible -->
      <div class="col-md-3">
        <div class="card text-white bg-warning shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-light">Stock faible</div>
              <?php $c = $pdo->query("SELECT COUNT(*) as n FROM stock WHERE quantite <= seuil_alerte")->fetch()['n'] ?? 0; ?>
              <div class="fs-4 fw-bold"><?= (int)$c; ?></div>
            </div>
            <i class="bi bi-exclamation-triangle fs-2"></i>
          </div>
        </div>
      </div>

      <!-- Bilan -->
      <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-light">Bilan</div>
              <?php
                $b = $pdo->query("SELECT * FROM v_bilan")->fetch();
                $solde = ($b['total_revenus'] ?? 0) - ($b['total_depenses'] ?? 0);
              ?>
              <div class="fs-4 fw-bold"><?= number_format($solde, 0, ',', ' '); ?> FCFA</div>
            </div>
            <i class="bi bi-currency-dollar fs-2"></i>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
