<template>
  <div class="container">
    <ProductCard v-for="n in 3" :key="n">
      
      <template #default="{ liked }">
        <h3>Product #{{ n }}</h3>
        <p>High-quality description for item {{ n }}.</p>
        <span v-if="liked">❤️ Liked</span>
      </template>

      <template #badge>
        {{ n === 1 ? 'NEW' : 'SALE' }}
      </template>

      <template #actions>
        <button>Add to Cart</button>
        <button>Wishlist</button>
      </template>

    </ProductCard>
  </div>
</template>

<script setup lang="ts">
import ProductCard from './components/ProductCard.vue';
</script>