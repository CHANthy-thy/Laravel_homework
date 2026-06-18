<script setup>
import { ref, onMounted, watch } from 'vue'
import { moviesData } from '../data/movies'

const props = defineProps({
  id: { type: String, required: true }
})

const reviews = ref([])

function loadReviews() {
  const movie = moviesData.find(m => m.id === props.id)
  reviews.value = movie ? movie.reviews : []
}

onMounted(loadReviews)
watch(() => props.id, loadReviews)
</script>

<template>
  <div style="background: #f1f2f6; padding: 15px; border-radius: 6px;">
    <h3>មតិយោបល់ពីអ្នកទស្សនា (Reviews List)</h3>
    <ul v-if="reviews.length">
      <li v-for="(review, index) in reviews" :key="index" style="margin-bottom: 8px;">
        "{{ review }}"
      </li>
    </ul>
    <p v-else style="color: gray;">មិនទាន់មានការបញ្ចេញមតិយោបល់នៅឡើយទេ។</p>
  </div>
</template>