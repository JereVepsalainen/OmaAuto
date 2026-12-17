export function naytaKuvanEsikatselu(event, elementId) {
    const tiedosto = event.target.files?.[0]
    if (!tiedosto) return false

    const kuvapaikka = document.getElementById(elementId)
    if (!kuvapaikka) return false

    kuvapaikka.style.backgroundImage = `url("${URL.createObjectURL(tiedosto)}")`
    kuvapaikka.style.backgroundSize = "cover"
    kuvapaikka.style.backgroundPosition = "center"

    return true
}

export function poistaKuva(input, elementId) {
    const kuvapaikka = document.getElementById(elementId)
    if (!kuvapaikka) return false

    const fileInp = document.getElementById(input)
    if (!fileInp) return false

    fileInp.value = ''

    kuvapaikka.style.backgroundImage = 'none'

    return true
}

export function naytaSalasanaMuutto() {

}

export function poistaPop() {
    const popup = document.getElementById("popup")
    if (!popup) return false

    const bg = document.getElementById("black-bg")
    if (!bg) return false

    popup.classList.add("hidden")
    bg.classList.add("hidden")

    return true
}

export function naytaPop() {
    const popup = document.getElementById("popup")
    if (!popup) return false

    const bg = document.getElementById("black-bg")
    if (!bg) return false

    popup.classList.remove("hidden")
    bg.classList.remove("hidden")

    return true
}

export function muutanakyma(event) {
    const nappiText = event.currentTarget.textContent

    const nakymat = ['Preview', 'Settings', 'Cars']

    nakymat.forEach(element => {
        const sivuDiv = document.getElementById(element)
        if (element == nappiText) {
            sivuDiv.classList.remove("hidden")
        }
        else {
            sivuDiv.classList.add("hidden")
        }
    });

    return true
}

export async function autojenNaytto(event) {
    const tilavalinta = document.querySelector('[name="tila"]');
    const jarjestysvalinta = document.querySelector('[name="orderby"]');
    const urlParametrit = new URLSearchParams(window.location.search);
    const formData = event?.currentTarget ? new FormData(event.currentTarget) : null;
    const paikka = document.getElementById("autojenPaikka");

    if (paikka) {
        paikka.replaceChildren();
        const ilmoitus = document.createElement("p");
        ilmoitus.className = "text-center text-xl text-gray-500 p-5";
        ilmoitus.textContent = "Haetaan autoja...";
        paikka.appendChild(ilmoitus);
    }

    if (!formData && urlParametrit.get("haku") === "kayttajanAutot" && tilavalinta && urlParametrit.has("tila")) {
        tilavalinta.value = urlParametrit.get("tila");
    }
    if (!formData && urlParametrit.get("haku") === "kayttajanAutot" && jarjestysvalinta && urlParametrit.has("orderby")) {
        jarjestysvalinta.value = urlParametrit.get("orderby");
    }

    const tila = formData?.get("tila") || tilavalinta?.value || "Myynnissä";
    const orderby = formData?.get("orderby") || jarjestysvalinta?.value || "JulkDesc";
    const params = new URLSearchParams({
        haku: "kayttajanAutot",
        tila,
        orderby
    });

    let kayttajaID = urlParametrit.get("kayttajaID");
    if (!kayttajaID) {
        const kayttajatietoVastaus = await fetch("/Api/api.php?haku=kayttajatieto");

        if (!kayttajatietoVastaus.ok) {
            throw new Error(`Käyttäjätietojen haku epäonnistui: ${kayttajatietoVastaus.status}`);
        }

        const kayttajatiedot = await kayttajatietoVastaus.json();
        if (!Array.isArray(kayttajatiedot) || kayttajatiedot.length === 0) {
            throw new Error("Käyttäjätietoja ei löytynyt");
        }

        kayttajaID = String(kayttajatiedot[0].kayttajaID);
    }

    params.set("kayttajaID", kayttajaID);

    const lomakeparametrit = new URLSearchParams({
        haku: "kayttajanAutot",
        tila,
        orderby,
        kayttajaID
    });
    window.history.replaceState(null, "", `${window.location.pathname}?${lomakeparametrit.toString()}`);

    const autotvastaus = await fetch(`/Api/api.php?${params.toString()}`);

    if (!autotvastaus.ok) {
        throw new Error(`API-virhe: ${autotvastaus.status}`);
    }

    const autot = await autotvastaus.json();
    if (!Array.isArray(autot)) {
        throw new Error("Autojen haun vastaus ei ollut kelvollinen.");
    }

    let myynnissaAutojenMaara;
    if (tila === "Myynnissä") {
        myynnissaAutojenMaara = autot.length;
    } else if (tila === "Kaikki") {
        myynnissaAutojenMaara = autot.filter(auto => auto.kauppatila === "myynnissä").length;
    } else {
        const myynnissaParams = new URLSearchParams({
            haku: "kayttajanAutot",
            tila: "Myynnissä",
            orderby,
            kayttajaID
        });
        const myynnissaVastaus = await fetch(`/Api/api.php?${myynnissaParams.toString()}`);

        if (!myynnissaVastaus.ok) {
            throw new Error(`Myynnissä olevien autojen haku epäonnistui: ${myynnissaVastaus.status}`);
        }

        const myynnissaAutot = await myynnissaVastaus.json();
        if (!Array.isArray(myynnissaAutot)) {
            throw new Error("Myynnissä olevien autojen vastaus ei ollut kelvollinen.");
        }
        myynnissaAutojenMaara = myynnissaAutot.length;
    }

    const myynnissaMaaraElementti = document.getElementById("myynnissa-auto-count");
    if (myynnissaMaaraElementti) {
        myynnissaMaaraElementti.textContent = String(myynnissaAutojenMaara);
    }

    if (!paikka) {
        return;
    }

    paikka.replaceChildren();

    if (!Array.isArray(autot) || autot.length === 0) {
        const ilmoitus = document.createElement("p");
        ilmoitus.className = "text-center text-3xl text-gray-500 p-5";
        ilmoitus.textContent = "Autoja ei ole tällä rajauksella";
        paikka.appendChild(ilmoitus);
        return;
    }

    for (const auto of autot) {


        const linkki = document.createElement("a");
        linkki.href = `/?auto=${encodeURIComponent(auto.autoID)}`;
        linkki.classList.add("block", "text-inherit", "no-underline");

        const kortti = document.createElement("div");
        kortti.classList.add("bg-gray-100", "mt-4", "p-2", "rounded-lg", "border-gray-150", "border-1", "kortti-using")
        kortti.classList.add("flex", "transition", "duration-300", "ease-in-out", "hover:scale-101", "hover:animate-pulse", "gap-3");

        const korttiKuva = document.createElement("img");

        autokuvacheck(auto.kuva, korttiKuva);
        korttiKuva.classList.add("flex-none", "object-cover", "h-32");
        korttiKuva.classList.add("w-32");

        const korttitieto = document.createElement("div");
        korttitieto.classList.add("flex-grow");
        korttitieto.classList.add("flex", "text-left", "text-xs");

        const vasentieto = document.createElement("div");
        vasentieto.classList.add("flex-grow");

        const merkmal = document.createElement("h2");
        merkmal.textContent = auto.merkki + " " + auto.malli;

        const tieto = document.createElement("p");
        tieto.textContent = auto.vuosimalli + " ● " + auto.mittarilukema + "km ● " + auto.vaihteisto + " ● " + auto.vetotapa;


        const kunto = document.createElement("p");
        kunto.textContent = "Kunto: " + auto.kunto;
        kunto.classList.add("text-black");

        const lisatieto = document.createElement("p");
        lisatieto.textContent = auto.lisatieto;

        const oikeatieto = document.createElement("div");
        oikeatieto.classList.add("flex-none");
        oikeatieto.classList.add("w-45");
        oikeatieto.classList.add("text-right");

        const hinta = document.createElement("h2");
        hinta.textContent = auto.hinta + " €";

        const sijOm = document.createElement("p");
        sijOm.textContent = auto.maakunta + " ● " + auto.omistaja;
        sijOm.classList.add("mt-4", "text-end", "h-full");

        vasentieto.appendChild(merkmal);
        vasentieto.appendChild(tieto);
        vasentieto.appendChild(kunto);
        vasentieto.appendChild(lisatieto);

        oikeatieto.appendChild(hinta);
        oikeatieto.appendChild(sijOm);

        korttitieto.appendChild(vasentieto);
        korttitieto.appendChild(oikeatieto);

        kortti.appendChild(korttiKuva);
        kortti.appendChild(korttitieto);

        linkki.appendChild(kortti);
        paikka.appendChild(linkki);

        //Antaa muokkausvaihtoehtoja jos katsot omia autoja
        if (auto.omaAuto && auto.kauppatila !== "myyty") {

            const nappiPaikka = document.createElement("div");
            nappiPaikka.className = ("flex gap-5 p-3 bg-sky-50 border rounded-xl");

            if (auto.kauppatila !== "poistettu") {
                const poistoNappi = document.createElement("button");
                const muokkausNappi = document.createElement("button");
                const myyntinappi = document.createElement("button")

                poistoNappi.textContent = "Poista";
                muokkausNappi.textContent = "Muokkaa";
                myyntinappi.textContent = "Merkitse myydyksi";

                poistoNappi.type = "button";
                muokkausNappi.type = "button";
                myyntinappi.type = "button";

                myyntinappi.addEventListener("click", async (event) => {

                    event.preventDefault();
                    event.stopPropagation();

                    if (!window.confirm("Haluatko merkitä auton myydyksi?")) {
                        return;
                    }

                    try {
                        const vastaus = await fetch("/Api/api.php", {
                            method: "PUT",
                            credentials: "include",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                muokkaus: "autonMyynti",
                                autoID: auto.autoID,

                            })
                        });
                        const tulos = await vastaus.json().catch(() => ({
                            message: "Auton muokkaus epäonnistui"
                        }));

                        if (!vastaus.ok) {
                            alert(tulos.message);
                            return;
                        }

                        await autojenNaytto();
                    } catch (error) {
                        alert(error.message);
                    }
                });
                muokkausNappi.addEventListener("click", (event) => {
                    event.preventDefault();
                    event.stopPropagation();
                    window.location.href = `/?muokkaa=${encodeURIComponent(auto.autoID)}`;
                });
                poistoNappi.addEventListener("click", async (event) => {
                    event.preventDefault();
                    event.stopPropagation();

                    if (!window.confirm("Haluatko poistaa tämän auton?")) {
                        return;
                    }

                    try {
                        const vastaus = await fetch("/Api/api.php", {
                            method: "DELETE",
                            credentials: "include",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                poisto: "autonPoisto",
                                autoID: auto.autoID,
                                poistoa: 0
                            })
                        });
                        const tulos = await vastaus.json().catch(() => ({
                            message: "Auton poistaminen epäonnistui"
                        }));

                        if (!vastaus.ok) {
                            alert(tulos.message);
                            return;
                        }

                        await autojenNaytto();
                    } catch (error) {
                        alert(error.message);
                    }
                });

                myyntinappi.className = ("bg-emerald-300 rounded-full p-1 px-3 hover:bg-emerald-500 transition-color duration-300")
                poistoNappi.className = ("p-2 px-5 hover:bg-red-200 shadow-xl transition-color duration-200 rounded-full");
                muokkausNappi.className = ("ml-auto bg-fuchsia-400 rounded-full p-2 px-5 text-xl text-white hover:scale-105 transition duration-300");

                nappiPaikka.appendChild(myyntinappi);
                nappiPaikka.appendChild(muokkausNappi);
                nappiPaikka.appendChild(poistoNappi);
            } else {

                const aktivoiNappi = document.createElement("button");

                aktivoiNappi.type = "button";
                aktivoiNappi.addEventListener("click", async (event) => {
                    event.preventDefault();
                    event.stopPropagation();

                    if (!window.confirm("Haluatko aktivoida tämän auton?")) {
                        return;
                    }

                    try {
                        const vastaus = await fetch("/Api/api.php", {
                            method: "DELETE",
                            credentials: "include",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                poisto: "autonPoisto",
                                autoID: auto.autoID,
                                poistoa: 1
                            })
                        });
                        const tulos = await vastaus.json().catch(() => ({
                            message: "Auton aktivointi epäonnistui"
                        }));

                        if (!vastaus.ok) {
                            alert(tulos.message);
                            return;
                        }

                        await autojenNaytto();
                    } catch (error) {
                        alert(error.message);
                    }
                });
                aktivoiNappi.className = ("p-2 px-5 hover:bg-emerald-500 bg-emerald-200 shadow-xl hover:text-white transition-color duration-200 rounded-full ml-auto")
                aktivoiNappi.textContent = "Aktivoi"

                nappiPaikka.appendChild(aktivoiNappi);
            }

            paikka.appendChild(nappiPaikka);

        }
    }
}

function autokuvacheck(url, kuva) {
    kuva.classList.add("m-auto", "rounded-xl", "border-2", "object-contain");
    kuva.onerror = () => {
        kuva.onerror = null;
        kuva.src = "/src/assets/noCarImg.png";
    };
    kuva.src = url || "/src/assets/noCarImg.png";
}

//================================================
//Asetukset
//================================================

export async function kuvientallennus(event) {
    event.preventDefault();

    const lomake = event.currentTarget;
    const profiiliTiedosto = lomake.elements.profiili?.files[0];
    const taustaTiedosto = lomake.elements.tausta?.files[0];
    const message = document.getElementById("message");

    async function lataaKuva(tiedosto) {
        if (!tiedosto) {
            return null;
        }

        const formData = new FormData();
        formData.append("autokuva", tiedosto);

        const vastaus = await fetch("/upload", {
            method: "POST",
            body: formData
        });

        if (!vastaus.ok) {
            const tulos = await vastaus.json().catch(() => ({}));
            throw new Error(tulos.error || tulos.message || "Kuvan lataus palvelimelle epäonnistui");
        }

        const tulos = await vastaus.json();
        return tulos.imageUrl;
    }

    try {
        const pfp = await lataaKuva(profiiliTiedosto);
        const teema = await lataaKuva(taustaTiedosto);

        const vastaus = await fetch("/Api/api.php", {
            method: "PUT",
            credentials: "include",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                muokkaus: "kuvanVaihto",
                pfp,
                teema
            })
        });

        const tulos = await vastaus.json().catch(() => ({}));
        if (!vastaus.ok) {
            throw new Error(tulos.message || "Kuvien tallennus epäonnistui");
        }

        if (pfp) {
            document.getElementById("profiilikuva")?.setAttribute("src", pfp);
        }
        if (teema) {
            const tausta = document.getElementById("profiiliTausta");
            tausta?.style.setProperty("background-image", `url("${teema}")`);
        }

        if (message) {
            message.textContent = "Kuvat tallennettu.";
            message.classList.remove("hidden");
        }
        return tulos;
    } catch (error) {
        console.error("Kuvien tallennus epäonnistui:", error);
        if (message) {
            message.textContent = `Kuvien tallennus epäonnistui: ${error.message}`;
            message.classList.remove("hidden");
        }
        return false;
    }
}

export async function salasanaVaihto(from) {

    const formData = new FormData(from)

    const Vanha = formData.get("yksiSalasana")

    const YUusi = formData.get("uusiSalasana")
    const KUusi = formData.get("2UusiSalasana")

    const message = document.getElementById("message")

    if (!YUusi || !KUusi || !Vanha) {
        if (message) {
            message.textContent = "Täytä kaikki salasanakentät"
            message.classList.remove("hidden")
        }
        return false
    }

    if (YUusi.length < 8) {
        if (message) {
            message.textContent = "Salasanan pitää olla vähintään 8 merkkiä"
            message.classList.remove("hidden")
        }
        return false
    }

    if (YUusi !== KUusi) {
        if (message) {
            message.textContent = "Salasanat eivät ole samoja"
            message.classList.remove("hidden")
        }
        return false
    } else {

        const vastaus = await fetch("/Api/api.php", {
            method: "PUT",
            credentials: "include",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                muokkaus: "salasananVaihto",
                salasana: Vanha,
                uusisalasana: YUusi
            })
        });

        const tulos = await vastaus.json().catch(() => ({ message: "Salasanan vaihto epäonnistui" }))

        if (!vastaus.ok) {
            if (message) {
                message.textContent = tulos.message
                message.classList.remove("hidden")
            }
            return false
        }

        if (message) {
            message.classList.remove("hidden")
            message.textContent = "Salasana vaihdettu"
        }
        document.getElementById("popup")?.classList.add("hidden")
        document.getElementById("black-bg")?.classList.add("hidden")
        from.reset()
        return true
    }
}

export async function titteliHaku() {
    const kayttajaID = new URLSearchParams(window.location.search).get("kayttajaID");
    if (!kayttajaID) {
        throw new Error("Profiilin käyttäjä-ID puuttuu osoitteesta.");
    }

    const apiParametrit = new URLSearchParams({
        haku: "tiettykayttajatieto",
        kayttajaID
    });

    const vastaus = await fetch(`/Api/api.php?${apiParametrit.toString()}`, {
        credentials: "include"
    });

    const tulos = await vastaus.json().catch(() => []);

    if (!vastaus.ok || !Array.isArray(tulos) || tulos.length === 0) {
        throw new Error("Käyttäjätietoja ei löytynyt.");
    }

    const kayttaja = tulos[0];
    const nimi = document.getElementById("nimi");
    const sahkoposti = document.querySelectorAll(".sahkoposti");
    const rooli = document.getElementById("rooli");

    if (nimi) {
        nimi.textContent = `${kayttaja.etunimi} ${kayttaja.sukunimi}`;
    }
    sahkoposti.forEach(element => {
        element.textContent = kayttaja.sahkoposti;
    });
    if (rooli) {
        rooli.textContent = kayttaja.rooli;
    }

    const etunimiInp = document.getElementById("EtuInp");
    const sukunimiInp = document.getElementById("SukuInp");
    const sahkopostiInp = document.getElementById("sahkoInp");

    if (etunimiInp) {
        etunimiInp.value = kayttaja.etunimi;
    }

    if (sukunimiInp) {
        sukunimiInp.value = kayttaja.sukunimi;
    }

    if (sahkopostiInp) {
        sahkopostiInp.value = kayttaja.sahkoposti;
    }
}

export async function TietojenMuutto(from) {

    const formData = new FormData(from)

    const etunimi = formData.get("etunimi")
    const sukunimi = formData.get("sukunimi")
    const sahkoposti = formData.get("sahkoposti")

    const message = document.getElementById("message")

    if (!etunimi || !sukunimi || !sahkoposti) {
        if (message) {
            message.textContent = "Täytä kaikki kentät"
            message.classList.remove("hidden")
        }
        return false
    }

    const vastaus = await fetch("/Api/api.php", {
        method: "PUT",
        credentials: "include",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            muokkaus: "nimenvaihto",
            etunimi: etunimi,
            sukunimi: sukunimi,
            sahkoposti: sahkoposti
        })
    });

    const tulos = await vastaus.json().catch(() => ({ message: "Tietojen vaihto epäonnistui" }))

    if (!vastaus.ok) {
        if (message) {
            message.textContent = tulos.message
            message.classList.remove("hidden")
        }
        return false
    }

    if (message) {
        message.classList.remove("hidden")
        message.textContent = "Tiedot vaihdettu"
    }
    const nimi = document.getElementById("nimi")
    const sahkopostiElementit = document.querySelectorAll(".sahkoposti")
    if (nimi) {
        nimi.textContent = `${etunimi} ${sukunimi}`
    }
    sahkopostiElementit.forEach(element => {
        element.textContent = sahkoposti
    })
    return true
}


export async function PoistaKayttaja() {
    let nimi = ""
    let kayttajaID = ""
    try {
        const KaytNimiVastaus = await fetch("/Api/api.php?haku=kayttajatieto", {
            credentials: "include"
        })
        const Nimitulos = await KaytNimiVastaus.json().catch(() => []);

        if (!KaytNimiVastaus.ok || !Array.isArray(Nimitulos) || Nimitulos.length === 0) {
            alert("Käyttäjätietojen haku epäonnistui")
            return false
        }

        nimi = Nimitulos[0].sahkoposti
        kayttajaID = Nimitulos[0].kayttajaID
    } catch (error) {
        alert("virhe " + error)
        return false
    }

    if (!window.confirm("Haluatko deaktivoida käyttäjän " + nimi)) return

    const vastaus = await fetch("/Api/api.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            posti: "KayttajaPoisto",
            kayttajaID: kayttajaID,
            aktiivinen: 0
        })
    });

    const tulos = await vastaus.json().catch(() => ({ message: "Käyttäjätilin deaktivointi epäonnistui" }))

    if (!vastaus.ok) {
        alert(tulos.message)
        return false
    }

    return true
}

