<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { moviesData } from '../data/movies'

const route = useRoute()
const slug = computed(() => route.params.slug)

// ចម្រោះភាពយន្តណាដែលមាន genre ត្រូវនឹង slug លើ URL
const filteredMovies = computed(() => {
  return moviesData.filter(m => m.genre.toLowerCase() === slug.value.toLowerCase())
})
</script>

<template>
  <div>
    <h1>ប្រភេទភាពយន្ត៖ "{{ slug }}"</h1>
    <p style="font-weight: bold; color: #2c3e50;">រកឃើញចំនួន៖ {{ filteredMovies.length }} ភាពយន្ត</p>
    
    <div style="margin: 20px 0;">
      <RouterLink to="/" style="color: #42b983;">← ត្រឡប់ទៅទំព័រដើមវិញ</RouterLink>
    </div>

    <ul>
      <li v-for="movie in filteredMovies" :key="movie.id" style="margin-bottom: 10px;">
        <RouterLink :to="{ name: 'movie', params: { id: movie.id } }">
          {{ movie.title }} ({{ movie.year }})
        </RouterLink>
      </li>
    </ul>
  </div>
</template>