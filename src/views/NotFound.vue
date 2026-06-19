<template>
  <div class="not-found">
    <p class="code">404</p>
    <h1>Page Not Found</h1>
    <p>Oops! The page you are looking for does not exist.</p>

    <router-link to="/">Go back to Home</router-link>
  </div>
</template>

<style scoped>
.not-found {
  background: white;
  border: 1px solid #e5e7eb;
  margin-top: 50px;
  padding: 36px;
  text-align: center;
}

.code {
  color: #2563eb;
  font-size: 56px;
  font-weight: 900;
  line-height: 1;
  margin: 0 0 12px;
}

h1 {
  color: #111827;
  margin: 0 0 10px;
}

p {
  color: #4b5563;
}

a {
  background: #2563eb;
  color: white;
  display: inline-block;
  font-weight: 800;
  margin-top: 12px;
  padding: 12px 16px;
  text-decoration: none;
}
</style>
