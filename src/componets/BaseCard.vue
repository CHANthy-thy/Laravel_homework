<template>
    <div class="card">
        <slot></slot>
    </div>
</template>

<style scoped>
.card {
    border: 1px solid gray;
    padding: 20px;
    margin: 10px;
    border-radius: 10px;
    width: 220px;
    text-align: center;
}
</style>