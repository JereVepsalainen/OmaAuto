<script setup>
import { onMounted, ref } from 'vue'
import Header from './components/header.vue'
import Footer from './components/footer.vue'
import Etusivu from './views/Etusivu.vue'
import Kirjautuminen from './views/Kirjautuminen.vue'
import Rekisteroityminen from './views/Rekisteroityminen.vue'
import Myyajoneuvo from './views/Myyajoneuvo.vue'
import Autonakyma from './views/TiettyAuto.vue'
import Admin from './views/Admin.vue'
import Viesti from './views/Viesti.vue'
import Profiili from './views/profiili.vue'

const urlParametrit = new URLSearchParams(window.location.search)
const nykyinenNakyma = ref(
  urlParametrit.has('auto')
    ? 'autonakyma'
    : urlParametrit.has('muokkaa')
      ? 'myyajoneuvo'
      : urlParametrit.has('kayttajaID')
        ? 'profiili'
      : 'etusivu'
)
const muokattavaAutoID = urlParametrit.get('muokkaa') || ''
const kirjautunutSahkoposti = ref('')
const kirjautuneenKayttajanID = ref('')
const kayttajanRooli = ref('')
const viestinAutoId = ref('')



onMounted(async () => {
  try {
    const vastaus = await fetch('/Api/api.php?haku=kayttajatieto', {
      credentials: 'include',
    })

    if (vastaus.status === 401) {
      return
    }
    if (!vastaus.ok) {
      throw new Error(`API-virhe: ${vastaus.status}`)
    }

    const kayttajat = await vastaus.json()
    const kayttaja = Array.isArray(kayttajat) ? kayttajat[0] : null
    if ( 
      kayttaja &&
      typeof kayttaja.sahkoposti === 'string' &&
      typeof kayttaja.rooli === 'string' &&
      kayttaja.kayttajaID !== undefined &&
      kayttaja.kayttajaID !== null
    ) {
      paivitaKirjautuminen(kayttaja)
    }
  } catch (error) {
    console.error('Kirjautumistilan palautus epäonnistui:', error)
  }
})

function naytaEtusivu() {
  const params = new URLSearchParams(window.location.search)
  params.delete('auto')
  const query = params.toString()
  const uusiOsoite = `${window.location.pathname}${query ? `?${query}` : ''}${window.location.hash}`
  window.history.replaceState(null, '', uusiOsoite)
  nykyinenNakyma.value = 'etusivu'
}

function avaaViestit(autoId) {
viestinAutoId.value = typeof autoId === 'string' ? autoId : ''
  nykyinenNakyma.value = 'viesti'
}


function paivitaKirjautuminen(kayttaja) {
  kirjautunutSahkoposti.value = kayttaja.sahkoposti
  kirjautuneenKayttajanID.value = String(kayttaja.kayttajaID)
  kayttajanRooli.value = kayttaja.rooli
}

function avaaOmaProfiili(kayttajaID) {
  if (!kayttajaID) {
    console.error('Käyttäjän profiilia ei voi avata ilman käyttäjä-ID:tä.')
    return
  }

  const params = new URLSearchParams()
  params.set('kayttajaID', kayttajaID)
  window.history.replaceState(null, '', `${window.location.pathname}?${params.toString()}${window.location.hash}`)
  nykyinenNakyma.value = 'profiili'
}

async function kirjauduUlos() {
  try {
    await fetch('/Api/api.php', {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ posti: 'kirjauduulos' }),
    })
  } finally {
    kirjautunutSahkoposti.value = ''
    kirjautuneenKayttajanID.value = ''
    kayttajanRooli.value = ''
    nykyinenNakyma.value = 'etusivu'
  }
}
</script>

<template>
  <div class="min-h-screen flex flex-col">
    <Header
      v-if="nykyinenNakyma === 'etusivu' || nykyinenNakyma === 'myyajoneuvo' || nykyinenNakyma === 'autonakyma' || nykyinenNakyma === 'admin' || nykyinenNakyma === 'viesti' || nykyinenNakyma === 'profiili'"
      :user-email="kirjautunutSahkoposti"
      :user-id="kirjautuneenKayttajanID"
      :user-role="kayttajanRooli"
      @login="nykyinenNakyma = 'kirjautuminen'"
      @signup="nykyinenNakyma = 'rekisteroityminen'"
      @etusivu="naytaEtusivu"
      @myyajoneuvo="nykyinenNakyma = 'myyajoneuvo'"
      @admin="nykyinenNakyma = 'admin'"
      @viesti="avaaViestit"
      @logout="kirjauduUlos"
      @profiili="avaaOmaProfiili"
    />
    <main class="flex-grow">
      <Etusivu v-if="nykyinenNakyma === 'etusivu'" />
      <Kirjautuminen
        v-else-if="nykyinenNakyma === 'kirjautuminen'"
        @kirjauduttu="paivitaKirjautuminen"
        @signup="nykyinenNakyma = 'rekisteroityminen'"
        @etusivu="naytaEtusivu"
      />
      <Myyajoneuvo
        v-else-if="nykyinenNakyma === 'myyajoneuvo'"
        :auto-id="muokattavaAutoID"
        @etusivu="naytaEtusivu"
      />
      <Autonakyma
        v-else-if="nykyinenNakyma === 'autonakyma'"
        @etusivu="naytaEtusivu"
        @viesti="avaaViestit"
      />
      <Admin
        v-else-if="nykyinenNakyma === 'admin'"
        @etusivu="nykyinenNakyma = 'etusivu'"
      />
      <Viesti v-else-if="nykyinenNakyma === 'viesti'" 
      :auto-id="viestinAutoId"/>
      <Profiili v-else-if="nykyinenNakyma === 'profiili'" @logout="kirjauduUlos" />
      <Rekisteroityminen
        v-else
        @login="nykyinenNakyma = 'kirjautuminen'"
        @etusivu="nykyinenNakyma = 'etusivu'"
        @kirjauduttu="paivitaKirjautuminen"

      />

    </main>
    <Footer v-if="nykyinenNakyma === 'etusivu' || nykyinenNakyma === 'myyajoneuvo'" />
  </div>
</template>





