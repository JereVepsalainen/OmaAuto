<script setup lang="js">
import { faEuroSign, faRightToBracket, faUserPlus } from '@fortawesome/free-solid-svg-icons'
import oaLogo from '../assets/OA.svg'

const emit = defineEmits(['login', 'signup', 'myyajoneuvo', 'etusivu', 'autonakyma'])
</script>

<template>
  <header class="w-full border-b bg-white shadow-sm">
    <div class="flex w-full items-center justify-between px-6 py-4">
      
       
      <!-- Brand / Logo -->
      <button type="button" @click="emit('etusivu')" class="flex items-center space-x-2 text-medium font-bold">
        <img :src="oaLogo" alt="OmaAuto-logo" class="h-20 w-25 object-contain" />
      </button>

      <!-- Desktop Navigation -->
      <nav class="items-center space-x-6">
        <div class="md:flex">
          <div class="md:shrink-0">
        <button
          type="button"
          @click="emit('etusivu')"
          class="text-gray-700 hover:text-blue-600"
        >
          Etusivu
        </button>
        <a
          href="/about"
          class="text-gray-700 hover:text-blue-600"
        >
          About
        </a>
        <a
          href="/contact"
          class="text-gray-700 hover:text-blue-600"
        >
          Contact
        </a>
        </div>
        </div>
      </nav>
      

      <!-- Action Buttons -->
      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="emit('login')"
          class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-110 hover:bg-indigo-500"
        >
          <font-awesome-icon :icon="faRightToBracket" aria-hidden="true" />
          Kirjaudu
        </button>
        <button
          type="button"
          @click="emit('signup')"
          class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-110 hover:bg-indigo-500"
        >
          <font-awesome-icon :icon="faUserPlus" aria-hidden="true" />
          Rekisteröidy
        </button>
        <button
          type="button"
          @click="emit('myyajoneuvo')"
          class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-110 hover:bg-indigo-500"
        >
        <font-awesome-icon :icon="faEuroSign" aria-hidden="true" />
          Myy ajoneuvosi
        </button>
        <button
          type="button"
          @click="emit('autonakyma')"
          class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-110 hover:bg-indigo-500"
        >
        <font-awesome-icon :icon="faEuroSign" aria-hidden="true" />
          Autonäkymä
        </button>
      </div>

      

      <!-- Mobile Menu Toggle Button -->
      
    </div>

    <!-- Mobile Navigation Dropdown -->
   
  </header>
</template>


<style scoped>
/* Add any custom or scoped styling if not using utility classes */
</style>