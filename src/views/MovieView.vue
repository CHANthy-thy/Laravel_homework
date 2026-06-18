<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { onBeforeRouteLeave, useRouter } from 'vue-router'
import { moviesData } from '../data/movies'

const props = defineProps({
  id: { type: String, required: true }
})

const router = useRouter()
const movie = ref(null)
const reviewText = ref('')
const submittedReview = ref('')

const isDirty = computed(() => reviewText.value.trim().length > 0)

function findMovie() {
  movie.value = moviesData.find(m => m.id === props.id) || null
}

function submitReview() {
  if (!isDirty.value) return

  submittedReview.value = reviewText.value
  reviewText.value = ''
}

onBeforeRouteLeave((_to, _from, next) => {
  if (!isDirty.value || window.confirm('You have unsaved review changes. Leave this page and lose them?')) {
    next()
  } else {
    next(false)
  }
})

onMounted(findMovie)
watch(() => props.id, findMovie) // តាមដានការផ្លាស់ប្តូរ ID
</script>

<template>
  <div v-if="movie" class="min-h-[calc(100vh-140px)]">
    <button
      @click="router.back()"
      class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/10 bg-slate-900/80 px-4 py-2 text-sm font-semibold text-slate-200 transition hover:border-red-500/40 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-4 focus:ring-red-500/20"
    >
      ← ត្រឡប់ក្រោយ (Back)
    </button>

    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-900/80 shadow-2xl shadow-black/30">
      <div class="grid gap-8 p-6 md:p-10 lg:grid-cols-[320px_1fr]">
        <div class="flex aspect-[2/3] min-h-[420px] items-center justify-center rounded-3xl bg-gradient-to-br from-red-600 via-fuchsia-700 to-slate-950 p-6 text-center shadow-2xl shadow-red-950/30">
          <div>
            <div class="text-7xl font-black text-white">
              {{ movie.title.charAt(0).toUpperCase() }}
            </div>
            <span class="mt-4 inline-flex rounded-full bg-white/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white ring-1 ring-white/20">
              {{ movie.genre }}
            </span>
          </div>
        </div>

        <div class="flex flex-col justify-center">
          <div class="flex flex-wrap items-center gap-3">
            <span class="rounded-full bg-red-600/10 px-3 py-1 text-xs font-bold uppercase tracking-[0.25em] text-red-400 ring-1 ring-red-500/20">
              Movie Detail
            </span>
            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-slate-300 ring-1 ring-white/10">
              {{ movie.year }}
            </span>
          </div>

          <h1 class="mt-5 text-4xl font-black tracking-tight text-white sm:text-6xl">
            {{ movie.title }}
          </h1>

          <dl class="mt-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-white/10 bg-slate-950/60 p-4">
              <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Director</dt>
              <dd class="mt-1 text-sm font-semibold text-slate-200">{{ movie.director }}</dd>
            </div>
            <div class="rounded-2xl border border-white/10 bg-slate-950/60 p-4">
              <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Genre</dt>
              <dd class="mt-1 text-sm font-semibold capitalize text-slate-200">{{ movie.genre }}</dd>
            </div>
          </dl>

          <div class="mt-6 rounded-2xl border border-white/10 bg-slate-950/60 p-5">
            <dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Synopsis</dt>
            <dd class="mt-2 leading-7 text-slate-300">
              {{ movie.synopsis }}
            </dd>
          </div>

          <form @submit.prevent="submitReview" class="mt-6 rounded-2xl border border-white/10 bg-slate-950/60 p-5">
            <label for="review" class="text-sm font-bold text-white">Write a Review</label>
            <textarea
              id="review"
              v-model="reviewText"
              placeholder="Share your thoughts about this movie..."
              rows="4"
              class="review-textarea"
            ></textarea>

            <button
              type="submit"
              class="mt-3 rounded-full bg-red-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-red-500 focus:outline-none focus:ring-4 focus:ring-red-500/20"
            >
              Submit Review
            </button>
          </form>

          <p v-if="submittedReview" class="mt-4 rounded-2xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-sm leading-6 text-emerald-100">
            <strong>Your review:</strong> {{ submittedReview }}
          </p>

          <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-white/10 pt-6">
            <RouterLink
              :to="{ name: 'movie-reviews', params: { id: movie.id } }"
              class="rounded-full bg-white px-4 py-2.5 text-sm font-bold text-slate-950 transition hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-white/20"
            >
              See Reviews (ផ្ដល់មតិយោបល់)
            </RouterLink>
            <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-slate-300 ring-1 ring-white/10">
              {{ movie.reviews.length }} reviews
            </span>
          </div>

          <div class="mt-6">
            <RouterView />
          </div>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="rounded-[2rem] border border-red-500/20 bg-red-500/10 p-10 text-center shadow-2xl shadow-black/20">
    <h1 class="text-2xl font-black text-white">Movie not found</h1>
    <p class="mt-3 text-slate-400">រកមិនឃើញភាពយន្តនេះទេ!</p>
  </div>
</template>

<style scoped>
@reference "tailwindcss";

.review-textarea {
  @apply mt-3 w-full rounded-2xl border border-white/10 bg-slate-950 p-4 text-sm leading-6 text-slate-100 outline-none transition placeholder:text-slate-500 focus:border-red-500 focus:ring-4 focus:ring-red-500/20;
}
</style>