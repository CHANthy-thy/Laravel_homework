<template>
  <DataTable :items="users" :columns="columns">

    <template #name="{ item }">
      <strong>{{ item.name }}</strong>
    </template>

    <template #status="{ item }">
      <span :style="{ color: item.status === 'active' ? 'green' : 'red' }">
        {{ item.status }}
      </span>
    </template>

    <template #status-header="{ column }">
      <span>🔔 {{ column.label }}</span>
    </template>

    <template #actions="{ item }">
      <button @click="edit(item)">Edit</button>
      <button @click="remove(item)">Delete</button>
    </template>

  </DataTable>
</template>

<script setup>
import DataTable from './components/DataTable.vue';

const users = [
  { id: 1, name: 'Alice', status: 'active' },
  { id: 2, name: 'Bob', status: 'inactive' }
];

const columns = [
  { key: 'name', label: 'Name' },
  { key: 'status', label: 'Status' },
  { key: 'actions', label: 'Actions' }
];

const edit = (item) => console.log('Edit', item);
const remove = (item) => console.log('Delete', item);
</script>