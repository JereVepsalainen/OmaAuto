<script setup lang="js">
import { onBeforeUnmount, onMounted, ref } from 'vue'
const emit = defineEmits(['etusivu'])
import { faCircleDown } from '@fortawesome/free-solid-svg-icons'
import { initAutohaku } from '../Javascript/autot.js'
import { AutonMuokkausTiedot } from '../Javascript/autot.js'
import { muokkaus } from '../Javascript/autot.js';

const props = defineProps({
    autoId: {
        type: String,
        default: '',
    },
})

const latausViesti = ref('')

async function nappi(event) {
    latausViesti.value = 'Lisätään autoa...'
    const form = event.currentTarget
    if (!(form instanceof HTMLFormElement)) {
        latausViesti.value = 'Lomaketta ei löytynyt.'
        return
    }
    const formData = new FormData(form)

    if (muokkaus === true) {
        alert("hei")
        try {
            let kuvaLink = formData.get("NakmatonKuvaUrl")
            const params = new URLSearchParams(window.location.search);
            const autoID = params.get("muokkaa")

            if (formData.get("autokuva") == "") {
                const uploadResponse = await fetch('/upload', {
                    method: 'POST',
                    body: formData,
                })

                const uploadData = await uploadResponse.json()

                if (!uploadResponse.ok) {
                    throw new Error(uploadData.error || 'Kuvan lataus epäonnistui')
                }
                kuvaLink = uploadData.imageUrl
            }

            const UpdateAuto = await fetch("/Api/api.php", {
                method: "PUT",
                credentials: 'include',
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    autoid: autoID,
                    muokkaus: "automuokkaus",
                    tyyppi: formData.get('tyyppi'),
                    merkki: formData.get('merkki'),
                    malli: formData.get('malli'),
                    vuosimalli: formData.get('vuosimalli'),
                    hinta: formData.get('hinta'),
                    osoite: formData.get('osoite'),
                    kunto: formData.get('kunto'),
                    vimhuolto: formData.get('vimhuolto'),
                    moottoritilavuus: formData.get('moottoritilavuus'),
                    mittarilukema: formData.get('mittarilukema'),
                    vetotapa: formData.get('vetotapa'),
                    vari: formData.get('vari'),
                    lisatieto: formData.get('lisatieto'),
                    vaihteisto: formData.get('vaihteisto'),
                    maakunta: formData.get('maakunta'),
                    kuvanimi: kuvaLink
                })
            });

            const data = await UpdateAuto.json();

            //virheen ilmoitus
            if (!UpdateAuto.ok) {
                throw new Error(data.message || `API-virhe: ${UpdateAuto.status}`);
            }

            latausViesti.value = data.message
            event.currentTarget.reset()
            kuvakeNakyvissa.value = true
            merkkimaara.value = 0
            const kuvapaikka = document.getElementById("kuvaPaikka")
            if (kuvapaikka) kuvapaikka.style.backgroundImage = ''
        } catch (error) {
            console.error("Auton muokkaaminen epäonnistui:", error)
            latausViesti.value = error instanceof Error
                ? error.message
                : "Autoa ei voitu muokata"
        }
        
    }

    else {
        try {
            const uploadResponse = await fetch('/upload', {
                method: 'POST',
                body: formData,
            })

            const uploadData = await uploadResponse.json()

            if (!uploadResponse.ok) {
                throw new Error(uploadData.error || 'Kuvan lataus epäonnistui')
            }

            const apivastaus = await fetch("/Api/api.php", {
                method: "POST",
                credentials: 'include',
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    posti: "autolisa",
                    tyyppi: formData.get('tyyppi'),
                    merkki: formData.get('merkki'),
                    malli: formData.get('malli'),
                    vuosimalli: formData.get('vuosimalli'),
                    hinta: formData.get('hinta'),
                    osoite: formData.get('osoite'),
                    kunto: formData.get('kunto'),
                    vimhuolto: formData.get('vimhuolto'),
                    moottoritilavuus: formData.get('moottoritilavuus'),
                    mittarilukema: formData.get('mittarilukema'),
                    vetotapa: formData.get('vetotapa'),
                    vari: formData.get('vari'),
                    lisatieto: formData.get('lisatieto'),
                    vaihteisto: formData.get('vaihteisto'),
                    maakunta: formData.get('maakunta'),
                    kuvanimi: uploadData.imageUrl
                })
            });

            const data = await apivastaus.json();

            //virheen ilmoitus
            if (!apivastaus.ok) {
                throw new Error(data.message || `API-virhe: ${apivastaus.status}`);
            }

            latausViesti.value = data.message
            event.currentTarget.reset()
            kuvakeNakyvissa.value = true
            merkkimaara.value = 0
            const kuvapaikka = document.getElementById("kuvaPaikka")
            if (kuvapaikka) kuvapaikka.style.backgroundImage = ''
        } catch (error) {
            console.error("Auton lisääminen epäonnistui:", error)
            latausViesti.value = error instanceof Error
                ? error.message
                : "Autoa ei voitu lisätä"
        }

        latausViesti.value = data.message
        form.reset()
        kuvakeNakyvissa.value = true
        merkkimaara.value = 0
        const kuvapaikka = document.getElementById("kuvaPaikka")
        if (kuvapaikka) kuvapaikka.style.backgroundImage = ''
    } catch (error) {
        console.error("Auton lisääminen epäonnistui:", error)
        latausViesti.value = error instanceof Error
            ? error.message
            : "Autoa ei voitu lisätä"
    }
    
}


//===================================
//Sivuston ulkonäön toimintoja varten
//===================================


//Muutetaan divin bg-kuva, annettuun auton kuvaan
const kuvakeNakyvissa = ref(true)
let siivoaAutohaku = null

onMounted(() => {
    siivoaAutohaku = initAutohaku(async (haeMallit) => {
        if (!props.autoId) return

        try {
            await AutonMuokkausTiedot(props.autoId, haeMallit)
        } catch (error) {
            console.error("Auton tietojen lataaminen muokkausta varten epäonnistui:", error)
            latausViesti.value = error instanceof Error
                ? error.message
                : "Auton tietojen lataaminen epäonnistui."
        }
    })
})

onBeforeUnmount(() => {
    if (siivoaAutohaku) {
        siivoaAutohaku()
    }
})

function tiedostoValittu(event) {
    const tiedosto = event.target.files?.[0]
    if (!tiedosto) return

    const kuvapaikka = document.getElementById("kuvaPaikka")
    if (!kuvapaikka) return

    kuvapaikka.style.backgroundImage = `url("${URL.createObjectURL(tiedosto)}")`
    kuvapaikka.style.backgroundSize = "cover"
    kuvapaikka.style.backgroundPosition = "center"
    kuvakeNakyvissa.value = false
}
const merkkimaara = ref(0)

function merkkiMuutettu(event) {
    merkkimaara.value = event.target.value.length
}

//=================================
</script>

<template>




    <div class="tausta bg-gray-100 h-auto lg:w-[60%] m-auto rounded-3xl p-1 border-3 border-gray-300 mt-6 mb-6">
        <h1 class="text-center">Auton lisäys</h1>
        <div class="flex flex-col items-center mb-5">
            <p v-if="latausViesti" role="status" class=" mb-3 w-[95%] rounded-lg border border-blue-200 bg-blue-500 px-4 py-3 text-center text-slate-800 xl:w-[75%]">
                {{ latausViesti }} 
            </p>
        </div>
        <form action="/upload"
            method="post"
            enctype="multipart/form-data" 
            id="formi" 
            :data-auto-id="props.autoId || undefined"
            @submit.prevent="nappi">

            <input type="hidden" name="NakmatonKuvaUrl" id="NakmatonKuvaUrl">
            
        <div class="flex w-[95%] flex-wrap m-auto">
        
            <div class="kuva aspect-4/2 xl:w-[58%] w-[100%] bg-white bg-cover bg-center rounded-xl border-6 border-gray-400 border-dashed flex items-center justify-center relative" id="kuvaPaikka">
                <font-awesome-icon v-if="kuvakeNakyvissa" :icon="faCircleDown"
                class="text-6xl"
                aria-hidden="true" />
                <input type="file" name="autokuva" required id="kuva" @change="tiedostoValittu" class="aspect-4/2 w-full  border-3 border-black absolute opacity-0" accept="image/jpeg, image/png, image/jpg">
            </div>
            <div class="min-w-0 flex-grow rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:ml-3 max-xl:mt-2">
                <label for="lisatieto" class="mb-2 block text-sm font-semibold text-slate-700">Lisätieto*</label>
                <textarea
                    required
                    @input="merkkiMuutettu"
                    maxlength="255"
                    id="lisatieto"
                    name="lisatieto"
                    placeholder="Auton lisätiedot..."
                    class="min-h-64 w-full resize-none rounded-lg border border-slate-300 bg-slate-50 p-3 text-base text-slate-800 placeholder:text-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100"
                ></textarea>
                <p class="text-right text-gray-300">{{ merkkimaara }}/255</p>
            </div>
        </div>
        <div class="tiedot border border-slate-200 bg-neutral-50 p-4 shadow-sm xl:w-[75%] max-xl:w-[95%] m-auto h-auto rounded-xl p-1 mt-4 grid grid-cols-2">
            
            <!--Vasen puoli-->
            <div class="border-r-6 border-r-blue-500 ">
                <!--Merkki-->
                <label for="merkki" class="text-lg p-1" >Merkki*</label><br>
                <select name="merkki" required id="merkit" class="h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">
                <option value="" disabled selected></option>
                </select>
                <br>

                <!--Malli-->
                <label for="malli" id="mallilabel" class="text-lg p-1">Malli</label><br>
                <select name="malli" id="mallit" class="h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value="" disabled selected></option>
                </select>
                <br>

                <!--Korimalli-->
                <label for="tyyppi" class="text-lg p-1">Korimalli*</label><br>
                <select name="tyyppi" required id="korimalli" class="h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value="" disabled selected></option>
                </select>
                <br>
                
                <!--Vaihteisto-->
                <label for="vaihteisto" class="text-lg p-1">Vaihteisto*</label><br>
                <select name="vaihteisto" required id="vaihteisto" class="h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value=""></option>
                    <option value="Automaatti">Automaatti</option>
                    <option value="Manuaali">Manuaali</option>
                </select>
                <br>

                <!--Vetotapa-->
                <label for="veto" class="text-lg p-1">Vetotapa*</label><br>
                <select name="vetotapa" required id="veto" class="h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value="" disabled selected></option>
                    <option value="etuveto">Etuveto</option>
                    <option value="takaveto">Takaveto</option>
                    <option value="neliveto">Neliveto</option>
                </select>
            </div>

            <!--Oikea puoli-->

            <div class="border-l-6 border-l-blue-500/75 ">
                

                <!--Moottori tilavuus-->
                <label for="moottoritilavuus" class="text-lg p-1 ml-[25%] max-2xl:ml-[10%]">Moottori tilavuus(L)*</label><br>
                <input type="number" required name="moottoritilavuus" id="moottori-tilavuus" class="ml-auto block h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">


                <!--Mittarilukema-->
                <label for="mittarilukema" class="text-lg p-1 ml-[25%] max-2xl:ml-[10%]">Mittarilukema(km)*</label><br>
                <input type="number" required name="mittarilukema" id="mittari" class="ml-auto block h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl" step="500">


                <!--Hinta-->
                <label for="hinta" class="text-lg p-1 ml-[25%] max-2xl:ml-[10%]">Hinta(€)*</label><br>
                <input type="number" required name="hinta" id="hinta" max="9999999999" min="0" class="ml-auto block h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl" step="50">


                <!--Vuosimalli-->
                <label for="vuosimalli" class="text-lg p-1 ml-[25%] max-2xl:ml-[10%]">Vuosimalli*</label><br>
                <input type="number" required name="vuosimalli" id="vuosimalli" min="1886" class="ml-auto block h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">


                <!--Väri-->
                <label for="vari" class="text-lg p-1 ml-[25%] max-2xl:ml-[10%]">Väri*</label><br>
                <select name="vari" required id="vari" class="ml-auto block h-11 w-[75%] max-2xl:w-[90%] border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value="" disabled selected data-color="transparent"></option>
                    <option value="valkoinen" data-color="#ffffff">Valkoinen</option>
                    <option value="musta" data-color="#111111">Musta</option>
                    <option value="harmaa" data-color="#808080">Harmaa</option>
                    <option value="hopea" data-color="#c0c0c0">Hopea</option>
                    <option value="sininen" data-color="#1d4ed8">Sininen</option>
                    <option value="punainen" data-color="#dc2626">Punainen</option>
                    <option value="vihrea" data-color="#16a34a">Vihreä</option>
                    <option value="keltainen" data-color="#FFFF00">Keltainen</option>
                </select>

            </div>
        </div>
        <div class="border border-slate-200 bg-blue-500 p-4 shadow-xl/30 xl:w-[75%] max-xl:w-[95%] m-auto h-auto rounded-xl mt-4">
            

            <!--Kunto-->
            <label for="kunto" class="text-lg p-1">Kunto*</label>
            <select name="kunto" required id="kunto" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
                <option value="" disabled selected></option>
                <option value="Erinomainen">Erinomainen</option>
                <option value="Hyvä">Hyvä</option>
                <option value="Kohtalainen">Kohtalainen</option>
                <option value="Vakava">Vakava</option>
            </select>

            <!--Viimeisin huolto-->
            <label for="vimhuolto" class="text-lg p-1">Viimeisin huolto</label>
            <input type="date" id="vimhuolto" name="vimhuolto" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">

            <!--Maakunta-->
            <label for="maakunta" class="text-lg p-1">Maakunta*</label>
            <select name="maakunta" required id="maakunta" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
                <option value="" disabled selected></option>
                <option value="ahvenanmaa">Ahvenanmaa</option>
                <option value="etela-karjala">Etelä-Karjala</option>
                <option value="etela-pohjanmaa">Etelä-Pohjanmaa</option>
                <option value="etela-savo">Etelä-Savo</option>
                <option value="kainuu">Kainuu</option>
                <option value="kanta-hame">Kanta-Häme</option>
                <option value="keski-pohjanmaa">Keski-Pohjanmaa</option>
                <option value="keski-suomi">Keski-Suomi</option>
                <option value="kymenlaakso">Kymenlaakso</option>
                <option value="lappi">Lappi</option>
                <option value="pirkanmaa">Pirkanmaa</option>
                <option value="pohjanmaa">Pohjanmaa</option>
                <option value="pohjois-karjala">Pohjois-Karjala</option>
                <option value="pohjois-pohjanmaa">Pohjois-Pohjanmaa</option>
                <option value="pohjois-savo">Pohjois-Savo</option>
                <option value="paijat-hame">Päijät-Häme</option>
                <option value="satakunta">Satakunta</option>
                <option value="uusimaa">Uusimaa</option>
                <option value="varsinais-suomi">Varsinais-Suomi</option>
            </select>

            <!--Osoite-->
            <label for="osoite" class="text-lg p-1">Osoite</label>
            <input type="text" id="osoite" name="osoite" maxlength="100" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
        </div>
        
        <button type="submit" id="LahetysNappi" class="bg-white hover:bg-blue-500 hover:text-white border-blue-500 border-5 p-3 xl:w-[75%] max-xl:w-[95%] xl:ml-[12.5%] max-xl:ml-[2.5%] rounded-2xl text-2xl mt-12 hover:scale-102 duration-75 max-xl:bg-blue-500 max-xl:text-white"
        >Lisää auto</button>
        <br><br>
        

        
        </form>
    </div>
</template>