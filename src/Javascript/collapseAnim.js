export function colaAnim() {
    const button = document.querySelector(".collapsing");
    const Tdiv = document.querySelector(".sisalto");

    if (!button || !Tdiv) {
        return;
    }

    button.addEventListener("click", function () {
        if (!Tdiv.classList.contains("container-open")) {
            Tdiv.classList.add("container-open");
            Tdiv.classList.remove("container-close");
        }
        else {
            Tdiv.classList.remove("container-open");
            Tdiv.classList.add("container-close");
        }
    });

}