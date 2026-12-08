<script setup>
import { ref } from 'vue'
import Header from './components/header.vue'
import Footer from './components/footer.vue'
import Etusivu from './views/Etusivu.vue'
import Kirjautuminen from './views/Kirjautuminen.vue'
import Rekisteroityminen from './views/Rekisteroityminen.vue'
import Myyajoneuvo from './views/Myyajoneuvo.vue'
import Autonakyma from './views/TiettyAuto.vue'

const nykyinenNakyma = ref(
  new URLSearchParams(window.location.search).has('auto') ? 'autonakyma' : 'etusivu'
)

function naytaEtusivu() {
  const params = new URLSearchParams(window.location.search)
  params.delete('auto')
  const query = params.toString()
  const uusiOsoite = `${window.location.pathname}${query ? `?${query}` : ''}${window.location.hash}`
  window.history.replaceState(null, '', uusiOsoite)
  nykyinenNakyma.value = 'etusivu'
}
</script>

<template>
  <div class="min-h-screen flex flex-col">
    <Header
      v-if="nykyinenNakyma === 'etusivu' || nykyinenNakyma === 'myyajoneuvo' || nykyinenNakyma === 'autonakyma'"
      @login="nykyinenNakyma = 'kirjautuminen'"
      @signup="nykyinenNakyma = 'rekisteroityminen'"
      @etusivu="naytaEtusivu"
      @myyajoneuvo="nykyinenNakyma = 'myyajoneuvo'"
      @autonakyma="nykyinenNakyma = 'autonakyma'"
    />
    <main class="flex-grow">
      <Etusivu v-if="nykyinenNakyma === 'etusivu'" />
      <Kirjautuminen
        v-else-if="nykyinenNakyma === 'kirjautuminen'"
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
      <Rekisteroityminen
        v-else
        @login="nykyinenNakyma = 'kirjautuminen'"
        @etusivu="nykyinenNakyma = 'etusivu'"
      />

    </main>
    <Footer v-if="nykyinenNakyma === 'etusivu' || nykyinenNakyma === 'myyajoneuvo'" />
  </div>
</template>





