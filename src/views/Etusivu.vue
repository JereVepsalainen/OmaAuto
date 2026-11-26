<script setup>
import { onBeforeUnmount, onMounted } from 'vue'
import imgsrc from '../Javascript/etukuva.js'
import { initAutot } from '../Javascript/autot.js'
import { colaAnim } from '../Javascript/collapseAnim.js'

let siivoaAutot = null
let siivoaHintaLiukusaadin = null

let kasitteleMinHinta = null
let kasitteleMaxHinta = null
let kasitteleMinMitta = null
let kasitteleMaxMitta = null


function slideminH(min, max, minNum, range) {
  if (!min || !max || !minNum) { return }

  const minGap = 0
  let gap = parseInt(max.value) - parseInt(min.value)
  if (gap <= minGap) {
    min.value = parseInt(max.value) - minGap
  }
  setarea(range, min, max)
  minNum.value = min.value

  
}

function slidemaxH(min, max, maxNum, range) {
  if (!min || !max || !maxNum) { return }

  const minGap = 0
  const gap = parseInt(max.value) - parseInt(min.value)
  if (gap <= minGap) {
    max.value = parseInt(min.value) + minGap
  }
  setarea(range, min, max)
  maxNum.value = max.value
}

function setarea(range, minval, maxval) {
  
  const slidermaxval = parseInt(maxval.max)

  range.style.left = (minval.value / slidermaxval) * 100 + "%"
  range.style.right = 100 - (maxval.value / slidermaxval) * 100 + "%"
}

onMounted(() => {
  siivoaAutot = initAutot()
  colaAnim();
  //Hinta slider
    {
    const minHinta = document.getElementById("hinta-min")
    const maxHinta = document.getElementById("hinta-max")
    const minHnum = document.getElementById("hinta-min-num")
    const maxHnum = document.getElementById("hinta-max-num")
    const range = document.getElementById("slider-h-track")

    if (minHinta && maxHinta && minHnum) {//katsoo jos käsitellään min liukumista
      kasitteleMinHinta = () => slideminH(minHinta, maxHinta, minHnum, range)
      minHinta.addEventListener("input", kasitteleMinHinta)
      slideminH(minHinta, maxHinta, minHnum, range)
    }

    if (maxHinta && minHinta && maxHnum) {//katsoo jos käsitellään max liukumista
      kasitteleMaxHinta = () => slidemaxH(minHinta, maxHinta, maxHnum, range)
      maxHinta.addEventListener("input", kasitteleMaxHinta)
      slidemaxH(minHinta, maxHinta, maxHnum, range)
    }

    siivoaHintaLiukusaadin = () => {
      const minHinta = document.getElementById("hinta-min")
      const maxHinta = document.getElementById("hinta-max")
      if (minHinta && kasitteleMinHinta) {
        minHinta.removeEventListener("input", kasitteleMinHinta)
      }
      if (maxHinta && kasitteleMaxHinta) {
        maxHinta.removeEventListener("input", kasitteleMaxHinta)
      }
    }
  }
  
  //Mittarislider
  {
    const minMitta = document.getElementById("mitta-min")
    const maxMitta = document.getElementById("mitta-max")
    const minMnum = document.getElementById("mitta-min-num")
    const maxMnum = document.getElementById("mitta-max-num")
    const range = document.getElementById("slider-m-track")

    if (minMitta && maxMitta && minMnum) {//katsoo jos käsitellään min liukumista
      kasitteleMinMitta = () => slideminH(minMitta, maxMitta, minMnum, range)
      minMitta.addEventListener("input", kasitteleMinMitta)
      slideminH(minMitta, maxMitta, minMnum, range)

    }

    if (maxMitta && minMitta && maxMnum) {//katsoo jos käsitellään max liukumista
      kasitteleMaxMitta = () => slidemaxH(minMitta, maxMitta, maxMnum, range)
      maxMitta.addEventListener("input", kasitteleMaxMitta)
      slidemaxH(minMitta, maxMitta, maxMnum, range)
    }

    siivoaHintaLiukusaadin = () => {
      const minMitta = document.getElementById("mitta-min")
      const maxMitta = document.getElementById("mitta-max")
      if (minMitta && kasitteleMinMitta) {
        minMitta.removeEventListener("input", kasitteleMinMitta)
      }
      if (maxMitta && kasitteleMaxMitta) {
        maxMitta.removeEventListener("input", kasitteleMaxMitta)
      }
    }
  }

 const select = document.getElementById("vari");
  const ruutu = document.getElementById("vari-ruutu");

  select.addEventListener("change", () => {
    const valittu = select.options[select.selectedIndex];
    ruutu.style.backgroundColor = valittu.dataset.color || "transparent";
  });

  const vuosimalli = document.getElementById("vuosimalli");
  vuosimalli.max = new Date().getFullYear();
})

onBeforeUnmount(() => {
  if (siivoaAutot) siivoaAutot()
  if (siivoaHintaLiukusaadin) siivoaHintaLiukusaadin()
})


</script>

<template>
  <section
    :style="{ backgroundImage: 'linear-gradient(rgba(255, 255, 255, 0.35), rgba(255, 255, 255, 0.35)), url(' + imgsrc + ')' }"
    class="mx-auto max-w-6xl min-h-66 px-6 py-16 rounded-xl bg-cover bg-center"
  >
    <h1 class="text-4xl font-bold bg-white rounded-xl w-fit p-3 justify-self-center">Tervetuloa Automyyntiin</h1>
  </section>
  <!--form and car view-->
  <section class="grid grid-cols-3 gap-4 max-w-6xl mx-auto mt-4">
    <div class="bg-red-200 rounded-xl h-auto">
      <h1>Haku</h1>
      
      <form action="Etusivu.vue" method="get">
      <label for="merkki" >Merkki:</label>
      <select name="merkki" id="merkit">
        <option value="" disabled selected></option>
      </select>
      <label for="malli" id="mallilabel">Malli</label>
      <select name="malli" id="mallit">
        <option value="" disabled selected></option>
      </select>
      <label for="korimalli">Korimalli</label>
      <select name="korimalli" id="korimalli">
        <option value="" disabled selected></option>
      </select>

      <button type="button" class="collapsing">Moottori</button>
      <div class="sisalto">

        <div class="double-slider-box">
          <h2>Moottoritilavuus (L)</h2>
          
          <div class="input-box">
            <div class="min-box">
              <div class="input-wrap">
                <p>min</p>
                <input type="number" name="min-input" class="input-field min-input" id="moott-min-num">

              </div>
            </div>
            <div class="max-box">
              <div class="input-wrap">
                <input type="number" name="max-input" class="input-field max-input" id="moott-max-num">
                <p>max</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="select-box bg-white">
        <label for="vaihteisto" class="text-lg">Vaihteisto</label>
      <select name="vaihteisto" id="vaihteisto">
        <option value=""></option>
        <option value="Automaati">Automaatti</option>
        <option value="Manuaali">Manuaali</option>
      </select>
      </div>

      <div class="select-box">
        <label for="maakunta" class="text-lg">Maakunta</label>
        <select name="maakunta" id="maakunta">
          <option value="" disabled selected>-- Valitse maakunta --</option>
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
      </div>

      <div class="select-box">
        <label for="kunto" class="text-lg">Kunto</label>
        <select name="kunto" id="kunto">
          <option value="" disabled selected></option>
          <option value="Erinomainen">Erinomainen</option>
          <option value="Hyvä">Hyvä</option>
          <option value="Kohtalainen">Kohtalainen</option>
          <option value="Vakava">Vakava</option>
          
        </select>
      </div>

      <div class="select-box">
        <label for="veto" class="text-lg">Vetotapa</label>
        <select name="veto" id="veto">
          <option value="" disabled selected></option>
        <option value="etuveto">Etuveto</option>
        <option value="takaveto">Takaveto</option>
        <option value="neliveto">Neliveto</option>
          
        </select>
      </div>



      <div class="select-box">
        <label for="vari" class="text-lg">Väri</label>
        <select name="vari" id="vari">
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
      <span id="vari-ruutu" style="
        display: inline-block;
        width: 24px;
        height: 24px;
        border: 1px solid #999;
        border-radius: 4px;
        background-color: transparent;
      "></span>

      <div>
        <label for="vuosimalli">Vuosimalli</label>
        <input type="number" name="vuosimalli" id="vuosimalli" min="1886">
      </div>

      <div class="double-slider-box w-[80%] bg-white rounded-xl p-4 m-auto">
        <div class="input-box">
          <div class="min-box">
            <div class="input-wrap">
              <input type="number" name="min-input" class="input-field min-input" id="hinta-min-num">
            </div>
          </div>
          <h2>Hinta</h2>
          <div class="max-box">
            <div class="input-wrap">
              
              <input type="number" name="max-input" class="input-field max-input" id="hinta-max-num">
              <p>€</p>
            </div>
          </div>
        </div>
        <div class="range-slider">
          <span class="slider-track" id="slider-h-track"></span>
          <input type="range" name="min-val" class="min-val" id="hinta-min" min="0" max="1000" value="0">
          <input type="range" name="max-val" class="max-val" id="hinta-max" min="0" max="1000" value="1000">
        </div>
        
      </div>

      <div class="double-slider-box">
        <h2>Mittarilukema</h2>
        <div class="range-slider">
          <span class="slider-track" id="slider-m-track"></span>
          <input type="range" name="min-val" class="min-val" id="mitta-min" min="0" max="1000" value="0">
          <input type="range" name="max-val" class="max-val" id="mitta-max" min="0" max="1000" value="1000">
        </div>
        <div class="input-box">
          <div class="min-box">
            <div class="input-wrap">
              <input type="number" name="min-input" class="input-field min-input" id="mitta-min-num">
            </div>
          </div>
          <div class="max-box">
            <div class="input-wrap">
              <input type="number" name="max-input" class="input-field max-input" id="mitta-max-num">
            </div>
          </div>
        </div>
      </div>
    </form>

    </div>
      
    <div class="bg-gray-50 rounded-xl col-span-2 h-full p-4">
      <div class="grid grid-cols-2 ">
        <label for="selectnakyma" class="text-left">Näkymä</label>
        <label for="selectjarj" class="w-[60%] ml-auto">Järjestä</label>
        
        <select id="selectnakyma" class="block rounded border p-2 w-[40%] bg-white">
          <option value="grid">Ruudukko</option>
          <option value="list" selected>Lista</option>
        </select>

        <select id="selectjarj" class="block rounded border p-2 w-[60%] ml-auto bg-white">
          <option value="JulkDesc">Uusimmat ensin</option>
          <option value="JulkAsc">Vanhimmat ensin</option>
          <option value="HintaAsc">Edullisimmat ensin</option>
          <option value="HintaDesc">Kalleimmat ensin</option>
        </select>

        
        
      </div>
      <br>
      <div class="   grid-cols-3 gap-4" id="cars">
        <h2>Autoja ei mäy, yritä päivitää sivusto</h2>
      </div>
    </div>
  </section>
</template>