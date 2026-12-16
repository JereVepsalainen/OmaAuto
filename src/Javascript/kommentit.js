export async function NaytaKommentti() {

    const paikka = document.getElementById("kommenttiKohta")

    if (!paikka) {
        alert("Kommentti elementtiä ei löydy")
        return
    }

    const urlParametrit = new URLSearchParams(window.location.search);
    const kayttajaID = urlParametrit.get("kayttajaID")

    try {
        const vastaus = await fetch(`/Api/api.php?haku=kommenttienHaku&kayttaja=${kayttajaID}`)

        if (!vastaus.ok) {
            throw new Error(`kommenttien haku epäonnistui: ${vastaus.status}`);
        }

        const kommentit = await vastaus.json();
        if (!Array.isArray(kommentit)) {
            throw new Error("Kommenttien vastaus ei ollut kelvollinen.");
        }

        kommentit.forEach(element => {
            console.log(element.kommentti)
            //Elementtien luonti
            const kortti = document.createElement("div")
            const nimiArvioKortti = document.createElement("div")
            const kommentti = document.createElement("textarea")

            const lahettajanRedirect = document.createElement("button")

            const pfp = document.createElement("img")
            const nimi = document.createElement("p")
            const arvioKuva = document.createElement("img")
            const arvio = document.createElement("p")

            //Elementtien tyylittely


            //tiedon lisääminen
            pfp.alt = "Kayttajan profiilikuva"
            pfp.src = element.pfp

            nimi.textContent = element.etunimi + " " + element.sukunimi

            arvioKuva.alt = "Tähden kuva"
            if (element.arvio > 0) {
                arvioKuva.src = "../assets/rating-stars-row-1.png"
            }
            else {
                arvioKuva.src = "../assets/rating-stars-row-empty-1.png"
            }
            //Elementtien yhdistäminen
            lahettajanRedirect.appendChild(pfp)
            lahettajanRedirect.appendChild(nimi)

            nimiArvioKortti.appendChild(lahettajanRedirect)
            nimiArvioKortti.appendChild(arvio)
            nimiArvioKortti.appendChild(arvioKuva)

            kortti.appendChild(nimiArvioKortti)
            kortti.appendChild(kommentti)
        });
    } catch (error) {
        alert("virhe kommenttien haussa " + error)
        console.log("virhe kommenttien haussa " + error)
    }
}