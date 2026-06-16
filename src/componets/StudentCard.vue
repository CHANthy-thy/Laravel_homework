<script setup>
import BaseCard from "./BaseCard.vue";

const props = defineProps({
  student: Object,
});

const emit = defineEmits(["view-detail"]);
</script>

<template>
  <BaseCard>
    <img :src="student.image" width="100" />

    <h2>{{ student.name }}</h2>

    <p>{{ student.major }}</p>

    <button @click="emit('view-detail', student)">
      View Detail
    </button>
  </BaseCard>
</template>

<style scoped>
img {
  border-radius: 50%;
}

button {
  margin-top: 10px;
  padding: 8px 15px;
}
</style>