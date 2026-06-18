<script setup>
import { moviesData } from '../data/movies'
</script>

<template>
  <section>
    <div class="mb-8 flex flex-col gap-3 rounded-[2rem] border border-white/10 bg-slate-900/70 p-6 shadow-2xl shadow-black/20 sm:p-8">
      <span class="w-fit rounded-full bg-red-600/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.3em] text-red-400 ring-1 ring-red-500/20">
        Now Streaming
      </span>
      <div class="max-w-3xl">
        <h1 class="text-3xl font-black tracking-tight text-white sm:text-5xl">
          ភាពយន្តទាំងអស់
        </h1>
        <p class="mt-3 text-sm leading-6 text-slate-400 sm:text-base">
          Browse curated films by title, year, genre, and director in a cinematic dark-mode layout.
        </p>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
      <article
        v-for="movie in moviesData"
        :key="movie.id"
        class="movie-card"
      >
        <div class="mb-5 flex items-start justify-between gap-4">
          <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-red-600 via-fuchsia-700 to-slate-950 text-2xl font-black text-white shadow-lg shadow-red-950/30">
            {{ movie.title.charAt(0).toUpperCase() }}
          </div>
          <RouterLink
            :to="{ name: 'genre', params: { slug: movie.genre } }"
            class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-slate-200 ring-1 ring-white/10 transition hover:bg-red-600 hover:text-white"
          >
            {{ movie.genre }}
          </RouterLink>
        </div>

        <h2 class="text-xl font-bold tracking-tight text-white">
          {{ movie.title }}
        </h2>
        <p class="mt-1 text-sm font-medium text-slate-400">
          ឆ្នាំបញ្ចាំង: <span class="text-slate-200">{{ movie.year }}</span>
        </p>
        <p class="mt-4 line-clamp-2 text-sm leading-6 text-slate-400">
          {{ movie.synopsis }}
        </p>

        <RouterLink
          :to="{ name: 'movie', params: { id: movie.id } }"
          class="mt-6 inline-flex items-center gap-2 rounded-full bg-red-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20"
        >
          មើលលម្អិត
          <span aria-hidden="true">→</span>
        </RouterLink>
      </article>
    </div>
  </section>
</template>

<style scoped>
@reference "tailwindcss";

.movie-card {
  @apply relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900/80 p-5 shadow-2xl shadow-black/20 transition duration-300 hover:-translate-y-1 hover:border-red-500/40 hover:bg-slate-800/90;
}

.movie-card::before {
  @apply pointer-events-none absolute inset-0 bg-gradient-to-br from-red-500/10 via-transparent to-fuchsia-500/10 opacity-0 transition duration-300;
  content: "";
}

.movie-card > * {
  @apply relative;
}
</style>