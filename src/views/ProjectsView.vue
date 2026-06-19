<script setup lang="ts">
import { projects } from '@/data/projects'
</script>

<template>
  <section class="projects">
    <div class="heading">
      <h1>Projects</h1>
      <p>Select any project to open one reusable dynamic detail page.</p>
    </div>

    <div class="project-list">
      <article v-for="project in projects" :key="project.id" class="project-card">
        <span>Project {{ project.id }}</span>
        <h2>{{ project.title }}</h2>
        <p>{{ project.summary }}</p>

        <div class="tags">
          <small v-for="item in project.tech" :key="item">{{ item }}</small>
        </div>

        <router-link :to="{ name: 'project-detail', params: { id: project.id } }">
          Read Details
        </router-link>
      </article>
    </div>
  </section>
</template>

<style scoped>
.heading {
  margin-bottom: 22px;
}

h1 {
  color: #111827;
  font-size: 36px;
  margin: 0 0 8px;
}

.heading p,
.project-card p {
  color: #4b5563;
  line-height: 1.6;
}

.project-list {
  display: grid;
  gap: 18px;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
}

.project-card {
  background: white;
  border: 1px solid #e5e7eb;
  padding: 22px;
}

.project-card span {
  color: #2563eb;
  font-size: 14px;
  font-weight: 800;
}

h2 {
  color: #111827;
  font-size: 22px;
  margin: 10px 0;
}

.tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin: 16px 0;
}

small {
  background: #eff6ff;
  color: #2563eb;
  font-weight: 700;
  padding: 6px 9px;
}

a {
  color: #2563eb;
  font-weight: 800;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}
</style>
