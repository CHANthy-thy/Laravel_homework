<template>
  <div class="container">
    <h1>Task Manager</h1>

    <!-- Add Task Form -->
    <div class="form">
      <input
        v-model.trim="newTask"
        @keyup.enter="addTask"
        placeholder="Enter task..."
      />

      <select v-model="priority">
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
      </select>

      <button @click="addTask">Add Task</button>
    </div>

    <!-- Computed Property -->
    <p class="summary">
      {{ doneCount }} of {{ tasks.length }} done
    </p>

    <!-- Empty State -->
    <p v-if="tasks.length === 0">
      No tasks yet.
    </p>

    <!-- Task List -->
    <ul v-else>
      <li
        v-for="task in tasks"
        :key="task.id"
        class="task-item"
      >
        <div>
          <input
            type="checkbox"
            v-model="task.completed"
          />

          <span
            :class="{ completed: task.completed }"
          >
            {{ task.title }}
          </span>
        </div>

        <!-- Priority Badge -->
        <span
          class="badge"
          :class="{
            high: task.priority === 'High',
            medium: task.priority === 'Medium',
            low: task.priority === 'Low'
          }"
        >
          {{ task.priority }}
        </span>
      </li>
    </ul>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const newTask = ref('')
const priority = ref('Medium')

const tasks = ref([
  {
    id: 1,
    title: 'Learn Vue Directives',
    completed: true,
    priority: 'High'
  },
  {
    id: 2,
    title: 'Build Task Manager',
    completed: false,
    priority: 'Medium'
  }
])

const addTask = () => {
  if (!newTask.value) return

  tasks.value.push({
    id: Date.now(),
    title: newTask.value,
    completed: false,
    priority: priority.value
  })

  newTask.value = ''
  priority.value = 'Medium'
}

const doneCount = computed(() => {
  return tasks.value.filter(task => task.completed).length
})
</script>

<style>* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: "Segoe UI", sans-serif;
  background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
  min-height: 100vh;
  padding: 30px;
}

.container {
  max-width: 750px;
  margin: auto;
  background: #fff;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

h1 {
  text-align: center;
  color: #1f2937;
  margin-bottom: 25px;
  font-size: 32px;
  font-weight: 700;
}

.form {
  display: flex;
  gap: 12px;
  margin-bottom: 25px;
}

.form input {
  flex: 1;
}

input,
select {
  padding: 12px 15px;
  border: 1px solid #d1d5db;
  border-radius: 10px;
  outline: none;
  font-size: 14px;
  transition: 0.3s;
}

input:focus,
select:focus {
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
}

button {
  background: #3b82f6;
  color: white;
  border: none;
  padding: 12px 20px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #2563eb;
  transform: translateY(-2px);
}

.summary {
  background: #eff6ff;
  color: #1d4ed8;
  padding: 12px;
  border-radius: 10px;
  text-align: center;
  font-weight: 600;
  margin-bottom: 20px;
}

ul {
  list-style: none;
}

.task-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px;
  margin-bottom: 12px;
  border-radius: 12px;
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  transition: 0.3s;
}

.task-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

.task-item div {
  display: flex;
  align-items: center;
  gap: 10px;
}

.task-item span {
  font-size: 15px;
}

input[type="checkbox"] {
  width: 18px;
  height: 18px;
  cursor: pointer;
}

.completed {
  text-decoration: line-through;
  color: #9ca3af;
}

.badge {
  padding: 6px 14px;
  border-radius: 30px;
  color: white;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.high {
  background: #ef4444;
}

.medium {
  background: #f59e0b;
}

.low {
  background: #10b981;
}

p {
  text-align: center;
  color: #6b7280;
  margin-top: 10px;
}

@media (max-width: 600px) {
  .form {
    flex-direction: column;
  }

  button {
    width: 100%;
  }
}
</style>
