<script setup lang="js">
const emit = defineEmits(['etusivu'])
import oaLogo from '../assets/OA.svg'
</script>

<template>
  <div class="flex items-center justify-center">
    <button type="button" @click="emit('etusivu')" class="cursor-pointer flex items-center space-x-2 text-medium font-bold">
      <img :src="oaLogo" alt="OmaAuto-logo" class="block h-25 w-30 object-contain" />
      </button>
      </div>
    <div class=" flex items-center justify-center py-14">
      <div class="rounded-lg bg-white drop-shadow-xl/30 w-74 h-110">
      <p class="text-black text-center"><b>Kirjaudu sisään</b></p>
      
      <div class="grid grid-cols-1 text-left">
        
      <label for="email" class="text-sm text-black mt-5">
        <b>Sähköpostiosoite</b>
      </label>
    <input id="email" type="email" required class="rounded-lg shadow-xl border-1">
    <label for="salasana" class="text-sm text-black mt-5">
      <b>Salasana</b>
    </label>
    <input id="salasana" type="password" required class=" rounded-lg shadow-xl border-1">
    <button type="submit" class="mt-6 min-w-full rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-100 hover:bg-indigo-500">
      Kirjaudu
    </button>
      </div>
    

      

    </div>
    </div>
    
</template>
