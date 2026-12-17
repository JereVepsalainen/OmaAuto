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
const vastaanottajanId = ref(null)
const vastaanottajanTila = ref('Vastaanottajaa ei valittu')
const uusiTyyppi = ref('')
const hakuTyyppi = ref('')
const viestit = ref([])
const viestiTila = ref('')
const keskustelut = ref([])

async function lataaKeskustelut() {
  try {
    const params = new URLSearchParams({
      haku: 'viestikeskustelut',
    })
    const vastaus = await fetch(`/Api/api.php?${params.toString()}`, {
      credentials: 'include',
    })
    if (!vastaus.ok) {
      throw new Error(`API-virhe: ${vastaus.status}`)
    }
    keskustelut.value = await vastaus.json()
  } catch (error) {
    console.error('Keskustelujen lataus epäonnistui:', error)
  }
}

async function valitseKeskustelu(keskustelu) {
  vastaanottajanId.value = Number(keskustelu.vastaanottajaID)
  vastaanottajanNimi.value = `${keskustelu.etunimi} ${keskustelu.sukunimi}`
  vastaanottajanTila.value = ''
  await lataaViestit()
}

async function lataaViestit() {
  if (!vastaanottajanId.value) {
    return
  }

  try {
    const params = new URLSearchParams({
      haku: 'viestit',
      vastaanottaja: String(vastaanottajanId.value),
    })
    const vastaus = await fetch(`/Api/api.php?${params.toString()}`, {
      credentials: 'include',
    })
    if (!vastaus.ok) {
      throw new Error(`API-virhe: ${vastaus.status}`)
    }

    viestit.value = await vastaus.json()
  } catch (error) {
    console.error('Viestien lataus epäonnistui:', error)
    viestiTila.value = 'Viestien lataus epäonnistui.'
  }
}

async function lahetaViesti() {
  const teksti = uusiTyyppi.value.trim()
  if (!teksti || !vastaanottajanId.value) {
    viestiTila.value = teksti
      ? 'Vastaanottajaa ei valittu.'
      : 'Kirjoita viesti.'
    return
  }

  try {
    viestiTila.value = 'Lähetetään...'
    const vastaus = await fetch('/Api/api.php', {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        posti: 'lahetaviesti',
        vastaanottajaID: vastaanottajanId.value,
        viesti: teksti,
      }),
    })
    const data = await vastaus.json()
    if (!vastaus.ok) {
      throw new Error(data.message || `API-virhe: ${vastaus.status}`)
    }

    uusiTyyppi.value = ''
    viestiTila.value = ''
    await lataaViestit()
    await lataaKeskustelut()
  } catch (error) {
    viestiTila.value = error.message || 'Viestin lähetys epäonnistui.'
  }
}


onMounted(async () => {
  await lataaKeskustelut()

  if (!props.autoId) {
    if (keskustelut.value.length) {
      await valitseKeskustelu(keskustelut.value[0])
    }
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
    if (
      !Array.isArray(autot) ||
      typeof autot[0]?.omistaja !== 'string' ||
      !Number.isInteger(Number(autot[0]?.omistajaID))
    ) {
      throw new Error('Ajoneuvon omistajaa ei löytynyt.')
    }

    vastaanottajanNimi.value = autot[0].omistaja
    vastaanottajanId.value = Number(autot[0].omistajaID)
    await lataaViestit()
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
      <input v-model="hakuTyyppi" maxlength="50" placeholder="Etsi..." class="min-w-0 rounded-lg border px-3 py-1" />
            <button type="submit" class="rounded-lg bg-white-600 px-2 py-2 font-semibold text-gray">
            <font-awesome-icon :icon="faMagnifyingGlass" aria-hidden="true" />
          </button>
          <button
            v-for="keskustelu in keskustelut.filter((item) =>
              `${item.etunimi} ${item.sukunimi}`.toLowerCase().includes(hakuTyyppi.toLowerCase())
            )"
            :key="keskustelu.ryhmaID"
            type="button"
            class="block w-[calc(100%-1.25rem)] text-left border-b border-slate-200 py-3 pr-2"
            :class="Number(keskustelu.vastaanottajaID) === vastaanottajanId ? 'bg-slate-100' : ''"
            @click="valitseKeskustelu(keskustelu)"
          >
            <span class="block font-semibold text-black">
              {{ keskustelu.etunimi }} {{ keskustelu.sukunimi }}
            </span>
            <span class="block truncate text-sm text-slate-500">
              {{ keskustelu.viimeisinViesti || 'Ei viestejä' }}
            </span>
          </button>
          <p v-if="!keskustelut.length" class="py-3 text-sm text-slate-500">Ei keskusteluja.</p>
      </div>
      <div class="flex flex-col">
        <div class="flex items-center w-100 drop-shadow-xl/30 bg-white shadow-xl p-4 border-1">
          <p class="text-black">
            {{ vastaanottajanNimi || vastaanottajanTila }}
            <span v-if="vastaanottajanId !== null" class="text-sm text-slate-500">
              (ID: {{ vastaanottajanId }})
            </span>
          </p>
        </div>
        <div class="flex flex-col">
        <div class="flex flex-col w-100 h-175 drop-shadow-xl/30 bg-white shadow-xl p-4 border-1 overflow-y-auto">
          <span v-for="viesti in viestit" :key="viesti.viestiID"
             class=" break-all  inline-block max-w-[80%] rounded-lg px-3 py-2"
             :class="Number(viesti.lahettajaID) === vastaanottajanId ? 'self-start bg-slate-100' : 'self-end bg-blue-100'">
            {{ viesti.viesti }} 
        </span>
          <p v-for="viesti in viestit" :key="viesti.viestiID"
             class="max-w-[80%] bg-white px-2 text-xs "
             :class="Number(viesti.lahettajaID) === vastaanottajanId ? 'self-start bg-slate-100' : 'self-end bg-blue-100'">
            {{ viesti.aika }} 
          </p>
          
          
          <p v-if="!viestit.length" class="text-sm text-slate-500">Ei vielä viestejä.</p>
          <p v-if="viestiTila" class="text-sm text-slate-500">{{ viestiTila }}</p>
        </div>
        <div class="flex items-center justify-center drop-shadow-xl/30 bg-white shadow-xl p-4 border-1 gap-2">
          <input v-model="uusiTyyppi" maxlength="300" placeholder="Kirjoita viesti..." class="min-w-0 rounded-lg border px-3 py-1" />
            <button type="button" @click="lahetaViesti" class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-2 py-2 text-sm font-semibold text-white shadow-md shadow-blue-500/25 transition duration-200 hover:-translate-y-0.5 hover:scale-105 hover:shadow-lg hover:shadow-blue-500/30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:translate-y-0">
            <font-awesome-icon :icon="faPaperPlane" aria-hidden="true" />
          </button>
        </div>
      </div>
        </div>
      </div>
      
            
    
    

      
</template>