<template>
  <section class="page hero">
    <p class="eyebrow">Portfolio / Blog</p>
    <h1>Welcome to Chanthy's Vue Router Practice</h1>
    <p>
      This single-page app uses Vue Router for basic navigation, active links,
      dynamic project detail pages, and a custom 404 page.
    </p>

    <div class="actions">
      <router-link to="/projects">View Projects</router-link>
      <router-link to="/about">About Me</router-link>
    </div>
  </section>
</template>

<style scoped>
.hero {
  background: white;
  border: 1px solid #e5e7eb;
  padding: 36px;
}

.eyebrow {
  color: #2563eb;
  font-weight: 800;
  margin: 0 0 10px;
  text-transform: uppercase;
}

h1 {
  color: #111827;
  font-size: 42px;
  line-height: 1.1;
  margin: 0 0 16px;
}

p {
  color: #4b5563;
  font-size: 18px;
  line-height: 1.6;
  max-width: 720px;
}

.actions {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 24px;
}

.actions a {
  background: #2563eb;
  color: white;
  font-weight: 800;
  padding: 12px 16px;
  text-decoration: none;
}

.actions a:last-child {
  background: #111827;
}
</style>
