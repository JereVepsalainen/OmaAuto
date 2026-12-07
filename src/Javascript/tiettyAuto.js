export function initAutot() {

    const siivoaHaku = initAutohaku();

    async function naytaautot(params = new URLSearchParams(window.location.search)) {
        params.set("haku", "autotieto");

        const autovastaus = await fetch(`/Api/api.php?${params.toString()}`);

        if (!autovastaus.ok) {
            throw new Error(`API-virhe: ${autovastaus.status}`);
        }

        const auto = await autovastaus.json();

        for (const info of auto) {
        
        }
    }
}


