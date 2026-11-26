<script setup lang="js">
import { ref } from 'vue'

const isMobileMenuOpen = ref(false)

const toggleMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}
</script>

<template>
    <div class=" flex items-center justify-center py-14">
      <div class="rounded-lg bg-white shadow-xl w-74 h-110 border-4 border-sky-500 ">
      <p class="text-black"><b>Kirjaudu sisään</b></p>
      
      <div class="grid grid-cols-1 text-left">
        
      <label for="email" class="text-sm text-black mt-5">
        <b>Sähköpostiosoite</b>
      </label>
    <input id="email" type="email" required class="shadow-xl border-2">
    <label for="salasana" class="text-sm text-black mt-5">
      <b>Salasana</b>
    </label>
    <input id="salasana" type="password" required class="shadow-xl border-2">
    <button type="submit" class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white min-w-full transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-100 hover:bg-indigo-500 mt-6">
      Kirjaudu
    </button>
    <button type="submit" class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white min-w-full transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-100 hover:bg-indigo-500 mt-6">
      Rekisteröidy
    </button>
    
   
      </div>
    

      

    </div>
    </div>
    
</template>
