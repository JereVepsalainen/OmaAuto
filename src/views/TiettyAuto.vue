<script setup lang="js">
import { onMounted } from 'vue'
import { initTiettyAuto } from '../Javascript/tiettyAuto.js'
import pfpImage from '../assets/elokuu.jpg'


const emit = defineEmits(['etusivu', 'viesti'])

function Kredir () {
    const kayttajaID = document.getElementById("KayttajaRed")?.dataset.kayttajaId
    if (!kayttajaID || !/^\d+$/.test(kayttajaID)) {
        console.error("Omistajan profiilia ei voi avata ilman kelvollista käyttäjä-ID:tä.")
        return
    }

    const params = new URLSearchParams({ kayttajaID })
    window.location.assign(`${window.location.pathname}?${params.toString()}${window.location.hash}`)
}

function lahetaViesti() {
    const autoid = new URLSearchParams(window.location.search).get('auto')
    emit("viesti", autoid)
}
onMounted(() => {
  initTiettyAuto()
})

</script>
<template>
<div class="tausta bg-gray-100 h-auto lg:w-[60%] m-auto rounded-3xl p-1 py-8 border-3 border-gray-300 mt-6 mb-6">
    
    <div class="flex w-[95%] flex-wrap m-auto">
        
            <img
                class="kuva aspect-4/2 xl:w-[58%] w-[100%] bg-white bg-cover bg-center rounded-xl border-5 border-gray-400 border-line flex items-center justify-center relative"
                id="kuvaPaikka"
                alt="Auton kuva"
            />
            <div class="min-w-0 flex-grow rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:ml-3 max-xl:mt-2">
                <label for="lisatieto" class="mb-2 block text-sm font-semibold text-slate-700">Lisätieto</label>
                <textarea
                    readonly
                    maxlength="255"
                    id="lisatieto"
                    name="lisatieto"
                    placeholder="Auton lisätiedot..."
                    class="min-h-64 w-full resize-none rounded-lg border border-slate-300 bg-slate-50 p-3 text-base text-slate-800 placeholder:text-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100"
                ></textarea>
                
            </div>

            <!--Pieni esitys-->
            <div class="bg-amber-200 mt-4 border-8 border-double border-amber-500 shadow-xl w-full h-20 rounded-xl grid grid-cols-4">
                <div class="flex m-auto gap-3">
                    <svg class="w-7 h-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M0 256a256 256 0 1 1 512 0 256 256 0 1 1 -512 0zm320 96c0-16.2-6-31.1-16-42.3l69.5-138.9c5.9-11.9 1.1-26.3-10.7-32.2s-26.3-1.1-32.2 10.7L261.1 288.2c-1.7-.1-3.4-.2-5.1-.2-35.3 0-64 28.7-64 64s28.7 64 64 64 64-28.7 64-64z"/></svg>
                    <p class=" text-white text-xl max-4xl:text-lg text-shadow-lg" id="ESmittari"
                    > Mittari</p>
                </div>
                
                <div class="flex m-auto gap-3">
                    <svg class="h-auto w-7" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M32 64C32 28.7 60.7 0 96 0L256 0c35.3 0 64 28.7 64 64l0 192 8 0c48.6 0 88 39.4 88 88l0 32c0 13.3 10.7 24 24 24s24-10.7 24-24l0-154c-27.6-7.1-48-32.2-48-62l0-59.5-25.8-28.3c-8.9-9.8-8.2-25 1.6-33.9s25-8.2 33.9 1.6l71.7 78.8c9.4 10.3 14.6 23.7 14.6 37.7L512 376c0 39.8-32.2 72-72 72s-72-32.2-72-72l0-32c0-22.1-17.9-40-40-40l-8 0 0 161.4c9.3 3.3 16 12.2 16 22.6 0 13.3-10.7 24-24 24L40 512c-13.3 0-24-10.7-24-24 0-10.5 6.7-19.3 16-22.6L32 64zM96 80l0 96c0 8.8 7.2 16 16 16l128 0c8.8 0 16-7.2 16-16l0-96c0-8.8-7.2-16-16-16L112 64c-8.8 0-16 7.2-16 16z"/></svg>
                    <p class=" text-white text-xl max-4xl:text-lg text-shadow-lg" id="ESmoottori"
                    > Moottoritilavuus</p>
                </div>
                
                <div class="flex m-auto gap-3">
                    <svg class="h-auto w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><path d="M128 0C110.3 0 96 14.3 96 32l0 32-32 0C28.7 64 0 92.7 0 128l0 48 448 0 0-48c0-35.3-28.7-64-64-64l-32 0 0-32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 32-128 0 0-32c0-17.7-14.3-32-32-32zM0 224L0 416c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-192-448 0z"/></svg>
                    <p class=" text-white text-xl max-4xl:text-lg text-shadow-lg" id="ESvuosi"
                    > Vuosimalli</p>
                </div>
                
                <div class="flex m-auto gap-3">
                    <svg class="h-auto w-8" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path d="M147 106.7l-29.8 85.3 122.9 0 0-96-77.9 0c-6.8 0-12.9 4.3-15.1 10.7zM48.6 193.9L86.5 85.6C97.8 53.5 128.1 32 162.1 32L360 32c25.2 0 48.9 11.9 64 32l96.2 128.3C587.1 196.5 640 252.1 640 320l0 16c0 35.3-28.7 64-64 64l-16.4 0c-4 44.9-41.7 80-87.6 80s-83.6-35.1-87.6-80l-144.7 0c-4 44.9-41.7 80-87.6 80s-83.6-35.1-87.6-80l-.4 0c-35.3 0-64-28.7-64-64l0-80c0-30.1 20.7-55.3 48.6-62.1zM440 192l-67.2-89.6c-3-4-7.8-6.4-12.8-6.4l-72 0 0 96 152 0zM152 432a40 40 0 1 0 0-80 40 40 0 1 0 0 80zm360-40a40 40 0 1 0 -80 0 40 40 0 1 0 80 0z"/></svg>
                    <p class=" text-white text-xl max-4xl:text-lg text-shadow-lg" id="ESvaihde"
                    > Vaihteisto</p>
                </div>
                
            </div>
            <!--tiedot-->
            <div class="tiedot border border-slate-200 bg-neutral-50 p-4 shadow-sm xl:w-[100%] max-xl:w-[100%] m-auto h-auto rounded-xl p-1 mt-4 grid grid-cols-2 gap-4">
                <h2>Tiedot</h2>
                <div class="vasen row-start-2 bg-slate-200 border-2 border-mauve-300 shadow-lg/20 w-full rounded-xl hover:scale-101 duration-300 p-2">

                    <h2 class="max-sm:text-base!" id="ajoneuvo">Ajoneuvo: </h2>
                    <h2 class="max-sm:text-base!" id="korimalli">Korimalli: </h2>
                    <h2 class="max-sm:text-base!" id="kunto">Kunto:</h2>
                    <h2 class="max-sm:text-base!" id="vuosimalli">Vuosimalli:</h2>
                    <h2 class="max-sm:text-base!" id="vari">Väri</h2>


                </div>
                <div class="oikea row-start-2 bg-slate-200 border-2 border-mauve-300 shadow-lg/20 w-full rounded-xl hover:scale-101 duration-300 p-2">
                    <h2 class="max-sm:text-base!" id="hinta">Hinta:</h2>
                    <h2 class="max-sm:text-base!" id="maakunta">Maakunta:</h2>
                    <h2 class="max-sm:text-base!" id="omistaja">Omistaja:</h2>
                    <h2 class="max-sm:text-base!" id="sahkoposti">Sähköposti:</h2>
                    <h2 class="max-sm:text-base!" id="osoite">Osoite:</h2>
                </div>
            </div>

            <!--tekniset tiedot-->
            <div class="tiedot border border-slate-200 bg-neutral-50 p-4 shadow-sm xl:w-[100%] max-xl:w-[100%] m-auto h-auto rounded-xl p-1 mt-4 xl:grid grid-cols-2 gap-4">
                <h2>Tekniset tiedot</h2>

                <div class="vasen row-start-2 bg-slate-200 border-2 border-mauve-300 shadow-lg/20 w-full rounded-xl hover:scale-101 duration-300 p-2">
                    <h2 class="max-2xl:text-base!" id="mittari">Mittarilukema(km):</h2>
                    <h2 class="max-2xl:text-base!" id="moottori">moottoritilavuus(L):</h2>
                    <h2 class="max-2xl:text-base!" id="huolto">Viimeisin huolto:</h2>
                </div>


                <div class="oikea row-start-2 bg-slate-200 border-2 border-mauve-300 shadow-lg/20 w-full rounded-xl hover:scale-101 duration-300 p-2 max-xl:mt-3">
                    <h2 class="max-2xl:text-base!" id="veto">Vetotapa:</h2>
                    <h2 class="max-2xl:text-base!" id="vaihde">Vaihteisto:</h2>
                    <h2 class="max-2xl:text-base!" id="julk">Julkaisupäivä:</h2>
                </div>

                
            </div>
        </div>



</div>

<div class="omistaja tausta bg-blue-500 h-auto lg:w-[60%] m-auto rounded-xl p-1 py-8 border-3 border-gray-300 mt-6 mb-6 grid grid-cols-3">
    <button type="button" id="KayttajaRed" @click="Kredir" class="ml-10 col-span-2">
    <div class=" flex gap-8 ">
        <img :src="pfpImage" alt="Testiprofiilikuva" class="h-24 w-24 rounded-full object-cover">
        <div class="my-auto">
            
            <p class="text-white text-xl" id="nimi">Nimi: </p>
            <p class="text-white text-xl" id="ala-sahkoposti">Sähköposti: </p>
            
        </div>
    </div>
    </button>
    <div class=" w-full h-full">
        <div class="flex justify-end mr-8 mt-6">
            <button 
            @click="lahetaViesti" class="text-white text-2xl border-3 border-gray-700 bg-rose-400 transition-colors duration-300 ease-in-out hover:bg-rose-800 hover:border-dashed p-2 px-5 rounded-full">Lähetä viesti</button>
        </div>
    </div>
</div>

</template>