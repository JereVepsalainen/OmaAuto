<script setup>
import { ref } from 'vue'
import Header from './components/header.vue'
import Footer from './components/footer.vue'
import Etusivu from './views/Etusivu.vue'
import Kirjautuminen from './views/Kirjautuminen.vue'
import Rekisteroityminen from './views/Rekisteroityminen.vue'
import Myyajoneuvo from './views/Myyajoneuvo.vue'
import Admin from './views/Admin.vue'

const nykyinenNakyma = ref('etusivu')
const kirjautunutSahkoposti = ref('')
const kayttajanRooli = ref('')

function paivitaKirjautuminen(kayttaja) {
  kirjautunutSahkoposti.value = kayttaja.sahkoposti
  kayttajanRooli.value = kayttaja.rooli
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
    kayttajanRooli.value = ''
    nykyinenNakyma.value = 'etusivu'
  }
}
</script>

<template>
  <div class="min-h-screen flex flex-col">
    <Header
      v-if="nykyinenNakyma === 'etusivu' || nykyinenNakyma === 'myyajoneuvo' || nykyinenNakyma === 'admin'"
      :user-email="kirjautunutSahkoposti"
      :user-role="kayttajanRooli"
      @login="nykyinenNakyma = 'kirjautuminen'"
      @signup="nykyinenNakyma = 'rekisteroityminen'"
      @etusivu="naytaEtusivu"
      @myyajoneuvo="nykyinenNakyma = 'myyajoneuvo'"
      @admin="nykyinenNakyma = 'admin'"
      @logout="kirjauduUlos"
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
        @etusivu="naytaEtusivu"
      />
      <Autonakyma
        v-else-if="nykyinenNakyma === 'autonakyma'"
        @etusivu="naytaEtusivu"
      />
      <Admin
        v-else-if="nykyinenNakyma === 'admin'"
        @etusivu="nykyinenNakyma = 'etusivu'"
      />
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





