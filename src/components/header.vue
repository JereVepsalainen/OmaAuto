<script setup lang="js">
import { ref } from 'vue'

// Optional: Mobile menu state
const isMobileMenuOpen = ref(false)

const toggleMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}
</script>

<template>
  <header class="w-full border-b bg-white shadow-sm">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
      
      <!-- Brand / Logo -->
      <a href="/" class="flex items-center space-x-2 text-xl font-bold">
        <img src="../assets/vite.svg" alt="Logo" class="h-8 w-8" />
        <span>Automyynti</span>
      </a>

      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center space-x-6">
        <a
          href="/"
          class="text-gray-700 hover:text-blue-600"
        >
          Home
        </a>
        <a
          href="/about"
          class="text-gray-700 hover:text-blue-600"
        >
          About
        </a>
        <a
          href="/contact"
          class="text-gray-700 hover:text-blue-600"
        >
          Contact
        </a>
      </nav>

      <!-- Action Button / CTA -->
      <div class="hidden md:block">
        <a
          href="/login"
          class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        >
          Kirjaudu
        </a>
      </div>

      <!-- Mobile Menu Toggle Button -->
      <button 
        @click="toggleMenu" 
        class="md:hidden p-2 text-gray-600 focus:outline-none"
        aria-label="Toggle Navigation Menu"
      >
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path 
            v-if="!isMobileMenuOpen" 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            stroke-width="2" 
            d="M4 6h16M4 12h16M4 18h16" 
          />
          <path 
            v-else 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            stroke-width="2" 
            d="M6 18L18 6M6 6l12 12" 
          />
        </svg>
      </button>
    </div>

    <!-- Mobile Navigation Dropdown -->
    <div v-if="isMobileMenuOpen" class="md:hidden border-t px-4 pt-2 pb-4 space-y-2 bg-white">
      <a href="/" @click="isMobileMenuOpen = false" class="block py-2 text-gray-700">Home</a>
      <a href="/about" @click="isMobileMenuOpen = false" class="block py-2 text-gray-700">About</a>
      <a href="/contact" @click="isMobileMenuOpen = false" class="block py-2 text-gray-700">Contact</a>
      <a href="/login" @click="isMobileMenuOpen = false" class="block py-2 text-blue-600 font-medium">Sign In</a>
    </div>
  </header>
</template>

<style scoped>
/* Add any custom or scoped styling if not using utility classes */
</style>