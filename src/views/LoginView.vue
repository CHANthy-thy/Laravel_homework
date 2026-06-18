<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const email = ref('')
const password = ref('')
const error = ref('')

const login = () => {
  if (!email.value || !password.value) {
    error.value = 'Please enter your email and password.'
    return
  }

  window.localStorage.setItem('isLoggedIn', 'true')

  const redirect = route.query.redirect
  if (typeof redirect === 'string') {
    router.replace(redirect)
    return
  }

  router.replace({ name: 'home' })
}
</script>

<template>
  <div style="max-width: 360px; margin: 60px auto; padding: 24px; border: 1px solid #ddd; border-radius: 8px;">
    <h1>Login</h1>

    <form @submit.prevent="login">
      <div style="margin-bottom: 12px;">
        <label for="email" style="display: block; margin-bottom: 4px;">Email</label>
        <input
          id="email"
          v-model="email"
          type="email"
          required
          style="width: 100%; padding: 8px; box-sizing: border-box;"
        />
      </div>

      <div style="margin-bottom: 12px;">
        <label for="password" style="display: block; margin-bottom: 4px;">Password</label>
        <input
          id="password"
          v-model="password"
          type="password"
          required
          style="width: 100%; padding: 8px; box-sizing: border-box;"
        />
      </div>

      <button type="submit" style="width: 100%; padding: 10px; background: #42b983; color: white; border: none; border-radius: 4px;">
        Login
      </button>
    </form>

    <p v-if="error" style="color: #e74c3c;">{{ error }}</p>
  </div>
</template>
