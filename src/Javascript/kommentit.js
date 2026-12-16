import ratingStarsFilledUrl from '../assets/rating-stars-row-1.png'
import ratingStarsEmptyUrl from '../assets/rating-stars-row-empty-1.png'
import editIconUrl from '../assets/pen-solid-full.svg'
import deleteIconUrl from '../assets/trash-solid-full.svg'
import checkIcon from '../assets/circle-check-regular-full.svg'

export async function NaytaKommentti() {

    const paikka = document.getElementById("kommenttiKohta")

    if (!paikka) {
        alert("Kommentti elementtiä ei löydy")
        return
    }

    const urlParametrit = new URLSearchParams(window.location.search);
    const kayttajaID = urlParametrit.get("kayttajaID")

    
        const OmistajuusTarkistus = await fetch(`/Api/api.php?haku=kayttajatieto`)

        if (!OmistajuusTarkistus.ok) {
            throw new Error(`Oman käyttäjän haussa on virhe: ${OmistajuusTarkistus.status}`);
        }

        const kayttajat = await OmistajuusTarkistus.json()
        const kayttaja = Array.isArray(kayttajat) ? kayttajat[0] : null

        const kayttajaid = kayttaja?.kayttajaID

    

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
            //Pää elementit kommentin rakentamiseen
            const kortti = document.createElement("div")
            const nimiArvioKortti = document.createElement("div")
            const kommenttipaikka = document.createElement("div")
            const kommentti = document.createElement("textarea")
            const muokkausKortti = document.createElement("div")
            

            //Kommenttien muokkaus osio
            if(kayttajaid == element.kuka_id){
                const muokkausnappi = document.createElement("button")
                const poistonappi = document.createElement("button")
                const muokkausHyv = document.createElement("button")

                //muokkauksien tyylittely
                muokkausnappi.className = ("order-2 hover:bg-fuchsia-200 rounded-xl p-1 px-2 ml-auto transition-color duration-300")
                poistonappi.className = ("order-3 hover:bg-rose-300 rounded-xl p-1 px-2 transition-color duration-300")
                muokkausHyv.className = ("order-2 bg-blue-400 rounded-full my-auto")
                muokkausHyv.hidden = true
                //muokkausnappien toiminnot
                poistonappi.addEventListener("click", async (event) => {
                    event.preventDefault();
                    event.stopPropagation();

                    if (!window.confirm("Haluatko poistaa tämän kommentin?")) {
                        return;
                    }

                    try{
                        const poisto = await fetch("/Api/api.php", {
                            method: "DELETE",
                            credentials: "include",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                poisto: "kommentinpoisto",
                                kommenttiID: element.kommentti_id
                                
                            })
                        });
                        const tulos = await poisto.json().catch(() => ({
                            message: "Kommentin poistaminen epäonnistui"
                        }));

                        if (!poisto.ok) {
                            throw new Error(tulos.message || "Kommentin poistaminen epäonnistui");
                        }

                        kortti.remove()
                    
                    } catch (error) {
                        alert(error.message || "Kommentin poistaminen epäonnistui");
                    }
                })

                muokkausnappi.addEventListener("click", (event) => {
                    event.preventDefault();
                    event.stopPropagation();

                    kommentti.readOnly = false

                    muokkausHyv.hidden = false
                })

                muokkausHyv.addEventListener("click", async (event) => {
                    event.preventDefault();
                    event.stopPropagation();

                    const uusiKommentti = kommentti.value.trim()
                    if (!uusiKommentti) {
                        alert("Kommentti ei voi olla tyhjä.")
                        return
                    }

                    try {
                        const muutto = await fetch("/Api/api.php", {
                            method: "PUT",
                            credentials: "include",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                muokkaus: "kommenttienmuutto",
                                kommentti: uusiKommentti,
                                kommenttiID: element.kommentti_id
                            })
                        })
                        const tulos = await muutto.json().catch(() => ({}))

                        if (!muutto.ok) {
                            throw new Error(tulos.message || "Kommentin muokkaus epäonnistui")
                        }

                        element.kommentti = uusiKommentti
                        kommentti.readOnly = true
                        muokkausHyv.hidden = true
                    } catch (error) {
                        alert(error.message || "Kommentin muokkaus epäonnistui")
                    }
                })
                muokkausnappi.type = "button"
                muokkausnappi.title = "Muokkaa kommenttia"
                muokkausnappi.setAttribute("aria-label", "Muokkaa kommenttia")
                muokkausnappi.style.backgroundImage = `url("${editIconUrl}")`
                muokkausnappi.style.backgroundPosition = "center"
                muokkausnappi.style.backgroundRepeat = "no-repeat"
                muokkausnappi.style.backgroundSize = "1.25rem"
                muokkausnappi.style.width = "2.25rem"
                muokkausnappi.style.height = "2.25rem"

                poistonappi.type = "button"
                poistonappi.title = "Poista kommentti"
                poistonappi.setAttribute("aria-label", "Poista kommentti")
                poistonappi.style.backgroundImage = `url("${deleteIconUrl}")`
                poistonappi.style.backgroundPosition = "center"
                poistonappi.style.backgroundRepeat = "no-repeat"
                poistonappi.style.backgroundSize = "1.25rem"
                poistonappi.style.width = "2.25rem"
                poistonappi.style.height = "2.25rem"

                muokkausHyv.type = "button"
                muokkausHyv.title = "Muokkaa kommentti"
                muokkausHyv.setAttribute("aria-label", "Muokkaa kommentti")
                muokkausHyv.style.backgroundImage = `url("${checkIcon}")`
                muokkausHyv.style.backgroundPosition = "center"
                muokkausHyv.style.backgroundRepeat = "no-repeat"
                muokkausHyv.style.backgroundSize = "2.25rem"
                muokkausHyv.style.width = "2.25rem"
                muokkausHyv.style.height = "2.25rem"

                //muokkausnappien lisääminen
                muokkausKortti.appendChild(muokkausnappi)
                muokkausKortti.appendChild(poistonappi)
                kommenttipaikka.appendChild(muokkausHyv)
            }
            //Elementtien luonti
            
            

            const lahettajanRedirect = document.createElement("button")
            lahettajanRedirect.type = "button"
            lahettajanRedirect.addEventListener("click", () => {
                const kayttajaID = Number(element.kuka_id)
                if (!Number.isInteger(kayttajaID) || kayttajaID < 1) {
                    console.error("Kommentin kirjoittajan profiilia ei voi avata ilman kelvollista käyttäjä-ID:tä.")
                    return
                }

                const params = new URLSearchParams({ kayttajaID: String(kayttajaID) })
                window.location.assign(`${window.location.pathname}?${params.toString()}${window.location.hash}`)
            })

            const pfp = document.createElement("img")
            const nimia = document.createElement("p")
            const arvioKuva = document.createElement("img")
            const arvio = document.createElement("p")

            const vimMuokkaus = document.createElement("p")
            
            kommentti.readOnly = true


            //Elementtien tyylittely

            kortti.className = ("bg-white shadow-md p-3 rounded-xl mt-3")
            nimiArvioKortti.className = ("flex gap-3")
            kommentti.className = ("resize-none border-3 rounded-xl p-2 w-full mt-2")
            muokkausKortti.className = ("flex gap-3")
            lahettajanRedirect.className = ("flex gap-3 flex-grow")
            kommenttipaikka.className = ("flex")

            pfp.className = ("rounded-full w-12 h-12 object-cover")
            nimia.className = ("self-center text-lg")
            arvioKuva.className = ("w-8 h-8 rounded-full object-cover my-auto")
            arvio.className = ("self-center text-md")

            vimMuokkaus.className = ("text-md self-center")


            //tiedon lisääminen

            pfp.alt = "Kayttajan profiilikuva"
            pfp.src = element.pfp

            nimia.textContent = element.etunimi + " " + element.sukunimi

            arvioKuva.alt = "Tähden kuva"
            if (element.arvio > 0) {
                arvioKuva.src = ratingStarsFilledUrl
            }
            else {
                arvioKuva.src = ratingStarsEmptyUrl
            }

            arvio.textContent = element.arvio
            kommentti.textContent = element.kommentti

            const formattedDate = new Date().toLocaleDateString('sv-SE');
            const [date, time] = element.aika.split(' ');
            if(formattedDate == date){
                vimMuokkaus.textContent = "muokattu " + time
            }else{
            vimMuokkaus.textContent = "muokattu " + element.aika
            }

            //Elementtien yhdistäminen

            muokkausKortti.appendChild(vimMuokkaus)

            lahettajanRedirect.appendChild(pfp)
            lahettajanRedirect.appendChild(nimia)

            nimiArvioKortti.appendChild(lahettajanRedirect)
            nimiArvioKortti.appendChild(arvio)
            nimiArvioKortti.appendChild(arvioKuva)

            kommenttipaikka.appendChild(kommentti)

            kortti.appendChild(nimiArvioKortti)
            kortti.appendChild(kommenttipaikka)
            kortti.appendChild(muokkausKortti)

            paikka.appendChild(kortti)
        });
    } catch (error) {
        alert("virhe kommenttien haussa " + error)
        console.log("virhe kommenttien haussa " + error)
    }
}

export async function KommentinLisays(form) {

    const urlParametrit = new URLSearchParams(window.location.search);
    const kayttajaID = urlParametrit.get("kayttajaID")

    const formData = new FormData(form)

    const kommentti = formData.get("comment")

    const arvio = formData.get("arvio")

    try {
        const lisays = await fetch("/Api/api.php", {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                posti: "lahetakommentti",
                kenelle: kayttajaID,
                kommentti,
                arvio: arvio
            })
        });
        const tulos = await lisays.json().catch(() => ({
            message: "Kommentin lisääminen epäonnistui"
        }));

        if (!lisays.ok) {
            throw new Error(tulos.message || "Kommentin lisääminen epäonnistui");
        }

        return true
    } catch (error) {
        alert(error.message || "Kommentin lisääminen epäonnistui");
        return false
    }
}

export async function keskiarvo() {
    const urlParametrit = new URLSearchParams(window.location.search);
    const kayttajaID = urlParametrit.get("kayttajaID");
    if (!kayttajaID) {
        throw new Error("Profiilin käyttäjä-ID puuttuu osoitteesta.");
    }

    const vastaus = await fetch(
        `/Api/api.php?haku=kommenttienHaku&kayttaja=${encodeURIComponent(kayttajaID)}`
    );
    if (!vastaus.ok) {
        throw new Error(`Kommenttien haku epäonnistui: ${vastaus.status}`);
    }

    const kommentit = await vastaus.json();
    if (!Array.isArray(kommentit)) {
        throw new Error("Kommenttien vastaus ei ollut kelvollinen.");
    }

    const arviot = kommentit
        .map(kommentti => Number(kommentti.arvio))
        .filter(arvio => Number.isFinite(arvio) && arvio >= 1 && arvio <= 5);
    const keskiarvo = arviot.length
        ? arviot.reduce((summa, arvio) => summa + arvio, 0) / arviot.length
        : 0;

    return Math.round(keskiarvo * 10);
}