<template>
  <div class="app-shell">
    <header class="site-header">
      <router-link class="brand" to="/">Chanthy Chet</router-link>

      <nav class="nav-links" aria-label="Main navigation">
        <router-link to="/">Home</router-link>
        <router-link to="/about">About</router-link>
        <router-link to="/projects">Projects</router-link>
      </nav>
    </header>

    <main>
      <router-view />
    </main>

    <footer class="site-footer">
      <p>Vue Router Portfolio/Blog Practice</p>
    </footer>
  </div>
</template>

<style scoped>
.app-shell {
  min-height: 100vh;
}

.site-header {
  align-items: center;
  background: rgba(255, 255, 255, 0.88);
  border: 1px solid #e5e7eb;
  display: flex;
  justify-content: space-between;
  margin: 18px auto 0;
  max-width: 980px;
  padding: 14px 18px;
}

.brand {
  color: #111827;
  font-size: 20px;
  font-weight: 800;
  text-decoration: none;
}

.nav-links {
  display: flex;
  gap: 10px;
}

.nav-links a {
  color: #4b5563;
  font-weight: 700;
  padding: 8px 12px;
  text-decoration: none;
}

.nav-links a.router-link-active,
.nav-links a.router-link-exact-active {
  background: #2563eb;
  color: white;
}

main {
  margin: 0 auto;
  max-width: 980px;
  padding: 36px 18px;
}

.site-footer {
  color: #6b7280;
  margin: 18px auto 0;
  max-width: 980px;
  padding: 22px 18px;
  text-align: center;
}

@media (max-width: 640px) {
  .site-header {
    align-items: stretch;
    flex-direction: column;
    gap: 14px;
    margin: 12px;
  }

  .nav-links {
    justify-content: space-between;
  }

  .nav-links a {
    flex: 1;
    text-align: center;
  }
}
</style>
