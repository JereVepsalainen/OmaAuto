<script setup lang="js">
const emit = defineEmits(['login'])
import oaLogo from '../assets/OA.svg'
</script>

<template>
    <div class="flex items-center justify-center">
      <button type="button" @click="emit('etusivu')" class="cursor-pointer flex items-center space-x-2 text-medium font-bold">
      <img :src="oaLogo" alt="OmaAuto-logo" class="block h-25 w-30 object-contain" />
      </button>
      </div>
  <div class="flex items-center justify-center py-14">
    <div class="h-110 w-74 rounded-lg drop-shadow-xl/30 bg-white shadow-xl">
      <p class="text-black text-center"><b>Rekisteröidy</b></p>

      <div class="grid grid-cols-1 text-left">
        <label for="nimi" class="mt-5 text-sm text-black">
          <b>Nimi</b>
        </label>
        <input id="nimi" type="text" required class="rounded-lg border-1 shadow-xl">

        <label for="rekisterointi-email" class="mt-5 text-sm text-black">
          <b>Sähköpostiosoite</b>
        </label>
        <input id="rekisterointi-email" type="email" required class="rounded-lg border-1 shadow-xl">

        <label for="rekisterointi-salasana" class="mt-5 text-sm text-gray-600">
          <b>Salasana</b>
        </label>
        <input id="rekisterointi-salasana" type="password" required class="rounded-lg border-1 shadow-xl">

        <button type="submit" class="mt-6 min-w-full rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-100 hover:bg-indigo-500">
          Rekisteröidy
        </button>
        <button type="button" @click="emit('login')" class="mt-2 min-w-full rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-100 hover:bg-indigo-500">
          Siirry kirjautumiseen
        </button>
      </div>
    </div>
  </div>
</template>