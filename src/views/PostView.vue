<script setup>
import { useRoute } from 'vue-router'
const route = useRoute()
</script>

<template>
  <div>
    <h1>ព័ត៌មានលម្អិតនៃអត្ថបទ (Single Post)</h1>
    <p style="color: green; font-weight: bold;">អ្នកកំពុងមើលអត្ថបទដែលមាន ID: {{ route.params.id }}</p>
    <hr />
    <RouterLink :to="{ name: 'author' }">មើលប្រវត្តិរូបអ្នកនិពន្ធ (Author Profile)</RouterLink>
  </div>
</template>