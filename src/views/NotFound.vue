<template>
  <main class="not-found">
    <section class="not-found-card">
      <p class="code">404</p>
      <h1>Page Not Found</h1>
      <p>Oops! The page you are looking for does not exist.</p>
      <router-link to="/">Go back to Home</router-link>
    </section>
  </main>
</template>


<style scoped>
.not-found {
  display: grid;
  min-height: 70vh;
  padding: 56px 24px;
  place-items: center;
  text-align: center;
}

.not-found-card {
  background: rgba(255, 255, 255, 0.84);
  border: 1px solid rgba(226, 232, 240, 0.95);
  border-radius: 24px;
  box-shadow: 0 24px 60px rgba(15, 23, 42, 0.1);
  max-width: 520px;
  padding: 42px 30px;
  width: 100%;
}

.code {
  color: #2563eb;
  font-size: 64px;
  font-weight: 900;
  line-height: 1;
  margin: 0 0 12px;
}

h1 {
  color: #0f172a;
  margin: 0 0 10px;
}

p {
  color: #4b5563;
  font-size: 18px;
}

a {
  background: linear-gradient(135deg, #2563eb, #14b8a6);
  border-radius: 999px;
  box-shadow: 0 14px 28px rgba(37, 99, 235, 0.22);
  color: #2563eb;
  color: white;
  display: inline-block;
  font-weight: 700;
  margin-top: 12px;
  padding: 12px 18px;
  text-decoration: none;
  transition: box-shadow 180ms ease, transform 180ms ease;
}

a:hover {
  box-shadow: 0 18px 34px rgba(37, 99, 235, 0.28);
  transform: translateY(-2px);
}
</style>
