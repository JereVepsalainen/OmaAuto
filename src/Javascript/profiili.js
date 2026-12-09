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