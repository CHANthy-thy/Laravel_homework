<template>
  <div class="product-card">
    <div class="badge">
      <slot name="badge"></slot>
    </div>

    <div class="card-body">
      <slot :liked="isLiked"></slot>
    </div>

    <div class="actions">
      <slot name="actions"></slot>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';

const isLiked = ref(true); 
</script>

<style scoped>
.product-card { border: 1px solid #ddd; padding: 1rem; margin: 1rem; border-radius: 8px; width: 250px; }
.badge { text-align: right; color: orange; font-weight: bold; }
.actions { display: flex; gap: 10px; margin-top: 1rem; }
</style>