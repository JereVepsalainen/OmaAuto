
import noCarImg from '../assets/noCarImg.png'

export function initAutot() {
    const paikka = document.getElementById("cars");
    const selectjarj = document.getElementById("selectjarj");
    const selectnakyma = document.getElementById("selectnakyma");

    if (!paikka || !selectjarj || !selectnakyma) {
        throw new Error("Autolistalta puuttuu tarvittava elementti.");
    }

    const siivoaHaku = initAutohaku();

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

                const linkki = document.createElement("a");
                linkki.href = `/?auto=${encodeURIComponent(auto.autoID)}`;
                linkki.classList.add("block", "text-inherit", "no-underline");

                const kortti = document.createElement("div");
                kortti.classList.add("gridview-kortti", "relative", "h-56", "overflow-hidden", "bg-gray-100", "border-gray-150", "border-1", "p-1", "transition", "duration-300", "ease-in-out", "hover:scale-101", "hover:animate-pulse");


                const korttikuva = document.createElement("img");
                autokuvacheck(auto.kuva, korttikuva);
                korttikuva.classList.add("w-full", "object-cover")



                const korttitieto = document.createElement("div");
                korttitieto.classList.add("grid", "grid-cols-2", "gap-2", "bg-gray-300/70", "text-sm", "p-1", "rounded-xl", "absolute", "bottom-2", "left-2", "right-2");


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

                linkki.appendChild(kortti);
                paikka.appendChild(linkki);
            }
            else {
                const linkki = document.createElement("a");
                linkki.href = `/?auto=${encodeURIComponent(auto.autoID)}`;
                linkki.classList.add("block", "text-inherit", "no-underline");

                const kortti = document.createElement("div");
                kortti.classList.add("bg-gray-100", "mt-2", "p-2", "rounded-lg", "border-gray-150", "border-1", "kortti-using")
                kortti.classList.add("flex", "transition", "duration-300", "ease-in-out", "hover:scale-101", "hover:animate-pulse");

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
        siivoaHaku();
        selectjarj.removeEventListener('change', jarjestysMuuttui);
        selectnakyma.removeEventListener('change', nakymaMuuttui);
    };

    function autokuvacheck(url, kuva) {
        kuva.classList.add("m-auto", "rounded-xl", "border-2", "object-contain");
        kuva.onerror = () => {
            kuva.onerror = null;
            kuva.src = noCarImg;
        };
        kuva.src = url || noCarImg;

    }


}

export function initAutohaku() {
    const merkkiSelect = document.getElementById("merkit");
    const malliSelect = document.getElementById("mallit");
    const koriSelect = document.getElementById("korimalli");
    const mallilabel = document.getElementById("mallilabel");

    if (!merkkiSelect || !malliSelect || !koriSelect) {
        throw new Error("Ajoneuvon merkki-, malli- tai korimallivalinta puuttuu.");
    }

    const merkkiMuuttui = () => {
        mallihaku().catch(error => console.error(error));
    };
    merkkiSelect.addEventListener("change", merkkiMuuttui);

    haeMerkit();
    haeKorimallit();

    return () => {
        merkkiSelect.removeEventListener("change", merkkiMuuttui);
    };

    async function haeMerkit() {
        try {
            const vastaus = await fetch("/Api/api.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ posti: "merkkilista" })
            });

            if (!vastaus.ok) {
                throw new Error(`API-virhe: ${vastaus.status}`);
            }
            const merkit = await vastaus.json();

            merkit.forEach(element => {
                const optio = document.createElement("option");
                optio.textContent = element.merkki;
                optio.value = element.merkkiID;
                merkkiSelect.appendChild(optio);
            });
        } catch (error) {
            const virhe = document.createElement("option");
            virhe.textContent = "Virhe merkkien haussa " + error;
            virhe.value = "";
            merkkiSelect.appendChild(virhe);
        }
    }

    async function haeKorimallit() {
        try {
            const vastaus = await fetch("/Api/api.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ posti: "tyyppilista" })
            });

            if (!vastaus.ok) {
                throw new Error(`API-virhe: ${vastaus.status}`);
            }
            const korimallit = await vastaus.json();

            korimallit.forEach(element => {
                const optio = document.createElement("option");
                optio.textContent = element.laji;
                optio.value = element.AjoneuvolajiID;
                koriSelect.appendChild(optio);
            });
        } catch (error) {
            const virhe = document.createElement("option");
            virhe.textContent = "Virhe korimallien haussa " + error;
            virhe.value = "";
            koriSelect.appendChild(virhe);
        }
    }

    async function mallihaku() {
        if (mallilabel) {
            mallilabel.style.color = "black";
        }

        const placeholder = malliSelect.querySelector('option[value=""]');
        malliSelect.replaceChildren();
        if (placeholder) {
            malliSelect.appendChild(placeholder);
        }

        try {
            const vastaus = await fetch("/Api/api.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    posti: "mallilista",
                    merkkiID: merkkiSelect.value
                })
            });

            if (!vastaus.ok) {
                throw new Error(`API-virhe: ${vastaus.status}`);
            }
            const mallit = await vastaus.json();

            mallit.forEach(element => {
                const optio = document.createElement("option");
                optio.textContent = element.malli;
                optio.value = element.malliID;
                malliSelect.appendChild(optio);
            });

            if (mallit.length === 1) {
                malliSelect.value = mallit[0].malliID;
                malliSelect.dispatchEvent(new Event("change"));
            }
        } catch (error) {
            const virhe = document.createElement("option");
            virhe.textContent = "Virhe mallien haussa " + error;
            virhe.value = "";
            malliSelect.appendChild(virhe);
        }
    }
}