<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const router = useRouter()

const form = ref({ name: '', email: '', password: '', password_confirmation: '' })
const error = ref('')
const loading = ref(false)
const showPassword = ref(false)
const showPasswordConfirmation = ref(false)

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
        <div class="relative mt-1">
          <input v-model="form.password" :type="showPassword ? 'text' : 'password'" required
            class="block w-full border rounded px-3 py-3 pr-10 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
          <button type="button" @click="showPassword = !showPassword"
            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            <svg v-if="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
          </button>
        </div>
      </label>

      <label class="block mb-6">
        <span class="text-sm font-medium">Confirmar Contraseña</span>
        <div class="relative mt-1">
          <input v-model="form.password_confirmation" :type="showPasswordConfirmation ? 'text' : 'password'" required
            class="block w-full border rounded px-3 py-3 pr-10 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
          <button type="button" @click="showPasswordConfirmation = !showPasswordConfirmation"
            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            <svg v-if="showPasswordConfirmation" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
          </button>
        </div>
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
