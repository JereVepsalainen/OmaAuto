<script setup lang="js">
import { ref } from 'vue'

// Optional: Mobile menu state
const isMobileMenuOpen = ref(false)

const toggleMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}
</script>

<template>
<footer class="bg-blue-900 text-gray-300">

<div class= "max-w-6xl mx-auto px-4 py-6 text-center">

<p class="text-sm">
Automyynti
</p>
<p class="text-sm">
Myy autosi helposti, osta viisaasti!
</p>


</div>
</footer>
</template>