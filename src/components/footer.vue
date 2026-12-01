<script setup lang="js">
import { ref } from 'vue'
import { faCircleCheck, faClipboardList, faMoneyBillWave, faThumbsUp, } from '@fortawesome/free-solid-svg-icons'
import oaLogo from '../assets/OA.svg'

// Optional: Mobile menu state
const isMobileMenuOpen = ref(false)

const toggleMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}
</script>

<template>
<footer class="border-t bg-gray-50 border-gray-200 text-gray-600 px-6 py-10">

<div class= "flex flex-col gap-4 max-w-6xl mx-auto">

  <div class="grid grid-cols-1 items-start md:grid-cols-3">
    <div class="text-left font-bold">
      <img :src="oaLogo" alt="OmaAuto-logo" class="block h-25 w-25 object-contain" />
      <span class="block leading-tight">
        
      </span>
    </div>

    <div class="text-center">
      <span class="block leading-tight">
        
      </span>
    </div>

    <div class="text-right">
      <ul class="space-x-2 space-y-2 text-sm">
        <li>
          <font-awesome-icon :icon="faCircleCheck" aria-hidden="true" />
          Myy ajoneuvosi helposti verkossa</li>
          
          <li>
            <font-awesome-icon :icon="faClipboardList" aria-hidden="true" />
            Löydä ilmoitukset yhdestä paikasta</li>
      </ul>
      </div>
      <div class="text-left">
        <span class="block leading-tight">
      </span>
    </div>







    </div>
    </div>









</footer>
</template>