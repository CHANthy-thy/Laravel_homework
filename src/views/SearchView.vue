<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { moviesData } from '../data/movies'

const route = useRoute()
const searchTerm = computed(() => route.query.q || '')

// ចម្រោះភាពយន្តដែលមានឈ្មោះកាត់ៗត្រូវនឹងពាក្យក្នុង query ?q= (មិនគិតអក្សរតូចធំ)
const searchResults = computed(() => {
  if (!searchTerm.value) return []
  return moviesData.filter(m => 
    m.title.toLowerCase().includes(searchTerm.value.toLowerCase())
  )
})
</script>

<template>
  <div>
    <h1>លទ្ធផលស្វែងរកសម្រាប់ពាក្យ៖ "{{ searchTerm }}"</h1>
    
    <div v-if="searchResults.length" style="margin-top: 20px;">
      <ul>
        <li v-for="movie in searchResults" :key="movie.id" style="margin-bottom: 10px;">
          <RouterLink :to="{ name: 'movie', params: { id: movie.id } }">
            {{ movie.title }} - ប្រភេទ: {{ movie.genre }} ({{ movie.year }})
          </RouterLink>
        </li>
      </ul>
    </div>
    <div v-else style="margin-top: 20px; color: gray;">
      <p v-if="searchTerm">រកមិនឃើញភាពយន្តណាដែលមានឈ្មោះត្រូវនឹងពាក្យនេះទេ។</p>
      <p v-else>សូមវាយពាក្យគន្លឹះក្នុងប្រអប់ស្វែងរកនៅខាងលើ។</p>
    </div>
  </div>
</template>