<?php
session_start();
require_once 'includes/db.php';


// ➤ Simuler un prof connecté (à adapter dans ton système)
$_SESSION['prof_id'] = 3;

// ➤ Mapping des niveaux
$mappingNiveaux = [
    'Collège' => ['6e', '5e', '4e', '3e'],
    'Lycée' => ['2nd', '1ere', 'Termi'],
    'Supérieur' => ['Sup1', 'Sup2']
];

// ➤ Gestion AJAX
if (isset($_GET['ajax'])) {
    $type = $_GET['ajax'];

    // Récupérer le niveau du prof
    $stmt = $pdo->prepare("SELECT niveau FROM prof WHERE id = ?");
    $stmt->execute([$_SESSION['prof_id']]);
    $niveauProf = $stmt->fetchColumn();
    $classesDuProf = $mappingNiveaux[$niveauProf] ?? [];

    if ($type === 'classes') {
        $result = [];
        foreach ($classesDuProf as $classe) {
            $result[] = ['niveau' => $classe];
        }
        echo json_encode($result);
        exit;
    }

    if ($type === 'eleves') {
        $niveau = $_GET['niveau'] ?? '';
        $stmt = $pdo->prepare("SELECT id, nom FROM user WHERE niveau = ?");
        $stmt->execute([$niveau]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($type === 'matieres') {
        if (empty($classesDuProf)) {
            echo json_encode([]);
            exit;
        }
        $placeholders = implode(',', array_fill(0, count($classesDuProf), '?'));
        $params = $classesDuProf;
        array_unshift($params, $_SESSION['prof_id']);

        $stmt = $pdo>prepare("SELECT id, nom FROM matière WHERE prof_id = ? AND niveau IN ($placeholders)");
        $stmt->execute($params);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    if ($type === 'notes') {
        $eleve_id = $_GET['eleve'] ?? '';
        $matiere = $_GET['matiere'] ?? '';
        $trimestre = $_GET['trimestre'] ?? '';

        $query = "SELECT date, note FROM note WHERE user_id = ?";
        $params = [$eleve_id];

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
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Note Prof - Suivi</title>
  <script src="https://cdn.jsdelivr.net/npm/echarts@5"></script>
  <style>
    body { font-family: Arial; background: #f5f5f5; padding: 20px; }
    h2 { margin-bottom: 20px; }
    select { padding: 8px; margin: 5px; }
    #chart { width: 100%; height: 400px; margin-top: 20px; background: #fff; border-radius: 8px; }
  </style>
</head>
<body>
  <h2>📊 Test sélection classes, élèves, matières</h2>

  <label>Classe (niveau) :</label>
  <select id="classeSelect"><option>-- Sélectionner classe --</option></select>

  <label>Élève :</label>
  <select id="eleveSelect" disabled><option>-- Sélectionner élève --</option></select>

  <label>Matière :</label>
  <select id="matiereSelect" disabled><option>-- Sélectionner matière --</option></select>

  <label>Trimestre :</label>
  <select id="trimestreSelect">
    <option value="">Tous</option>
    <option value="1">Trimestre 1</option>
    <option value="2">Trimestre 2</option>
    <option value="3">Trimestre 3</option>
  </select>

  <div id="chart"></div>

  <script>
    const classeSelect = document.getElementById("classeSelect");
    const eleveSelect = document.getElementById("eleveSelect");
    const matiereSelect = document.getElementById("matiereSelect");
    const trimestreSelect = document.getElementById("trimestreSelect");
    const chartDom = document.getElementById("chart");
    const myChart = echarts.init(chartDom);

    async function fetchData(type, params = {}) {
      const url = new URL(window.location.href);
      url.searchParams.set("ajax", type);
      Object.entries(params).forEach(([k, v]) => url.searchParams.set(k, v));
      const res = await fetch(url);
      return res.json();
    }

    async function loadClasses() {
      const data = await fetchData("classes");
      classeSelect.innerHTML = '<option value="">-- Sélectionner classe --</option>';
      data.forEach(c => {
        const opt = document.createElement("option");
        opt.value = c.niveau;
        opt.textContent = c.niveau;
        classeSelect.appendChild(opt);
      });
    }

    async function loadEleves() {
      const niveau = classeSelect.value;
      if (!niveau) return;
      const data = await fetchData("eleves", { niveau });
      eleveSelect.innerHTML = '<option value="">-- Sélectionner élève --</option>';
      eleveSelect.disabled = false;
      data.forEach(e => {
        const opt = document.createElement("option");
        opt.value = e.id;
        opt.textContent = e.nom;
        eleveSelect.appendChild(opt);
      });
    }

    async function loadMatieres() {
      const data = await fetchData("matieres");
      matiereSelect.innerHTML = '<option value="">-- Toutes --</option>';
      matiereSelect.disabled = false;
      data.forEach(m => {
        const opt = document.createElement("option");
        opt.value = m.id;
        opt.textContent = m.nom;
        matiereSelect.appendChild(opt);
      });
    }

    async function loadNotes() {
      const eleve = eleveSelect.value;
      if (!eleve) return;
      const matiere = matiereSelect.value;
      const trimestre = trimestreSelect.value;

      const data = await fetchData("notes", { eleve, matiere, trimestre });
      const dates = data.map(n => n.date);
      const notes = data.map(n => parseFloat(n.note));

      myChart.setOption({
        tooltip: { trigger: 'axis' },
        xAxis: { type: 'category', data: dates },
        yAxis: { type: 'value', min: 0, max: 20 },
        series: [{ type: 'line', data: notes, name: 'Note', smooth: true }]
      });
    }

    classeSelect.addEventListener("change", async () => {
      await loadEleves();
      await loadNotes();
    });

    eleveSelect.addEventListener("change", loadNotes);
    matiereSelect.addEventListener("change", loadNotes);
    trimestreSelect.addEventListener("change", loadNotes);

    loadClasses();
    loadMatieres();
  </script>
</body>
</html>
