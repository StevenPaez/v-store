<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const form = ref({ name: '', email: '', password: '', password_confirmation: '' })
const error = ref('')
const loading = ref(false)

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    await auth.register(form.value)
    router.push({ name: 'vehicles' })
  } catch (err) {
    const messages = err.response?.data?.errors
    if (messages) {
      error.value = Object.values(messages).flat().join(', ')
    } else {
      error.value = err.response?.data?.message || 'Error al registrarse'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center p-4">
    <form @submit.prevent="handleSubmit" class="bg-white dark:bg-gray-800 p-6 sm:p-8 rounded-lg shadow-md dark:shadow-gray-900/50 w-full max-w-sm">
      <h1 class="text-2xl font-bold mb-6 text-center">Crear Cuenta</h1>

      <p v-if="error" class="text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-900/50 p-2 rounded mb-4 text-sm break-words">{{ error }}</p>

      <label class="block mb-4">
        <span class="text-sm font-medium">Nombre</span>
        <input v-model="form.name" type="text" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block mb-4">
        <span class="text-sm font-medium">Email</span>
        <input v-model="form.email" type="email" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block mb-4">
        <span class="text-sm font-medium">Contraseña</span>
        <input v-model="form.password" type="password" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block mb-6">
        <span class="text-sm font-medium">Confirmar Contraseña</span>
        <input v-model="form.password_confirmation" type="password" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <button type="submit" :disabled="loading"
        class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600 text-sm sm:text-base">
        {{ loading ? 'Registrando...' : 'Registrarse' }}
      </button>

      <p class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
        ¿Ya tienes cuenta?
        <router-link :to="{ name: 'login' }" class="text-blue-600 dark:text-blue-400 hover:underline">Inicia sesión</router-link>
      </p>
    </form>
  </div>
</template>
