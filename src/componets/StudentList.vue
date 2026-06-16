<script setup>
import StudentCard from "./StudentCard.vue";

const props = defineProps({
  students: Array,
});

const emit = defineEmits(["view-detail"]);
</script>

<template>
  <div class="list">
    <StudentCard
      v-for="student in students"
      :key="student.id"
      :student="student"
      @view-detail="emit('view-detail', $event)"
    />
  </div>
</template>

<style scoped>
.list {
  display: flex;
  flex-wrap: wrap;
}
</style>