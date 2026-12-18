<?php
// Itt dolgozd fel az űrlapot! / Process the form here!
?>
<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>1. feladat - Zeneszámok / Task 1. - Songs</title>
    <link rel="stylesheet" href="index.css" />
</head>

<body>
    <h1>1. feladat - Zeneszámok / Task 1. - Songs</h1>

    <!-- Hibák / Errors: csak hibás elküldés után jelenjen meg! / Only show it after an invalid submission! -->
    <div id="errors">
        <h2>Hibák / Errors</h2>
        <ul>
            <li>Valami hiba / Some error</li>
            <li>Egy másik hiba / Another error</li>
        </ul>
    </div>

    <form method="post" action="index.php" class="jungle-form" novalidate>
        <label for="title">Cím / Title</label>
        <input type="text" id="title" name="title" placeholder="pl. / e.g. Pofonofon">

        <label for="length">Hossz / Length (perc:másodperc / minutes:seconds)</label>
        <input type="text" id="length" name="length" placeholder="3:25">

        <label for="type">Típus / Type</label>
        <select id="type" name="type">
            <option value="">- Válassz típust / Choose a type -</option>
            <option value="solo">Szóló / Solo</option>
            <option value="duette">Duett / Duette</option>
            <option value="group">Csoportos / Group</option>
            <option value="intermission">Közjáték / Intermission</option>
            <option value="wrong-value-for-testing">wrong-value-for-testing</option>
        </select>

        <input type="submit" value="🥁 Zeneszám felvétele / Add song">
    </form>

    <!-- Siker / Success: csak hibátlan elküldés után jelenjen meg! / Only show it after a valid submission! -->
    <div id="success">
        <h2>Zeneszám felvéve! / Song added!</h2>
        <ul>
            <li>Title: <strong>Pofonofon</strong></li>
            <li>Length: <strong>3:25</strong></li>
            <li>Type: <strong>solo</strong></li>
        </ul>
    </div>
</body>

</html>
