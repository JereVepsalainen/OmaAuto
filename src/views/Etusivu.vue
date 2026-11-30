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
  if (min.value <= 0) {
    minNum.value = "";
  }
  else {
    minNum.value = min.value * 5000
  }
  
}

function slidemaxH(min, max, maxNum, range) {
  if (!min || !max || !maxNum) { return }

  const minGap = 0
  const gap = parseInt(max.value) - parseInt(min.value)
  if (gap <= minGap) {
    max.value = parseInt(min.value) + minGap
  }
  setarea(range, min, max)
  if (max.value >= 200) {
    maxNum.value = "";
  }
  else {
    maxNum.value = max.value * 5000
  }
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

  //==============
  //select nappien toiminta
 
  
  //select nappien tyylittely hakukentässä. Laita selectin id nimi
  const selections = ["vari", "veto", "kunto", "maakunta", "vaihteisto", "merkit", "mallit", "korimalli"];

  selections.forEach(element => {
    const select = document.getElementById(element);

    if (!select) {
      return
    }

    select.addEventListener("change", () => {
      const valittu = select.options[select.selectedIndex];

      const kuva = document.getElementById(element + "-button");
      const teksti = document.getElementById(element + "-text");
      if (teksti && kuva) {
        if (element == "merkit" || element == "mallit" || element == "korimalli") {
          teksti.textContent = valittu.text;
          if (element == "merkit") {
            document.getElementById("mallit-text").textContent = "";
          }
        }
        else {
          teksti.textContent = valittu.value;
        }

        kuva.style.backgroundImage = "url(/src/assets/rasti.png)";
      }

      //Väri kuutiolle
      if (element === "vari") {
        const ruutu = document.getElementById("vari-ruutu");
        if (ruutu) {
          ruutu.style.backgroundColor = valittu.dataset.color || "transparent";
          ruutu.style.display = "block";
        }
      }

      
    });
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
  <section class="grid grid-cols-1 lg:grid-cols-3 gap-4 max-w-6xl mx-auto mt-4">
    <div class="search-panel">
      <h2 class="search-panel__title">Haku</h2>
      
      <form action="Etusivu.vue" method="get" class="search-panel__form">
      <div class="select-box bg-white w-[95%] m-auto rounded-xl p-1 mt-1 flex relative">
        <label for="merkki" class="text-lg p-1" >Merkki:</label>
        <select name="merkki" id="merkit" class="h-11  absolute w-full -mt-1 -ml-1 rounded-xl opacity-0">
          <option value="" disabled selected></option>
        </select>
        <span class="text-lg flex-grow text-right p-1 text-blue-500" id="merkit-text"></span>
        <button type="button" id="merkit-button" class="bg-[url(/src/assets/nuolialas.png)] w-5 h-5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>

      <div class="select-box bg-white w-[95%] m-auto rounded-xl p-1 mt-1 flex relative"> 
      <label for="malli" id="mallilabel" class="text-lg p-1">Malli</label>
      <select name="malli" id="mallit" class="h-11  absolute w-full -mt-1 -ml-1 rounded-xl opacity-0">
        <option value="" disabled selected></option>
      </select>
      <span class="text-lg flex-grow text-right p-1 text-blue-500" id="mallit-text"></span>
      <button type="button" id="mallit-button" class="bg-[url(/src/assets/nuolialas.png)] w-5 h-5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>

      <div class="select-box bg-white w-[95%] m-auto rounded-xl p-1 mt-1 flex relative">
      <label for="korimalli" class="text-lg p-1">Korimalli</label>
      <select name="korimalli" id="korimalli" class="h-11  absolute w-83 -mt-1 -ml-1 rounded-xl opacity-0">
        <option value="" disabled selected></option>
      </select>
      <span class="text-lg flex-grow text-right p-1 text-blue-500" id="korimalli-text"></span>
      <button type="button" id="korimalli-button" class="bg-[url(/src/assets/nuolialas.png)] w-5 h-5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>

      <!--dropdown button-->
      <button type="button" class="collapsing bg-white rounded-xl p-3 mt-1 w-[95%] ml-2 text-lg">Moottori</button>


      <div class="sisalto w-full bg-gray-300 p-1 rounded-xl">
        <div class="sisalto-inner">

        
        <div class="double-slider-box bg-white rounded-xl w-[95%] m-auto p-1 mt-1">
          <h2 class="text-center">Moottoritilavuus (L)</h2>
          
          <div class="input-box">
            <div class="min-box">
              <div class="input-wrap">
                
                <input type="number" name="minmoottori" class="input-field min-input" id="moott-min-num" min="0" max="9999">
                <p class="m-auto">min</p>
              </div>
            </div>
            <div class="max-box">
              <div class="input-wrap">
                <input type="number" name="maxmoottori" class="input-field max-input" id="moott-max-num" min="0" max="9999">
                <p>max</p>
              </div>
            </div>
          </div>
        </div>

        <div class="select-box bg-white w-[95%] m-auto rounded-xl p-1 mt-1 flex relative">
        <label for="vaihteisto" class="text-lg p-1">Vaihteisto</label>
      <select name="vaihteisto" id="vaihteisto" class="h-11  absolute w-83 -mt-1 -ml-1 rounded-xl opacity-0">
        <option value=""></option>
        <option value="Automaatti">Automaatti</option>
        <option value="Manuaali">Manuaali</option>
      </select>
      <span class="text-lg flex-grow text-right p-1 text-blue-500" id="vaihteisto-text"></span>
      <button type="button" id="vaihteisto-button" class="bg-[url(/src/assets/nuolialas.png)] w-5 h-5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>

      <div class="select-box bg-white w-[95%] m-auto rounded-xl p-1 flex mt-1 relative">
        <label for="veto" class="text-lg p-1">Vetotapa</label>
        <select name="vetotapa" id="veto" class="h-11  absolute w-83 -mt-1 -ml-1 rounded-xl opacity-0">
          <option value="" disabled selected></option>
        <option value="etuveto">Etuveto</option>
        <option value="takaveto">Takaveto</option>
        <option value="neliveto">Neliveto</option>
          
        </select>
        <span class="text-lg flex-grow text-right p-1 text-blue-500" id="veto-text"></span>
        <button type="button" id="veto-button" class="bg-[url(/src/assets/nuolialas.png)] w-5 h-5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>
      </div>
      </div>

      

      <div class="select-box bg-white w-[95%] m-auto rounded-xl p-1 flex mt-1 relative">
        <label for="maakunta" class="text-lg p-1">Maakunta</label>
        <select name="maakunta" id="maakunta"  class="h-11  absolute w-83 -mt-1 -ml-1 rounded-xl opacity-0">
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
        <span class="text-lg flex-grow text-right p-1 text-blue-500" id="maakunta-text"></span>
        <button type="button" id="maakunta-button" class="bg-[url(/src/assets/nuolialas.png)] w-5 h-5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>

      <div class="select-box bg-white w-[95%] m-auto rounded-xl p-1 mt-1 flex relative">
        <label for="kunto" class="text-lg p-1">Kunto</label>
        <select name="kunto" id="kunto"  class="h-11  absolute w-83 -mt-1 -ml-1 rounded-xl opacity-0">
          <option value="" disabled selected></option>
          <option value="Erinomainen">Erinomainen</option>
          <option value="Hyvä">Hyvä</option>
          <option value="Kohtalainen">Kohtalainen</option>
          <option value="Vakava">Vakava</option>
          
        </select>
        <span class="text-lg flex-grow text-right p-1 text-blue-500" id="kunto-text"></span>
        <button type="button" id="kunto-button" class="bg-[url(/src/assets/nuolialas.png)] w-5 h-5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>

      


      <div class="bg-white w-[95%] m-auto rounded-xl flex p-1 mt-1 relative">
        <div class="select-box w-full flex">
          <label for="vari" class="text-lg p-1">Väri</label>
          <select name="vari" id="vari" class="h-11  absolute w-83 -mt-1 -ml-1 rounded-xl opacity-0">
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
          
          <span class="text-lg flex-grow text-right p-1 text-blue-500" id="vari-text"></span>
          
        </div>
        <span id="vari-ruutu" style="
          display: inline-block;
          border: 1px solid black;
          background-color: transparent;
          display: none;
        " class="m-auto rounded-lg w-8 h-8 flex-none"></span>
        <button type="button" id="vari-button" class="bg-[url(/src/assets/nuolialas.png)] w-5.5 h-5.5 mr-1 m-auto bg-contain bg-no-repeat"></button>
      </div>
      <div class="year-filter">
        <label for="vuosimalli">Vuosimalli</label>
        <input type="number" name="vuosimalli" id="vuosimalli" min="1886" class="border-black">
        
      </div>

      <div class="double-slider-box w-[95%] bg-white rounded-xl p-4 m-auto">
        <div class="input-box">
          <div class="min-box">
            <div class="input-wrap">
              <input type="number" name="minhinta" class="input-field min-input" id="hinta-min-num" placeholder="ei rajaa">
              <p class="">€</p>
            </div>
          </div>
          <h2 class="p-1">Hinta</h2>
          <div class="max-box">
            <div class="input-wrap">
              
              <input type="number" name="maxhinta" class="input-field max-input" id="hinta-max-num" placeholder="ei rajaa">
              <p class="">€</p>
            </div>
          </div>
        </div>
        <div class="range-slider">
          <span class="slider-track" id="slider-h-track"></span>
          <input type="range" class="min-val" id="hinta-min" min="0" max="200" value="0">
          <input type="range" class="max-val" id="hinta-max" min="0" max="200" value="200">
        </div>
        
      </div>

      <div class="double-slider-box bg-white w-[95%] m-auto rounded-xl p-4">
        
        <div class="input-box">
          <div class="min-box">
            <div class="input-wrap">
              <input type="number" name="minmittarilukema" class="input-field min-input" id="mitta-min-num" min="0" max="999999" placeholder="ei rajaa">
              <p class="">km</p>
            </div>
          </div>
          <h2 class="p-1">Mittarilukema</h2>
          <div class="max-box">
            <div class="input-wrap">
              <input type="number" name="maxmittarilukema" class="input-field max-input" id="mitta-max-num" min="0" max="999999" placeholder="ei rajaa">
              <p class="">km</p>
            </div>
          </div>
        </div>

        <div class="range-slider">
          <span class="slider-track" id="slider-m-track"></span>
          <input type="range" class="min-val" id="mitta-min" min="0" max="200" value="0">
          <input type="range" class="max-val" id="mitta-max" min="0" max="200" value="200">
        </div>
        
      </div>
      <input type="submit" value="Hae" class="bg-blue-600 rounded-xl p-2 text-lg text-white outline-2 outline-offset-7 border-2 hover:border-white">
    </form>

    </div>
      
    <div class="bg-gray-50 rounded-xl col-span-1 lg:col-span-2 h-full p-4">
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
