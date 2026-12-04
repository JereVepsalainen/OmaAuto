<script setup lang="js">
import { onBeforeUnmount, onMounted, ref } from 'vue'
const emit = defineEmits(['etusivu'])

</script>
<template>
<div class="tausta bg-gray-100 h-auto lg:w-[60%] m-auto rounded-3xl p-1 border-3 border-gray-300 mt-6 mb-6">
    
    <div class="flex w-[95%] flex-wrap m-auto">
        
            <div class="kuva aspect-4/2 xl:w-[58%] w-[100%] bg-white bg-cover bg-center rounded-xl border-5 border-gray-400 border-line flex items-center justify-center relative" id="kuvaPaikka">
                
                
            </div>
            <div class="min-w-0 flex-grow rounded-xl border border-slate-200 bg-white p-4 shadow-sm xl:ml-3 max-xl:mt-2">
                <label for="lisatieto" class="mb-2 block text-sm font-semibold text-slate-700">Lisätieto</label>
                <textarea
                    readonly
                    @input="merkkiMuutettu"
                    maxlength="255"
                    id="lisatieto"
                    name="lisatieto"
                    placeholder="Auton lisätiedot..."
                    class="min-h-64 w-full resize-none rounded-lg border border-slate-300 bg-slate-50 p-3 text-base text-slate-800 placeholder:text-slate-400 transition-colors focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-blue-100"
                ></textarea>
                
            </div>

            <!--Pieni esitys-->
            <div class="bg-amber-200 mt-4 border-10 border-double border-amber-500 shadow-xl w-full h-20 rounded-xl grid grid-cols-4">
                <p class="text-center text-white text-xl">Mittari</p>
                <h2>Moottoritilavuus</h2>
                <h2>Vuosimalli</h2>
                <h2>Vaihteisto</h2>
            </div>
            <!--tiedot-->
            <div class="tiedot border border-slate-200 bg-neutral-50 p-4 shadow-sm xl:w-[100%] max-xl:w-[100%] m-auto h-auto rounded-xl p-1 mt-4 grid grid-cols-2 gap-4">
                <h2>Tiedot</h2>
                <div class="vasen row-start-2 bg-mauve-200 shadow-lg/20 w-full rounded-3xl hover:scale-101 duration-300 p-2">

                    <h2 class="">Ajoneuvo: </h2>
                    <h2 class="">Korimalli: </h2>
                    <h2>Kunto:</h2>
                    <h2>Vuosimalli:</h2>
                    <h2>Väri</h2>


                </div>
                <div class="oikea row-start-2 bg-mauve-200 shadow-lg/20 w-full rounded-3xl hover:scale-101 duration-300 p-2">
                    <h2>Hinta:</h2>
                    <h2>Maakunta:</h2>
                    <h2>Omistaja:</h2>
                    <h2>Sähköposti:</h2>
                    <h2>Osoite:</h2>
                </div>
            </div>

            <!--tekniset tiedot-->
            <div class="tiedot border border-slate-200 bg-neutral-50 p-4 shadow-sm xl:w-[100%] max-xl:w-[100%] m-auto h-auto rounded-xl p-1 mt-4 xl:grid grid-cols-2 gap-4">
                <h2>Tekniset tiedot</h2>

                <div class="vasen row-start-2 bg-mauve-200 shadow-lg/20 w-full rounded-3xl hover:scale-101 duration-300 p-2">
                    <h2>Mittarilukema(km):</h2>
                    <h2>moottoritilavuus(L):</h2>
                    <h2>Viimeisin huolto:</h2>
                </div>


                <div class="oikea row-start-2 bg-mauve-200 shadow-lg/20 w-full rounded-3xl hover:scale-101 duration-300 p-2 max-xl:mt-3">
                    <h2>Vetotapa:</h2>
                    <h2>Vaihteisto:</h2>
                    <h2>Julkaisupäivä:</h2>
                </div>

                
            </div>
        </div>



</div>

</template>