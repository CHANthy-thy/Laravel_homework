<template>
  <header class="site-header">
    <router-link class="brand" to="/">
      <span>CC</span>
      Chanthy Chet
    </router-link>

    <nav class="nav-links">
      <router-link to="/">Home</router-link>
      <router-link to="/about">About</router-link>
      <router-link to="/projects">Projects</router-link>
    </nav>
  </header>

  <router-view />

  <footer class="site-footer">
    <div class="footer-grid">
      <section>
        <h2>About Me</h2>
        <p>
          I'm Chanthy Chet, a passionate frontend web developer specializing in
          creating modern and responsive websites. I love coding, design, and
          making the web beautiful and functional.
        </p>
      </section>

      <section>
        <h2>Quick Links</h2>
        <router-link to="/">Home</router-link>
        <router-link to="/about">About</router-link>
        <router-link to="/projects">Projects</router-link>
      </section>

      <section>
        <h2>Contact Info</h2>
        <p>Email: <a href="mailto:cthy4313@gmail.com">cthy4313@gmail.com</a></p>
        <p>Phone: <a href="tel:+85586663272">+855 86 663 272</a></p>
        <p>Location: Phnom Penh, Cambodia</p>
      </section>

      <section>
        <h2>Services</h2>
        <ul>
          <li>Web Developer</li>
          <li>Graphic Design</li>
          <li>UI/UX Design</li>
          <li>QA Tester</li>
          <li>Project Manager</li>
        </ul>
      </section>

      <section>
        <h2>Skills</h2>
        <ul>
          <li>HTML5 &amp; CSS3</li>
          <li>JavaScript (ES6+)</li>
          <li>React.js</li>
          <li>Responsive Design</li>
          <li>Git &amp; Version Control</li>
        </ul>
      </section>
    </div>

    <p class="footer-bottom">Copyright 2026 Chanthy Chet. All rights reserved.</p>
  </footer>
</template>

<style scoped>
.site-header {
  align-items: center;
  backdrop-filter: blur(18px);
  background: rgba(255, 255, 255, 0.78);
  border: 1px solid rgba(226, 232, 240, 0.85);
  border-radius: 18px;
  box-shadow: 0 18px 50px rgba(31, 41, 55, 0.08);
  display: flex;
  justify-content: space-between;
  margin: 18px auto 0;
  max-width: 1120px;
  padding: 14px 18px;
  position: sticky;
  top: 16px;
  z-index: 10;
}

.brand {
  align-items: center;
  color: #111827;
  display: inline-flex;
  font-size: 18px;
  font-weight: 800;
  gap: 10px;
  text-decoration: none;
}

.brand span {
  align-items: center;
  background: linear-gradient(135deg, #2563eb, #14b8a6);
  border-radius: 12px;
  color: white;
  display: inline-flex;
  height: 38px;
  justify-content: center;
  width: 38px;
}

.nav-links {
  background: #f8fafc;
  border: 1px solid #e5e7eb;
  border-radius: 999px;
  display: flex;
  gap: 4px;
  padding: 4px;
}

.nav-links a {
  border-radius: 999px;
  color: #4b5563;
  font-weight: 700;
  padding: 9px 14px;
  text-decoration: none;
  transition: background 180ms ease, color 180ms ease, transform 180ms ease;
}

.nav-links a:hover {
  color: #111827;
  transform: translateY(-1px);
}

.nav-links a.router-link-active {
  background: white;
  box-shadow: 0 8px 18px rgba(37, 99, 235, 0.14);
  color: #2563eb;
}

@media (max-width: 600px) {
  .site-header {
    align-items: flex-start;
    flex-direction: column;
    gap: 12px;
    margin: 12px;
    top: 10px;
  }

  .nav-links {
    border-radius: 14px;
    justify-content: space-between;
    width: 100%;
  }

  .nav-links a {
    flex: 1;
    padding: 9px 10px;
    text-align: center;
  }
}

.site-footer {
  background: rgba(15, 23, 42, 0.96);
  color: #e5e7eb;
  margin-top: 48px;
  padding: 46px 24px 22px;
}

.footer-grid {
  display: grid;
  gap: 28px;
  grid-template-columns: 1.4fr repeat(4, 1fr);
  margin: 0 auto;
  max-width: 1120px;
}

.site-footer h2 {
  color: white;
  font-size: 18px;
  margin: 0 0 14px;
}

.site-footer p {
  color: #cbd5e1;
  line-height: 1.7;
  margin: 0 0 8px;
}

.site-footer a {
  color: #bfdbfe;
  display: block;
  margin-bottom: 8px;
  text-decoration: none;
  transition: color 180ms ease, transform 180ms ease;
}

.site-footer a:hover {
  color: white;
  transform: translateX(3px);
}

.site-footer ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

.site-footer li {
  color: #cbd5e1;
  margin-bottom: 8px;
}

.footer-bottom {
  border-top: 1px solid rgba(148, 163, 184, 0.25);
  font-size: 14px;
  margin: 30px auto 0;
  max-width: 1120px;
  padding-top: 18px;
  text-align: center;
}

@media (max-width: 900px) {
  .footer-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 600px) {
  .site-footer {
    padding: 36px 20px 20px;
  }

  .footer-grid {
    grid-template-columns: 1fr;
  }
}
</style>
