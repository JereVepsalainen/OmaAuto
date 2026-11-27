<script setup>
import { ref } from 'vue'
import Header from './components/header.vue'
import Footer from './components/footer.vue'
import Etusivu from './views/Etusivu.vue'
import Kirjautuminen from './views/Kirjautuminen.vue'
import Rekisteroityminen from './views/Rekisteroityminen.vue'

const nykyinenNakyma = ref('etusivu')
</script>

<template>
  <div v-if="nykyinenNakyma === 'etusivu'" class="min-h-screen flex flex-col">
    <Header
      @login="nykyinenNakyma = 'kirjautuminen'"
      @signup="nykyinenNakyma = 'rekisteroityminen'"
      @etusivu="nykyinenNakyma = 'etusivu'"
    />
    <main class="flex-grow">
      <Etusivu />
    </main>
    <Footer />
    </div>
  <Kirjautuminen
    v-else-if="nykyinenNakyma === 'kirjautuminen'"
    @signup="nykyinenNakyma = 'rekisteroityminen'"
    @etusivu="nykyinenNakyma = 'etusivu'"
  />
  <Rekisteroityminen
    v-else
    @login="nykyinenNakyma = 'kirjautuminen'"
    @etusivu="nykyinenNakyma = 'etusivu'"
  />
</template>





