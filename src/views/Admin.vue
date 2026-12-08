<script setup lang="js">
import { onMounted, ref } from 'vue'

const emit = defineEmits(['etusivu'])

const latauksessa = ref(true)
const viesti = ref('')
const virhe = ref('')
const aktiivinenValilehti = ref('yleisnakyma')
const tyypit = ref([])
const merkit = ref([])
const mallit = ref([])
const kayttajat = ref([])
const autot = ref([])

const uusiTyyppi = ref('')
const uusiMerkki = ref('')
const uusiMalli = ref('')
const uusiMallimerkki = ref('')

async function apiPyyntö(posti) {
  const vastaus = await fetch('/Api/api.php', {
    method: 'POST',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(posti),
  })
  const data = await vastaus.json()
  if (!vastaus.ok) {
    throw new Error(data.message || 'Pyyntö epäonnistui.')
  }
  return data
}

async function lataaTiedot() {
  latauksessa.value = true
  virhe.value = ''
  try {
    const data = await apiPyyntö({ posti: 'admintiedot' })
    tyypit.value = data.tyypit || []
    merkit.value = data.merkit || []
    mallit.value = data.mallit || []
    kayttajat.value = data.kayttajat || []
    autot.value = data.autot || []
  } catch (error) {
    virhe.value = error.message
  } finally {
    latauksessa.value = false
  }
}

async function suorita(pyyntö, viestiTeksti) {
  viesti.value = ''
  virhe.value = ''
  try {
    await apiPyyntö(pyyntö)
    viesti.value = viestiTeksti
    await lataaTiedot()
  } catch (error) {
    virhe.value = error.message
  }
}

async function lisaaTyyppi() {
  await suorita({ posti: 'tyyppilisays', tyyppi: uusiTyyppi.value }, 'Ajoneuvolaji lisätty.')
  uusiTyyppi.value = ''
}

async function lisaaMerkki() {
  await suorita({ posti: 'merkinlisays', merkki: uusiMerkki.value }, 'Merkki lisätty.')
  uusiMerkki.value = ''
}

async function lisaaMalli() {
  await suorita(
    { posti: 'mallinlisays', malli: uusiMalli.value, merkki: Number(uusiMallimerkki.value) },
    'Malli lisätty.',
  )
  uusiMalli.value = ''
  uusiMallimerkki.value = ''
}

function poista(tyyppi, id, nimi) {
  if (!window.confirm(`Poistetaanko ${nimi}?`)) return
  suorita({ posti: 'adminpoisto', tyyppi, id }, `${nimi} poistettu.`)
}

function muutaKayttajanTilaa(kayttaja) {
  const aktiivinen = Number(kayttaja.aktiivinen) === 1
  const toiminto = aktiivinen ? 'deaktivoida' : 'aktivoida'
  if (!window.confirm(`Haluatko ${toiminto} käyttäjän ${kayttaja.sahkoposti}?`)) return
  suorita(
    {
      posti: 'adminKayttajaTila',
      kayttajaID: kayttaja.kayttajaID,
      aktiivinen: aktiivinen ? 0 : 1,
    },
    aktiivinen ? 'Käyttäjätili deaktivoitu.' : 'Käyttäjätili aktivoitu.',
  )
}

onMounted(lataaTiedot)
</script>

<template>
  <section class="mx-auto min-h-screen w-full max-w-7xl px-4 py-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
      <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Ylläpito</p>
        <h1 class="mt-1 text-3xl font-bold text-slate-900">Admin-näkymä</h1>
      </div>
      <button type="button" @click="emit('etusivu')" class="rounded-lg border border-slate-300 bg-white px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">
        Palaa etusivulle
      </button>
    </div>

    <p v-if="latauksessa" class="rounded-lg bg-slate-100 px-4 py-3 text-slate-700">Ladataan hallintotietoja...</p>
    <p v-if="viesti" role="status" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700">{{ viesti }}</p>
    <p v-if="virhe" role="alert" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">{{ virhe }}</p>

    <template v-if="!latauksessa">
      <div class="mb-6 grid grid-cols-2 gap-3 md:grid-cols-4">
        <button type="button" :class="aktiivinenValilehti === 'yleisnakyma' ? 'bg-slate-900 text-white' : 'bg-white text-slate-700'" class="rounded-lg border px-4 py-3 font-semibold" @click="aktiivinenValilehti = 'yleisnakyma'">Yleisnäkymä</button>
        <button type="button" :class="aktiivinenValilehti === 'luokat' ? 'bg-slate-900 text-white' : 'bg-white text-slate-700'" class="rounded-lg border px-4 py-3 font-semibold" @click="aktiivinenValilehti = 'luokat'">Ajoneuvoluokat</button>
        <button type="button" :class="aktiivinenValilehti === 'kayttajat' ? 'bg-slate-900 text-white' : 'bg-white text-slate-700'" class="rounded-lg border px-4 py-3 font-semibold" @click="aktiivinenValilehti = 'kayttajat'">Käyttäjät</button>
        <button type="button" :class="aktiivinenValilehti === 'autot' ? 'bg-slate-900 text-white' : 'bg-white text-slate-700'" class="rounded-lg border px-4 py-3 font-semibold" @click="aktiivinenValilehti = 'autot'">Ajoneuvot</button>
      </div>

      <div v-if="aktiivinenValilehti === 'yleisnakyma'" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <article class="rounded-xl border bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Ajoneuvolajit</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ tyypit.length }}</p></article>
        <article class="rounded-xl border bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Merkit</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ merkit.length }}</p></article>
        <article class="rounded-xl border bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Mallit</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ mallit.length }}</p></article>
        <article class="rounded-xl border bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Käyttäjät</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ kayttajat.length }}</p></article>
        <article class="rounded-xl border bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">Ajoneuvot</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ autot.length }}</p></article>
      </div>

      <div v-if="aktiivinenValilehti === 'luokat'" class="grid gap-6 lg:grid-cols-2">
        <article class="rounded-xl border bg-white p-5 shadow-sm">
          <h2 class="mb-4 text-xl font-bold text-slate-900">Ajoneuvolajit</h2>
          <form class="mb-4 flex gap-2" @submit.prevent="lisaaTyyppi">
            <input v-model="uusiTyyppi" required maxlength="80" placeholder="Uusi ajoneuvolaji" class="min-w-0 flex-1 rounded-lg border px-3 py-2" />
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white">Lisää</button>
          </form>
          <ul class="divide-y">
            <li v-for="tyyppi in tyypit" :key="tyyppi.AjoneuvolajiID" class="flex items-center justify-between gap-3 py-3">
              <span>{{ tyyppi.laji }}</span>
              <button type="button" @click="poista('tyyppi', tyyppi.AjoneuvolajiID, tyyppi.laji)" class="text-sm font-semibold text-red-600">Poista</button>
            </li>
          </ul>
        </article>

        <article class="rounded-xl border bg-white p-5 shadow-sm">
          <h2 class="mb-4 text-xl font-bold text-slate-900">Merkit</h2>
          <form class="mb-4 flex gap-2" @submit.prevent="lisaaMerkki">
            <input v-model="uusiMerkki" required maxlength="80" placeholder="Uusi merkki" class="min-w-0 flex-1 rounded-lg border px-3 py-2" />
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white">Lisää</button>
          </form>
          <ul class="divide-y">
            <li v-for="merkki in merkit" :key="merkki.merkkiID" class="flex items-center justify-between gap-3 py-3">
              <span>{{ merkki.merkki }}</span>
              <button type="button" @click="poista('merkki', merkki.merkkiID, merkki.merkki)" class="text-sm font-semibold text-red-600">Poista</button>
            </li>
          </ul>
        </article>

        <article class="rounded-xl border bg-white p-5 shadow-sm lg:col-span-2">
          <h2 class="mb-4 text-xl font-bold text-slate-900">Mallit</h2>
          <form class="mb-4 flex flex-wrap gap-2" @submit.prevent="lisaaMalli">
            <input v-model="uusiMalli" required maxlength="50" placeholder="Mallin nimi" class="min-w-52 flex-1 rounded-lg border px-3 py-2" />
            <select v-model="uusiMallimerkki" required class="rounded-lg border px-3 py-2">
              <option value="" disabled>Valitse merkki</option>
              <option v-for="merkki in merkit" :key="merkki.merkkiID" :value="merkki.merkkiID">{{ merkki.merkki }}</option>
            </select>
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white">Lisää</button>
          </form>
          <ul class="grid gap-2 md:grid-cols-2">
            <li v-for="malli in mallit" :key="malli.malliID" class="flex items-center justify-between gap-3 rounded-lg border px-3 py-3">
              <span><b>{{ malli.merkinNimi }}</b> {{ malli.malli }}</span>
              <button type="button" @click="poista('malli', malli.malliID, malli.malli)" class="text-sm font-semibold text-red-600">Poista</button>
            </li>
          </ul>
        </article>
      </div>

      <div v-if="aktiivinenValilehti === 'kayttajat'" class="overflow-x-auto rounded-xl border bg-white">
        <table class="w-full text-left">
          <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="px-4 py-3">Nimi</th><th class="px-4 py-3">Sähköposti</th><th class="px-4 py-3">Aktiivinen</th><th class="px-4 py-3">Rooli</th><th class="px-4 py-3">Toiminto</th></tr></thead>
          <tbody>
            <tr v-for="kayttaja in kayttajat" :key="kayttaja.kayttajaID" class="border-t">
              <td class="px-4 py-3">{{ kayttaja.etunimi }} {{ kayttaja.sukunimi }}</td>
              <td class="px-4 py-3">{{ kayttaja.sahkoposti }}</td>
              <td class="px-4 py-3">
                <span :class="Number(kayttaja.aktiivinen) === 1 ? 'text-emerald-700' : 'text-slate-500'">
                  {{ Number(kayttaja.aktiivinen) === 1 ? 'Kyllä' : 'Ei' }}
                </span>
              </td>
              <td class="px-4 py-3">
                {{ kayttaja.rooli === 'kayttaja' ? 'käyttäjä' : kayttaja.rooli }}
              </td>
              <td class="px-4 py-3">
                <button v-if="kayttaja.rooli !== 'admin'" type="button" @click="muutaKayttajanTilaa(kayttaja)" :class="Number(kayttaja.aktiivinen) === 1 ? 'text-red-600' : 'text-emerald-700'" class="font-semibold">
                  {{ Number(kayttaja.aktiivinen) === 1 ? 'Deaktivoi' : 'Aktivoi' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div v-if="aktiivinenValilehti === 'autot'" class="overflow-x-auto rounded-xl border bg-white">
        <table class="w-full text-left">
          <thead class="bg-slate-50 text-sm text-slate-600"><tr><th class="px-4 py-3">Ajoneuvo</th><th class="px-4 py-3">Vuosimalli</th><th class="px-4 py-3">Hinta</th><th class="px-4 py-3">Tila</th><th class="px-4 py-3">Toiminto</th></tr></thead>
          <tbody>
            <tr v-for="auto in autot" :key="auto.autoID" class="border-t">
              <td class="px-4 py-3">{{ auto.merkkiteksti }} {{ auto.malliteksti }}</td>
              <td class="px-4 py-3">{{ auto.vuosimalli }}</td>
              <td class="px-4 py-3">{{ auto.hinta }} €</td>
              <td class="px-4 py-3">{{ auto.kauppatila }}</td>
              <td class="px-4 py-3"><button type="button" @click="poista('auto', auto.autoID, 'ajoneuvoilmoituksen')" class="font-semibold text-red-600">Poista</button></td>
            </tr>
          </tbody>
        </table>
      </div>
    </template>
  </section>
</template>