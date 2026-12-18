# PHP zárthelyi – B

## Tudnivalók

A zárthelyi három, egymástól független feladatból áll, összesen **40 pontért (10 + 14 + 16)**.

Egy csapat lelkes IK-s szeretne musicalt készíteni a Dzsungel Könyvéből. Segíts nekik, hogy a színdarabbal minden flottul menjen!

## 1. Zeneszámok (task-1, 10 pont)

A rendező szeretné előre összeszedni az átválogatott zenéket, amik meg fognak jelenni a darabban.

Az `index.php` file-ban találod az űrlapot. Készítsd el az űrlapellenőrzést! Az űrlapadatokat feldolgozhatod helyben is (`index.php`) vagy külön PHP file-ban is; illetve `GET` vagy `POST` metódussal is. Ami fontos, hogy az eredményt (hibák vagy success) mindenképp az `index.php` file `#errors` és `#success` elemébe írd ki.

Az űrlap legyen állapottartó is, ezt mezőnként pontozzuk: ha hibás értékeket adtunk meg, akkor az űrlapmezők (a legördülő lista is) tartsák meg értéküket.

- a. (1.5 pont) `title`: Szöveges beviteli mező, amibe a zeneszám címét lehet írni
  - Hossza minimum 5, de legfeljebb 20 karakter.
  - A bevitel elején és végén esetlegesen található nem nyomtatható (whitespace) karakterek nem számítanak, vágd le őket (pl. `  Pofonofon   ` --> `Pofonofon`)
  - Hibaüzenetek:
    - (0.2 részpont) Nincs megadva / üres: `A cím megadása kötelező.`
    - (0.4 részpont) Túl rövid: `A cím legalább 5 betű hosszú legyen.`
    - (0.4 részpont) Túl hosszú: `A cím ne legyen 20 betűnél hosszabb.`
  - (0.5 részpont) A `title` állapottartó.
- b. (2.5 pont) `length`: Szöveges mező, ami leírja, milyen hosszú a zeneszám `perc:másodperc` formátumban.
  - A mezőt a kettőspont `:` mentén felbontva (`explode`) egy pontosan két elemű tömböt kell kapnunk.
  - Az első tömbelem egy nemnegatív egész szám.
  - A második tömbelem egy 0-tól 59-ig terjedő egész szám.
  - Hibaüzenetek:
    - (0.2 részpont) Nincs megadva / üres: `A hossz megadása kötelező.`
    - (0.2 részpont) Hibás formátum (kettőspontnál felbontva nem pontosan kételemű tömböt kapunk): `A hossz perc:másodperc formátumú legyen.`
    - (0.25 részpont) A perc értéke nem szám: `A hossz perc része nemnegatív egész szám legyen.`
    - (0.3 részpont) A perc értéke nem egész szám: `A hossz perc része nemnegatív egész szám legyen.`
    - (0.25 részpont) A perc értéke negatív: `A hossz perc része nemnegatív egész szám legyen.`
    - (0.25 részpont) A másodperc értéke nem szám: `A hossz másodperc része 0 és 59 közötti egész szám legyen.`
    - (0.3 részpont) A másodperc értéke nem egész szám: `A hossz másodperc része 0 és 59 közötti egész szám legyen.`
    - (0.25 részpont) A másodperc értéke nem 0-59 tartományba esik: `A hossz másodperc része 0 és 59 közötti egész szám legyen.`
  - (0.5 részpont) A `length` állapottartó.
- c. (3 pont) `type`: Legördülő lista. Megadja, hogy milyen típusú zeneszámról van szó.
  - Kötelező mező, és csak a megadott értékekből lehet választani: `'solo', 'duette', 'group', 'intermission'`
    - Vigyázz, a `wrong-value-for-testing` csak a tesztelés megkönnyítésére van ott, hogy kipróbálhasd listán kívüli értékekkel.
    - Legördülő listát úgy tudsz legkönnyebben tesztelni értékek kihagyására, hogy ideiglenesen kikommenteled az űrlapból.
  - Hibaüzenetek:
    - (0.5 részpont) Nincs megadva: `A típus kiválasztása kötelező.`
    - (1.5 részpont) Nem a listából van: `A típust a listából kell kiválasztani.`
  - (1 részpont) A `type` állapottartó.
- d. (1 pont) Az `#errors` elem ne jelenjen meg, ha nem volt hibásan elküldött űrlap (pl. az oldal első betöltésekor, vagy sikeresen leadott űrlapnál)
- e. (1 pont) A `#success` elem ne jelenjen meg, ha nem volt sikeresen elküldött űrlap (pl. az oldal első betöltésekor, vagy hibásan leadott űrlapnál)
- f. (1 pont) Ha elküldés után nem volt hiba az űrlapban, jelenjen meg a `#success` elem, és kerüljenek bele az elküldött adatok a megadott példa formátumban.

![](group-B-task-1.gif)

## 2. Jelenetek (task-2, 14 pont)

Minden színésznek nagy segítség, ha könnyen böngészheti a jeleneteket. Ehhez olyan oldalra van szükség, ami támogatja a szűrést.

Az adatokat ebben a feladatban még nem adatbázisból kell elérned, hanem egy tömbbe ágyazott asszociatív-tömb gyűjteményként találod a `data.php` file-ban.
Egy példa adat:
```PHP
$scenes = [
  /* ... */
  [
    'title' => 'Laws of the Jungle',
    'length' => 342, // seconds
    'characters' => ['Balu (Chong Isy)', 'Maugli (Ben Geely)', 'Bagira (Veronica Harvester)'],
    'technician-notes' => 'Watch out, as this is the first time the big light will be turned on, and the cylinder can overheat. It is imperative that the cylinder remains unharmed.'
  ],
  /* ... */
];
```

```PHP
$actors = [
  'Maugli (Ben Geely)',
  'Bagira (Veronica Harvester)',
  'Balu (Chong Isy)',
  'Ka (Pearl Black)',
  'Chil (Andreas Brunch)',
  'Akela (George Kolesoros)',
  'SirKahn (Benjamin Mathias)',
  'Tuna (Teemas Mashung)',
  'Buldeo (Botonsk Newcastle)'
];
```

- a. (2 pont) Listázd a jeleneteket az `index.php` oldalon látható formátumban.
- b. (2 pont) A jeleneteket hosszuk (`length`) szerint növekvő sorrendben jelenítsd meg.
- c. (1 pont) Írd ki az `#average-length` elembe, hogy átlagosan milyen hosszú egy jelenet másodpercben (csak a szám, pl. `233` vagy `233.4`).
  - **Tipp:** az automatikus tesztek két tizedesre kerekített értéket várnak, ezért pontot csak akkor kapsz, ha kerekíted az átlagot. Ez egyszerűen megoldható a PHP `round()` függvényével: `round($atlag, 2)`.
- d. (1 pont) Az `#actor-list` elembe dinamikusan listázd az `actors` tömb összes elemét a megadott módon (`<a class="actor" href="">Maugli (Ben Geely)</a>`)
  - Vigyázz, ne töröld ki a `Mind / All` (`all`) alapértelmezett linket (`<a class="actor" href="">Mind / All</a>`)
- e. (3 pont) Egy színész nevét megnyomva szűrd a jelenetek listáját. Csak azok a jelenetek jelenjenek meg, amelyekben a `characters` tömbben szerepel a szűrési feltételben megadott karakter/személy.
  - Ha a `Mind / All` (`all`) linket nyomjuk meg, minden jelenetet listázz.
  - Ne feledd, ezt PHP-val kell megoldanod, nem JavaScripttel. Gondold végig, hogy ezek nem gombok, hanem linkek.
  - Érdemes használnod az `urlencode` függvényt, ami egy stringben kicseréli a "furcsa" karaktereket (pl, szóköz, zárójel) olyanokra, amit az URL biztonságosan kezel. A kiolvasáson nem kell változtatnod, a GET paraméter ezeket ugyanúgy helyes stringként kapja meg.
- f. (3 pont) A `#scenes-by-actors` elembe listázd, hogy az egyes karakterek/színészek összesen hány másodpercnyi jelenetben szerepelnek.
- g. (2 pont) A `technician-notes` elemekre alkalmazd a `warning` stílusosztályt, ha tartalmazza a `watch out` kifejezést.
  - Vigyázz, nem biztos, hogy csupa kisbetűvel van írva!

![](group-B-task-2.gif)

## 3. A farkasfalka őrjáratai (task-3, 16 pont)

A száraz évszak végén egyre több állat jár inni a folyóhoz. Egy reggel Bagira tigrisnyomokat talál a parti ösvényen, ezt megosztotta a többiekkel. A hír hallatára Akela őrjáratokat szervez. Az egyik csapat a gázlót figyeli, a másik a Tanácssziklához vezető utat járja be. A falka tagjai új őrjáratokat jegyezhetnek fel, és átírhatják az útvonalat, ha új nyomot találnak. A már fölöslegessé vált őrjáratokat Akela törli a nyilvántartásból.

Készíts egyszerű, perzisztens adminoldalt az őrjáratokhoz. Az adatokat a mellékelt `patrols.db` SQLite-adatbázisban tárold. Az őrjáratok címe angolul szerepel a nyilvános listán. A részletes útvonal és a körzet az őrjárat saját oldalán látható.

- Őrjáratok (`patrols` tábla) — azonosító (`id`), cím (`title`), leírás (`description`).
- Körzetek (`areas` tábla) — azonosító (`id`), név (`name`). Egy körzethez több őrjárat tartozhat. Az őrjárat `area_id` mezője a körzet azonosítója.

Az adatbázis eléréséhez az előadáson megismert `Db` osztály (`db.class.php`) használata ajánlott, de ha szeretnél, dolgozhatsz nativan, PDO-val is.

A kapcsolatot az `index.php` elején már létrehoztuk. Az oldal tetején található `Adatbázis újraépítése / Rebuild database` gombot készen kapod, a kész `setup.php` visszaállítja a kiinduló tartalmat, majd visszairányít az `index.php`-ra.

A `patrol.php` oldalon a nem létező azonosító esetét készen kapod: a lekérdezett őrjáratot a megadott `$patrol` változóba tedd, és ha az `null` marad, az oldal 404-es állapotkóddal válaszol és leáll. Ezzel az esettel neked nem kell foglalkoznod.

Oldd meg az alábbi feladatokat:

- a. (1 pont) Az `index.php` oldalon listázd ki az őrjáratok címét egy `ul` elemben.
- b. (2 pont) Az `index.php` űrlapján lehessen új őrjáratot felvenni címmel és leírással. Mindkét mező kötelező. Az új őrjárat jelenjen meg a listában. Fontos, hogy az adatok validálását nem kell implementálnod! Az őrjárat körzet nélkül nem menthető, ezért mentsd el az űrlapból érkező `area_id` értéket is (a legördülő listát a g. részfeladatban töltöd fel).
- c. (3 pont) A címre kattintva jussunk a részletező oldalra (`patrol.php?id=…`). Az oldal a GET-paraméterben kapott azonosító alapján jelenítse meg az őrjárat címét és leírását.
- d. (3 pont) A részletező oldalon töltsd ki a szerkesztő űrlapot a jelenlegi adatokkal. Mentéskor módosítsd az adott őrjárat címét és leírását az adatbázisban.
- e. (2 pont) A részletező oldalon az `Őrjárat törlése / Delete patrol` gomb törölje az adott őrjáratot, majd térj vissza a listához (`index.php`).
- f. (1 pont) Védd az őrjáratok felvitelét és szerkesztését az SQL-injection (SQL-befecskendezés) ellen. Használj paraméterezett SQL-utasításokat, és a felhasználó által megadott címet és leírást paraméterértékként add át.
- g. (2 pont) A felviteli űrlap `Körzet / Area` legördülő listáját töltsd fel az adatbázisból. Az elemek értéke a körzet azonosítója, a felirata a körzet neve legyen. Felvitelkor mentsd el a kiválasztott körzet azonosítóját is.
- h. (2 pont) A részletező oldalon jelenítsd meg a hozzá tartozó körzet nevét a `#patrol-area` elemben.


![](group-B-task-3-1.gif)


![](group-B-task-3-2.gif)
