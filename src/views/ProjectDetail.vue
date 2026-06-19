<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
  id: string
}>()

const projects = [
  {
    id: '1',
    title: 'Product Management System (CRUD)',
    description:
      'Full-stack CRUD application with Laravel backend and Vue.js frontend for managing products, categories, and inventory.',
    tech: ['Laravel', 'Vue.js', 'MySQL'],
    links: [
      {
        label: 'Backend Repository',
        url: 'https://github.com/CHANthy-thy/backend-product'
      },
      {
        label: 'Frontend Repository',
        url: 'https://github.com/CHANthy-thy/fronted-product'
      }
    ]
  },
  {
    id: '2',
    title: 'Restaurant Management System (Node.js)',
    description: 'Full-stack restaurant management system built with Node.js, Express, and MySQL.',
    tech: ['Node.js', 'Express', 'MySQL'],
    links: [
      {
        label: 'GitHub Repository',
        url: 'https://github.com/Yahoo-football/Node_Project_Restaurants'
      }
    ]
  },
  {
    id: '3',
    title: 'Prey Lang Coffee POS System (VC1)',
    description: 'Developed and tested Coffee POS system using React and Laravel MySQL.',
    tech: ['React', 'Laravel', 'MySQL'],
    links: [
      {
        label: 'Live Website',
        url: 'https://preylang-coffee-pos.shop/login'
      }
    ]
  },
  {
    id: '4',
    title: 'QA Testing Practice',
    description:
      'Tested Kahoot and PNC website, created test cases, bug reports, and usability checks.',
    tech: ['QA', 'Testing'],
    links: [
      {
        label: 'Test Cases and Reports',
        url: 'https://docs.google.com/spreadsheets/d/17OufPcQMGfCCV6n5oONb1FjNvcbuKyo5vKmjvS3j4H0/edit?gid=0#gid=0'
      }
    ]
  },
  {
    id: '5',
    title: 'Task Management System',
    description: 'Interactive task manager built using HTML, CSS, and JavaScript.',
    tech: ['HTML', 'CSS', 'JavaScript'],
    links: [
      {
        label: 'Live Website',
        url: 'https://javascript-project-task.vercel.app'
      }
    ]
  },
  {
    id: '6',
    title: 'Transport Brand Website',
    description: 'Responsive business website with structured layout and navigation.',
    tech: ['Web Design'],
    links: [
      {
        label: 'Live Website',
        url: 'https://transport-brandcar.vercel.app/'
      }
    ]
  },
  {
    id: '7',
    title: 'Personal Portfolio Website',
    description: 'Responsive personal portfolio showcasing projects and skills.',
    tech: ['Frontend', 'Portfolio'],
    links: [
      {
        label: 'Live Website',
        url: 'https://portfolio-nu-seven-90.vercel.app/'
      }
    ]
  },
  {
    id: '8',
    title: 'Tic Tac Toe Game (Python)',
    description: 'Python-based logic game demonstrating algorithm and problem-solving skills.',
    tech: ['Python', 'Logic'],
    links: [
      {
        label: 'GitHub Repository',
        url: 'https://github.com/CHANthy-thy/Tic-Tac-Toe'
      }
    ]
  },
  {
    id: '9',
    title: 'Gym Online UX/UI',
    description:
      'Designed a fitness platform interface including scheduling, user tracking, and layout flow in Figma.',
    tech: ['UX/UI', 'Figma'],
    links: [
      {
        label: 'Figma Design',
        url: 'https://www.figma.com/design/nKoZdfIO5idKPmCs2PAKCo/Design-Project-Gym-online?node-id=0-1'
      }
    ]
  },
  {
    id: '10',
    title: 'Portfolio Website',
    description: 'This project introduces basic Vue Router pages and active navigation links.',
    tech: ['Vue.js', 'Vue Router', 'CSS'],
    links: []
  },
  {
    id: '11',
    title: 'Blog App',
    description: 'This project practices dynamic blog or project detail pages using route params.',
    tech: ['Vue.js', 'JavaScript', 'CSS'],
    links: []
  }
]

const project = computed(() => projects.find((item) => item.id === props.id))
</script>

<template>
  <main class="project-detail">
    <section v-if="project" class="detail-card">
      <p class="eyebrow">Project ID: {{ id }}</p>
      <h1>{{ project.title }}</h1>
      <p class="description">{{ project.description }}</p>

      <div class="tags">
        <span v-for="item in project.tech" :key="item">{{ item }}</span>
      </div>

      <div v-if="project.links.length" class="project-links">
        <a
          v-for="link in project.links"
          :key="link.url"
          :href="link.url"
          target="_blank"
          rel="noopener noreferrer"
        >
          {{ link.label }}
        </a>
      </div>
    </section>

    <section v-else class="detail-card">
      <h1>Project Not Found</h1>
      <p>No project exists with ID {{ id }}.</p>
    </section>

    <router-link class="back-link" to="/projects">Back to Projects</router-link>
  </main>
</template>

<style scoped>
.project-detail {
  margin: 0 auto;
  max-width: 900px;
  padding: 56px 24px;
}

.detail-card {
  background: rgba(255, 255, 255, 0.84);
  border: 1px solid rgba(226, 232, 240, 0.95);
  border-radius: 24px;
  box-shadow: 0 24px 60px rgba(15, 23, 42, 0.1);
  overflow: hidden;
  padding: 36px;
  position: relative;
}

.detail-card::before {
  background: linear-gradient(135deg, rgba(37, 99, 235, 0.12), rgba(20, 184, 166, 0.12));
  content: "";
  height: 150px;
  position: absolute;
  right: -42px;
  top: -52px;
  transform: rotate(20deg);
  width: 210px;
}

.eyebrow {
  background: rgba(37, 99, 235, 0.1);
  border-radius: 999px;
  color: #2563eb;
  display: inline-block;
  font-size: 13px;
  font-weight: 800;
  margin: 0 0 14px;
  padding: 7px 11px;
  position: relative;
}

h1 {
  color: #0f172a;
  font-size: 42px;
  line-height: 1.1;
  margin: 0 0 12px;
  max-width: 720px;
  position: relative;
}

p {
  color: #4b5563;
  font-size: 18px;
  line-height: 1.6;
  position: relative;
}

.description {
  max-width: 720px;
}

.back-link {
  color: #2563eb;
  display: inline-block;
  font-weight: 700;
  margin-top: 20px;
  text-decoration: none;
  transition: transform 180ms ease;
}

.back-link:hover {
  text-decoration: underline;
  transform: translateX(-3px);
}

.tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 18px;
}

.tags span {
  background: #eff6ff;
  border-radius: 999px;
  color: #2563eb;
  font-size: 14px;
  font-weight: 700;
  padding: 7px 12px;
}

.project-links {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 18px;
}

.project-links a {
  background: linear-gradient(135deg, #2563eb, #14b8a6);
  border-radius: 999px;
  box-shadow: 0 14px 28px rgba(37, 99, 235, 0.22);
  color: white;
  display: inline-block;
  font-weight: 800;
  padding: 11px 16px;
  text-decoration: none;
  transition: box-shadow 180ms ease, transform 180ms ease;
}

.project-links a:hover {
  box-shadow: 0 18px 34px rgba(37, 99, 235, 0.28);
  transform: translateY(-2px);
}

@media (max-width: 600px) {
  .project-detail {
    padding: 40px 20px;
  }

  .detail-card {
    padding: 26px;
  }

  h1 {
    font-size: 34px;
  }
}
</style>
