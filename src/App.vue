<script setup>
import { onBeforeUnmount, ref, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()
const searchQuery = ref(route.query.q || '')
let searchTimer = null

function handleSearch() {
  if (searchTimer) clearTimeout(searchTimer)

  searchTimer = setTimeout(() => {
    router.push({ name: 'search', query: { q: searchQuery.value } })
  }, 300)
}

onBeforeUnmount(() => {
  if (searchTimer) clearTimeout(searchTimer)
})

// ប្រសិនបើអ្នកប្រើប្រាស់លុបអក្សរលើ URL ឱ្យវាលុបក្នុងប្រអប់ដែរ
watch(() => route.query.q, (newQ) => {
  searchQuery.value = newQ || ''
})
</script>

<template>
  <div id="app" class="min-h-screen bg-slate-900 text-slate-100">
    <header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/80 backdrop-blur-xl">
      <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
        <RouterLink
          to="/"
          class="group flex items-center gap-3"
          active-class="opacity-100"
        >
          <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-600 text-lg font-black text-white shadow-lg shadow-red-600/30 transition group-hover:bg-red-500">
            MB
          </div>
          <div>
            <h2 class="text-lg font-black tracking-tight text-white">MovieBrowser</h2>
            <p class="text-xs font-medium text-slate-400">Discover your next favorite film</p>
          </div>
        </RouterLink>

        <nav class="flex w-full flex-col gap-3 sm:flex-row sm:items-center lg:w-auto">
          <RouterLink
            to="/"
            class="rounded-full px-4 py-2 text-sm font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white"
            active-class="bg-red-600 text-white"
          >
            Home
          </RouterLink>

          <div class="relative flex-1 sm:w-80">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-slate-500">⌕</span>
            <input
              v-model="searchQuery"
              @input="handleSearch"
              type="text"
              placeholder="Search movies..."
              class="w-full rounded-full border border-white/10 bg-slate-900 py-2.5 pl-10 pr-4 text-sm text-slate-100 outline-none transition placeholder:text-slate-500 focus:border-red-500 focus:ring-4 focus:ring-red-500/20"
            />
          </div>
        </nav>
      </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
      <RouterView />
    </main>
  </div>
</template>

<style>
@import "tailwindcss";

body {
  @apply min-h-screen bg-slate-900 text-slate-100 antialiased;
}

.router-link-active,
.router-link-exact-active {
  @apply text-red-400;
}
</style>