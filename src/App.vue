<script setup>
import Header from './components/header.vue'
import Footer from './components/footer.vue'
</script>

<template>
<div class="min-h-screen flex flex-col">
  <Header />
  <main class="flex-grow">
  <RouterView />
  </main>
  <Footer />
  </div>
</template>



