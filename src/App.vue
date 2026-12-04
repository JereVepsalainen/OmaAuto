<script setup>
import { ref } from 'vue'
import Header from './components/header.vue'
import Footer from './components/footer.vue'
import Etusivu from './views/Etusivu.vue'
import Kirjautuminen from './views/Kirjautuminen.vue'
import Rekisteroityminen from './views/Rekisteroityminen.vue'
import Myyajoneuvo from './views/Myyajoneuvo.vue'

const nykyinenNakyma = ref('etusivu')
const kirjautunutSahkoposti = ref('')
</script>

<template>
  <div class="min-h-screen flex flex-col">
    <Header
      v-if="nykyinenNakyma === 'etusivu' || nykyinenNakyma === 'myyajoneuvo'"
      :user-email="kirjautunutSahkoposti"
      @login="nykyinenNakyma = 'kirjautuminen'"
      @signup="nykyinenNakyma = 'rekisteroityminen'"
      @etusivu="nykyinenNakyma = 'etusivu'"
      @myyajoneuvo="nykyinenNakyma = 'myyajoneuvo'"
    />
    <main class="flex-grow">
      <Etusivu v-if="nykyinenNakyma === 'etusivu'" />
      <Kirjautuminen
        v-else-if="nykyinenNakyma === 'kirjautuminen'"
        @kirjauduttu="kirjautunutSahkoposti = $event"
        @signup="nykyinenNakyma = 'rekisteroityminen'"
        @etusivu="nykyinenNakyma = 'etusivu'"
      />
      <Myyajoneuvo
        v-else-if="nykyinenNakyma === 'myyajoneuvo'"
        @etusivu="nykyinenNakyma = 'etusivu'"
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





