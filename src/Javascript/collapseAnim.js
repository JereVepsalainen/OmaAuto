export function colaAnim() {
    const button = document.querySelector(".collapsing");

    button.addEventListener("click", function () {
        const Tdiv = document.querySelector(".sisalto");
        if (Tdiv.style.display != "block") {
            Tdiv.style.display = "block";
            Tdiv.style.transform = scaleY(2);
        }
        else {
            Tdiv.style.display = "none";
            Tdiv.style.transform = scaleY(1);
        }
    });

}