<script setup lang="js">
import { onMounted, ref } from 'vue'
import { faCircleDown } from '@fortawesome/free-solid-svg-icons'
import { naytaKuvanEsikatselu } from '../Javascript/profiili.js'
import { poistaKuva } from '../Javascript/profiili.js'
import { poistaPop } from '../Javascript/profiili.js'
import { naytaPop } from '../Javascript/profiili.js'
import { muutanakyma } from '../Javascript/profiili.js'
import { autojenNaytto } from '../Javascript/profiili.js'
import { kuvientallennus } from '../Javascript/profiili.js'
import { salasanaVaihto } from '../Javascript/profiili.js'
import { TietojenMuutto } from '../Javascript/profiili.js'
import { kuvaNaytto } from '../Javascript/profiilikuva.js'
import { titteliHaku } from '../Javascript/profiili.js'
import ratingStarsUrl from '../assets/rating-stars-row.png'
import {Kayttajankuvanhaku} from '../Javascript/KäyttäjäIcon.js'

const kuvakeNakyvissa = ref(true)
const rating = ref(1)

function profiiliYla() {
    kuvaNaytto('profiilikuva', 'profiiliTausta', 'oma')
}

function tiedostoValittu(event) {
    if (naytaKuvanEsikatselu(event, 'kuvaPaikka')) {
        kuvakeNakyvissa.value = false
    }
}

function taustavalittu(event) {
    naytaKuvanEsikatselu(event, 'tausta')
}

function taustaPoisto() {
    poistaKuva('taustakuva', 'tausta')
}

function profiiliPoisto() {
    if (poistaKuva('kuva', 'kuvaPaikka')) {
        kuvakeNakyvissa.value = true
    }
}

//===
//Salasanan vaihto
//===
function poistaPopup() {
    poistaPop()
}

function naytaSalasanaMuutto() {
    naytaPop()
}

async function SalasanaVaihto(event) {
    try {
        await salasanaVaihto(event.currentTarget)
    } catch (error) {
        console.error(error)
    }
}
//===

//===
//tietojen vaihto
//===
async function Tietojenmuutto(event) {
    try {
        await TietojenMuutto(event.currentTarget)
    } catch (error) {
        console.error(error)
    }
}

function changeView(event) {
    muutanakyma(event)
}

function naytaAutot(event) {
    autojenNaytto(event).catch(error => {
        console.error(error)
        const paikka = document.getElementById("autojenPaikka")
        if (paikka) {
            paikka.replaceChildren()
            const ilmoitus = document.createElement("p")
            ilmoitus.className = "text-center text-xl text-red-600 p-5"
            ilmoitus.textContent = `Autojen haku epäonnistui: ${error.message}`
            paikka.appendChild(ilmoitus)
        }
    })
}

function titteliHakua() {
    titteliHaku().catch(error => {
        console.error(error)
    })
}

function omaKPfp() {
    Kayttajankuvanhaku('profiiliKayttajaNappi').catch(error => {
        console.error('Käyttäjäkuvan lataaminen epäonnistui:', error)
    })
}

onMounted(() => {
    naytaAutot()
    profiiliYla()
    titteliHakua()
    omaKPfp()
})

</script>

<template>
<div>
    <div id="profiiliTausta" class="rakenne bg-gray-200 rounded-2xl shadow-xl 2xl:w-[70%] h-auto m-auto p-8 mt-4 bg-cover bg-center bg-no-repeat">

        <div class="relative flex items-start gap-8">
            <img src="/src/assets/kesakuu.jpg" alt="profiilikuva" class="h-48 w-48 rounded-full object-cover shadow-xl/20" id="profiilikuva">
            
            <div class="my-auto bg-white/30 backdrop-blur-md p-3 rounded-xl px-6">
                <p id="nimi" class="text-black text-4xl font-bold text-shadow-lg/20 max-sm:text-xl">Nimi</p>
                <p id="sahkoposti" class="sahkoposti text-gray-800 text-lg max-sm:text-sm">Sähköposti</p>
            </div>

            <p id="rooli" class="absolute top-0 right-0 text-right select-none text-lg bg-white/30 backdrop-blur-md p-1 px-4 rounded-xl">rooli</p>
        </div>
    </div>

    <div class="rakenne bg-gray-200 rounded-2xl shadow-xl 2xl:w-[70%] h-auto m-auto p-4 mt-4 lg:flex gap-4">

        <!--Vasen navigaatio seinä-->
        <div class="bg-white lg:w-[20%] rounded-xl max-lg:border-2 max-lg:border-gray-400 lg:h-60 max-lg:h-20 shadow-lg max-lg:flex mb-5 sticky top-8">
            <button class="w-[90%] h-12 rounded-xl mt-4 lg:ml-3 bg-gray-200 hover:bg-gray-400 active:bg-black transition-color duration-300 hover:border-3 hover:border-dashed hover:text-white select-none max-lg:mx-3"
            @click="changeView">Preview</button>
            <button class="w-[90%] h-12 rounded-xl mt-4 lg:ml-3 bg-gray-200 hover:bg-gray-400 active:bg-black transition-color duration-300 hover:border-3 hover:border-dashed hover:text-white select-none max-lg:mx-3"
            @click="changeView">Settings</button>
            <button class="w-[90%] h-12 rounded-xl mt-4 lg:ml-3 bg-gray-200 hover:bg-gray-400 active:bg-black transition-color duration-300 hover:border-3 hover:border-dashed hover:text-white select-none max-lg:mx-3"
            @click="changeView">Cars</button>
        </div>

        <!--Oikea tieto seinä-->
        <div class="bg-white flex-grow rounded-xl h-auto shadow-lg p-8">

            <!--Preview-->
            <div class="hidden " id="Preview">

                <div class="grid gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)] sm:items-center sm:p-7">
                    <div class="w-full items-center gap-4">
                        <div id="profiiliKayttajaNappi" class="h-10 w-10 shrink-0 rounded-full bg-slate-200 bg-cover bg-center"></div>
                        <h2>Lisää commentti</h2>
                        
                        <input type="text" class="border-2 rounded-xl text-xl p-1 w-full">
                    </div>
                    
                    <div class="rounded-xl bg-slate-50 p-4 sm:max-w-[420px] sm:justify-self-end sm:p-5">
                        <div class="flex items-center justify-between">
                            <label for="rating" class="text-sm font-medium text-slate-700">Arvio</label>
                            <p class="font-semibold tabular-nums text-slate-900">
                                {{ (rating / 10).toFixed(1) }} <span class="font-normal text-slate-500">/ 5.0</span>
                            </p>
                        </div>
                        <input
                            type="range"
                            id="rating"
                            v-model.number="rating"
                            min="0"
                            max="50"
                            step="1"
                            aria-label="Valitse arvio asteikolla 1–50"
                            class="mt-3 w-full cursor-pointer"
                            :style="{ '--rating-stars': `url(${ratingStarsUrl})`, '--rating-percent': `${(rating / 50) * 100}%` }"
                        >
                        <div class="flex justify-between text-xs text-slate-400" aria-hidden="true">
                            <span>1</span>
                            <span>5.0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!--Asetukset-->
            <div class="hidden" id="Settings">
                <div class="fixed w-full h-full z-40 bg-black/40 top-0 left-0 hidden" id="black-bg"></div>

                <div class="fixed bg-blue-500 rounded-xl p-3 left-1/2 text-white -translate-x-1/2 lg:w-[30%] max-lg:w-[90%] h-auto top-10 z-999 border-double border-7 hidden" id="message">
                    
                    <p class="text-lg" >Virhe:</p>
                    
                </div>

                <div class="fixed left-1/2 top-1/2 z-50 h-auto 2xl:w-[30%] w-[80%] -translate-x-1/2 hidden -translate-y-1/2 rounded-2xl shadow-xl/40 bg-gray-100" id="popup">
                    <div class="flex">
                    <h1 class="text-center w-full bg-gray-100 p-6">Vaihda salasana</h1>
                    <button class="w-4 h-4 mr-3 mt-3" @click="poistaPopup"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><path d="M55.1 73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L147.2 256 9.9 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192.5 301.3 329.9 438.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.8 256 375.1 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192.5 210.7 55.1 73.4z"/></svg></button>
                    </div>

                    <div class="bg-white p-4">
                        
                        
                        <form @submit.prevent="SalasanaVaihto">
                            <label for="yksiSalasana" class="text-xl ml-2">Nykyinen salasana</label><br>
                            <input type="password" name="yksiSalasana" class="border-2 rounded-lg p-2 w-[60%]">
                            <br>
                            <br>
                            <hr>
                            <br>
                            <label for="uusiSalasana" class="text-xl ml-2">Uusi salasana</label><br>
                            <input type="password" name="uusiSalasana" class="border-2 rounded-lg p-2 w-[60%]">
                            <br>
                            <label for="2UusiSalasana" class="text-xl ml-2">Toista salasana</label><br>
                            <input type="password" name="2UusiSalasana" class="border-2 rounded-lg p-2 w-[60%]">
                            <br>
                            <br>
                            <input type="submit" value="Päivitä" class="bg-blue-600 p-2 px-8 rounded-xl text-white text-xl hover:bg-blue-800 transition-color duration-200">
                        </form>
                    </div>
                    <br>
                </div>


                <div>
                    <div class="md:flex">
                        <div>
                            <h1>Asetukset</h1>
                            <p class="sahkoposti">Sähköposti</p>
                        </div>
                        <button type="button" class="bg-red-400 hover:bg-red-600 text-white transition-color duration-300 active:bg-red-800 p-2 h-16 px-6 text-xl rounded-full my-auto ml-auto max-md:mt-6" @click="naytaSalasanaMuutto">Vaihda salasana</button>
                    </div>
                    <br>
                    <br>
                    <hr>
                    <br>
                    <form @submit.prevent="Tietojenmuutto">

                        <label for="etunimi" class="text-xl">Etunimi</label>
                        <br>
                        <input type="text" name="etunimi" id="EtuInp" class="border rounded-lg p-2 w-90 max-sm:w-full">
                        <br>
                        <br>
                        <label for="sukunimi" class="text-xl">Sukunimi</label>
                        <br>
                        <input type="text" name="sukunimi" id="SukuInp" class="border rounded-lg p-2 w-90 max-sm:w-full">
                        <br>
                        <br>
                        <label for="sahkoposti" class="text-xl">Sähköpostiosoite</label>
                        <br>
                        <input type="email" name="sahkoposti" id="sahkoInp" class="border rounded-lg p-2 w-90 max-sm:w-full">
                        <br>
                        <br>
                        <input type="submit" value="Päivitä" class="bg-blue-600 p-3 px-8 rounded-xl text-white text-xl hover:bg-blue-800 transition-color duration-200">
                    </form>
                    <br>
                    <hr>
                    <br>

                    <!--Muuttaa pfptä-->
                    <form @submit.prevent="kuvientallennus">

                        
                            <div class="flex gap-8">
                                
                                <div class="kuva aspect-square w-60 bg-white bg-cover bg-center rounded-full border-6 border-gray-400 border-dashed flex items-center justify-center relative" id="kuvaPaikka">
                                    <font-awesome-icon v-if="kuvakeNakyvissa" :icon="faCircleDown"
                                    class="text-6xl"
                                    aria-hidden="true" />
                                    <input type="file" name="profiili" id="kuva" @change="tiedostoValittu" class="aspect-square w-full border-3 border-black absolute opacity-0" accept="image/jpeg, image/png, image/jpg">
                                </div>

                                <div class="my-auto">
                                <label for="profiili" class="text-2xl bg-gray-300 p-2 rounded-xl px-6">Profiilikuva</label>
                                <br>
                                <button type="button" class="bg-red-500 rounded-xl p-2 px-6 text-xl mt-8 text-white border-3 hover:border-black hover:border-dashed hover:bg-red-600 active:bg-red-700" @click="profiiliPoisto">Tyhjennä</button>
                                </div>
                            </div>

                            <br>
                            <br>    

                            <div class="flex-grow">
                                <div class="flex -mb-1">
                                    <label for="tausta" class="text-2xl text-center bg-gray-300 p-2 rounded-t-xl px-6 h-fit">Taustakuva</label>
                                    <button type="button" class="bg-red-500 p-2 text-xl rounded-t-xl px-10 text-white hover:ring-4 ring-inset ring-gray-500 active:bg-red-700 hover:bg-red-600" @click="taustaPoisto">Tyhjennä</button>
                                </div>

                                <div class="bg-white bg-cover bg-center rounded-xl h-60 border-6 border-gray-400 border-dashed flex items-center justify-center relative" id="tausta">

                                    <input type="file" name="tausta" id="taustakuva" @change="taustavalittu" class="h-60 w-full border-3 border-black absolute opacity-0" accept="image/jpeg, image/png, image/jpg">
                                </div>
                            </div>

                            <br>

                        <input type="submit" value="Päivitä"  class="bg-blue-600 p-3 px-8 rounded-xl text-white text-xl hover:bg-blue-800 transition-color duration-200">

                    </form>



                </div>
            </div>

            <!--Autot-->
            <div class="" id="Cars">
                <h1>Listatut autot</h1>
                <p class="sahkoposti">Sähköposti</p>
                <br>
                <form @submit.prevent="naytaAutot($event)" class="sticky top-10 z-20 bg-white rounded-xl">
                <input type="hidden" name="haku" value="kayttajanAutot">
                <div class="w-full h-16 bg-white-200 border-8 border-gray-200 rounded-xl flex gap-4">
                    
                    
                    <div class="my-auto ml-3">
                        <label for="jarjestys">Järjestä: </label>
                        <select name="orderby" class="border p-2 rounded-lg">
                            <option value="JulkDesc">Uusimmat ensin</option>
                            <option value="JulkAsc">Vanhimmat ensin</option>
                            <option value="HintaAsc">Edullisimmat ensin</option>
                            <option value="HintaDesc">Kalleimmat ensin</option>
                        </select>
                    </div>

                    <div class="my-auto">
                        <label for="tila">Auton tila: </label>
                        <select name="tila" class="border p-2 rounded-lg">
                            <option value="Myynnissä">Myynissä</option>
                            <option value="Kaikki">Kaikki</option>
                            <option value="Myyty">Myyty</option>
                            <option value="Poistettu">Poistettu</option>

                        </select>
                    </div>

                    <input type="submit" value="Hae" class="bg-blue-500 rounded-lg px-9 h-[80%] my-auto ml-auto mr-2 text-white hover:bg-blue-600 transition-color duration-200 hover:ring-2 hover:ring-black">
                    

                </div>
                </form>

                <div class="bg-gray-100 w-full h-auto rounded-xl mt-10 shadow-xl" id="autojenPaikka">
                    <p class="text-center text-3xl text-gray-500 p-5" id="auto ilmoitus">Autoja ei ole</p>
                </div>


                
            </div>

        </div>
    </div>
</div>
</template>