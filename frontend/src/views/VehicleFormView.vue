<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api/axios'

const route = useRoute()
const router = useRouter()
const isEdit = !!route.params.id

const form = ref({
  brand: '',
  model: '',
  year: new Date().getFullYear(),
  color: '',
  license_plate: '',
})

const error = ref('')
const loading = ref(false)

onMounted(async () => {
  if (isEdit) {
    const { data } = await api.get(`/api/vehicles/${route.params.id}`)
    form.value = { brand: data.brand, model: data.model, year: data.year, color: data.color, license_plate: data.license_plate }
  }
})

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    if (isEdit) {
      await api.put(`/api/vehicles/${route.params.id}`, form.value)
    } else {
      await api.post('/api/vehicles', form.value)
    }
    router.push({ name: 'vehicles' })
  } catch (err) {
    error.value = err.response?.data?.message || 'Error al guardar'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="max-w-lg mx-auto p-4 sm:p-6">
    <button @click="router.push({ name: 'vehicles' })"
      class="mb-4 inline-flex items-center gap-1 px-3 py-2 rounded text-sm bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
      ← Volver
    </button>

    <h1 class="text-xl sm:text-2xl font-bold mb-6">{{ isEdit ? 'Editar' : 'Nuevo' }} Vehículo</h1>

    <p v-if="error" class="text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-900/50 p-2 rounded mb-4 text-sm break-words">{{ error }}</p>

    <form @submit.prevent="handleSubmit" class="bg-white dark:bg-gray-800 rounded-lg shadow dark:shadow-gray-900/50 p-4 sm:p-6 space-y-4">
      <label class="block">
        <span class="text-sm font-medium">Marca</span>
        <input v-model="form.brand" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Modelo</span>
        <input v-model="form.model" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Año</span>
        <input v-model="form.year" type="number" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Color</span>
        <input v-model="form.color" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Placa</span>
        <input v-model="form.license_plate" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <div class="flex flex-col sm:flex-row gap-2 pt-2">
        <button type="submit" :disabled="loading"
          class="w-full sm:w-auto bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600 text-sm sm:text-base">
          {{ loading ? 'Guardando...' : (isEdit ? 'Actualizar' : 'Crear') }}
        </button>
        <button type="button" @click="router.back()"
          class="w-full sm:w-auto bg-gray-300 px-4 py-3 rounded hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500 text-sm sm:text-base">
          Cancelar
        </button>
      </div>
    </form>
  </div>
</template>
