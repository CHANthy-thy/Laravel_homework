<template>
  <div class="blog-layout">
    <header style="padding: 20px; background: #333; color: white;">
      <h2>ឡូហ្គោប្លុកព័ត៌មាន (My Blog)</h2>
      <nav>
        <RouterLink to="/" style="color: white; margin-right: 15px;">ទំព័រដើម</RouterLink> |
        <RouterLink to="/about" style="color: white; margin-left: 15px; margin-right: 15px;">About</RouterLink> |
        <RouterLink :to="{ name: 'movies' }" style="color: white; margin-left: 15px;">ភាពយន្ត</RouterLink>
      </nav>
    </header>

    <main style="padding: 20px; min-height: 400px;">
      <RouterView />
    </main>

    <footer style="padding: 25px; background: #f4f4f4; text-align: center; margin-top: 20px;">
      <p>© 2026 - រក្សាសិទ្ធិគ្រប់យ៉ាង</p>
    </footer>
  </div>
</template>