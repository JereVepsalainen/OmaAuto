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

export async function autojenNaytto() {
    const tilavalinta = document.querySelector('[name="tila"]');
    const jarjestysvalinta = document.querySelector('[name="orderby"]');
    const urlParametrit = new URLSearchParams(window.location.search);

    if (tilavalinta && urlParametrit.has("tila")) {
        tilavalinta.value = urlParametrit.get("tila");
    }
    if (jarjestysvalinta && urlParametrit.has("orderby")) {
        jarjestysvalinta.value = urlParametrit.get("orderby");
    }

    const tila = tilavalinta?.value || "Myynnissä";
    const orderby = jarjestysvalinta?.value || "JulkDesc";
    const params = new URLSearchParams({
        haku: "kayttajanAutot",
        tila,
        orderby
    });

    const kayttajatietoVastaus = await fetch("/Api/api.php?haku=kayttajatieto");

    if (!kayttajatietoVastaus.ok) {
        throw new Error(`Käyttäjätietojen haku epäonnistui: ${kayttajatietoVastaus.status}`);
    }

    const kayttajatiedot = await kayttajatietoVastaus.json();
    if (!Array.isArray(kayttajatiedot) || kayttajatiedot.length === 0) {
        throw new Error("Käyttäjätietoja ei löytynyt");
    }

    params.set("kayttajaID", String(kayttajatiedot[0].kayttajaID));

    const lomakeparametrit = new URLSearchParams({
        haku: "kayttajanAutot",
        tila,
        orderby,
        kayttajaID: String(kayttajatiedot[0].kayttajaID)
    });
    window.history.replaceState(null, "", `${window.location.pathname}?${lomakeparametrit.toString()}`);

    const autotvastaus = await fetch(`/Api/api.php?${params.toString()}`);

    if (!autotvastaus.ok) {
        throw new Error(`API-virhe: ${autotvastaus.status}`);
    }

    const autot = await autotvastaus.json();

    const paikka = document.getElementById("autojenPaikka");

    if (!paikka) {
        return;
    }

    paikka.replaceChildren();

    for (const auto of autot) {

        const linkki = document.createElement("a");
        linkki.href = `/?auto=${encodeURIComponent(auto.autoID)}`;
        linkki.classList.add("block", "text-inherit", "no-underline");

        const kortti = document.createElement("div");
        kortti.classList.add("bg-gray-100", "mt-2", "p-2", "rounded-lg", "border-gray-150", "border-1", "kortti-using")
        kortti.classList.add("flex", "transition", "duration-300", "ease-in-out", "hover:scale-101", "hover:animate-pulse");

        const korttiKuva = document.createElement("img");

        autokuvacheck(auto.kuva, korttiKuva);
        korttiKuva.classList.add("flex-none");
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

    async function lataaKuva(tiedosto) {
        if (!tiedosto) {
            return null;
        }

        const formData = new FormData();
        formData.append("autokuva", tiedosto);

        const vastaus = await fetch("http://localhost:3000/upload", {
            method: "POST",
            body: formData
        });

        if (!vastaus.ok) {
            throw new Error("Kuvan lataus palvelimelle epäonnistui");
        }

        const tulos = await vastaus.json();
        return tulos.imageUrl;
    }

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

    if (!vastaus.ok) {
        throw new Error("Kuvien tallennus epäonnistui");
    }

    const tulos = await vastaus.json();

    if (pfp) {
        document.getElementById("profiilikuva")?.setAttribute("src", pfp);
    }
    if (teema) {
        const tausta = document.getElementById("profiiliTausta");
        tausta?.style.setProperty("background-image", `url("${teema}")`);
    }

    return tulos;
}

export async function salasanaVaihto(from) {

    const formData = new FormData(from)

    const Vanha = formData.get("yksiSalasana")

    const YUusi = formData.get("uusiSalasana")
    const KUusi = formData.get("2UusiSalasana")

    const message = document.getElementById("message")

    if (!YUusi || !KUusi || !Vanha) return false

    if (YUusi !== KUusi) {
        setTimeout(() => {
            message.classList.remove("hidden")
            message.textContent = "Salasanat ei ole samoja"
        }, 5000);
        message.classList.add("hidden")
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

        if (!vastaus.ok) {
            throw new Error("Kuvien tallennus epäonnistui");
        }

        setTimeout(() => {
            message.classList.remove("hidden")
            message.textContent = "Salasana vaihdettu"
        }, 5000);
        message.classList.add("hidden")
        document.getElementById("popup").classList.add("hidden")
        return true
    }
}