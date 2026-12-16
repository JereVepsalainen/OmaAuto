<script setup lang="js">
import { faEuroSign, faRightToBracket, faUserPlus } from '@fortawesome/free-solid-svg-icons'
import oaLogo from '../assets/OA.svg'
import { onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { Kayttajankuvanhaku } from '../Javascript/KäyttäjäIcon';



const emit = defineEmits(['login', 'signup', 'myyajoneuvo', 'etusivu', 'admin', 'logout', 'viesti', 'profiili'])
const props = defineProps({
  userEmail: {
    type: String,
    default: '',
  },
  userId: {
    type: String,
    default: '',
  },
  userRole: {
    type: String,
    default: '',
  },
})
const isOpen = ref(false)
const profiiliRef = ref(null)

function suljeValikkoUlkopuolelta(event) {
  if (profiiliRef.value && !profiiliRef.value.contains(event.target)) {
    isOpen.value = false
  }
}

function avaaHallinta() {
  emit('admin')
  isOpen.value = false
}

function kirjauduUlos() {
  emit('logout')
  isOpen.value = false
}

function avaaViesti() {
  emit('viesti')
  isOpen.value = false
}

function avaaProfiili() {
  emit('profiili', props.userId)
  isOpen.value = false
}

function profiiliKuva() {
  Kayttajankuvanhaku().catch(error => {
    console.error('Käyttäjäkuvan lataaminen epäonnistui:', error)
  })
}

onMounted(() => {
  document.addEventListener('click', suljeValikkoUlkopuolelta) 
  if (props.userEmail) {
    profiiliKuva()
  }
})
watch(() => props.userEmail, userEmail => {
  if (userEmail) {
    profiiliKuva()
  }
})
onBeforeUnmount(() => document.removeEventListener('click', suljeValikkoUlkopuolelta))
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
        <div v-else ref="profiiliRef" class="relative" @keydown.esc="isOpen = false">
          <button
          type="button"
          :aria-label="`Kirjautunut käyttäjä: ${props.userEmail}`"
          :aria-expanded="isOpen"
          aria-controls="profile-menu"
          aria-haspopup="menu"
          id="kayttajaNappi"
          @click="isOpen = !isOpen"
          class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-lg font-bold text-white shadow-md shadow-blue-500/25 ring-2 ring-blue-100 transition hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600  object-cover"
        >
          {{ props.userEmail.charAt(0).toUpperCase() }}
          
          </button>
          <div
            v-if="isOpen"
            id="profile-menu"
            class="absolute right-0 top-full z-50 mt-2 w-60 rounded-xl border border-slate-200 bg-white p-2 shadow-lg"
            role="menu"
            @click.stop
          >
            <div class="border-b border-slate-100 px-3 py-2 hover:bg-slate-100 rounded-lg">
              <button 
              type="button"
              role="menuitem"
              @click="avaaProfiili"
              class="w-full h-full text-left"
              >
              <p class="truncate text-sm font-semibold text-slate-900">{{ props.userEmail }}</p>
              <p class="text-xs text-slate-500">
                {{ props.userRole === 'kayttaja' ? 'Käyttäjä' : props.userRole === 'admin' ? 'Admin' : props.userRole }}
              </p>
              </button>
            </div>
            <button
              v-if="props.userRole === 'admin'"
              type="button"
              role="menuitem"
              @click="avaaHallinta"
              class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-100"
            >
              Hallinta
            </button>
            <button
              type="button"
              role="menuitem"
              @click="avaaViesti"
              class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-100"
            >
              Viestit
            </button>
            <button
              type="button"
              role="menuitem"
              @click="kirjauduUlos"
              class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-red-700 hover:bg-red-50"
            >
              Kirjaudu ulos
            </button>
          </div>
        </div>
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

