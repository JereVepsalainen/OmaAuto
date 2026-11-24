<script setup lang="js">
import { ref } from 'vue'

// Optional: Mobile menu state

</script>

<template>
  <header class="w-full border-b bg-white shadow-sm">
    <div class="flex w-full items-center justify-between px-6 py-4">
      
      
      <!-- Brand / Logo -->
      <a href="/" class="flex items-center space-x-2 text-medium font-bold">
        <span>Automyynti</span>
      </a>

      <!-- Desktop Navigation -->
      <nav class="items-center space-x-6">
        <div class="md:flex">
          <div class="md:shrink-0">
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
        </div>
        </div>
      </nav>
      

      <!-- Action Buttons -->
      <div class="flex items-center gap-2">
        <a
          href="/login"
          class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white hover:bg-indigo-500"
        >
          Kirjaudu
        </a>
        <a
          href="/login"
          class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white hover:bg-indigo-500"
        >
          Myy ajoneuvosi
        </a>
      </div>

      

      <!-- Mobile Menu Toggle Button -->
      
    </div>

    <!-- Mobile Navigation Dropdown -->
   
  </header>
</template>

<style scoped>
/* Add any custom or scoped styling if not using utility classes */
</style>