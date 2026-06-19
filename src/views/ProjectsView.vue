<script setup lang="ts">
const projects = [
  {
    id: '1',
    title: 'Product Management System (CRUD)',
    summary: 'Full-stack CRUD application for managing products, categories, and inventory.',
    tech: ['Laravel', 'Vue.js', 'MySQL']
  },
  {
    id: '2',
    title: 'Restaurant Management System (Node.js)',
    summary: 'Full-stack restaurant management system built with Node.js, Express, and MySQL.',
    tech: ['Node.js', 'Express', 'MySQL']
  },
  {
    id: '3',
    title: 'Prey Lang Coffee POS System (VC1)',
    summary: 'Developed and tested Coffee POS system using React and Laravel MySQL.',
    tech: ['React', 'Laravel', 'MySQL']
  },
  {
    id: '4',
    title: 'QA Testing Practice',
    summary: 'Tested Kahoot and PNC website, created test cases, bug reports, and usability checks.',
    tech: ['QA', 'Testing']
  },
  {
    id: '5',
    title: 'Task Management System',
    summary: 'Interactive task manager built using HTML, CSS, and JavaScript.',
    tech: ['HTML', 'CSS', 'JavaScript']
  },
  {
    id: '6',
    title: 'Transport Brand Website',
    summary: 'Responsive business website with structured layout and navigation.',
    tech: ['Web Design']
  },
  {
    id: '7',
    title: 'Personal Portfolio Website',
    summary: 'Responsive personal portfolio showcasing projects and skills.',
    tech: ['Frontend', 'Portfolio']
  },
  {
    id: '8',
    title: 'Tic Tac Toe Game (Python)',
    summary: 'Python-based logic game demonstrating algorithm and problem-solving skills.',
    tech: ['Python', 'Logic']
  },
  {
    id: '9',
    title: 'Gym Online UX/UI',
    summary: 'Designed a fitness platform interface including scheduling, user tracking, and layout flow in Figma.',
    tech: ['UX/UI', 'Figma']
  },
  {
    id: '10',
    title: 'Portfolio Website',
    summary: 'A personal site with Home, About, and Projects pages.',
    tech: ['Vue.js', 'Vue Router', 'CSS']
  },
  {
    id: '11',
    title: 'Blog App',
    summary: 'A blog-style app that uses dynamic routes for each post.',
    tech: ['Vue.js', 'JavaScript', 'CSS']
  }
]
</script>

<template>
  <main class="projects">
    <section class="projects-heading">
      <p class="eyebrow">Selected Work</p>
      <h1>Projects</h1>
      <p class="lead">Explore my web development, QA, Python, and UX/UI practice projects.</p>
    </section>

    <section class="project-list">
      <article v-for="project in projects" :key="project.id" class="project-card">
        <span class="project-number">0{{ project.id }}</span>
        <h2>{{ project.title }}</h2>
        <p>{{ project.summary }}</p>
        <div class="tags">
          <span v-for="item in project.tech" :key="item">{{ item }}</span>
        </div>
        <router-link :to="`/projects/${project.id}`">Read details</router-link>
      </article>
    </section>
  </main>
</template>

<style scoped>
.projects {
  margin: 0 auto;
  max-width: 1120px;
  padding: 56px 24px;
}

.projects-heading {
  margin-bottom: 28px;
  max-width: 720px;
}

.eyebrow {
  background: rgba(37, 99, 235, 0.1);
  border-radius: 999px;
  color: #2563eb;
  display: inline-block;
  font-size: 13px;
  font-weight: 800;
  margin: 0 0 12px;
  padding: 7px 11px;
  text-transform: uppercase;
}

h1 {
  color: #0f172a;
  font-size: 44px;
  line-height: 1;
  margin-bottom: 8px;
}

.lead {
  color: #4b5563;
  font-size: 18px;
  margin-bottom: 24px;
}

.project-list {
  display: grid;
  gap: 18px;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
}

.project-card {
  background: rgba(255, 255, 255, 0.82);
  border: 1px solid rgba(226, 232, 240, 0.95);
  border-radius: 18px;
  box-shadow: 0 16px 42px rgba(15, 23, 42, 0.07);
  min-height: 250px;
  overflow: hidden;
  padding: 22px;
  position: relative;
  transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
}

.project-card::before {
  background: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(20, 184, 166, 0.1));
  content: "";
  height: 90px;
  position: absolute;
  right: -28px;
  top: -36px;
  transform: rotate(18deg);
  width: 130px;
}

.project-card:hover {
  border-color: rgba(37, 99, 235, 0.35);
  box-shadow: 0 24px 60px rgba(15, 23, 42, 0.12);
  transform: translateY(-6px);
}

.project-number {
  color: #93c5fd;
  display: block;
  font-size: 13px;
  font-weight: 900;
  margin-bottom: 12px;
}

.project-card h2 {
  color: #111827;
  font-size: 21px;
  line-height: 1.25;
  margin: 0 0 8px;
  position: relative;
}

.project-card p {
  color: #4b5563;
  line-height: 1.5;
}

.tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin: 14px 0;
}

.tags span {
  background: #eff6ff;
  border-radius: 999px;
  color: #2563eb;
  font-size: 13px;
  font-weight: 700;
  padding: 6px 10px;
}

.project-card a {
  color: #2563eb;
  display: inline-block;
  font-weight: 700;
  margin-top: 4px;
  text-decoration: none;
  transition: transform 180ms ease;
}

.project-card a:hover {
  text-decoration: underline;
  transform: translateX(3px);
}

@media (max-width: 600px) {
  .projects {
    padding: 40px 20px;
  }

  h1 {
    font-size: 36px;
  }
}
</style>
