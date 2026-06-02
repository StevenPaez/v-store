import { defineStore } from 'pinia'
import api from '../api/axios'
import { ref } from 'vue'

export const useAuthStore = defineStore('auth', () => {
  const user = ref(null)

  async function fetchUser() {
    try {
      const { data } = await api.get('/api/user')
      user.value = data
    } catch {
      user.value = null
    }
  }

  async function login(email, password) {
    await api.get('/sanctum/csrf-cookie')
    await api.post('/api/login', { email, password })
    await fetchUser()
  }

  async function logout() {
    await api.post('/api/logout')
    user.value = null
  }

  async function register(payload) {
    await api.get('/sanctum/csrf-cookie')
    await api.post('/api/register', payload)
    await fetchUser()
  }

  return { user, login, logout, register, fetchUser }
})
