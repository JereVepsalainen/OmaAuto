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


$metodi = $_SERVER["REQUEST_METHOD"];
$data = json_decode(file_get_contents("php://input"), true) ?? [];

//=======================
//POST
//=======================

if($metodi === "POST"){
    $tarkoitus = trim($_POST["posti"]);

    //Käyttäjän kirjautuminen
    if($tarkoitus === "kirjaudu"){

        $sahkoposti = trim($_POST["sahkoposti"] ?? "");
        $salasana = trim($_POST["salasana"] ?? "");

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

        vastaus("Kirjautuminen onnistui", 400);
    }

    //Käyttäjä rekisteröinti
    if($tarkoitus === "rekisterointi"){
        $etunimi = trim($_POST["etunimi"] ?? "");
        $sukunimi = trim($_POST["sukunimi"] ?? "");
        $sahkoposti = trim($_POST["sahkoposti"] ?? "");

        //suojataan salasana tietokannassa
        $salasana = trim($_POST["salasana"] ?? "");
        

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
        vastaus("Rekisteröityminen onnistui!");
        
    }

    //Ajoneuvon lisäys
    if($tarkoitus === "autolisa"){
        $ajoneuvolaji = trim($_POST["tyyppi"] ?? "");
        $merkki = trim($_POST["merkki"] ?? "");
        $malli = trim($_POST["malli"] ?? "");//
        $vuosimalli = trim($_POST["vuosimalli"] ?? "");
        $hinta = trim($_POST["hinta"] ?? "");
        $osoite = trim($_POST["osoite"] ?? "");//
        $kunto = trim($_POST["kunto"] ?? "");
        $vimhuolto = trim($_POST["vimhuolto"] ?? "");//
        $moottoritilavuus = trim($_POST["moottoritilavuus"] ?? "");//========================
        $mittarilukema = trim($_POST["mittarilukema"] ?? "");
        $vetotapa = trim($_POST["vetotapa"] ?? "");
        $vari = trim($_POST["vari"] ?? "");
        $lisatieto = trim($_POST["lisatieto"] ?? "");
        $vaihteisto = trim($_POST["vaihteisto"] ?? "");
        $maakunta = trim($_POST["maakunta"] ?? "");

        if(empty($ajoneuvolaji) || empty($merkki) || empty($vuosimalli) || empty($hinta) || empty($kunto) || empty($moottoritilavuus) || empty($mittarilukema) || empty($vetotapa) || empty($vari) || empty($lisatieto) || empty($vaihteisto) || empty($maakunta)){
            vastaus("Pakollinen kenttä ei ole täytetty");
        }
        if(!is_int($ajoneuvolaji) || !is_int($merkki) || !is_int($vuosimalli) || !is_double($hinta) || !is_string($kunto) || )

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
            "SELECT Autot.autoID, Autot.vuosimalli, Autot.hinta, Autot.osoite, Autot.kauppatila, Autot.kunto, Autot.vimhuolto, Autot.moottoritilavuus, Autot.mittarilukema, Autot.vetotapa, Autot.vari, Autot.lisatieto, Autot.vaihteisto, Autot.julkpaiva, Autot.maakunta, Ajoneuvolajit.laji, Kayttaja.etunimi, Kayttaja.sukunimi, , Kayttaja.sahkoposti FROM Autot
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
        //muutetaan hakuparametrit käytettäväksi
        $hakuparametritJson = json_encode($hakuparametrit);

        $sql->execute([$hakuparametritJson]);

        $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($tiedot, JSON_UNESCAPED_UNICODE);

        
    }


    //Käyttäjän tiedonhaku

    if($tarkoitus === "kayttajatieto"){
        if($_SESSION["sahkoposti"]){
            $sql = $conn->prepare(
                "SELECT * FROM Kayttaja WHERE sahkoposti = ?"
            );
            $sql->execute([$_SESSION["sahkoposti"]]);

            $tiedot = $sql->fetchAll(PDO::FETCH_ASSOC);
            
        }
        else{
            vastaus("Kirjaudu sisään ensin", 401)
        }
    }

}

//=======================
//PUT
//=======================

if($metodi === "PUT"){

}

//=======================
//DELETE
//=======================

if($metodi === "DELETE"){

}









?>