<script setup lang="js">
import { ref } from 'vue'
const emit = defineEmits(['etusivu'])
import { faCircleDown } from '@fortawesome/free-solid-svg-icons'

//Muutetaan divin bg-kuva, annettuun auton kuvaan
const kuvakeNakyvissa = ref(true)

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

</script>

<template>

<button type="button" @click="emit('etusivu')" class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white min-w-full transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-100 hover:bg-indigo-500 mt-6">
      
     Siirry etusivulle
    </button>


    <div class="tausta bg-gray-100 h-dvh lg:w-[60%] m-auto rounded-3xl p-1 border-3 border-gray-300">
        <h1 class="text-center">kuva</h1>
        <form action="Myyajoneuvo.vue" method="post">
        <div class="flex w-[95%] flex-wrap m-auto">
        
            <div class="kuva aspect-4/2 xl:w-[58%] w-[100%] bg-white bg-cover bg-center rounded-xl border-6 border-gray-400 border-dashed flex items-center justify-center relative" id="kuvaPaikka">
                <font-awesome-icon v-if="kuvakeNakyvissa" :icon="faCircleDown"
                class="text-6xl"
                aria-hidden="true" />
                <input type="file" name="autokuva" id="kuva" @change="tiedostoValittu" class="aspect-4/2 w-full  border-3 border-black absolute opacity-0" accept="image/jpeg, image/png, image/jpg">
            </div>
            <div class="min-w-0 flex-grow rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:ml-3 max-xl:mt-2">
                <label for="lisatieto" class="mb-2 block text-sm font-semibold text-slate-700">Lisätieto*</label>
                <textarea
                    required
                    maxlength="255"
                    id="lisatieto"
                    name="lisatieto"
                    placeholder="Auton lisätiedot..."
                    class="min-h-64 w-full resize-none rounded-lg border border-slate-300 bg-slate-50 p-3 text-base text-slate-800 placeholder:text-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100"
                ></textarea>
            </div>
        </div>
        <div class="tiedot bg-yellow-200 w-[95%] m-auto h-auto rounded-xl p-1 mt-4 grid grid-cols-2">
            
            <!--Vasen puoli-->
            <div>
                <!--Merkki-->
                <label for="merkki" class="text-lg p-1" >Merkki:</label>
                <select name="merkki" id="merkit" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
                <option value="" disabled selected></option>
                </select>


                <!--Malli-->
                <label for="malli" id="mallilabel" class="text-lg p-1">Malli</label>
                <select name="malli" id="mallit" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value="" disabled selected></option>
                </select>


                <!--Korimalli-->
                <label for="korimalli" class="text-lg p-1">Korimalli</label>
                <select name="korimalli" id="korimalli" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value="" disabled selected></option>
                </select>
                
                <!--Vaihteisto-->
                <label for="vaihteisto" class="text-lg p-1">Vaihteisto</label>
                <select name="vaihteisto" id="vaihteisto" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value=""></option>
                    <option value="Automaatti">Automaatti</option>
                    <option value="Manuaali">Manuaali</option>
                </select>

                <!--Vetotapa-->
                <label for="veto" class="text-lg p-1">Vetotapa</label>
                <select name="vetotapa" id="veto" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
                    <option value="" disabled selected></option>
                    <option value="etuveto">Etuveto</option>
                    <option value="takaveto">Takaveto</option>
                    <option value="neliveto">Neliveto</option>
                </select>
            </div>

            <!--Oikea puoli-->

            <div>

                <!--Moottori tilavuus-->
                <label for="moottori-tilavuus" class="text-lg p-1">Moottori tilavuus(L)</label>
                <input type="number" name="moottori-tilavuus" id="moottori-tilavuus" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">


                <!--Mittarilukema-->
                <label for="mittari" class="text-lg p-1">Mittarilukema(km)</label>
                <input type="number" name="mittari" id="mittari" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl" step="500">

                <!--Hinta-->
                <label for="hinta" class="text-lg p-1">Hinta(€)</label>
                <input type="number" name="hinta" id="hinta" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl" step="50">
                
                <!--Vuosimalli-->
                <label for="vuosimalli" class="text-lg p-1">Vuosimalli</label>
                <input type="number" name="vuosimalli" id="vuosimalli" min="1886" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">

                <!--Väri-->
                <label for="vari" class="text-lg p-1">Väri</label>
                <select name="vari" id="vari" class="h-11 w-full border-gray-300 border-1 bg-sky-50 rounded-xl">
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
        <div class="bg-blue-300 w-[95%] m-auto h-auto rounded-xl p-1 mt-4">
            <h1>jaa</h1>
        </div>


        </form>
    </div>
</template>