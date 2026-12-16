<script setup lang="js">
import oaLogo from '../assets/OA.svg'
import { ref } from 'vue'

const emit = defineEmits(['login', 'etusivu', 'kirjauduttu'])

const etunimi = ref('')
const sukunimi = ref('')
const sahkoposti = ref('')
const salasana = ref('')
const rekisteroimassa = ref(false)
const viesti = ref('')

async function rekisteroidy() {
  viesti.value = ''
  rekisteroimassa.value = true

  try {
    const vastaus = await fetch('/Api/api.php', {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        posti: 'rekisterointi',
        etunimi: etunimi.value,
        sukunimi: sukunimi.value,
        sahkoposti: sahkoposti.value,
        salasana: salasana.value,
      }),
    })

    const data = await vastaus.json()
    if (!vastaus.ok) {
      viesti.value = data.message || 'Rekisteröityminen epäonnistui.'
      return
    }

    emit('kirjauduttu', {
      sahkoposti: sahkoposti.value,
      rooli: data.rooli || 'kayttaja',
      kayttajaID: data.kayttajaID,
    })
    emit('etusivu')
  } catch (error) {
    viesti.value = 'Palvelimeen ei saatu yhteyttä.'
  } finally {
    rekisteroimassa.value = false
  }
}
</script>

<template>
    <div class="flex items-center justify-center">
      <button type="button" @click="emit('etusivu')" class="cursor-pointer flex items-center space-x-2 text-medium font-bold">
      <img :src="oaLogo" alt="OmaAuto-logo" class="block h-25 w-30 object-contain" />
      </button>
      </div>
  <div class="flex items-center justify-center py-14">
    <div class="w-74 rounded-lg drop-shadow-xl/30 bg-white shadow-xl p-4">
      <p class="text-black text-center"><b>Rekisteröidy</b></p>

      <form class="grid grid-cols-1 text-left" @submit.prevent="rekisteroidy">
      <div class="relative mt-5">
  <input
    id="etunimi"
    v-model="etunimi"
    type="text"
    placeholder=" "
    class="peer w-full rounded-lg border-1 px-3 pt-5 pb-2 shadow-xl
           focus:border-blue-500 focus:outline-none"
           required
  >

  <label
    for="etunimi"
    class="pointer-events-none absolute left-3 top-1/2 origin-left
           -translate-y-1/2 text-gray-500 transition-all duration-200
           peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base
           peer-focus:top-2 peer-focus:-translate-y-0 peer-focus:text-xs
           peer-focus:text-blue-600
           peer-not-placeholder-shown:top-2
           peer-not-placeholder-shown:-translate-y-0
           peer-not-placeholder-shown:text-xs"
  >
    Etunimi
  </label>
</div>

<div class="relative mt-5">
  <input
    id="sukunimi"
    v-model="sukunimi"
    type="text"
    placeholder=" "
    class="peer w-full rounded-lg border-1 px-3 pt-5 pb-2 shadow-xl
           focus:border-blue-500 focus:outline-none"
           required
  >

  <label
    for="sukunimi"
    class="pointer-events-none absolute left-3 top-1/2 origin-left
           -translate-y-1/2 text-gray-500 transition-all duration-200
           peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base
           peer-focus:top-2 peer-focus:-translate-y-0 peer-focus:text-xs
           peer-focus:text-blue-600
           peer-not-placeholder-shown:top-2
           peer-not-placeholder-shown:-translate-y-0
           peer-not-placeholder-shown:text-xs"
  >
    Sukunimi
  </label>
</div>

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

        <p v-if="viesti" role="alert" class="mt-3 text-sm text-red-600">
          {{ viesti }}
        </p>

        <button
          type="submit"
          :disabled="rekisteroimassa"
          class="mt-6 min-w-full rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-blue-500/25 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-blue-500/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:translate-y-0"
        >
          {{ rekisteroimassa ? 'Rekisteröidään...' : 'Rekisteröidy' }}
        </button>
        <button
          type="button"
          @click="emit('login')"
          class="mt-3 min-w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition duration-200 hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:bg-blue-100"
        >
          Siirry kirjautumiseen
        </button>
      </form>
      </div>
    </div>
</template>