<?php
require_once "db.class.php";

use Webprogramming\Db;

$db = new Db("sqlite:./patrols.db");
$db->execute("PRAGMA foreign_keys = ON");

// Ide írd a megoldásodat! / Write your solution here!
?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>A farkasfalka őrjáratai / The Wolf Pack's Patrols</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <h1>A farkasfalka őrjáratai / The Wolf Pack's Patrols</h1>
    <div id="db-tools">
      <a href="setup.php">Adatbázis újraépítése / Rebuild database</a>
    </div>

    <section id="patrol-list">
      <h2>Őrjáratok / Patrols</h2>
      <ul>
        <!-- Listaelem sablon / List item template
          <li><a href="patrol.php?id=1">Őrjárat neve / Patrol title</a></li>
        -->
      </ul>
    </section>

    <section id="create-patrol">
      <h2>Új őrjárat / New patrol</h2>
      
      <form method="post">
        <input type="hidden" name="action" value="create" />
        <label for="title">Név / Title</label>
        <input id="title" name="title" required />
        <label for="description">Leírás / Description</label>
        <textarea id="description" name="description" required></textarea>
        <label for="area">Körzet / Area</label>

        <select id="area" name="area_id" required>
          <option value="">Válassz körzetet / Select an area</option>
          <!-- <option value="1">Name</option> -->
        </select>

        <button type="submit">Őrjárat hozzáadása / Add patrol</button>
      </form>
    </section>
  </body>
</html>
