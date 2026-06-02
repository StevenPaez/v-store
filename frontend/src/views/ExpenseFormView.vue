<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api/axios'

const route = useRoute()
const router = useRouter()
const vehicleId = route.params.vehicleId
const isEdit = !!route.params.id

const vehicle = ref(null)
const form = ref({
  type: 'gasolina',
  description: '',
  amount: '',
  mileage: '',
  date: new Date().toISOString().split('T')[0],
  notes: '',
})

const error = ref('')
const loading = ref(false)

const types = [
  { value: 'gasolina', label: 'Gasolina' },
  { value: 'llantas', label: 'Llantas' },
  { value: 'frenos', label: 'Frenos' },
  { value: 'aceite', label: 'Aceite' },
  { value: 'mantenimiento', label: 'Mantenimiento' },
  { value: 'seguro', label: 'Seguro' },
  { value: 'impuestos', label: 'Impuestos' },
  { value: 'otro', label: 'Otro' },
]

onMounted(async () => {
  const { data: v } = await api.get(`/api/vehicles/${vehicleId}`)
  vehicle.value = v

  if (isEdit) {
    const { data } = await api.get(`/api/vehicles/${vehicleId}/expenses/${route.params.id}`)
    form.value = {
      type: data.type,
      description: data.description || '',
      amount: data.amount,
      mileage: data.mileage || '',
      date: data.date,
      notes: data.notes || '',
    }
  }
})

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    const payload = { ...form.value }
    if (!payload.mileage) delete payload.mileage
    if (isEdit) {
      await api.put(`/api/vehicles/${vehicleId}/expenses/${route.params.id}`, payload)
    } else {
      await api.post(`/api/vehicles/${vehicleId}/expenses`, payload)
    }
    router.push({ name: 'expenses', params: { id: vehicleId } })
  } catch (err) {
    error.value = err.response?.data?.message || 'Error al guardar'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="max-w-lg mx-auto p-4 sm:p-6">
    <button @click="router.push({ name: 'expenses', params: { id: vehicleId } })"
      class="mb-4 inline-flex items-center gap-1 px-3 py-2 rounded text-sm bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
      ← Volver
    </button>

    <h1 class="text-xl sm:text-2xl font-bold mb-6 break-words">
      {{ isEdit ? 'Editar' : 'Nuevo' }} Gasto
      <span v-if="vehicle" class="block sm:inline text-base sm:text-lg font-normal text-gray-500 dark:text-gray-400">- {{ vehicle.brand }} {{ vehicle.model }}</span>
    </h1>

    <p v-if="error" class="text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-900/50 p-2 rounded mb-4 text-sm break-words">{{ error }}</p>

    <form @submit.prevent="handleSubmit" class="bg-white dark:bg-gray-800 rounded-lg shadow dark:shadow-gray-900/50 p-4 sm:p-6 space-y-4">
      <label class="block">
        <span class="text-sm font-medium">Tipo</span>
        <select v-model="form.type" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
          <option v-for="t in types" :key="t.value" :value="t.value">{{ t.label }}</option>
        </select>
      </label>

      <label class="block">
        <span class="text-sm font-medium">Descripción</span>
        <input v-model="form.description"
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Monto (COP)</span>
        <input v-model="form.amount" type="number" step="0.01" min="0" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Kilometraje (km)</span>
        <input v-model="form.mileage" type="number" min="0"
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Fecha</span>
        <input v-model="form.date" type="date" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Notas</span>
        <textarea v-model="form.notes" rows="2"
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100"></textarea>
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
