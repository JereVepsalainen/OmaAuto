<script setup>
import Header from './components/header.vue'
import Footer from './components/footer.vue'
import Etusivu from './views/Etusivu.vue'
</script>

<template>
  <div class="min-h-screen flex flex-col">
    <Header />
    <main class="flex-grow">
      <Etusivu />
    </main>
    <Footer />
  </div>
</template>



