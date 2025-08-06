
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .card {
      background-color: white;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .card h3 {
      margin-top: 0;
    }
    a.button {
      display: inline-block;
      padding: 10px 15px;
      background-color: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    a.button:hover {
      background-color: #0056b3;
    }
    </style>
</head>
<body>
     <div class="card">
      <h3>parent</h3>
      <a href="loginparent.php" class="button">Voir les notes</a>
    </div>

    <div class="card">
      <h3>elève</h3>
      <a href="loginuser.php" class="button">Accéder aux cours</a>
    </div>

    <div class="card">
      <h3>prof</h3>
      <a href="loginprof.php" class="button">Voir les absences</a>
    </div>
</body>
</html>