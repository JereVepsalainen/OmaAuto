<script setup>
import { onBeforeUnmount, onMounted } from 'vue'
import imgsrc from '../Javascript/etukuva.js'
import { initAutot } from '../Javascript/autot.js'

let siivoaAutot = null

onMounted(() => {
  siivoaAutot = initAutot()
})

onBeforeUnmount(() => {
  if (siivoaAutot) siivoaAutot()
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
    <div class="bg-red-200 rounded-xl h-60">
      <h1>Haku</h1>
      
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