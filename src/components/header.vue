<script setup lang="js">
import { faEuroSign, faRightToBracket, faUserPlus } from '@fortawesome/free-solid-svg-icons'
import oaLogo from '../assets/OA.svg'

const emit = defineEmits(['login', 'signup', 'myyajoneuvo', 'etusivu', 'admin', 'logout'])
const props = defineProps({
  userEmail: {
    type: String,
    default: '',
  },
  userRole: {
    type: String,
    default: '',
  },
})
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
          v-if="!props.userEmail"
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
          v-if="!props.userEmail"
          type="button"
          @click="emit('login')"
          class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-2 py-3 text-sm font-semibold text-white shadow-md shadow-blue-500/25 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-blue-500/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:translate-y-0"
        >
          <font-awesome-icon :icon="faRightToBracket" aria-hidden="true" />
          Kirjaudu
        </button>
        <button
          v-if="!props.userEmail"
          type="button"
          @click="emit('signup')"
          class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-2 py-3 text-sm font-semibold text-white shadow-md shadow-blue-500/25 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-blue-500/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:translate-y-0"
        >
          <font-awesome-icon :icon="faUserPlus" aria-hidden="true" />
          Rekisteröidy
        </button>
        <button
          v-else
          type="button"
          :aria-label="`Kirjautunut käyttäjä: ${props.userEmail}`"
          :title="props.userEmail"
          class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-lg font-bold text-white shadow-md shadow-blue-500/25 ring-2 ring-blue-100 transition hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
        >
          {{ props.userEmail.charAt(0).toUpperCase() }}
        </button>
        <button
          v-if="props.userRole === 'admin'"
          type="button"
          @click="emit('admin')"
          class="rounded-xl bg-slate-900 px-3 py-3 text-sm font-semibold text-white"
        >
          Hallinta
        </button>
        <button
          v-if="props.userEmail"
          type="button"
          @click="emit('logout')"
          class="rounded-xl border border-red-200 bg-white px-3 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-50"
        >
          Kirjaudu ulos
        </button>
        <button
          type="button"
          @click="emit('myyajoneuvo')"
          class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-2 py-3 text-sm font-semibold text-white shadow-md shadow-blue-500/25 transition duration-200 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg hover:shadow-blue-500/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:translate-y-0"
        >
        <font-awesome-icon :icon="faEuroSign" aria-hidden="true" />
          Myy ajoneuvosi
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