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
    'domain' => 'example.com',
    'secure' => true,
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
    $tarkoitus = trim($data["posti"]);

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
            $sql->execute($sahkoposti);

        $kayttaja = $sql->fetchAll(PDO::FETCH_ASSOC);
        
        if(!$kayttaja){
            vastaus("Sähköpostia ei löydy", 400);
        }

        password_verify($salasana, $kayttaja["salasana"]);

        $_SESSION["sahkoposti"] = $sahkoposti;
        $_SESSION["kayttajatunnus"] = $kayttaja["etunimi"] ." ". $kayttaja["sukunimi"];

        vastaus("Kirjautuminen onnistui", 400);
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
        if(strlen($etunimi) <= 50 || !is_string($etunimi)){
            vastaus("etunimi max pituus on 50 merkkiä", 400);
        }
        if(strlen($sukunimi) <= 80 || !is_string($sukunimi)){
            vastaus("sukunimi max pituus on 80 merkkiä", 400);
        }
        if(strlen($sahkoposti) <= 100 || !is_string($sahkoposti)){
            vastaus("sähköposti max pituus on 100 merkkiä", 400);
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
            "INSERT INTO Kayttaja (etunimi, sukunimi, sahkoposti, salasana)
             VALUES (?, ?, ?, ?)"
        );

        try {
            $sql->execute([$etunimi, $sukunimi, $sahkoposti, $hash]);

        } catch (PDOException $e) { //Virhe tarkistus ja ilmoitus
            error_log("Käyttäjän rekisteröinti epäonnistui: " . $e->getMessage());
            vastaus("Käyttäjän rekisteröinti epäonnistui.", 500);
        }
        session_regenerate_id(true);
        $_SESSION["sahkoposti"] = $sahkoposti;
        $_SESSION["kayttajatunnus"] = $etunimi ." ". $sukunimi;
        vastaus("Rekisteröityminen onnistui!");
        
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


        //===================
        //Virheen tarkistus 
        //===================
        if(empty($ajoneuvolaji) || empty($merkki) || empty($vuosimalli) || empty($hinta) || empty($kunto) || empty($moottoritilavuus) || empty($mittarilukema) || empty($vetotapa) || empty($vari) || empty($lisatieto) || empty($vaihteisto) || empty($maakunta)){
            vastaus("Pakollinen kenttä ei ole täytetty", 400);
        }
        if(!is_int($ajoneuvolaji) || !is_int($merkki) || !is_int($vuosimalli) || !is_double($hinta) || !is_string($kunto) || !is_int($moottoritilavuus) || !is_int($mittarilukema) || !is_string($vetotapa) || !is_string($vari) || !is_string($lisatieto) || !is_string($vaihteisto) || !is_string($maakunta) || !is_string($kuva)){
            vastaus("Väärä tietotyyppi pakollisille kentälle", 400);
        }
        if((!empty($malli) && !is_int($malli)) || (!empty($osoite) && !is_string($osoite)) || (!empty($vimhuolto) && datecheck($vimhuolto))){
            vastaus("Väärä tietotyyppi vaihtoehtoiselle kentälle", 400);
        }
        if($hinta <= 0 || $hinta >= 9999999999 || (isset($osoite) && strlen($osoite) <= 100) || strlen($kunto) <= 25 || strlen($vetotapa) <= 30 || strlen($vari) <= 30 || strlen($lisatieto) <= 255 || strlen($vaihteisto) <= 25 || strlen($maakunta) <= 50){
            vastaus("Kentässä on liian iso arvo", 400);
        }
        if(!isset($_SESSION["kayttajatunnus"])){
            vastaus("Ensin kirjaudu sisään", 400);
        }
        //==================

        $sql = $conn->prepare(
            "INSERT INTO Autot (ajoneuvolaji, merkki, malli, vuosimalli, hinta, osoite, kauppatila, kunto, vimhuolto, omistaja, moottoritilavuus, mittarilukema, vetotapa, vari, lisatieto, vaihteisto, julkpaiva, maakunta, kuva)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        try {
            $sql->execute([$ajoneuvolaji, $merkki, $malli, $vuosimalli, $hinta, $osoite, "myynnissä", $kunto, $vimhuolto, $_SESSION["kayttajatunnus"], $moottoritilavuus, $mittarilukema, $vetotapa, $vari, $lisatieto, $vaihteisto, date("Y-m-d"), $maakunta, $kuva]);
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
        if(strlen($tyyppi) <= 80){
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
        if(strlen($merkki) <= 80){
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

    //malli lisääminen
    elseif($tarkoitus === "mallinlisays"){
        $malli = trim($data["malli"] ?? "");
        $merkki = trim($data["merkki"] ?? "");

        if(empty($malli) && empty($merkki)){
            vastaus("mallin kentän teksti ei luettu", 400);
        }
        if(!is_string($malli) && !is_int($merkki)){
            vastaus("mallin kentän tietotyyppi on väärä", 400);
        }
        if(strlen($malli) <= 50){
            vastaus("mallin max pituus on 50");
        }
        if(isset($_SESSION["sahkoposti"]) && $_SESSION["sahkoposti"] == "admin.ad@gmail.com"){

            $sql = $conn->prepare(
                "INSERT INTO Malli (malli, merkki)
                VALUES (?)"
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

        $hakuparametrit = [];
        $virhevastaus = "";

        $sql = $conn->prepare(
            "SELECT Autot.autoID, Autot.vuosimalli, Autot.hinta, Autot.osoite, Autot.kauppatila, Autot.kunto, Autot.vimhuolto, Autot.moottoritilavuus, Autot.mittarilukema, Autot.vetotapa, Autot.vari, Autot.lisatieto, Autot.vaihteisto, Autot.julkpaiva, Autot.maakunta, Ajoneuvolajit.laji, Kayttaja.etunimi, Kayttaja.sukunimi, Autot.kuva, Kayttaja.sahkoposti FROM Autot
             LEFT JOIN Ajoneuvolajit ON Autot.ajoneuvolaji = Ajoneuvolajit.ajoneuvolajiID
             LEFT JOIN Merkki ON Autot.merkki = Merkki.merkkiID
             LEFT JOIN Malli ON Autot.malli = Malli.malliID
             WHERE kauppatila = myynissa"
        );

        //=====================================
        //hakusuodatukset
        if(!empty($_GET["merkki"]) || !empty($_GET["malli"]) || !empty($_GET["vuosimalli"]) || !empty($_GET["minhinta"]) || !empty($_GET["maxhinta"]) || !empty($_GET["maakunta"]) || !empty($_GET["kunto"]) || !empty($_GET["minmoottori"]) || !empty($_GET["maxmoottori"]) || !empty($_GET["minmittarilukema"]) || !empty($_GET["maxmittarilukema"]) || !empty($_GET["vetotapa"]) || !empty($_GET["vari"]) || !empty($_GET["vaihteisto"]) || !empty($_GET["auto"])){
            
            if(!empty($_GET["merkki"]) && is_int($_GET["merkki"])){
                $hakuparametrit += $_GET["merkki"];
                $sql += "AND merkki = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["malli"]) && is_int($_GET["malli"])){
                $hakuparametrit += $_GET["malli"];
                $sql += "AND malli = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["vuosimalli"]) && is_int($_GET["vuosimalli"]) && $_GET["vuosimalli"] <= date("Y")){
                $hakuparametrit += $_GET["vuosimalli"];
                $sql += "AND vuosimalli = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["minhinta"]) && is_numeric($_GET["minhinta"]) && number_format($_GET["minhinta"], 2, '.', '') && $_GET["minhinta"] <= 0){
                $hakuparametrit += $_GET["minhinta"];
                $sql += "AND hinta >= ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["maxhinta"]) && is_numeric($_GET["maxhinta"]) && number_format($_GET["maxhinta"], 2, '.', '') && $_GET["maxhinta"] <= 9999999999){
                $hakuparametrit += $_GET["maxhinta"];
                $sql += "AND hinta <= ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["maakunta"]) && strlen($_GET["maakunta"]) <= 50){
                $hakuparametrit += $_GET["maakunta"];
                $sql += "AND maakunta = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["kunto"]) && strlen($_GET["kunto"]) <= 50){
                $hakuparametrit += $_GET["kunto"];
                $sql += "AND kunto = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["minmoottori"]) && is_int($_GET["minmoottori"]) && $_GET["minmoottori"] >= 0){
                $hakuparametrit += $_GET["minmoottori"];
                $sql += "AND moottoritilavuus <= ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["maxmoottori"]) && is_int($_GET["maxmoottori"]) && $_GET["maxmoottori"] <= 99999){
                $hakuparametrit += $_GET["maxmoottori"];
                $sql += "AND moottoritilavuus >= ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["minmittarilukema"]) && is_int($_GET["minmittarilukema"]) && $_GET["minmittarilukema"] >= 0){
                $hakuparametrit += $_GET["minmittarilukema"];
                $sql += "AND mittarilukema <= ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["maxmittarilukema"]) && is_int($_GET["maxmittarilukema"]) && $_GET["maxmittarilukema"] <= 9999999){
                $hakuparametrit += $_GET["maxmittarilukema"];
                $sql += "AND mittarilukema >= ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["vetotapa"]) && strlen($_GET["vetotapa"]) <= 30){
                $hakuparametrit += $_GET["vetotapa"];
                $sql += "AND vetotapa = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["vari"]) && strlen($_GET["vari"]) <= 30){
                $hakuparametrit += $_GET["vari"];
                $sql += "AND vari = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["vaihteisto"]) && strlen($_GET["vaihteisto"]) <= 30){
                $hakuparametrit += $_GET["vaihteisto"];
                $sql += "AND vaihteisto = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }

            if(!empty($_GET["auto"]) && is_int($_GET["auto"])){
                $hakuparametrit += $_GET["auto"];
                $sql += "AND autoID = ?";
            }
            elseif(!empty($virhevastaus)){
                vastaus("Tarkista inputit uudestaan.", 400);
            }
        }
        //=====================================

        //=====================================
        //Autojen järjestys
        //=====================================

        if(isset($_GET["orderby"])){

            if($_GET["orderby"] === "JulkDesc"){
                $sql += "ORDER BY julkpaiva DESC";
            }
            if($_GET["orderby"] === "JulkAsc"){
                $sql += "ORDER BY julkpaiva ASC";
            }
            if($_GET["orderby"] === "HintaDesc"){
                $sql += "ORDER BY hinta DESC";
            }
            if($_GET["orderby"] === "HintaAsc"){
                $sql += "ORDER BY hinta ASC";
            }

        }

        //muutetaan hakuparametrit käytettäväksi
        $hakuparametritJson = json_encode($hakuparametrit);

        $sql->execute([$hakuparametritJson]);

        $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);

        
    }

    //Käyttäjän tiedonhaku

    elseif($tarkoitus === "kayttajatieto"){
        if($_SESSION["sahkoposti"]){
            $sql = $conn->prepare(
                "SELECT * FROM Kayttaja WHERE sahkoposti = ?"
            );
            $sql->execute([$_SESSION["sahkoposti"]]);

            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);
        }
        else{
            vastaus("Kirjaudu sisään ensin", 401);
        }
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
    if($tarkoitus === "automuokkaus"){
        if(!isset($_SESSION["kayttajatunnus"])){
            vastaus("Kirjaudu ensin sisään", 400);
        }
        $autoID = trim($data["autoid"] ?? -1);

        $ajoneuvolaji = trim($data["tyyppi"] ?? "");
        $merkki = trim($data["merkki"] ?? "");
        $malli = trim($data["malli"] ?? "");//
        $vuosimalli = trim($data["vuosimalli"] ?? -1);
        $hinta = trim($data["hinta"] ?? -1);
        $osoite = trim($data["osoite"] ?? "");//
        $kunto = trim($data["kunto"] ?? "");
        $vimhuolto = trim($data["vimhuolto"] ?? "");//
        $moottoritilavuus = trim($data["moottoritilavuus"] ?? -1);
        $mittarilukema = trim($data["mittarilukema"] ?? -1);
        $vetotapa = trim($data["vetotapa"] ?? "");
        $vari = trim($data["vari"] ?? "");
        $lisatieto = trim($data["lisatieto"] ?? "");
        $vaihteisto = trim($data["vaihteisto"] ?? "");
        $maakunta = trim($data["maakunta"] ?? "");
        $kuva = $data["kuvanimi"] ?? "";


        //===================
        //Virheen tarkistus 
        //===================
        if(!is_int($autoID)){
            vastaus("Virhe auton IDllä", 400);
        }
        if(empty($ajoneuvolaji) || empty($merkki) || empty($vuosimalli) || empty($hinta) || empty($kunto) || empty($moottoritilavuus) || empty($mittarilukema) || empty($vetotapa) || empty($vari) || empty($lisatieto) || empty($vaihteisto) || empty($maakunta)){
            vastaus("Pakollinen kenttä ei ole täytetty", 400);
        }
        if(!is_int($ajoneuvolaji) || !is_int($merkki) || !is_int($vuosimalli) || !is_double($hinta) || !is_string($kunto) || !is_int($moottoritilavuus) || !is_int($mittarilukema) || !is_string($vetotapa) || !is_string($vari) || !is_string($lisatieto) || !is_string($vaihteisto) || !is_string($maakunta) || !is_string($kuva)){
            vastaus("Väärä tietotyyppi pakollisille kentälle", 400);
        }
        if((!empty($malli) && !is_int($malli)) || (!empty($osoite) && !is_string($osoite)) || (!empty($vimhuolto) && datecheck($vimhuolto))){
            vastaus("Väärä tietotyyppi vaihtoehtoiselle kentälle", 400);
        }
        if($hinta <= 0 || $hinta >= 9999999999 || (isset($osoite) && strlen($osoite) <= 100) || strlen($kunto) <= 25 || strlen($vetotapa) <= 30 || strlen($vari) <= 30 || strlen($lisatieto) <= 255 || strlen($vaihteisto) <= 25 || strlen($maakunta) <= 50){
            vastaus("Kentässä on liian iso arvo", 400);
        }
        if(!isset($_SESSION["kayttajatunnus"])){
            vastaus("Ensin kirjaudu sisään", 400);
        }
        //==================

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
            WHERE autoID = ? AND omistaja= ?"
        );

        try {
            $sql->execute([$ajoneuvolaji, $merkki, $malli, $vuosimalli, $hinta, $osoite, "myynnissä", $kunto, $vimhuolto, $moottoritilavuus, $mittarilukema, $vetotapa, $vari, $lisatieto, $vaihteisto, date("Y-m-d"), $maakunta, $kuva, $autoID, $_SESSION["kayttajatunnus"]]);
            vastaus("Auton päivittäminen onnistui");

        } catch (PDOException $e) { //Virhe tarkistus ja ilmoitus
            error_log("Auton päivittäminen epäonnistui: " . $e->getMessage());
            vastaus("Auton päivittäminen epäonnistui.", 500);
        }

    }

    //Käyttäjän salasanan vaihto
    elseif($tarkoitus === "salasananVaihto"){

        if(!isset($_SESSION["sahkoposti"])){
            vastaus("Kirjaudu sisään ensin", 400);
        }

        $vanhasalasana = trim($data["salasana"] ?? "");
        $uusisalasana = trim($data["uusisalasana"] ?? "");

        if(!is_string($uusisalasana) || !is_string($vanhasalasana)){
            vastaus("Väärä tietotyyppi", 400);
        }

        $sql = $conn->prepare(
                "SELECT * FROM Kayttaja WHERE sahkoposti = ?"
        );
            $sql->execute($_SESSION["sahkoposti"]);

        $kayttaja = $sql->fetchAll(PDO::FETCH_ASSOC);
        
        if(!$kayttaja){
            vastaus("Käyttäjää ei löydy", 400);
        }

        $oikein = password_verify($vanhasalasana, $kayttaja["salasana"]);

        if($oikein){
        $hash = password_hash($uusisalasana, PASSWORD_DEFAULT);
        $sql = $conn->prepare(
        "UPDATE Autot 
            SET 
                salasana = ? WHERE sahkoposti = ?"

        );
            $sql->execute($hash, $_SESSION["sahkoposti"]);
        vastaus("Salasanan vaihto onnistui", 400);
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
        $autoID = trim($data["autoID"] ?? "");
        
        if(!isset($_SESSION["kayttajatunnus"])){
            vastaus("Kirjaudu sisään ensin", 400);
        }

        //Käyttäjän omistaa auton tarkistus
        $sql = $conn->prepare(
                "SELECT * FROM Autot WHERE omistaja = ? AND autoID = ?"
        );
            $sql->execute($_SESSION["kayttajatunnus"], $autoID);

        $kayttaja = $sql->fetchAll(PDO::FETCH_ASSOC);
        
        if(!$kayttaja){
            vastaus("Autoa ei löydy", 400);
        }
        try{
        if($kayttaja){
            $sql = "DELETE FROM Autot WHERE autoID=?";
        }
        $sql->execute($autoID);
        vastaus("Auto poitettu");
        } catch(PDOException $e) {
        vastaus("Virhe poistamisessa ". $e->getMessage(), 400);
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


    else{
        vastaus("Delete tarkoitusta ei löytynyt", 400);
    }
}









?>