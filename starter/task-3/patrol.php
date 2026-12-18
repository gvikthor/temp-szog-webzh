<?php
require_once "db.class.php";

use Webprogramming\Db;

$db = new Db("sqlite:./patrols.db");
$db->execute("PRAGMA foreign_keys = ON");

// Ezt a változót készen kapod. / This variable is provided.
$patrol = null;

// Ide írd a megoldásodat! / Write your solution here!

// Ezt a részt készen kapod. / This part is provided.
if ($patrol === null) {
  http_response_code(404);
  die("Az őrjárat nem található. / Patrol not found.");
}
?>
<!doctype html>
<html lang="hu">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Őrjárat részletei / Patrol details</title>
    <link rel="stylesheet" href="index.css" />
  </head>
  <body>
    <h1>Őrjárat részletei / Patrol details</h1>
    <p><a href="index.php">Főoldal / Home</a></p>

    <section id="patrol-detail">
      <h2>Őrjárat neve / Patrol title</h2>
      <p>Őrjárat leírása / Patrol description</p>
      <p>Körzet / Area: <span id="patrol-area">Area name</span></p>
    </section>

    <section id="edit-patrol">
      <h2>Őrjárat szerkesztés / Edit patrol</h2>
      
      <form method="post">
        <input type="hidden" name="action" value="update" />
        <label for="title">Név / Title</label>
        <input id="title" name="title" required />
        <label for="description">Leírás / Description</label>
        <textarea id="description" name="description" required></textarea>
        <button type="submit">Mentés / Save</button>
      </form>

      <form method="post">
        <button type="submit" name="action" value="delete">Őrjárat törlése / Delete patrol</button>
      </form>
    </section>

  </body>
</html>
