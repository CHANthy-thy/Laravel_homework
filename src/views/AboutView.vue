<script setup lang="ts">
import aboutFallbackImage from '@/assets/images/ty.jpg'

const aboutPngImage = '/images/ty.png'

function useFallbackImage(event: Event) {
  const image = event.target as HTMLImageElement

  image.src = aboutFallbackImage
}

const skills = [
  { label: 'React', angle: -90, tone: 'blue' },
  { label: 'Vue', angle: -71, tone: 'green' },
  { label: 'TS', angle: -52, tone: 'blue' },
  { label: 'Power BI', angle: -33, tone: 'yellow' },
  { label: 'PHP', angle: -14, tone: 'violet' },
  { label: 'Figma', angle: 5, tone: 'pink' },
  { label: 'GitHub', angle: 24, tone: 'dark' },
  { label: 'Kaggle', angle: 43, tone: 'blue' },
  { label: 'Python', angle: 62, tone: 'blue' },
  { label: 'Postman', angle: 81, tone: 'orange' },
  { label: 'HTML', angle: 100, tone: 'orange' },
  { label: 'CSS', angle: 119, tone: 'blue' },
  { label: 'Sass', angle: 138, tone: 'pink' },
  { label: 'JS', angle: 157, tone: 'yellow' },
  { label: 'Laravel', angle: 176, tone: 'red' },
  { label: 'Node', angle: 195, tone: 'green' },
  { label: 'MySQL', angle: 214, tone: 'blue' },
  { label: 'OOP', angle: 233, tone: 'dark' },
  { label: 'AWS', angle: 252, tone: 'orange' }
]
</script>

<template>
  <main class="about">
    <section class="intro">
      <p class="eyebrow">About Me</p>
      <h1>Hi, I'm Chanthy Chet</h1>
      <p>
        I am a passionate and dedicated Web Development student at Passerelles
        Numeriques Cambodia (PNC). I love turning ideas into beautiful,
        responsive, and user-friendly websites.
      </p>
      <p>
        With a strong interest in both design and coding, I enjoy creating modern
        web experiences using HTML, CSS, JavaScript, and other modern
        technologies. I am constantly learning and improving my skills to become
        a professional Full-Stack Developer.
      </p>
    </section>

    <section class="code-skills" aria-label="Programming languages and tools">
      <div class="skill-orbit">
        <img
          class="about-photo"
          :src="aboutPngImage"
          alt="Chanthy Chet"
          @error="useFallbackImage"
        />

        <span
          v-for="skill in skills"
          :key="skill.label"
          class="skill-badge"
          :class="`skill-badge-${skill.tone}`"
          :style="{ '--angle': `${skill.angle}deg` }"
        >
          {{ skill.label }}
        </span>
      </div>
    </section>

    <section class="section">
      <h2>Education</h2>

      <div class="timeline">
        <article>
          <h3>Passerelles Numeriques Cambodia (PNC)</h3>
          <p>Associate's Degree in Web Development</p>
          <span>2025 - Present</span>
        </article>

        <article>
          <h3>Santecho 317 High School, Siem Reap</h3>
          <p>Graduated in 2024</p>
        </article>
      </div>
    </section>

    <section class="section">
      <h2>Career Goals</h2>
      <p>
        I aim to become a professional Full-Stack Web Developer and AI Engineer,
        specializing in building scalable web applications, integrating AI
        solutions, and delivering exceptional user experiences.
      </p>
    </section>
  </main>
</template>

<style scoped>
.about {
  margin: 0 auto;
  max-width: 900px;
  padding: 56px 24px;
}

.intro {
  background: rgba(255, 255, 255, 0.84);
  border: 1px solid rgba(226, 232, 240, 0.95);
  border-radius: 24px;
  box-shadow: 0 24px 60px rgba(15, 23, 42, 0.09);
  max-width: 900px;
  padding: 34px;
}

.eyebrow {
  background: rgba(37, 99, 235, 0.1);
  border-radius: 999px;
  color: #2563eb;
  display: inline-block;
  font-size: 14px;
  font-weight: 800;
  margin: 0 0 14px;
  padding: 7px 11px;
  text-transform: uppercase;
}

h1 {
  color: #0f172a;
  font-size: 44px;
  line-height: 1.1;
  margin: 0 0 16px;
}

h2 {
  color: #0f172a;
  font-size: 26px;
  margin: 0 0 16px;
}

h3 {
  color: #111827;
  margin: 0 0 6px;
}

p {
  color: #4b5563;
  font-size: 18px;
  line-height: 1.6;
}

.section {
  margin-top: 36px;
}

.code-skills {
  display: grid;
  margin: 34px auto 42px;
  min-height: clamp(500px, 62vw, 640px);
  place-items: center;
}

.skill-orbit {
  --badge-size: clamp(50px, 5.8vw, 68px);
  --orbit-radius: clamp(190px, 26vw, 250px);
  aspect-ratio: 1;
  max-width: 620px;
  position: relative;
  width: min(100%, 620px);
}

.about-photo {
  animation: portrait-enter 760ms ease both;
  border-radius: 50%;
  box-shadow: 0 28px 65px rgba(15, 23, 42, 0.14);
  height: clamp(230px, 37vw, 350px);
  left: 50%;
  object-fit: cover;
  object-position: center top;
  position: absolute;
  top: 50%;
  transform: translate(-50%, -50%);
  transition: box-shadow 260ms ease, transform 260ms ease;
  width: clamp(230px, 37vw, 350px);
}

.skill-orbit:hover .about-photo {
  box-shadow: 0 34px 80px rgba(37, 99, 235, 0.2);
  transform: translate(-50%, -50%) scale(1.025);
}

.skill-badge {
  align-items: center;
  animation: badge-enter 560ms ease both;
  background: white;
  border: 1px solid rgba(226, 232, 240, 0.95);
  border-radius: 50%;
  box-shadow: 0 12px 24px rgba(15, 23, 42, 0.16);
  color: #111827;
  display: flex;
  font-size: clamp(11px, 1.25vw, 16px);
  font-weight: 900;
  height: var(--badge-size);
  justify-content: center;
  left: calc(50% - var(--badge-size) / 2);
  line-height: 1;
  padding: 7px;
  position: absolute;
  text-align: center;
  top: calc(50% - var(--badge-size) / 2);
  transform: rotate(var(--angle)) translate(var(--orbit-radius)) rotate(calc(-1 * var(--angle)));
  transition: box-shadow 220ms ease, transform 220ms ease;
  width: var(--badge-size);
}

.skill-badge:hover {
  box-shadow: 0 18px 34px rgba(15, 23, 42, 0.22);
}

.skill-badge-green {
  color: #16a34a;
}

.skill-badge-blue {
  color: #2563eb;
}

.skill-badge-violet {
  color: #7c3aed;
}

.skill-badge-yellow {
  color: #eab308;
}

.skill-badge-pink {
  color: #db2777;
}

.skill-badge-orange {
  color: #f97316;
}

.skill-badge-red {
  color: #ef4444;
}

.skill-badge-dark {
  color: #111827;
}

.section > p {
  background: rgba(255, 255, 255, 0.76);
  border: 1px solid rgba(226, 232, 240, 0.95);
  border-radius: 18px;
  box-shadow: 0 16px 42px rgba(15, 23, 42, 0.07);
  padding: 22px;
}

.timeline {
  display: grid;
  gap: 16px;
}

.timeline article {
  background: rgba(255, 255, 255, 0.8);
  border: 1px solid rgba(226, 232, 240, 0.95);
  border-left: 4px solid #2563eb;
  border-radius: 18px;
  box-shadow: 0 16px 42px rgba(15, 23, 42, 0.07);
  padding: 20px 22px;
  transition: box-shadow 180ms ease, transform 180ms ease;
}

.timeline article:hover {
  box-shadow: 0 22px 52px rgba(15, 23, 42, 0.1);
  transform: translateY(-3px);
}

.timeline p {
  margin: 0 0 6px;
}

.timeline span {
  color: #6b7280;
  font-weight: 700;
}

@keyframes portrait-enter {
  from {
    opacity: 0;
    transform: translate(-50%, -50%) scale(0.9);
  }

  to {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
  }
}

@keyframes badge-enter {
  from {
    opacity: 0;
  }

  to {
    opacity: 1;
  }
}

@media (max-width: 600px) {
  .about {
    padding: 40px 20px;
  }

  .intro {
    padding: 26px;
  }

  h1 {
    font-size: 34px;
  }

  .code-skills {
    min-height: 440px;
  }

  .skill-orbit {
    --badge-size: 40px;
    --orbit-radius: min(36vw, 145px);
  }

  .skill-badge {
    font-size: 9px;
    padding: 5px;
  }

  .about-photo {
    height: min(54vw, 220px);
    width: min(54vw, 220px);
  }
}
</style>
