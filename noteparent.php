<?php
session_start();
require_once 'includes/db.php';


// Vérification du parent connecté
if (!isset($_SESSION['parent_id'])) {
    die("Accès non autorisé.");
}

// Requête AJAX - Récupération des enfants
if (isset($_GET['ajax']) && $_GET['ajax'] === 'enfants') {
    $stmt = $pdo->prepare("SELECT id, nom FROM user WHERE parent_id = ?");
    $stmt->execute([$_SESSION['parent_id']]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Requête AJAX - Récupération des matières
if (isset($_GET['ajax']) && $_GET['ajax'] === 'matieres') {
    $stmt = $pdo->query("SELECT id, nom FROM matière");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Requête AJAX - Récupération des notes
if (isset($_GET['ajax']) && $_GET['ajax'] === 'notes') {
    $enfant_id = $_GET['enfant_id'] ?? '';
    $matiere = $_GET['matiere'] ?? '';
    $trimestre = $_GET['trimestre'] ?? '';

    if (!$enfant_id) {
        echo json_encode([]);
        exit;
    }

    $query = "SELECT date, note FROM note WHERE user_id = ?";
    $params = [$enfant_id];

    if ($matiere !== '') {
        $query .= " AND matière_id = ?";
        $params[] = $matiere;
    }
    if ($trimestre !== '') {
        $query .= " AND trimestre = ?";
        $params[] = $trimestre;
    }

    $query .= " ORDER BY date ASC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Suivi des Notes de mes Enfants</title>
  <script src="https://cdn.jsdelivr.net/npm/echarts@5"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background-color: #f7f7f7;
    }
    h2 {
      margin-bottom: 20px;
    }
    .filtres {
      margin-bottom: 20px;
    }
    select {
      padding: 8px;
      margin-right: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    #chart {
      width: 100%;
      height: 400px;
      background: white;
      border-radius: 12px;
      padding: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <h2>📊 Suivi des Notes de mes Enfants</h2>

  <div class="filtres">
    <label for="enfant">Enfant :</label>
    <select id="enfant"></select>

    <label for="matiere">Matière :</label>
    <select id="matiere"></select>

    <label for="trimestre">Trimestre :</label>
    <select id="trimestre">
      <option value="">Tous</option>
      <option value="1">Trimestre 1</option>
      <option value="2">Trimestre 2</option>
      <option value="3">Trimestre 3</option>
    </select>
  </div>

  <div id="chart"></div>

  <script>
    const enfantSelect = document.getElementById("enfant");
    const matiereSelect = document.getElementById("matiere");
    const trimestreSelect = document.getElementById("trimestre");
    const chartDom = document.getElementById("chart");
    const myChart = echarts.init(chartDom);

    function fetchEnfants() {
      fetch('?ajax=enfants')
        .then(res => res.json())
        .then(data => {
          enfantSelect.innerHTML = '';
          data.forEach(e => {
            const opt = document.createElement("option");
            opt.value = e.id;
            opt.textContent = e.nom;
            enfantSelect.appendChild(opt);
          });
          fetchNotes(); // charger les notes du premier enfant par défaut
        });
    }

    function fetchMatieres() {
      fetch('?ajax=matieres')
        .then(res => res.json())
        .then(data => {
          matiereSelect.innerHTML = '<option value="">Toutes</option>';
          data.forEach(m => {
            const opt = document.createElement("option");
            opt.value = m.id;
            opt.textContent = m.nom;
            matiereSelect.appendChild(opt);
          });
        });
    }

    function fetchNotes() {
      const enfant_id = enfantSelect.value;
      const matiere = matiereSelect.value;
      const trimestre = trimestreSelect.value;

      if (!enfant_id) return;

      const params = new URLSearchParams({
        ajax: 'notes',
        enfant_id,
        matiere,
        trimestre
      });

      fetch('noteparent.php?' + params.toString())
        .then(res => res.json())
        .then(data => {
          const dates = data.map(n => n.date);
          const notes = data.map(n => parseFloat(n.note));
          const moyennes = data.map(n => parseFloat(n.moyenne || 0));

          const option = {
            tooltip: { trigger: 'axis' },
            legend: { data: ['Note', 'Moyenne'], top: 10 },
            xAxis: { type: 'category', data: dates },
            yAxis: { type: 'value', min: 0, max: 20 },
            series: [
              { name: 'Note', type: 'line', data: notes, smooth: true },
              { name: 'Moyenne', type: 'line', data: moyennes, smooth: true }
            ]
          };
          myChart.setOption(option);
        });
    }

    enfantSelect.addEventListener("change", fetchNotes);
    matiereSelect.addEventListener("change", fetchNotes);
    trimestreSelect.addEventListener("change", fetchNotes);

    fetchEnfants();
    fetchMatieres();
  </script>
</body>
</html>
