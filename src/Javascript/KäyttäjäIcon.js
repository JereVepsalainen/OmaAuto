export async function Kayttajankuvanhaku(targetId = "kayttajaNappi") {
    const kayttajatietoVastaus = await fetch("/Api/api.php?haku=kayttajatieto");

    if (!kayttajatietoVastaus.ok) {
        throw new Error(`Käyttäjätietojen haku epäonnistui: ${kayttajatietoVastaus.status}`);
    }

    const kayttajatiedot = await kayttajatietoVastaus.json();
    const tiedot = kayttajatiedot[0];

    if (!tiedot) {
        return false;
    }

    const nimet = document.querySelectorAll(".OmaKNimi");
    const nappi = document.getElementById(targetId);

    nimet.forEach(nimi => {
        nimi.textContent += `${tiedot.etunimi ?? ""} ${tiedot.sukunimi ?? ""}`.trim();
    });

    if (nappi && tiedot.pfp) {
        nappi.style.backgroundImage = `url("${tiedot.pfp}")`;
        nappi.style.backgroundSize = "cover";
        nappi.style.backgroundPosition = "center";
        nappi.style.backgroundRepeat = "no-repeat";
    }

    return true;
}

export async function TiettyKayPfp() {

}