<?php
// Ezt a fájlt készen kapod. / This file is provided.
require_once "db.class.php";

use Webprogramming\Db;

$db = new Db("sqlite:./patrols.db");
$db->execute("PRAGMA foreign_keys = ON");
$db->execute("DROP TABLE IF EXISTS patrols");
$db->execute("DROP TABLE IF EXISTS areas");
$db->execute("CREATE TABLE areas (id INTEGER PRIMARY KEY, name TEXT NOT NULL)");
$db->execute("CREATE TABLE patrols (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  title TEXT NOT NULL,
  description TEXT NOT NULL,
  area_id INTEGER NOT NULL REFERENCES areas(id)
)");

$areas = [
  [1, "Riverbank"],
  [2, "Council Rock"],
  [3, "Bamboo Grove"],
];
foreach ($areas as [$id, $name]) {
  $db->execute(
    "INSERT INTO areas (id, name) VALUES (:id, :name)",
    ["id" => $id, "name" => $name],
  );
}

$patrols = [
  [1, "Riverbank Watch", "Walk the riverbank before dawn and mark the safest crossing.", 1],
  [2, "Council Rock Trail", "Check the path to Council Rock for fallen branches.", 2],
  [3, "Bamboo Grove Patrol", "Look for tiger tracks along the edge of the bamboo grove.", 3],
];
foreach ($patrols as [$id, $title, $description, $area_id]) {
  $db->execute(
    "INSERT INTO patrols (id, title, description, area_id) VALUES (:id, :title, :description, :area_id)",
    ["id" => $id, "title" => $title, "description" => $description, "area_id" => $area_id],
  );
}

header("Location: index.php");
exit();
