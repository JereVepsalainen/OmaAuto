export async function Kayttajankuvanhaku() {
    const kayttajatietoVastaus = await fetch("/Api/api.php?haku=kayttajatieto");

    if (!kayttajatietoVastaus.ok) {
        throw new Error(`Käyttäjätietojen haku epäonnistui: ${kayttajatietoVastaus.status}`);
    }

    const kayttajatiedot = await kayttajatietoVastaus.json();
    const tiedot = kayttajatiedot[0];

    if (!tiedot?.pfp) {
        return false;
    }

    const nappi = document.getElementById("kayttajaNappi");

    if (!nappi) {
        return false;
    }

    nappi.style.backgroundImage = `url("${tiedot.pfp}")`;
    nappi.style.backgroundSize = "cover";
    nappi.style.backgroundPosition = "center";
    nappi.style.backgroundRepeat = "no-repeat";

    return true;
}