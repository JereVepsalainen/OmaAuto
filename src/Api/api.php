<?php

//===================================
//Aloitetaan suoja sessio käyttäjälle
//===================================
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.use_trans_sid', 0);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
//====================================

//Funktio vastaukselle toiminoille kuten auton lisäys

function vastaus($teksti, $koodi = 200, $extra = []) {
    http_response_code($koodi);
    echo json_encode(
        array_merge(["message" => $teksti], $extra),
        JSON_UNESCAPED_UNICODE
    );
    exit;
}
//Funktio tarkistaa onko käyttäjä ylläpitäjä
function onYllapitaja() {
    return isset($_SESSION["rooli"])
        && $_SESSION["rooli"] === "admin"
        && isset($_SESSION["sahkoposti"]);
}

try {
    require_once __DIR__ . "/yhteys.php";
} catch (PDOException $e) {
    error_log("Tietokantayhteyden muodostus epäonnistui: " . $e->getMessage());
    vastaus("Tietokantaan ei saatu yhteyttä. Tarkista, että palvelut ovat käynnissä.", 500);
}


//tarkistaa, onko inputti oikea date
function datecheck($date){
    if(!is_string($date)){
        return false;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }

    [$year, $month, $day] = explode('-', $date);

    return checkdate((int)$month, (int)$day, (int)$year);
}

$metodi = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true) ?? [];

//=======================
//POST
//=======================

if($metodi === "POST"){
    $tarkoitus = trim($data["posti"] ?? "");

    //Käyttäjän kirjautuminen
    if($tarkoitus === "kirjaudu"){

        $sahkoposti = trim($data["sahkoposti"] ?? "");
        $salasana = trim($data["salasana"] ?? "");

        if(!is_string($sahkoposti) || !is_string($salasana)){
            vastaus("Väärä tietotyyppi", 400);
        }

        $sql = $conn->prepare(
                "SELECT * FROM Kayttaja WHERE sahkoposti = ?"
        );
            $sql->execute([$sahkoposti]);

        $kayttaja = $sql->fetch(PDO::FETCH_ASSOC);
        
        if(!$kayttaja){
            vastaus("Sähköpostia ei löydy", 400);
        }

        if(!password_verify($salasana, $kayttaja["salasana"])){
            vastaus("Sähköposti tai salasana on väärä", 401);
        }
        if(isset($kayttaja["aktiivinen"]) && (int)$kayttaja["aktiivinen"] !== 1){
            vastaus("Käyttäjätili on deaktivoitu", 403);
        }

        $_SESSION["sahkoposti"] = $sahkoposti;
        $_SESSION["kayttajatunnus"] = $kayttaja["etunimi"] ." ". $kayttaja["sukunimi"];
        $_SESSION["kayttajaID"] = (int)$kayttaja["kayttajaID"];
        $rooli = $kayttaja["rooli"] ?? ($sahkoposti === "admin.ad@gmail.com" ? "admin" : "kayttaja");
        $_SESSION["rooli"] = $rooli;

        session_regenerate_id(true);
        vastaus("Kirjautuminen onnistui", 200, [
            "rooli" => $rooli,
            "kayttajaID" => (int)$kayttaja["kayttajaID"]
        ]);
    }

    //Käyttäjän uloskirjautuminen
    elseif($tarkoitus === "kirjauduulos"){
        $_SESSION = [];

        if(isset($_COOKIE[session_name()])){
            setcookie(session_name(), "", [
                "expires" => time() - 3600,
                "path" => "/",
                "secure" => isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
                "httponly" => true,
                "samesite" => "Lax",
            ]);
        }

        session_destroy();
        vastaus("Uloskirjautuminen onnistui");
    }

    //Kirjautuneen käyttäjän tilin deaktivointi
    elseif($tarkoitus === "KayttajaPoisto"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $kayttajaID = (int)$_SESSION["kayttajaID"];
        $sql = $conn->prepare(
            "SELECT rooli FROM Kayttaja WHERE kayttajaID = ?"
        );
        $sql->execute([$kayttajaID]);
        $kayttaja = $sql->fetch(PDO::FETCH_ASSOC);

        if(!$kayttaja){
            vastaus("Käyttäjää ei löytynyt", 404);
        }
        if($kayttaja["rooli"] === "admin"){
            vastaus("Ylläpitäjätiliä ei voi deaktivoida", 403);
        }

        $sql = $conn->prepare(
            "UPDATE Kayttaja SET aktiivinen = 0 WHERE kayttajaID = ?"
        );
        $sql->execute([$kayttajaID]);
        vastaus("Käyttäjätili deaktivoitu");
    }

    //Käyttäjä rekisteröinti
    elseif($tarkoitus === "rekisterointi"){
        $etunimi = trim($data["etunimi"] ?? "");
        $sukunimi = trim($data["sukunimi"] ?? "");
        $sahkoposti = trim($data["sahkoposti"] ?? "");

        //suojataan salasana tietokannassa
        $salasana = trim($data["salasana"] ?? "");
        

        //===============
        //virhe tarkistus
        //===============

        //inputit
        if(!is_string($etunimi) || strlen($etunimi) === 0 || strlen($etunimi) > 50){
            vastaus("Etunimen pituus on 1-50 merkkiä", 400);
        }
        if(!is_string($sukunimi) || strlen($sukunimi) === 0 || strlen($sukunimi) > 80){
            vastaus("Sukunimen pituus on 1-80 merkkiä", 400);
        }
        if(!is_string($sahkoposti) || strlen($sahkoposti) === 0 || strlen($sahkoposti) > 100 || !filter_var($sahkoposti, FILTER_VALIDATE_EMAIL)){
            vastaus("Anna kelvollinen sähköpostiosoite", 400);
        }
        if(!is_string($salasana) || strlen($salasana) < 8){
            vastaus("Salasanan pitää olla vähintään 8 merkkiä", 400);
        }


        //useat samat käyttäjät
        $tarkistus = $conn->prepare(
            "SELECT kayttajaID FROM Kayttaja WHERE sahkoposti = ?"
        );
        $tarkistus->execute([$sahkoposti]);

        if ($tarkistus->fetch()) {
            vastaus("Sähköposti on jo käytössä.", 409);
            
        }

        //============
        //Luo käyttäjä
        //============
        $hash = password_hash($salasana, PASSWORD_DEFAULT);

        $sql = $conn->prepare(
            "INSERT INTO Kayttaja (etunimi, sukunimi, sahkoposti, salasana, rooli)
             VALUES (?, ?, ?, ?, 'kayttaja')"
        );

        try {
            $sql->execute([$etunimi, $sukunimi, $sahkoposti, $hash]);
            $kayttajaID = (int)$conn->lastInsertId();

        } catch (PDOException $e) { //Virhe tarkistus ja ilmoitus
            error_log("Käyttäjän rekisteröinti epäonnistui: " . $e->getMessage());
            vastaus("Käyttäjän rekisteröinti epäonnistui.", 500);
        }
        session_regenerate_id(true);
        $_SESSION["sahkoposti"] = $sahkoposti;
        $_SESSION["kayttajatunnus"] = $etunimi ." ". $sukunimi;
        $_SESSION["kayttajaID"] = $kayttajaID;
        $_SESSION["rooli"] = "kayttaja";
        vastaus("Rekisteröityminen onnistui!", 200, [
            "rooli" => "kayttaja",
            "kayttajaID" => $kayttajaID
        ]);
        
    }

    //Ajoneuvon lisäys
    elseif($tarkoitus === "autolisa"){
        $ajoneuvolaji = trim($data["tyyppi"] ?? "");
        $merkki = trim($data["merkki"] ?? "");
        $malli = trim($data["malli"] ?? "");//
        $vuosimalli = trim($data["vuosimalli"] ?? "");
        $hinta = trim($data["hinta"] ?? "");
        $osoite = trim($data["osoite"] ?? "");//
        $kunto = trim($data["kunto"] ?? "");
        $vimhuolto = trim($data["vimhuolto"] ?? "");//
        $moottoritilavuus = trim($data["moottoritilavuus"] ?? "");
        $mittarilukema = trim($data["mittarilukema"] ?? "");
        $vetotapa = trim($data["vetotapa"] ?? "");
        $vari = trim($data["vari"] ?? "");
        $lisatieto = trim($data["lisatieto"] ?? "");
        $vaihteisto = trim($data["vaihteisto"] ?? "");
        $maakunta = trim($data["maakunta"] ?? "");
        $kuva = $data["kuvanimi"] ?? "";

        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $sqlTimestamp = $now->format('Y-m-d H:i:s');

        //===================
        //Virheen tarkistus 
        //===================
        if(empty($ajoneuvolaji) || empty($merkki) || empty($vuosimalli) || empty($hinta) || empty($kunto) || empty($moottoritilavuus) || empty($mittarilukema) || empty($vetotapa) || empty($vari) || empty($lisatieto) || empty($vaihteisto) || empty($maakunta)){
            vastaus("Pakollinen kenttä ei ole täytetty", 400);
        }
        if(!ctype_digit($ajoneuvolaji) || !ctype_digit($merkki) || !ctype_digit($vuosimalli) || !is_numeric($hinta) || !is_string($kunto) || !ctype_digit($moottoritilavuus) || !ctype_digit($mittarilukema) || !is_string($vetotapa) || !is_string($vari) || !is_string($lisatieto) || !is_string($vaihteisto) || !is_string($maakunta) || !is_string($kuva)){
            vastaus("Väärä tietotyyppi pakollisille kentälle", 400);
        }
        if((!empty($malli) && !ctype_digit($malli)) || (!empty($osoite) && !is_string($osoite)) || (!empty($vimhuolto) && !datecheck($vimhuolto))){
            vastaus("Väärä tietotyyppi vaihtoehtoiselle kentälle", 400);
        }
        if($hinta <= 0 || $hinta >= 9999999999 || (isset($osoite) && strlen($osoite) > 100) || strlen($kunto) > 25 || strlen($vetotapa) > 30 || strlen($vari) > 30 || strlen($lisatieto) > 255 || strlen($vaihteisto) > 25 || strlen($maakunta) > 50){
            vastaus("Kentässä on liian iso arvo", 400);
        }
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Ensin kirjaudu sisään", 400);
        }
        $malli = $malli !== "" ? (int)$malli : null;
        $vimhuolto = $vimhuolto !== "" ? $vimhuolto : null;
        $osoite = $osoite !== "" ? $osoite : null;
        //==================

        $sql = $conn->prepare(
            "INSERT INTO Autot (ajoneuvolaji, merkki, malli, vuosimalli, hinta, osoite, kauppatila, kunto, vimhuolto, omistaja, moottoritilavuus, mittarilukema, vetotapa, vari, lisatieto, vaihteisto, julkpaiva, maakunta, kuva)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        try {
            $sql->execute([$ajoneuvolaji, $merkki, $malli, $vuosimalli, $hinta, $osoite, "myynnissä", $kunto, $vimhuolto, $_SESSION["kayttajaID"], $moottoritilavuus, $mittarilukema, $vetotapa, $vari, $lisatieto, $vaihteisto, $sqlTimestamp, $maakunta, $kuva]);
            vastaus("Auton lisääminen onnistui");

        } catch (PDOException $e) { //Virhe tarkistus ja ilmoitus
            error_log("Auton lisääminen epäonnistui: " . $e->getMessage());
            vastaus("Auton lisääminen epäonnistui.", 500);
        }
    }

    //auton hakukenttien tiedot
    elseif($tarkoitus === "autohaku"){
        $asia = trim($data["asia"]);

        if($asia === "tyyppi"){
        $sql = $conn->prepare(
                "SELECT * FROM Ajoneuvolajit"
            );
            $sql->execute();

            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
        }

        if($asia === "merrki"){
        $sql = $conn->prepare(
                "SELECT * FROM Merkki"
            );
            $sql->execute([$_SESSION["sahkoposti"]]);

            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
        }

        if($asia === "malli"){
        $sql = $conn->prepare(
                "SELECT * FROM Malli"
            );
            $sql->execute([$_SESSION["sahkoposti"]]);

            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
        }
        else{
            vastaus("Tiedonhaku epäonnistui", 400);
        }
    }

    //Admin-näkymän tiedot
    elseif($tarkoitus === "admintiedot"){
        if(!onYllapitaja()){
            vastaus("Sinun pitää olla sivuston ylläpitäjä", 403);
        }

        $tyypit = $conn->query(
            "SELECT AjoneuvolajiID, laji FROM Ajoneuvolajit ORDER BY laji"
        )->fetchAll(PDO::FETCH_ASSOC);

        $merkit = $conn->query(
            "SELECT merkkiID, merkki FROM Merkki ORDER BY merkki"
        )->fetchAll(PDO::FETCH_ASSOC);

        $mallit = $conn->query(
            "SELECT Malli.malliID, Malli.malli, Malli.merkki,
                    Merkki.merkki AS merkinNimi
             FROM Malli
             LEFT JOIN Merkki ON Malli.merkki = Merkki.merkkiID
             ORDER BY Merkki.merkki, Malli.malli"
        )->fetchAll(PDO::FETCH_ASSOC);

        $kayttajat = $conn->query(
            "SELECT kayttajaID, etunimi, sukunimi, sahkoposti, rooli, aktiivinen
             FROM Kayttaja
             ORDER BY kayttajaID DESC"
        )->fetchAll(PDO::FETCH_ASSOC);

        $autot = $conn->query(
            "SELECT Autot.autoID, Autot.vuosimalli, Autot.hinta,
                    Autot.kauppatila, Merkki.merkki AS merkkiteksti,
                    Malli.malli AS malliteksti
             FROM Autot
             LEFT JOIN Merkki ON Autot.merkki = Merkki.merkkiID
             LEFT JOIN Malli ON Autot.malli = Malli.malliID
             ORDER BY Autot.autoID DESC"
        )->fetchAll(PDO::FETCH_ASSOC);

        vastaus("Admin-tiedot haettu", 200, [
            "tyypit" => $tyypit,
            "merkit" => $merkit,
            "mallit" => $mallit,
            "kayttajat" => $kayttajat,
            "autot" => $autot,
        ]);
    }

    //Käyttäjätilin aktivointi ja deaktivointi
    elseif($tarkoitus === "adminKayttajaTila"){
        $id = filter_var($data["kayttajaID"] ?? null, FILTER_VALIDATE_INT);
        $aktiivinen = $data["aktiivinen"] ?? null;

        if($id === false || $id < 1 || !in_array($aktiivinen, [0, 1, "0", "1"], true)){
            vastaus("Virheelliset käyttäjätilin tiedot", 400);
        }

        if(!onYllapitaja() && $_SESSION["kayttajaID"] == $id){
            vastaus("Sinun pitää olla sivuston ylläpitäjä", 403);
        }

        $kayttajaHaku = $conn->prepare(
            "SELECT sahkoposti, rooli FROM Kayttaja WHERE kayttajaID = ?"
        );
        $kayttajaHaku->execute([$id]);
        $kayttaja = $kayttajaHaku->fetch(PDO::FETCH_ASSOC);
        if(!$kayttaja){
            vastaus("Käyttäjää ei löytynyt", 404);
        }
        if($kayttaja["rooli"] === "admin"){
            vastaus("Ylläpitäjätiliä ei voi deaktivoida tästä näkymästä", 403);
        }

        $sql = $conn->prepare(
            "UPDATE Kayttaja SET aktiivinen = ? WHERE kayttajaID = ?"
        );
        $sql->execute([(int)$aktiivinen, $id]);
        vastaus((int)$aktiivinen === 1 ? "Käyttäjä aktivoitu" : "Käyttäjä deaktivoitu");
    }

    //Admin-näkymän poisto
    elseif($tarkoitus === "adminpoisto"){
        if(!onYllapitaja()){
            vastaus("Sinun pitää olla sivuston ylläpitäjä", 403);
        }

        $tyyppi = trim($data["tyyppi"] ?? "");
        $id = filter_var($data["id"] ?? null, FILTER_VALIDATE_INT);

        if($id === false || $id < 1){
            vastaus("Virheellinen tunniste", 400);
        }

        $poistot = [
            "tyyppi" => ["DELETE FROM Ajoneuvolajit WHERE AjoneuvolajiID = ?", "Ajoneuvolaji"],
            "merkki" => ["DELETE FROM Merkki WHERE merkkiID = ?", "Merkki"],
            "malli" => ["DELETE FROM Malli WHERE malliID = ?", "Malli"],
            "auto" => ["DELETE FROM Autot WHERE autoID = ?", "Ajoneuvo"],
        ];

        if(!isset($poistot[$tyyppi])){
            vastaus("Tuntematon poistotyyppi", 400);
        }

        try{
            $sql = $conn->prepare($poistot[$tyyppi][0]);
            $sql->execute([$id]);
            vastaus($poistot[$tyyppi][1] . " poistettu");
        } catch(PDOException $e){
            error_log("Admin-poisto epäonnistui: " . $e->getMessage());
            vastaus("Poisto epäonnistui. Kohde voi olla käytössä muualla.", 409);
        }
    }

    //===============
    //Admin toiminnat
    //===============

    //autotyypin lisääminen
    elseif($tarkoitus === "tyyppilisays"){
        $tyyppi = trim($data["tyyppi"] ?? "");

        if(empty($tyyppi)){
            vastaus("Tyypin teksti ei luettu", 400);
        }
        if(!is_string($tyyppi)){
            vastaus("Tyypin tietotyyppi on väärä", 400);
        }
        if(strlen($tyyppi) > 80){
            vastaus("Tyypin max pituus on 80");
        }
        if(isset($_SESSION["sahkoposti"]) && $_SESSION["sahkoposti"] == "admin.ad@gmail.com"){

            $sql = $conn->prepare(
                "INSERT INTO Ajoneuvolajit (laji)
                VALUES (?)"
            );

            try {
                $sql->execute([$tyyppi]);
                vastaus("Auton tyypin lisäys onnistui");

            } catch (PDOException $e) { //Virhe tarkistus ja ilmoitus
                error_log("Auton tyypin lisääminen epäonnistui: " . $e->getMessage());
                vastaus("Auton tyypin lisääminen epäonnistui.", 500);
            }
        }
        else{
            vastaus("Sinun pitää olla Admin, jotta voit toimia tällä sivulla", 400);
        }
    }

    //merkin lisääminen
    elseif($tarkoitus === "merkinlisays"){
        $merkki = trim($data["merkki"] ?? "");

        if(empty($merkki)){
            vastaus("merkin teksti ei luettu", 400);
        }
        if(!is_string($merkki)){
            vastaus("merkin tietotyyppi on väärä", 400);
        }
        if(strlen($merkki) > 80){
            vastaus("merkin max pituus on 80");
        }
        if(isset($_SESSION["sahkoposti"]) && $_SESSION["sahkoposti"] == "admin.ad@gmail.com"){

            $sql = $conn->prepare(
                "INSERT INTO Merkki (merkki)
                VALUES (?)"
            );

            try {
                $sql->execute([$merkki]);
                vastaus("Auton merkin lisäys onnistui");

            } catch (PDOException $e) { //Virhe tarkistus ja ilmoitus
                error_log("Auton merkin lisääminen epäonnistui: " . $e->getMessage());
                vastaus("Auton merkin lisääminen epäonnistui.", 500);
            }
        }
        else{
            vastaus("Sinun pitää olla Admin, jotta voit toimia tällä sivulla", 400);
        }
    }

    //mallin lisääminen
    elseif($tarkoitus === "mallinlisays"){
        $malli = trim($data["malli"] ?? "");
        $merkki = trim($data["merkki"] ?? "");

        if(empty($malli) && empty($merkki)){
            vastaus("mallin kentän teksti ei luettu", 400);
        }
        if(!is_string($malli) && !is_int($merkki)){
            vastaus("mallin kentän tietotyyppi on väärä", 400);
        }
        if(strlen($malli) > 50){
            vastaus("mallin max pituus on 50");
        }
        if(isset($_SESSION["sahkoposti"]) && $_SESSION["sahkoposti"] == "admin.ad@gmail.com"){

            $sql = $conn->prepare(
                "INSERT INTO Malli (malli, merkki)
                VALUES (?, ?)"
            );

            try {
                $sql->execute([$malli, $merkki]);
                vastaus("Auton mallin lisäys onnistui");

            } catch (PDOException $e) { //Virhe tarkistus ja ilmoitus
                error_log("Auton mallin lisääminen epäonnistui: " . $e->getMessage());
                vastaus("Auton mallin lisääminen epäonnistui.", 500);
            }
        }
        else{
            vastaus("Sinun pitää olla Admin, jotta voit toimia tällä sivulla", 400);
        }
    }

    //==============


    //tyyppilista
    elseif($tarkoitus === "tyyppilista"){

        try{
            $sql = $conn->prepare(
                    "SELECT * FROM Ajoneuvolajit ORDER BY laji"
                );
                $sql->execute([]);

                $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);

        } catch(PDOException $e) {
        vastaus("Virhe näyttämisessä: ". $e->getMessage(), 400);
        }
    }

    //merkkilista
    elseif($tarkoitus === "merkkilista"){

        try{
            $sql = $conn->prepare(
                    "SELECT * FROM Merkki ORDER BY merkki"
                );
                $sql->execute([]);

                $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);

        } catch(PDOException $e) {
        vastaus("Virhe näyttämisessä: ". $e->getMessage(), 400);
        }
    }

    //mallilista
    elseif($tarkoitus === "mallilista"){

        $merkki = trim($data["merkkiID"] ?? "");
        try{
            $sql = $conn->prepare(
                    "SELECT * FROM Malli WHERE merkki = ? ORDER BY malli"
                );
                $sql->execute([$merkki]);

                $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
                echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);

        } catch(PDOException $e) {
        vastaus("Virhe näyttämisessä: ". $e->getMessage(), 400);
        }
    }

    //Käyttäjien välisen keskustelun viestin tallennus
    elseif($tarkoitus === "lahetaviesti"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään lähettääksesi viesti", 401);
        }

        $lahettajaId = (int)$_SESSION["kayttajaID"];
        $vastaanottajaId = filter_var($data["vastaanottajaID"] ?? null, FILTER_VALIDATE_INT);
        $teksti = trim($data["viesti"] ?? "");

        if($vastaanottajaId === false || $vastaanottajaId < 1){
            vastaus("Virheellinen vastaanottajan tunniste", 400);
        }
        if($vastaanottajaId === $lahettajaId){
            vastaus("Et voi lähettää viestiä itsellesi", 400);
        }
        if(!is_string($teksti) || $teksti === "" || strlen($teksti) > 300){
            vastaus("Viestin pituus on 1-300 merkkiä", 400);
        }

        $kayttajaHaku = $conn->prepare(
            "SELECT kayttajaID FROM Kayttaja WHERE kayttajaID = ?"
        );
        $kayttajaHaku->execute([$vastaanottajaId]);
        if(!$kayttajaHaku->fetch()){
            vastaus("Vastaanottajaa ei löytynyt", 404);
        }

        try{
            $conn->beginTransaction();

            $ryhmaHaku = $conn->prepare(
                "SELECT viestiID FROM Viestiryhma
                 WHERE (kayttaja1ID = ? AND kayttaja2ID = ?)
                    OR (kayttaja1ID = ? AND kayttaja2ID = ?)
                 LIMIT 1"
            );
            $ryhmaHaku->execute([
                $lahettajaId,
                $vastaanottajaId,
                $vastaanottajaId,
                $lahettajaId,
            ]);
            $ryhma = $ryhmaHaku->fetch(PDO::FETCH_ASSOC);

            if($ryhma){
                $ryhmaId = (int)$ryhma["viestiID"];
            } else {
                $ensimmainenId = min($lahettajaId, $vastaanottajaId);
                $toinenId = max($lahettajaId, $vastaanottajaId);
                $ryhmaLisa = $conn->prepare(
                    "INSERT INTO Viestiryhma (kayttaja1ID, kayttaja2ID)
                     VALUES (?, ?)"
                );
                $ryhmaLisa->execute([$ensimmainenId, $toinenId]);
                $ryhmaId = (int)$conn->lastInsertId();
            }

            $viestiLisa = $conn->prepare(
                "INSERT INTO Viestit (ryhmaID, viesti, lahettajaID, tila, aika)
                 VALUES (?, ?, ?, 'lähetetty', NOW())"
            );
            $viestiLisa->execute([$ryhmaId, $teksti, $lahettajaId]);
            $viestiId = (int)$conn->lastInsertId();

            $conn->commit();
            vastaus("Viesti lähetetty", 200, ["viestiID" => $viestiId]);
        } catch(PDOException $e){
            if($conn->inTransaction()){
                $conn->rollBack();
            }
            error_log("Viestin tallennus epäonnistui: " . $e->getMessage());
            vastaus("Viestin tallennus epäonnistui.", 500);
        }
    }

    //kommentin lisääminen
    elseif($tarkoitus === "lahetakommentti"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $kenelle = filter_var($data["kenelle"] ?? null, FILTER_VALIDATE_INT);
        $kommentti = trim((string)($data["kommentti"] ?? ""));
        $arvio = filter_var($data["arvio"] ?? null, FILTER_VALIDATE_INT);

        if($kenelle === false || $kenelle < 1){
            vastaus("Virheellinen kommentin kohde.", 400);
        }
        if($kommentti === ""){
            vastaus("Kommentti ei voi olla tyhjä.", 400);
        }
        if($arvio === false || $arvio < 0 || $arvio > 5){
            vastaus("Arvion pitää olla välillä 0–5.", 400);
        }

        try{
            $kommenttilisa = $conn->prepare(
                "INSERT INTO Kommentit (kuka_id, kenelle_id, kommentti, arvio, aika)
                VALUES (?, ?, ?, ?, ?)"
            );
            $kommenttilisa->execute([
                (int)$_SESSION["kayttajaID"],
                $kenelle,
                $kommentti,
                $arvio,
                date('Y-m-d H:i:s')
            ]);

            vastaus("Kommentti lisätty.", 201, [
                "kommenttiID" => (int)$conn->lastInsertId()
            ]);
        }catch(PDOException $e){
            error_log("Kommentin tallennus epäonnistui: " . $e->getMessage());
            vastaus("Kommentin tallennus epäonnistui.", 500);
        }
    }

    else{
        vastaus("Post tarkoitusta ei löytynyt", 400);
    }
}

//=======================
//GET
//=======================

if($metodi === "GET"){
    $tarkoitus = trim($_GET["haku"] ?? "");


    //auton tiedon haku

    if($tarkoitus === "autotieto"){
        $tarpeet = ["Autot.kauppatila = ?"];
        $parametrit = ["myynnissä"];

        $integerFilters = [
            "merkki" => ["Autot.merkki", 1, null],
            "malli" => ["Autot.malli", 1, null],
            "vuosimalli" => ["Autot.vuosimalli", 1886, (int) date("Y")],
            "minmoottori" => ["Autot.moottoritilavuus", 0, 99999, ">="],
            "maxmoottori" => ["Autot.moottoritilavuus", 0, 99999, "<="],
            "minmittarilukema" => ["Autot.mittarilukema", 0, 9999999, ">="],
            "maxmittarilukema" => ["Autot.mittarilukema", 0, 9999999, "<="],
            "korimalli" => ["Autot.ajoneuvolaji", 1, null],
            "auto" => ["Autot.autoID", 1, null]
        ];

        foreach ($integerFilters as $nimi => $filter) {
            if (!isset($_GET[$nimi]) || $_GET[$nimi] === "") {
                continue;
            }
            if (!is_string($_GET[$nimi])) {
                vastaus("Tarkista hakuparametri: " . $nimi, 400);
            }

            $value = filter_var($_GET[$nimi], FILTER_VALIDATE_INT);
            [$column, $minimum, $maximum] = $filter;
            if ($value === false || $value < $minimum || ($maximum !== null && $value > $maximum)) {
                vastaus("Tarkista hakuparametri: " . $nimi, 400);
            }

            $operator = $filter[3] ?? "=";
            $tarpeet[] = $column . " " . $operator . " ?";
            $parametrit[] = $value;
        }

        $numerosuodatin = [
            "minhinta" => ["Autot.hinta", ">="],
            "maxhinta" => ["Autot.hinta", "<="]
        ];

        foreach ($numerosuodatin as $nimi => [$column, $operator]) {
            if (!isset($_GET[$nimi]) || $_GET[$nimi] === "") {
                continue;
            }
            if (!is_string($_GET[$nimi]) || !is_numeric($_GET[$nimi])) {
                vastaus("Tarkista hakuparametri: " . $nimi, 400);
            }

            $value = (float) $_GET[$nimi];
            if ($value < 0 || $value > 9999999999) {
                vastaus("Tarkista hakuparametri: " . $nimi, 400);
            }

            $tarpeet[] = $column . " " . $operator . " ?";
            $parametrit[] = $value;
        }

        $stringFilters = [
            "maakunta" => ["Autot.maakunta", 50],
            "kunto" => ["Autot.kunto", 25],
            "vetotapa" => ["Autot.vetotapa", 30],
            "vari" => ["Autot.vari", 30],
            "vaihteisto" => ["Autot.vaihteisto", 30]
        ];

        foreach ($stringFilters as $nimi => [$column, $maxLength]) {
            if (!isset($_GET[$nimi]) || $_GET[$nimi] === "") {
                continue;
            }
            if (!is_string($_GET[$nimi])) {
                vastaus("Tarkista hakuparametri: " . $nimi, 400);
            }

            $value = trim($_GET[$nimi]);
            if ($value === "" || strlen($value) > $maxLength) {
                vastaus("Tarkista hakuparametri: " . $nimi, 400);
            }

            $tarpeet[] = $column . " = ?";
            $parametrit[] = $value;
        }

        $orderOptions = [
            "JulkDesc" => "Autot.julkpaiva DESC",
            "JulkAsc" => "Autot.julkpaiva ASC",
            "HintaDesc" => "Autot.hinta DESC",
            "HintaAsc" => "Autot.hinta ASC"
        ];
        $orderBy = $_GET["orderby"] ?? "JulkDesc";
        if (!is_string($orderBy) || !isset($orderOptions[$orderBy])) {
            vastaus("Tarkista järjestysvalinta.", 400);
        }

        $query = "SELECT Autot.autoID, Autot.ajoneuvolaji AS ajoneuvolajiID,
                         Autot.merkki AS merkkiID, Autot.malli AS malliID,
                         Autot.vuosimalli, Autot.hinta, Autot.osoite,
                         Autot.kauppatila, Autot.kunto, Autot.vimhuolto,
                         Autot.moottoritilavuus, Autot.mittarilukema, Autot.vetotapa,
                         Autot.vari, Autot.lisatieto, Autot.vaihteisto, Autot.julkpaiva,
                         Autot.maakunta, Ajoneuvolajit.laji, Merkki.merkki AS merkki,
                         Malli.malli AS malli,
                         CONCAT(Kayttaja.etunimi, ' ', Kayttaja.sukunimi) AS omistaja,
                         Kayttaja.kayttajaID AS omistajaID,
                         Kayttaja.sahkoposti AS sahkoposti,
                         Autot.kuva
                  FROM Autot
                  LEFT JOIN Ajoneuvolajit ON Autot.ajoneuvolaji = Ajoneuvolajit.ajoneuvolajiID
                  LEFT JOIN Merkki ON Autot.merkki = Merkki.merkkiID
                  LEFT JOIN Malli ON Autot.malli = Malli.malliID
                  LEFT JOIN Kayttaja ON Autot.omistaja = Kayttaja.kayttajaID
                  WHERE " . implode(" AND ", $tarpeet) . "
                  ORDER BY " . $orderOptions[$orderBy];

        try {
            $sql = $conn->prepare($query);
            $sql->execute($parametrit);
            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);

            header("Content-Type: application/json; charset=utf-8");
            echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            error_log("Autotietojen haku epäonnistui: " . $e->getMessage());
            vastaus("Autotietojen haku epäonnistui.", 500);
        }

        
    }

    //Käyttäjän tiedonhaku

    elseif($tarkoitus === "kayttajatieto"){
        if(isset($_SESSION["kayttajaID"])){
            $sql = $conn->prepare(
                "SELECT kayttajaID, etunimi, sukunimi, sahkoposti, rooli, pfp, teema
                 FROM Kayttaja
                 WHERE kayttajaID = ?"
            );
            $sql->execute([$_SESSION["kayttajaID"]]);

            
            echo json_encode($tiedot = $sql->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
        }
        else{
            vastaus("Kirjaudu sisään ensin", 401);
        }
    }

    elseif($tarkoitus === "tiettykayttajatieto"){
        $kayttajaID = filter_var($_GET["kayttajaID"] ?? null, FILTER_VALIDATE_INT);
        if($kayttajaID === false || $kayttajaID < 1){
            vastaus("Virheellinen käyttäjä-ID.", 400);
        }

        $sql = $conn->prepare(
            "SELECT etunimi, sukunimi, sahkoposti, rooli, pfp, teema
             FROM Kayttaja
             WHERE kayttajaID = ?"
        );
        $sql->execute([$kayttajaID]);

        $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
        if(!$tiedot){
            vastaus("Käyttäjää ei löytynyt.", 404);
        }
        echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
    }

    elseif($tarkoitus === "kayttajanAutot"){
        $kauppatilanne = trim($_GET["tila"] ?? "");

        $tilat = [
            "Myynnissä" => "myynnissä",
            "Myyty" => "myyty",
            "Poistettu" => "poistettu"
        ];

        if(!isset($tilat[$kauppatilanne]) && $kauppatilanne !== "Kaikki"){
            vastaus("Virheellinen kauppatila.", 400);
        }

        $kayttajanID = null;
        if(isset($_GET["kayttajaID"]) && $_GET["kayttajaID"] !== ""){
            $kayttajanID = filter_var($_GET["kayttajaID"], FILTER_VALIDATE_INT);
            if($kayttajanID === false || $kayttajanID < 1){
                vastaus("Virheellinen käyttäjä-ID.", 400);
            }
        }

        // Julkinen myyntitila ei vaadi kirjautumista. Muut tilat ovat vain omistajan nähtävissä.
        if($kauppatilanne !== "Myynnissä"){
            if(!isset($_SESSION["kayttajaID"])){
                vastaus("Kirjaudu sisään ensin", 401);
            }

            if($kayttajanID === null || (int)$kayttajanID !== (int)$_SESSION["kayttajaID"]){
                vastaus("Et ole tämä käyttäjä", 403);
            }

            $kayttajaHaku = $conn->prepare(
                "SELECT kayttajaID FROM Kayttaja WHERE kayttajaID = ?"
            );
            $kayttajaHaku->execute([(int)$_SESSION["kayttajaID"]]);

            if(!$kayttajaHaku->fetch(PDO::FETCH_ASSOC)){
                vastaus("Et ole tämä käyttäjä", 403);
            }
        }elseif($kayttajanID !== null){
            $kayttajaHaku = $conn->prepare(
                "SELECT kayttajaID FROM Kayttaja WHERE kayttajaID = ?"
            );
            $kayttajaHaku->execute([$kayttajanID]);

            if(!$kayttajaHaku->fetch(PDO::FETCH_ASSOC)){
                vastaus("Käyttäjää ei löytynyt.", 404);
            }
        }

        $parametrit = [];
        if($kayttajanID !== null){
            $omistajaSuodatus = "Autot.omistaja = ? AND ";
            $parametrit[] = $kayttajanID;
        }else{
            $omistajaSuodatus = "";
        }

        if($kauppatilanne === "Myynnissä"){
            $kauppatilannehaku = "Autot.kauppatila = ?";
            $parametrit[] = "myynnissä";
        }elseif($kauppatilanne === "Kaikki"){
            $kauppatilannehaku = "1 = 1";
        }else{
            $kauppatilannehaku = "Autot.kauppatila = ?";
            $parametrit[] = $tilat[$kauppatilanne];
        }

        $orderOptions = [
            "JulkDesc" => "Autot.julkpaiva DESC",
            "JulkAsc" => "Autot.julkpaiva ASC",
            "HintaDesc" => "Autot.hinta DESC",
            "HintaAsc" => "Autot.hinta ASC"
        ];
        $orderBy = $_GET["orderby"] ?? "JulkDesc";
        if (!is_string($orderBy) || !isset($orderOptions[$orderBy])) {
            vastaus("Tarkista järjestysvalinta.", 400);
        }



        $query = "SELECT Autot.autoID, Autot.vuosimalli, Autot.hinta, Autot.osoite,
                         Autot.kauppatila, Autot.kunto, Autot.vimhuolto,
                         Autot.moottoritilavuus, Autot.mittarilukema, Autot.vetotapa,
                         Autot.vari, Autot.lisatieto, Autot.vaihteisto, Autot.julkpaiva,
                         Autot.maakunta, Ajoneuvolajit.laji, Merkki.merkki AS merkki,
                         Malli.malli AS malli,
                         Autot.omistaja AS omistajaID,
                         CONCAT(Kayttaja.etunimi, ' ', Kayttaja.sukunimi) AS omistaja,
                         Kayttaja.sahkoposti AS sahkoposti,
                         Autot.kuva
                  FROM Autot
                  LEFT JOIN Ajoneuvolajit ON Autot.ajoneuvolaji = Ajoneuvolajit.ajoneuvolajiID
                  LEFT JOIN Merkki ON Autot.merkki = Merkki.merkkiID
                  LEFT JOIN Malli ON Autot.malli = Malli.malliID
                  LEFT JOIN Kayttaja ON Autot.omistaja = Kayttaja.kayttajaID
                  WHERE " . $omistajaSuodatus . $kauppatilannehaku . "
                  ORDER BY " . $orderOptions[$orderBy];

        try {
            $sql = $conn->prepare($query);
            $sql->execute($parametrit);
            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);

            $kirjautunutKayttajaID = isset($_SESSION["kayttajaID"])
                ? (int)$_SESSION["kayttajaID"]
                : null;

            foreach($tiedot as &$auto){
                $auto["omaAuto"] = $kirjautunutKayttajaID !== null
                    && (int)$auto["omistajaID"] === $kirjautunutKayttajaID;
                unset($auto["omistajaID"]);
            }
            unset($auto);

            header("Content-Type: application/json; charset=utf-8");
            echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
        } catch (PDOException $e) {
            error_log("Autotietojen haku epäonnistui: " . $e->getMessage());
            vastaus("Autotietojen haku epäonnistui.", 500);
        }

    }

    elseif($tarkoitus === "kayttajanKuvat"){

        $tapa = $_GET["tapa"] ?? "";

        if($tapa === "oma"){
            if(!isset($_SESSION["kayttajaID"])){
                vastaus("Kirjaudu sisään ensin", 401);
            }
            $kKuva = $_SESSION["kayttajaID"];
        }
        else{
            $kKuva = filter_var($tapa, FILTER_VALIDATE_INT);
            if($kKuva === false || $kKuva < 1){
                vastaus("Virheellinen käyttäjä-ID.", 400);
            }
        }
        
        try {
            $sql = $conn->prepare(
                "SELECT pfp, teema FROM Kayttaja WHERE kayttajaID = ?"
            );
            $sql->execute([(int)$kKuva]);
            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);

            header("Content-Type: application/json; charset=utf-8");
            echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
            
        } catch(PDOException $e) {
            error_log("Kuvien haku epäonnistui: " . $e->getMessage());
            vastaus("Kuvien haku epäonnistui.", 500);
        }
    }
    elseif($tarkoitus === "viestit"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään nähdäksesi viestit", 401);
        }

        $kayttajaId = (int)$_SESSION["kayttajaID"];
        $vastaanottajaId = filter_var($_GET["vastaanottaja"] ?? null, FILTER_VALIDATE_INT);
        if($vastaanottajaId === false || $vastaanottajaId < 1){
            vastaus("Virheellinen vastaanottajan tunniste", 400);
        }

        $ryhmaHaku = $conn->prepare(
            "SELECT viestiID FROM Viestiryhma
             WHERE (kayttaja1ID = ? AND kayttaja2ID = ?)
                OR (kayttaja1ID = ? AND kayttaja2ID = ?)
             LIMIT 1"
        );
        $ryhmaHaku->execute([
            $kayttajaId,
            $vastaanottajaId,
            $vastaanottajaId,
            $kayttajaId,
        ]);
        $ryhma = $ryhmaHaku->fetch(PDO::FETCH_ASSOC);

        if(!$ryhma){
            echo json_encode([], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $viestitHaku = $conn->prepare(
            "SELECT Viestit.viestiID, Viestit.viesti, Viestit.lahettajaID,
                    Viestit.tila, Viestit.aika
             FROM Viestit
             WHERE Viestit.ryhmaID = ?
             ORDER BY Viestit.aika ASC, Viestit.viestiID ASC"
        );
        $viestitHaku->execute([(int)$ryhma["viestiID"]]);
        echo json_encode($viestitHaku->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
    }

    elseif($tarkoitus === "viestikeskustelut"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään nähdäksesi keskustelut", 401);
        }

        $kayttajaId = (int)$_SESSION["kayttajaID"];
        $keskustelut = $conn->prepare(
            "SELECT
                Viestiryhma.viestiID AS ryhmaID,
                CASE
                    WHEN Viestiryhma.kayttaja1ID = ? THEN Viestiryhma.kayttaja2ID
                    ELSE Viestiryhma.kayttaja1ID
                END AS vastaanottajaID,
                Kayttaja.etunimi,
                Kayttaja.sukunimi,
                (
                    SELECT Viestit.viesti
                    FROM Viestit
                    WHERE Viestit.ryhmaID = Viestiryhma.viestiID
                    ORDER BY Viestit.aika DESC, Viestit.viestiID DESC
                    LIMIT 1
                ) AS viimeisinViesti,
                (
                    SELECT Viestit.aika
                    FROM Viestit
                    WHERE Viestit.ryhmaID = Viestiryhma.viestiID
                    ORDER BY Viestit.aika DESC, Viestit.viestiID DESC
                    LIMIT 1
                ) AS viimeisinAika
             FROM Viestiryhma
             JOIN Kayttaja ON Kayttaja.kayttajaID =
                CASE
                    WHEN Viestiryhma.kayttaja1ID = ? THEN Viestiryhma.kayttaja2ID
                    ELSE Viestiryhma.kayttaja1ID
                END
             WHERE Viestiryhma.kayttaja1ID = ? OR Viestiryhma.kayttaja2ID = ?
             ORDER BY viimeisinAika DESC, Viestiryhma.viestiID DESC"
        );
        $keskustelut->execute([
            $kayttajaId,
            $kayttajaId,
            $kayttajaId,
            $kayttajaId,
        ]);
        echo json_encode($keskustelut->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
    }

    elseif($tarkoitus === "kommenttienHaku"){

        $kayttaja = $_GET["kayttaja"] ?? 0;

        $kommentit = $conn->prepare(
            "SELECT Kommentit.kommentti_id, Kommentit.kuka_id, Kommentit.kommentti, Kommentit.arvio, Kommentit.aika, Kayttaja.etunimi, Kayttaja.sukunimi, Kayttaja.kayttajaID, Kayttaja.pfp FROM Kommentit 
            LEFT JOIN Kayttaja ON Kommentit.kuka_id = Kayttaja.kayttajaID
            WHERE Kommentit.kenelle_id = ?
            ORDER BY aika"
        );

        $kommentit->execute([$kayttaja]);

        
        

        echo json_encode($kommentit->fetchall(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
    }

    else{
        vastaus("Get tarkoitusta ei löytynyt", 400);
    }

}

//=======================
//PUT
//=======================

if($metodi === "PUT"){

    $tarkoitus = trim($data["muokkaus"] ?? "");

    //Autojen muokkaaminen
    // Autojen muokkaaminen
if ($tarkoitus === "automuokkaus") {
    if (!isset($_SESSION["kayttajaID"])) {
        vastaus("Kirjaudu ensin sisään", 400);
    }

    $autoID = trim((string)($data["autoid"] ?? ""));
    $ajoneuvolaji = trim((string)($data["tyyppi"] ?? ""));
    $merkki = trim((string)($data["merkki"] ?? ""));
    $malli = trim((string)($data["malli"] ?? ""));
    $vuosimalli = trim((string)($data["vuosimalli"] ?? ""));
    $hinta = trim((string)($data["hinta"] ?? ""));
    $osoite = trim((string)($data["osoite"] ?? ""));
    $kunto = trim((string)($data["kunto"] ?? ""));
    $vimhuoltoRaw = trim((string)($data["vimhuolto"] ?? ""));
    $moottoritilavuus = trim((string)($data["moottoritilavuus"] ?? ""));
    $mittarilukema = trim((string)($data["mittarilukema"] ?? ""));
    $vetotapa = trim((string)($data["vetotapa"] ?? ""));
    $vari = trim((string)($data["vari"] ?? ""));
    $lisatieto = trim((string)($data["lisatieto"] ?? ""));
    $vaihteisto = trim((string)($data["vaihteisto"] ?? ""));
    $maakunta = trim((string)($data["maakunta"] ?? ""));
    $kuva = trim((string)($data["kuvanimi"] ?? ""));

    $pakolliset = [
        "tyyppi" => $ajoneuvolaji,
        "merkki" => $merkki,
        "vuosimalli" => $vuosimalli,
        "hinta" => $hinta,
        "kunto" => $kunto,
        "moottoritilavuus" => $moottoritilavuus,
        "mittarilukema" => $mittarilukema,
        "vetotapa" => $vetotapa,
        "vari" => $vari,
        "lisatieto" => $lisatieto,
        "vaihteisto" => $vaihteisto,
        "maakunta" => $maakunta,
    ];

    foreach ($pakolliset as $kentta => $arvo) {
        if ($arvo === "") {
            vastaus("Pakollinen kenttä ei ole täytetty: " . $kentta, 400);
        }
    }

    if ($autoID === "" || filter_var($autoID, FILTER_VALIDATE_INT) === false) {
        vastaus("Virhe auton IDllä", 400);
    }

    $intKentat = [
        "tyyppi" => $ajoneuvolaji,
        "merkki" => $merkki,
        "vuosimalli" => $vuosimalli,
        "moottoritilavuus" => $moottoritilavuus,
        "mittarilukema" => $mittarilukema,
    ];

    foreach ($intKentat as $kentta => $arvo) {
        if (filter_var($arvo, FILTER_VALIDATE_INT) === false) {
            vastaus("Pakollinen kenttä on väärä tyyppi: " . $kentta, 400);
        }
    }

    if (!is_numeric($hinta)) {
        vastaus("Väärä tietotyyppi hinta-kentälle", 400);
    }

    $autoID = (int)$autoID;
    $ajoneuvolaji = (int)$ajoneuvolaji;
    $merkki = (int)$merkki;
    $vuosimalli = (int)$vuosimalli;
    $moottoritilavuus = (int)$moottoritilavuus;
    $mittarilukema = (int)$mittarilukema;
    $hinta = (float)$hinta;

    if ($malli !== "" && filter_var($malli, FILTER_VALIDATE_INT) === false) {
        vastaus("Väärä tietotyyppi vaihtoehtoiselle kentälle: malli", 400);
    }
    $malli = ($malli === "") ? null : (int)$malli;

    if ($vimhuoltoRaw !== "" && !datecheck($vimhuoltoRaw)) {
        vastaus("Väärä tietotyyppi vaihtoehtoiselle kentälle: vimhuolto", 400);
    }
    $vimhuolto = ($vimhuoltoRaw === "") ? null : $vimhuoltoRaw;

    if (
        $hinta <= 0 || $hinta > 9999999999 ||
        strlen($osoite) > 100 ||
        strlen($kunto) > 25 ||
        strlen($vetotapa) > 30 ||
        strlen($vari) > 30 ||
        strlen($lisatieto) > 255 ||
        strlen($vaihteisto) > 25 ||
        strlen($maakunta) > 50
    ) {
        vastaus("Kentässä on liian pitkä tai virheellinen arvo", 400);
    }

    $sql = $conn->prepare(
        "UPDATE Autot 
        SET 
            ajoneuvolaji = ?, 
            merkki = ?, 
            malli = ?, 
            vuosimalli = ?, 
            hinta = ?, 
            osoite = ?, 
            kauppatila = ?, 
            kunto = ?, 
            vimhuolto = ?, 
            moottoritilavuus = ?, 
            mittarilukema = ?, 
            vetotapa = ?, 
            vari = ?, 
            lisatieto = ?, 
            vaihteisto = ?, 
            julkpaiva = ?, 
            maakunta = ?, 
            kuva = ?
        WHERE autoID = ? AND omistaja = ?"
    );

    try {
        $sql->execute([
            $ajoneuvolaji,
            $merkki,
            $malli,
            $vuosimalli,
            $hinta,
            $osoite,
            "myynnissä",
            $kunto,
            $vimhuolto,
            $moottoritilavuus,
            $mittarilukema,
            $vetotapa,
            $vari,
            $lisatieto,
            $vaihteisto,
            date("Y-m-d"),
            $maakunta,
            $kuva,
            $autoID,
            $_SESSION["kayttajaID"]
        ]);
        vastaus("Auton päivittäminen onnistui");
    } catch (PDOException $e) {
        error_log("Auton päivittäminen epäonnistui: " . $e->getMessage());
        vastaus("Auton päivittäminen epäonnistui.", 500);
    }
}

    //Käyttäjän salasanan vaihto
    elseif($tarkoitus === "salasananVaihto"){

        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $vanhasalasana = trim($data["salasana"] ?? "");
        $uusisalasana = trim($data["uusisalasana"] ?? "");

        if(!is_string($uusisalasana) || !is_string($vanhasalasana)){
            vastaus("Väärä tietotyyppi", 400);
        }
        if(strlen($uusisalasana) < 8){
            vastaus("Salasanan pitää olla vähintään 8 merkkiä", 400);
        }

        $sql = $conn->prepare(
                "SELECT * FROM Kayttaja WHERE sahkoposti = ?"
        );
        $sql->execute([$_SESSION["kayttajaID"]]);

        $kayttaja = $sql->fetch(PDO::FETCH_ASSOC);
        
        if(!$kayttaja){
            vastaus("Käyttäjää ei löydy", 404);
        }

        $oikein = password_verify($vanhasalasana, $kayttaja["salasana"]);

        if(!$oikein){
            vastaus("Nykyinen salasana on väärä", 401);
        }

        $hash = password_hash($uusisalasana, PASSWORD_DEFAULT);
        $sql = $conn->prepare(
            "UPDATE Kayttaja
             SET salasana = ?
             WHERE kayttajaID = ?"
        );

        try {
            $sql->execute([$hash, $_SESSION["kayttajaID"]]);
            if($sql->rowCount() !== 1){
                vastaus("Salasanan vaihto epäonnistui", 500);
            }
            vastaus("Salasanan vaihto onnistui", 200);
        } catch(PDOException $e){
            error_log("Salasanan vaihto epäonnistui: " . $e->getMessage());
            vastaus("Salasanan vaihto epäonnistui", 500);
        }
    }

    //Käyttäjän kuvien vaihto
    elseif($tarkoitus === "kuvanVaihto"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $pfpKuva = trim($data["pfp"] ?? "");
        $teemaKuva = trim($data["teema"] ?? "");

        try {
            $sql = $conn->prepare(
                "UPDATE Kayttaja SET pfp = COALESCE(NULLIF(?, ''), pfp),
                                    teema = COALESCE(NULLIF(?, ''), teema)
                WHERE kayttajaID = ?"
            );
            $sql->execute([$pfpKuva, $teemaKuva, $_SESSION["kayttajaID"]]);

            vastaus("Kuvien tallennus onnistui");
        } catch(PDOException $e){
            error_log("Kuvien tallennus epäonnistui: " . $e->getMessage());
            vastaus("Kuvien tallennus epäonnistui.", 500);
        }
    }

    elseif($tarkoitus === "nimenvaihto"){
        if(!isset($_SESSION["kayttajaID"], $_SESSION["sahkoposti"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $etunimi = $data["etunimi"] ?? "";
        $sukunimi = $data["sukunimi"] ?? "";
        $sahkoposti = $data["sahkoposti"] ?? "";

        if(!is_string($etunimi) || !is_string($sukunimi) || !is_string($sahkoposti)){
            vastaus("Virheelliset käyttäjätiedot", 400);
        }

        $etunimi = trim($etunimi);
        $sukunimi = trim($sukunimi);
        $sahkoposti = trim($sahkoposti);

        if($etunimi === "" || strlen($etunimi) > 50 ||
            $sukunimi === "" || strlen($sukunimi) > 80 ||
            $sahkoposti === "" || strlen($sahkoposti) > 100 ||
            !filter_var($sahkoposti, FILTER_VALIDATE_EMAIL)){
            vastaus("Tarkista nimi- ja sähköpostitiedot", 400);
        }

        $tarkistus = $conn->prepare(
            "SELECT kayttajaID FROM Kayttaja
             WHERE sahkoposti = ? AND kayttajaID <> ?"
        );
        $tarkistus->execute([$sahkoposti, $_SESSION["kayttajaID"]]);
        if($tarkistus->fetch(PDO::FETCH_ASSOC)){
            vastaus("Sähköposti on jo käytössä.", 409);
        }

        try {
            $sql = $conn->prepare(
                "UPDATE Kayttaja SET etunimi = COALESCE(NULLIF(?, ''), etunimi),
                                    sukunimi = COALESCE(NULLIF(?, ''), sukunimi),
                                    sahkoposti = COALESCE(NULLIF(?, ''), sahkoposti)
                WHERE kayttajaID = ?"
            );
            $sql->execute([$etunimi, $sukunimi, $sahkoposti, $_SESSION["kayttajaID"]]);

            $_SESSION["sahkoposti"] = $sahkoposti;
            $_SESSION["kayttajatunnus"] = $etunimi . " " . $sukunimi;
            vastaus("Tietojen tallennus onnistui");
        } catch(PDOException $e){
            error_log("Tietojen tallennus epäonnistui: " . $e->getMessage());
            vastaus("Tietojen tallennus epäonnistui.", 500);
        }
    }

    //kommentin muokkaus
    elseif ($tarkoitus === "kommenttienmuutto") {
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $kommentti = trim((string)($data["kommentti"] ?? ""));
        $kommenttiID = filter_var($data["kommenttiID"] ?? null, FILTER_VALIDATE_INT);

        if($kommentti === ""){
            vastaus("Kommentti ei voi olla tyhjä.", 400);
        }
        if($kommenttiID === false || $kommenttiID < 1){
            vastaus("Virheellinen kommentin ID.", 400);
        }

        try {
            $sql = $conn->prepare(
                "UPDATE Kommentit SET kommentti = ?
                WHERE kuka_id = ? AND kommentti_id = ?"
            );
            $sql->execute([$kommentti, $_SESSION["kayttajaID"], $kommenttiID]);

            if($sql->rowCount() === 0){
                $tarkistus = $conn->prepare(
                    "SELECT 1 FROM Kommentit WHERE kuka_id = ? AND kommentti_id = ?"
                );
                $tarkistus->execute([$_SESSION["kayttajaID"], $kommenttiID]);
                if(!$tarkistus->fetchColumn()){
                    vastaus("Kommenttia ei löytynyt tai sitä ei voi muokata.", 404);
                }
            }

            vastaus("Kommentti päivitetty.");
        } catch (PDOException $e) {
            error_log("Kommentin muokkaus epäonnistui: " . $e->getMessage());
            vastaus("Kommentin muokkaus epäonnistui.", 500);
        }
    }

    elseif ($tarkoitus === "autonMyynti"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $auto = filter_var($data["autoID"] ?? null, FILTER_VALIDATE_INT);

        if($auto === false || $auto < 1){
            vastaus("Virheellinen auto ID.", 400);
        }

        try {
            $sql = $conn->prepare(
                "UPDATE Autot SET kauppatila = ?
                WHERE omistaja = ? AND autoID = ?"
            );
            $sql->execute(["myyty", $_SESSION["kayttajaID"], $auto]);

            if($sql->rowCount() === 0){
                $tarkistus = $conn->prepare(
                    "SELECT 1 FROM Autot WHERE omistaja = ? AND autoID = ?"
                );
                $tarkistus->execute([$_SESSION["kayttajaID"], $auto]);
                if(!$tarkistus->fetchColumn()){
                    vastaus("Autoa ei löytynyt tai sitä ei voi muokata.", 404);
                }
            }

            vastaus("Auto päivitetty.");
        } catch (PDOException $e) {
            error_log("Auto kauppatilan muokkaus epäonnistui: " . $e->getMessage());
            vastaus("Auto kauppatilan muokkaus epäonnistui.", 500);
        }

    }

    else{
        vastaus("Put tarkoitusta ei löytynyt", 400);
    }
}

//=======================
//DELETE
//=======================

if($metodi === "DELETE"){

    $tarkoitus = trim($data["poisto"] ?? "");


    //Autojen poisto
    if($tarkoitus === "autonPoisto"){
        $autoID = filter_var($data["autoID"] ?? null, FILTER_VALIDATE_INT);
        $asia = filter_var($data["poistoa"] ?? null, FILTER_VALIDATE_INT);
        
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }
        if($autoID === false || $autoID < 1){
            vastaus("Virheellinen auto-ID", 400);
        }
        if($asia === false || ($asia !== 0 && $asia !== 1)){
            vastaus("Virheellinen poistotoiminto", 400);
        }

        if($asia == 0){
            $autontila = "poistettu";
        }
        else{
            $autontila = "myynnissä";
        }

        //Käyttäjän omistaa auton tarkistus
        $sql = $conn->prepare(
                "SELECT * FROM Autot WHERE omistaja = ? AND autoID = ?"
        );
        $sql->execute([$_SESSION["kayttajaID"], $autoID]);

        $kayttaja = $sql->fetchAll(PDO::FETCH_ASSOC);
        
        if(!$kayttaja){
            vastaus("Autoa ei löydy", 404);
        }

        try {
            $sql = $conn->prepare(
                "UPDATE Autot SET kauppatila = ? WHERE autoID = ?"
            );
            $sql->execute([$autontila, $autoID]);
            vastaus($asia === 0 ? "Auto poistettu" : "Auto aktivoitu");
        } catch(PDOException $e) {
            error_log("Auton poistaminen epäonnistui: " . $e->getMessage());
            vastaus("Virhe poistamisessa", 500);
        }
    }

    //Käyttäjän poisto
    if($tarkoitus === "KayttajanPoisto") {
        if(isset($_SESSION["kayttajaID"])){
            
        }
        else{
            vastaus("Et ole kirjautunut sisään");
        }
    }

    //===================
    //Admin toiminnot
    //===================

    //tyyppi
    elseif($tarkoitus === "tyyppipoisto"){
        if(isset($_SESSION["sahkoposti"]) && $_SESSION["sahkoposti"] == "admin.ad@gmail.com"){
            $id = trim($data["tyyppiID"]);

            try{
            $sql = "DELETE FROM Autot WHERE AjoneuvolajiID = ?";

            $sql->execute($id);
            vastaus("Tyyppi poitettu");
            } catch(PDOException $e) {
            vastaus("Virhe poistamisessa ". $e->getMessage(), 400);
            }
        }
        else{
            vastaus("Sinun pitää olla sivuston ylläpitäjä", 400);
        }
    }

    //merkki
    elseif($tarkoitus === "merkkipoisto"){
        if(isset($_SESSION["sahkoposti"]) && $_SESSION["sahkoposti"] == "admin.ad@gmail.com"){
            $id = trim($data["merkkiID"]);

            try{
            $sql = "DELETE FROM Merkki WHERE merkkiID = ?";

            $sql->execute($id);
            vastaus("Merkki poitettu");
            } catch(PDOException $e) {
            vastaus("Virhe poistamisessa ". $e->getMessage(), 400);
            }
        }
        else{
            vastaus("Sinun pitää olla sivuston ylläpitäjä", 400);
        }
    }

    //malli
    elseif($tarkoitus === "mallipoisto"){
        if(isset($_SESSION["sahkoposti"]) && $_SESSION["sahkoposti"] == "admin.ad@gmail.com"){
            $id = trim($data["malliID"]);

            try{
            $sql = "DELETE FROM Malli WHERE malliID = ?";

            $sql->execute($id);
            vastaus("Malli poitettu");
            } catch(PDOException $e) {
            vastaus("Virhe poistamisessa ". $e->getMessage(), 400);
            }
        }
        else{
            vastaus("Sinun pitää olla sivuston ylläpitäjä", 400);
        }
    }

    //kommenttien poisto
    elseif($tarkoitus === "kommentinpoisto"){
        if(!isset($_SESSION["kayttajaID"])){
            vastaus("Kirjaudu sisään ensin", 401);
        }

        $kommenttiID = filter_var($data["kommenttiID"] ?? null, FILTER_VALIDATE_INT);
        if($kommenttiID === false || $kommenttiID < 1){
            vastaus("Virheellinen kommentin ID.", 400);
        }

        try{
            $sql = $conn->prepare(
                "DELETE FROM Kommentit WHERE kommentti_id = ? AND kuka_id = ?"
            );
            $sql->execute([$kommenttiID, (int)$_SESSION["kayttajaID"]]);

            if($sql->rowCount() !== 1){
                vastaus("Kommenttia ei löytynyt tai sitä ei voi poistaa.", 404);
            }

            vastaus("Kommentti poistettu.");
        }catch(PDOException $e){
            error_log("Kommentin poistaminen epäonnistui: " . $e->getMessage());
            vastaus("Kommentin poistaminen epäonnistui.", 500);
        }
    }


    else{
        vastaus("Delete tarkoitusta ei löytynyt", 400);
    }
}




?>