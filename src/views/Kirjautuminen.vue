<script setup lang="js">
import oaLogo from '../assets/OA.svg'
import { onBeforeUnmount, ref } from 'vue'

const emit = defineEmits(['etusivu', 'kirjauduttu'])

const sahkoposti = ref('')
const salasana = ref('')
const viesti = ref('')
const kirjautumassa = ref(false)
let viestiAjastin = null

function tyhjennaViestiAjastin() {
  if (viestiAjastin !== null) {
    clearTimeout(viestiAjastin)
    viestiAjastin = null
  }
}

function naytaViesti(teksti) {
  tyhjennaViestiAjastin()
  viesti.value = teksti
  viestiAjastin = setTimeout(() => {
    viesti.value = ''
    viestiAjastin = null
  }, 4000)
}

onBeforeUnmount(tyhjennaViestiAjastin)

async function kirjaudu() {
  tyhjennaViestiAjastin()
  viesti.value = ''
  kirjautumassa.value = true

  try {
    const vastaus = await fetch('/Api/api.php', {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        posti: 'kirjaudu',
        sahkoposti: sahkoposti.value,
        salasana: salasana.value,
      }),
    })

    const data = await vastaus.json()

    if (!vastaus.ok) {
      naytaViesti(data.message || 'Kirjautuminen epäonnistui.')
      return
    }

    emit('kirjauduttu', {
      sahkoposti: sahkoposti.value,
      rooli: data.rooli || 'kayttaja',
      kayttajaID: data.kayttajaID,
    })
    emit('etusivu')
  } catch (error) {
    naytaViesti('Palvelimeen ei saatu yhteyttä.')
  } finally {
    kirjautumassa.value = false
  }
}
</script>

<template>
  <p
    v-if="viesti"
    role="alert"
    class="fixed right-4 top-4 z-50 w-[calc(100%-2rem)] max-w-sm rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-lg"
  >
    {{ viesti }}
  </p>

  <div class="flex items-center justify-center">
    <button type="button" @click="emit('etusivu')" class="cursor-pointer flex items-center space-x-2 text-medium font-bold">
      <img :src="oaLogo" alt="OmaAuto-logo" class="block h-25 w-30 object-contain" />
      </button>
      </div>
    <div class=" flex items-center justify-center py-14">
      <div class="rounded-lg bg-white drop-shadow-xl/30 w-74 h-110">
      <p class="text-black text-center"><b>Kirjaudu sisään</b></p>
      
      <form class="grid grid-cols-1 text-left" @submit.prevent="kirjaudu">
        
        <div class="relative mt-5">
  <input
    id="email"
    v-model="sahkoposti"
    type="email"
    placeholder=" "
    class="peer w-full rounded-lg border-1 px-3 pt-5 pb-2 shadow-xl
           focus:border-blue-500 focus:outline-none"
           required
  >

  <label
    for="email"
    class="pointer-events-none absolute left-3 top-1/2 origin-left
           -translate-y-1/2 text-gray-500 transition-all duration-200
           peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base
           peer-focus:top-2 peer-focus:-translate-y-0 peer-focus:text-xs
           peer-focus:text-blue-600
           peer-not-placeholder-shown:top-2
           peer-not-placeholder-shown:-translate-y-0
           peer-not-placeholder-shown:text-xs"
  >
    Sähköpostiosoite
  </label>
</div>

        <div class="relative mt-5">
  <input
    id="salasana"
    v-model="salasana"
    type="password"
    placeholder=" "
    class="peer w-full rounded-lg border-1 px-3 pt-5 pb-2 shadow-xl
           focus:border-blue-500 focus:outline-none"
           required
  >

  <label
    for="salasana"
    class="pointer-events-none absolute left-3 top-1/2 origin-left
           -translate-y-1/2 text-gray-500 transition-all duration-200
           peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base
           peer-focus:top-2 peer-focus:-translate-y-0 peer-focus:text-xs
           peer-focus:text-blue-600
           peer-not-placeholder-shown:top-2
           peer-not-placeholder-shown:-translate-y-0
           peer-not-placeholder-shown:text-xs"
  >
    Salasana
  </label>
</div>

        <button
          type="submit"
          :disabled="kirjautumassa"
          class="mt-6 min-w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-blue-500/25 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-blue-500/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:translate-y-0"
        >
          {{ kirjautumassa ? 'Kirjaudutaan...' : 'Kirjaudu' }}
        </button>
      </form>
    

      

    </div>
    </div>
    
    
</template>

