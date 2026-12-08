<script setup>
import { ref, nextTick } from 'vue'
import { faMessage } from '@fortawesome/free-solid-svg-icons'

const isOpen = ref(true)
const draft = ref('')
const messages = ref([
  { id: 1, sender: 'bot', text: 'Hi! How can I help?' }
])
const listEl = ref(null)

async function sendMessage() {
  const text = draft.value.trim()
  if (!text) return

  messages.value.push({ id: Date.now(), sender: 'user', text })
  draft.value = ''

  await nextTick()
  if (listEl.value) {
    listEl.value.scrollTop = listEl.value.scrollHeight
  }
}
</script>

<template>
  <div class="fixed bottom-5 right-5 z-[1000] font-sans">
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      enter-to-class="translate-y-0 opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="translate-y-0 opacity-100"
      leave-to-class="translate-y-2 opacity-0"
    >
      <section
        v-if="isOpen"
        aria-label="Chat window"
        class="mb-3 flex h-[420px] max-h-[calc(100vh-7rem)] w-80 max-w-[calc(100vw-2.5rem)] flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl"
      >
        <header class="flex items-center justify-between border-b border-gray-200 px-3 py-2.5">
          <span class="font-semibold text-gray-900">Keskustelu</span>
          <button
            type="button"
            @click="isOpen = false"
            aria-label="Close chat"
            class="rounded-md px-2 py-1 text-xl leading-none text-gray-500 hover:bg-gray-100 hover:text-gray-900"
          >
            ×
          </button>
        </header>

        <div ref="listEl" class="flex flex-1 flex-col gap-2 overflow-y-auto p-3">
          <div
            v-for="msg in messages"
            :key="msg.id"
            :class="[
              'max-w-[80%] rounded-[10px] px-3 py-2 text-sm',
              msg.sender === 'user' ? 'self-end bg-blue-100' : 'bg-gray-100',
            ]"
          >
            {{ msg.text }}
          </div>
        </div>

        <form
          class="flex items-center gap-2 border-t border-gray-200 p-3"
          @submit.prevent="sendMessage"
        >
          <input
            v-model="draft"
            type="text"
            placeholder="Type a message..."
            class="min-w-0 flex-1 rounded-lg border border-gray-300 px-2.5 py-2 text-sm focus:border-blue-500 focus:outline-none"
          />
          <button
            type="submit"
            class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
          >
            Lähetä
          </button>
        </form>
      </section>
    </Transition>

    <button
      type="button"
      class="rounded-full bg-blue-600 px-5 py-3 font-semibold text-white shadow-lg hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600"
      @click="isOpen = !isOpen"
      :aria-expanded="isOpen"
      
   
    >
      {{ isOpen ? 'Piilota' : 'Chat' }}
    </button>
  </div>
</template>