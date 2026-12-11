<script setup lang="js">
import { onMounted, ref } from 'vue';
import {faMagnifyingGlass, faPaperPlane} from '@fortawesome/free-solid-svg-icons'

const emit = defineEmits(['etusivu'])

const props = defineProps({
  autoId: {
    type: String,
    default: '',
  },
})
const vastaanottajanNimi = ref('')
const vastaanottajanTila = ref('Vastaanottajaa ei valittu')

onMounted(async () => {
  if (!props.autoId) {
    return
  }

  vastaanottajanTila.value = 'Ladataan vastaanottajaa...'

  try {
    const params = new URLSearchParams({
      haku: 'autotieto',
      auto: props.autoId,
    })
    const vastaus = await fetch(`/Api/api.php?${params.toString()}`, {
      credentials: 'include',
    })

    if (!vastaus.ok) {
      throw new Error(`API-virhe: ${vastaus.status}`)
    }

    const autot = await vastaus.json()
    if (!Array.isArray(autot) || typeof autot[0]?.omistaja !== 'string') {
      throw new Error('Ajoneuvon omistajaa ei löytynyt.')
    }

    vastaanottajanNimi.value = autot[0].omistaja
  } catch (error) {
    console.error('Vastaanottajan nimen haku epäonnistui:', error)
    vastaanottajanTila.value = 'Vastaanottajan nimen haku epäonnistui.'
  }
})


</script>

<template>
  <div class="flex items-stretch items-center justify-center py-14">
    <div class="items-center justify-center w-74 drop-shadow-xl/30 bg-white shadow-xl  border-1 pl-5 ">
      <p class="text-black text-left pt-3 pl-2"><b>Viestit</b>
      </p>
      <input v-model="uusiTyyppi" maxlength="50" placeholder="Etsi..." class="min-w-0 rounded-lg border px-3 py-1" />
            <button type="submit" class="rounded-lg bg-white-600 px-2 py-2 font-semibold text-gray">
            <font-awesome-icon :icon="faMagnifyingGlass" aria-hidden="true" />
          </button>
          
      </div>
      <div class="flex flex-col">
        <div class="flex items-center w-100 drop-shadow-xl/30 bg-white shadow-xl p-4 border-1">
          <p class="text-black">{{ vastaanottajanNimi || vastaanottajanTila }}</p>
        </div>
        <div class="flex flex-col">
        <div class="flex items-center justify-center w-100 h-175 drop-shadow-xl/30 bg-white shadow-xl p-4 border-1">
          <p></p>
        </div>
        <div class="flex items-center justify-center drop-shadow-xl/30 bg-white shadow-xl p-4 border-1 gap-2">
          <input v-model="uusiTyyppi" maxlength="50" placeholder="Kirjoita viesti..." class="min-w-0 rounded-lg border px-3 py-1" />
            <button type="submit" class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-2 py-2 text-sm font-semibold text-white shadow-md shadow-blue-500/25 transition duration-200 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg hover:shadow-blue-500/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:translate-y-0">
            <font-awesome-icon :icon="faPaperPlane" aria-hidden="true" />
          </button>
        </div>
      </div>
        </div>
      </div>
      
            
    
    

      
</template>