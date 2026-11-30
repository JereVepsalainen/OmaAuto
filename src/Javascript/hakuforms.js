export function hakukentta() {
    let siivoaAutot = null
    let siivoaHintaLiukusaadin = null

    function slideminH() {
        const minHinta = document.getElementById("hinta-min")
        const maxHinta = document.getElementById("hinta-max")
        const minHnum = document.getElementById("hinta-min-num")
        const minHtooltip = document.getElementById("min-h-tooltip")

        if (!minHinta || !maxHinta || !minHnum || !minHtooltip) { return }

        const minGap = 0
        let gap = parseInt(maxHinta.value) - parseInt(minHinta.value)
        if (gap <= minGap) {
            minHinta.value = parseInt(maxHinta.value) - minGap
        }
        minHtooltip.textContent = minHinta.value + " €"
        minHnum.value = minHinta.value
    }

    function slidemaxH() {
        const minHinta = document.getElementById("hinta-min")
        const maxHinta = document.getElementById("hinta-max")
        const maxHnum = document.getElementById("hinta-max-num")
        const maxHtooltip = document.getElementById("max-h-tooltip")

        if (!minHinta || !maxHinta || !maxHnum || !maxHtooltip) { return }

        const minGap = 0
        let gap = parseInt(maxHinta.value) - parseInt(minHinta.value)
        if (gap <= minGap) {
            maxHinta.value = parseInt(minHinta.value) + minGap
        }
        maxHtooltip.textContent = maxHinta.value + " €"
        maxHnum.value = maxHinta.value
    }
}