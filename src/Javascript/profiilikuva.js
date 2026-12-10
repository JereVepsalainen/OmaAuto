export async function kuvaNaytto(kuvaELe, teemEle, tapa) {

    const kuvaElementti = document.getElementById(kuvaELe)

    const teemaElementti = document.getElementById(teemEle)

    if (!kuvaElementti) return false
    if (!teemaElementti) return false

    if (tapa === 'toinen') {
        let params = new URLSearchParams(document.location.search)
        tapa = params.get("kayttajaID")
    }

    if (!tapa) return false

    const params = new URLSearchParams({
        haku: "kayttajanKuvat",
        tapa
    })

    const kuvavastaus = await fetch(`/Api/api.php?${params.toString()}`, {
        credentials: "include"
    });


    if (!kuvavastaus.ok) {
        throw new Error(`API-virhe: ${kuvavastaus.status}`);
    }
    const kuvat = await kuvavastaus.json();

    for (const kuva of kuvat) {
        if (kuva.pfp) {
            kuvaElementti.src = kuva.pfp
        }

        if (kuva.teema) {
            teemaElementti.style.backgroundImage = `url("${kuva.teema}")`
        }
    }
    return true
}