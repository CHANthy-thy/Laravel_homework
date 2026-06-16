<script setup>
defineProps({
  student: Object,
});

const emit = defineEmits(["close"]);
</script>

<template>
  <div class="detail">
    <h2>Student Information</h2>

    <p>Name : {{ student.name }}</p>

    <p>Age : {{ student.age }}</p>

    <p>Major : {{ student.major }}</p>

    <button @click="emit('close')">
      Close
    </button>
  </div>
</template>

<style scoped>
.detail {
  border: 2px solid black;
  padding: 20px;
  margin-top: 20px;
  width: 300px;
}

button {
  margin-top: 10px;
}
</style>