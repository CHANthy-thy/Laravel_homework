<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { projects } from '@/data/projects'

const route = useRoute()

const projectId = computed(() => String(route.params.id ?? ''))
const project = computed(() => projects.find((item) => item.id === projectId.value))
</script>

<template>
  <section class="detail">
    <article v-if="project" class="detail-card">
      <p class="eyebrow">Project ID: {{ project.id }}</p>
      <h1>{{ project.title }}</h1>
      <p>{{ project.content }}</p>

      <div class="tags">
        <small v-for="item in project.tech" :key="item">{{ item }}</small>
      </div>
    </article>

    <article v-else class="detail-card">
      <h1>Project Not Found</h1>
      <p>No project exists with ID {{ projectId }}.</p>
    </article>

    <router-link class="back-link" to="/projects">Back to Projects</router-link>
  </section>
</template>

<style scoped>
.detail-card {
  background: white;
  border: 1px solid #e5e7eb;
  padding: 32px;
}

.eyebrow {
  color: #2563eb;
  font-weight: 800;
  margin: 0 0 10px;
  text-transform: uppercase;
}

h1 {
  color: #111827;
  font-size: 36px;
  margin: 0 0 14px;
}

p {
  color: #4b5563;
  font-size: 18px;
  line-height: 1.6;
}

.tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 18px;
}

small {
  background: #eff6ff;
  color: #2563eb;
  font-weight: 700;
  padding: 6px 9px;
}

.back-link {
  color: #2563eb;
  display: inline-block;
  font-weight: 800;
  margin-top: 18px;
  text-decoration: none;
}

.back-link:hover {
  text-decoration: underline;
}
</style>
