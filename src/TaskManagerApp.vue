<template>
  <div>
    <div class="w-6/12 m-auto px-6 py-12 border mt-10 rounded-lg shadow-sm">
      <h1 class="text-4xl font-bold mb-6">Task Manager App</h1>
      
      <form class="space-y-4">
    
        <div>
          <label for="task-title" class="block font-medium mb-1">Task Title</label>
          <input 
            id="task-title" 
            type="text" 
            class="w-full p-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Enter task title..."
          />
        </div>

        <div>
          <label for="task-priority" class="block font-medium mb-1">Priority Level</label>
          <select 
            id="task-priority" 
            class="w-full p-2 border rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
          </select>
        </div>

      
        <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded-md font-semibold hover:bg-blue-700 transition">
          Add Task
        </button>
      </form>
      <div class="flex justify-between items-center mt-8">
    <p class = "test-gray-600 text-md">All Task</p>
    <button 
  type="button" 
  style="background-color: #2563eb; color: white; padding: 6px 12px; font-size: 12px; font-weight: 600; border: none; border-radius: 4px; cursor: pointer;"
>
  create task
</button>
    </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// const isshowForm = false;

</script>

<style scoped>

</style>
