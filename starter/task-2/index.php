<?php
require_once 'data.php'; // $scenes, $actors
?>
<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>2. feladat - Jelenetek / Task 2. - Scenes</title>
    <link rel="stylesheet" href="index.css" />
</head>

<body>
    <h1>2. feladat - Jelenetek / Task 2. - Scenes</h1>

    <div id="filter" class="panel">
        <strong>Szűrés / Filter:</strong>
        <span id="actor-list">
            <a class="actor" href="?actor=all">Mind / All</a>
            <!-- Dinamikus link példa / Example dynamic link: <a class="actor" href="?actor=...">Actor</a> -->
        </span>
    </div>

    <div id="layout">
        <section id="scene-list" class="card-list">
            <!-- Sablon / Template -->
            <article class="card scene">
                <span class="length">342 s</span>
                <h3 class="title">Laws of the Jungle</h3>
                <ul class="characters">
                    <li>Balu (Chong Isy)</li>
                    <li>Maugli (Ben Geely)</li>
                    <li>Bagira (Veronica Harvester)</li>
                </ul>
                <p class="warning">Watch out, as this is the first time the big light will be turned on, and the cylinder can overheat. It is imperative that the cylinder remains unharmed.</p>
            </article>
        </section>

        <aside id="stats">
            <div class="panel">
                <h2>Átlagos hossz / Average length</h2>
                <ul>
                    <li>Jelenetenként / Per scene <strong id="average-length">233</strong> s</li>
                </ul>
            </div>

            <div class="panel">
                <h2>Színészek / Actors</h2>
                <!-- Összesen hány másodpercet szerepelnek / Total seconds on stage -->
                <ul id="scenes-by-actors">
                    <!-- Sablon / Template -->
                    <li>Balu (Chong Isy) <strong>1235 s</strong></li>
                </ul>
            </div>
        </aside>
    </div>
</body>

</html>
