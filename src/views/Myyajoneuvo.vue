<script setup lang="js">
const emit = defineEmits(['etusivu'])
</script>

<template>
<h1>s</h1>
<button type="button" @click="emit('etusivu')" class="rounded-full bg-blue-500 px-2 py-2 text-sm font-medium text-white min-w-full transition duration-300 ease-in-out hover:-translate-y-1 hover:scale-100 hover:bg-indigo-500 mt-6">
      
     Siirry etusivulle
    </button>
</template>