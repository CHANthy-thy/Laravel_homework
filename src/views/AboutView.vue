<template>
  <section class="page about">
    <h1>About Me</h1>
    <p>
      Hi, I'm Chanthy Chet. I am practicing Vue Router by building a mini
      Portfolio/Blog application with multiple pages and dynamic routes.
    </p>

    <div class="info-grid">
      <article>
        <h2>Learning Goal</h2>
        <p>Understand how SPA navigation works without reloading the browser.</p>
      </article>

      <article>
        <h2>Skills Practiced</h2>
        <p>Vue components, router links, active link styling, route params, and 404 routing.</p>
      </article>
    </div>
  </section>
</template>

<style scoped>
.about {
  background: white;
  border: 1px solid #e5e7eb;
  padding: 32px;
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

.info-grid {
  display: grid;
  gap: 16px;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  margin-top: 24px;
}

article {
  background: #f8fafc;
  border: 1px solid #e5e7eb;
  padding: 18px;
}

h2 {
  color: #111827;
  font-size: 20px;
  margin: 0 0 8px;
}
</style>
