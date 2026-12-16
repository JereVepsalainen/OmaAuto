export function initTiettyAuto() {
    async function naytaAuto(params = new URLSearchParams(window.location.search)) {
        params.set("haku", "autotieto");

        const autovastaus = await fetch(`/Api/api.php?${params.toString()}`);

        if (!autovastaus.ok) {
            throw new Error(`API-virhe: ${autovastaus.status}`);
        }

        const auto = await autovastaus.json();

        if (!Array.isArray(auto) || auto.length === 0) {
            throw new Error("Autoa ei löytynyt.");
        }

        for (const info of auto) {

            //kuva
            const kuvapaikka = document.getElementById("kuvaPaikka")
            kuvapaikka.src = info.kuva

            //lisatieto
            const lisatieto = document.getElementById("lisatieto")
            lisatieto.textContent = info.lisatieto

            //====
            //esitys
            //====

            //mittari
            const ESmittari = document.getElementById("ESmittari")
            ESmittari.textContent = info.mittarilukema + " km"

            //moottoritilavuus
            const ESmoottori = document.getElementById("ESmoottori")
            ESmoottori.textContent = info.moottoritilavuus + " L"

            //vuosimalli
            const ESvuosi = document.getElementById("ESvuosi")
            ESvuosi.textContent = info.vuosimalli

            //vaihteisto
            const ESvaihde = document.getElementById("ESvaihde")
            ESvaihde.textContent = info.vaihteisto

            //====


            //=====
            //tiedot
            //=====

            //ajoneuvo
            const ajoneuvo = document.getElementById("ajoneuvo")
            ajoneuvo.textContent = "Ajoneuvo: " + info.merkki + " " + info.malli

            //korimalli
            const korimalli = document.getElementById("korimalli")
            korimalli.textContent = "Korimalli: " + info.laji

            //kunto
            const kunto = document.getElementById("kunto")
            kunto.textContent = "Kunto: " + info.kunto

            //vuosimalli
            const vuosimalli = document.getElementById("vuosimalli")
            vuosimalli.textContent = "Vuosimalli: " + info.vuosimalli

            //väri
            const vari = document.getElementById("vari")
            vari.textContent = "Väri: " + info.vari

            //hinta
            const hinta = document.getElementById("hinta")
            hinta.textContent = "Hinta: " + info.hinta + " €"

            //maakunta
            const maakunta = document.getElementById("maakunta")
            maakunta.textContent = "Maakunta: " + info.maakunta

            //omistaja
            const omistaja = document.getElementById("omistaja")
            omistaja.textContent = "Omistaja: " + info.omistaja

            //sähköposti
            const sahkoposti = document.getElementById("sahkoposti")
            sahkoposti.textContent = "Sähköposti: " + info.sahkoposti

            //osoite
            const osoite = document.getElementById("osoite")
            osoite.textContent = "Osoite: " + info.osoite

            //=====

            //======
            //tekniset tiedot
            //======

            //mittari
            const mittari = document.getElementById("mittari")
            mittari.textContent = "Mittarilukema: " + info.mittarilukema + " km"

            //moottori
            const moottori = document.getElementById("moottori")
            moottori.textContent = "moottoritilavuus: " + info.moottoritilavuus + " L"

            //huolto
            const huolto = document.getElementById("huolto")
            huolto.textContent = "Viimeisin huolto: " + info.vimhuolto

            //veto
            const veto = document.getElementById("veto")
            veto.textContent = "Vetotapa: " + info.vetotapa

            //vaihde
            const vaihde = document.getElementById("vaihde")
            vaihde.textContent = "Vaihteisto: " + info.vaihteisto

            //julkaisupaiva
            const julk = document.getElementById("julk")
            julk.textContent = "Julkaisupäivä: " + info.julkpaiva

            //======

            //=======
            //AlaKäyttäjä osio
            //=======

            //nimi
            const nimi = document.getElementById("nimi")
            nimi.textContent = "Nimi: " + info.omistaja

            //Sähköposti
            const sahko = document.getElementById("ala-sahkoposti")
            sahko.textContent = "Sähköposti: " + info.sahkoposti

            const lahettajanRedirect = document.getElementById("KayttajaRed")
            lahettajanRedirect.dataset.kayttajaId = String(info.omistajaID)
        }
    }

    naytaAuto().catch(error => {
        console.error("Auton tietojen lataaminen epäonnistui:", error)
    })
}


