
export function initAutot() {
    const paikka = document.getElementById("cars");
    const selectjarj = document.getElementById("selectjarj");
    const selectnakyma = document.getElementById("selectnakyma");

    if (!paikka || !selectjarj || !selectnakyma) {
        throw new Error("Autolistalta puuttuu tarvittava elementti.");
    }

    async function naytaautot(params = new URLSearchParams(window.location.search)) {
        params.set("haku", "autotieto");
        if (!params.has("orderby")) {
            params.set("orderby", "JulkDesc");
        }

        const autotvastaus = await fetch(`/Api/api.php?${params.toString()}`);


        if (!autotvastaus.ok) {
            throw new Error(`API-virhe: ${autotvastaus.status}`);
        }
        const autot = await autotvastaus.json();

        paikka.replaceChildren();

        for (const auto of autot) {
            //Luodaan kaksi näkymää
            if (paikka.classList.contains("grid")) {

                const kortti = document.createElement("div");
                kortti.classList.add("gridview-kortti", "bg-gray-100", "border-gray-150", "border-1", "p-1");
                kortti.style.backgroundImage = 'url(' + auto.kuva + ')';

                const korttikuva = document.createElement("img");
                autokuvacheck(auto.kuva, korttikuva);



                const korttitieto = document.createElement("div");
                korttitieto.classList.add("grid", "grid-cols-2", "gap-2", "bg-gray-300/70", "mt-2", "text-sm", "w-[97%]", "m-auto", "p-1", "rounded-xl");


                const merkki = document.createElement("p");
                merkki.textContent = auto.merkki + " " + auto.malli;
                merkki.classList.add("text-left", "col-span-2", "text-black");

                const hinta = document.createElement("p");
                hinta.textContent = auto.hinta + " €";
                hinta.classList.add("text-left", "col-span-1");

                const kunto = document.createElement("p");
                kunto.textContent = auto.mittarilukema + " tkm";
                kunto.classList.add("text-right", "col-span-1");

                korttitieto.appendChild(merkki);

                korttitieto.appendChild(hinta);
                korttitieto.appendChild(kunto);

                kortti.appendChild(korttikuva);
                kortti.appendChild(korttitieto);

                paikka.appendChild(kortti);
            }
            else {
                const kortti = document.createElement("div");
                kortti.classList.add("bg-gray-100", "mt-2", "p-2", "rounded-lg", "border-gray-150", "border-1")
                kortti.classList.add("flex");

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

                paikka.appendChild(kortti);
            }

        }
    }


    //Autojen järjestyksen päivittämiseen
    function jarjestysMuuttui(e) {
        const params = new URLSearchParams(window.location.search);

        params.set("orderby", e.currentTarget.value);
        naytaautot(params).catch(error => {
            console.error(error);
        });
    }
    selectjarj.addEventListener('change', jarjestysMuuttui);


    //Autojen näkymän päivittäminen
    function nakymaMuuttui(e) {
        if (e.currentTarget.value === 'grid') {
            paikka.classList.add("grid");
        }
        else {
            paikka.classList.remove("grid");
        }
        naytaautot().catch(error => {
            console.error(error);
        });
    }
    selectnakyma.addEventListener('change', nakymaMuuttui);

    const params = new URLSearchParams(window.location.search);
    if (!params.has("orderby")) {
        params.set("orderby", selectjarj.value);
    }
    naytaautot(params).catch(error => {
        console.error(error);
    });

    return () => {
        selectjarj.removeEventListener('change', jarjestysMuuttui);
        selectnakyma.removeEventListener('change', nakymaMuuttui);
    };

    async function autokuvacheck(url, kuva) {
        const vastaus = await fetch(url, { method: 'HEAD' });

        if (vastaus.ok) {
            kuva.src = "/src/assets/noCarImg.png";
        }
        else {
            kuva.src = url;
        }
        kuva.classList.add("m-auto");
    }
}