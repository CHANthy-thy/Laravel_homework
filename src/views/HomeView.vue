<script setup lang="ts">
import profileImage from '@/assets/images/ty.jpg'
</script>

<template>
  <main class="home">
    <section class="hero">
      <img class="profile-image" :src="profileImage" alt="Chanthy Chet" />

      <div class="hero-content">
        <p class="eyebrow">Available for Web Development Work</p>
        <h1>Chanthy Chet</h1>
        <h2>Full Stack Developer &amp; AI Engineer</h2>
        <p class="tagline">
          Building responsive and beautiful websites while learning modern web
          technologies and AI innovation.
        </p>
      </div>

      <div class="actions">
        <router-link class="button secondary" to="/projects">View My Work</router-link>
        <router-link class="button primary" to="/about">About Me</router-link>
      </div>

      <div class="social-links" aria-label="Social links">
        <a href="mailto:cthy4313@gmail.com" aria-label="Email Chanthy Chet">Mail</a>
        <a href="tel:+85586663272" aria-label="Call Chanthy Chet">Call</a>
      </div>
    </section>
  </main>
</template>

<style scoped>
.home {
  min-height: calc(100vh - 98px);
  padding: 0;
}

.hero {
  align-content: center;
  align-items: center;
  background:
    radial-gradient(circle at 30% 22%, rgba(255, 255, 255, 0.2), transparent 28rem),
    linear-gradient(135deg, #b36ad1 0%, #8f61b4 46%, #65509f 100%);
  color: white;
  display: grid;
  justify-items: center;
  min-height: calc(100vh - 98px);
  overflow: hidden;
  padding: 44px 24px 34px;
  position: relative;
  text-align: center;
}

.hero-content {
  animation: float-up 560ms ease both;
  max-width: 960px;
}

.eyebrow {
  background: rgba(255, 255, 255, 0.16);
  border: 1px solid rgba(255, 255, 255, 0.24);
  border-radius: 999px;
  color: white;
  display: inline-block;
  font-size: 14px;
  font-weight: 700;
  margin: 26px 0 28px;
  padding: 8px 14px;
  text-transform: uppercase;
}

h1 {
  color: white;
  font-size: clamp(58px, 8vw, 92px);
  font-weight: 900;
  line-height: 1;
  margin: 0 0 26px;
}

h2 {
  color: white;
  font-size: clamp(24px, 3vw, 34px);
  font-weight: 600;
  margin: 0 0 34px;
}

.tagline {
  color: white;
  font-size: clamp(18px, 2.2vw, 25px);
  font-weight: 700;
  line-height: 1.45;
  margin: 0 auto;
  max-width: 760px;
}

.actions {
  display: flex;
  flex-wrap: wrap;
  gap: 18px;
  justify-content: center;
  margin-top: 46px;
}

.button {
  border-radius: 999px;
  display: inline-block;
  font-size: 20px;
  font-weight: 700;
  min-width: 220px;
  padding: 20px 30px;
  text-decoration: none;
  transition: box-shadow 180ms ease, transform 180ms ease, background 180ms ease;
}

.button:hover {
  transform: translateY(-2px);
}

.primary {
  background: #16c288;
  box-shadow: 8px 8px 0 rgba(85, 89, 133, 0.56);
  color: white;
}

.secondary {
  background: white;
  color: #111827;
}

.profile-image {
  animation: image-pop 760ms 180ms ease both;
  aspect-ratio: 1;
  border: 5px solid white;
  border-radius: 50%;
  box-shadow: 0 18px 44px rgba(57, 40, 84, 0.3);
  display: block;
  height: clamp(132px, 13vw, 164px);
  object-fit: cover;
  object-position: center top;
  transition: border-radius 240ms ease, box-shadow 240ms ease, transform 240ms ease;
  width: clamp(132px, 13vw, 164px);
}

.profile-image:hover {
  box-shadow: 0 24px 56px rgba(57, 40, 84, 0.4);
  transform: translateY(-4px);
}

.social-links {
  display: flex;
  gap: 22px;
  justify-content: center;
  margin-top: 42px;
}

.social-links a {
  color: white;
  font-size: 22px;
  font-weight: 900;
  text-decoration: none;
  transition: opacity 180ms ease, transform 180ms ease;
}

.social-links a:hover {
  opacity: 0.8;
  transform: translateY(-2px);
}

@keyframes float-up {
  from {
    opacity: 0;
    transform: translateY(18px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes image-pop {
  from {
    opacity: 0;
    transform: scale(0.88) rotate(-3deg);
  }

  to {
    opacity: 1;
    transform: scale(1) rotate(0);
  }
}

@media (max-width: 600px) {
  .hero {
    min-height: calc(100vh - 148px);
    padding: 38px 20px 30px;
  }

  h1 {
    font-size: 46px;
  }

  h2 {
    font-size: 22px;
  }

  .actions {
    gap: 14px;
    margin-top: 34px;
  }

  .button {
    font-size: 17px;
    min-width: min(100%, 240px);
    padding: 16px 22px;
  }
}
</style>
