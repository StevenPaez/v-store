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
  name: '',
  price: '',
  purchase_date: new Date().toISOString().split('T')[0],
  quantity: '',
  notes: '',
})

const error = ref('')
const loading = ref(false)

onMounted(async () => {
  const { data: v } = await api.get(`/api/vehicles/${vehicleId}`)
  vehicle.value = v

  if (isEdit) {
    const { data } = await api.get(`/api/vehicles/${vehicleId}/spare-parts/${route.params.id}`)
    form.value = {
      name: data.name,
      price: data.price,
      purchase_date: data.purchase_date,
      quantity: data.quantity || '',
      notes: data.notes || '',
    }
  }
})

async function handleSubmit() {
  error.value = ''
  loading.value = true
  try {
    const payload = { ...form.value }
    if (!payload.quantity) delete payload.quantity
    if (isEdit) {
      await api.put(`/api/vehicles/${vehicleId}/spare-parts/${route.params.id}`, payload)
    } else {
      await api.post(`/api/vehicles/${vehicleId}/spare-parts`, payload)
    }
    router.push({ name: 'spare-parts', params: { id: vehicleId } })
  } catch (err) {
    error.value = err.response?.data?.message || 'Error al guardar'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="max-w-lg mx-auto p-4 sm:p-6">
    <button @click="router.push({ name: 'spare-parts', params: { id: vehicleId } })"
      class="mb-4 inline-flex items-center gap-1 px-3 py-2 rounded text-sm bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
      ← Volver
    </button>

    <h1 class="text-xl sm:text-2xl font-bold mb-6 break-words">
      {{ isEdit ? 'Editar' : 'Nuevo' }} Repuesto
      <span v-if="vehicle" class="block sm:inline text-base sm:text-lg font-normal text-gray-500 dark:text-gray-400">- {{ vehicle.brand }} {{ vehicle.model }}</span>
    </h1>

    <p v-if="error" class="text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-900/50 p-2 rounded mb-4 text-sm break-words">{{ error }}</p>

    <form @submit.prevent="handleSubmit" class="bg-white dark:bg-gray-800 rounded-lg shadow dark:shadow-gray-900/50 p-4 sm:p-6 space-y-4">
      <label class="block">
        <span class="text-sm font-medium">Nombre del repuesto</span>
        <input v-model="form.name" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Precio (COP)</span>
        <input v-model="form.price" type="number" step="0.01" min="0" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Fecha de compra</span>
        <input v-model="form.purchase_date" type="date" required
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Cantidad</span>
        <input v-model="form.quantity" type="number" min="1" placeholder="1"
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100" />
      </label>

      <label class="block">
        <span class="text-sm font-medium">Notas</span>
        <textarea v-model="form.notes" rows="2"
          class="mt-1 block w-full border rounded px-3 py-3 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100"></textarea>
      </label>

      <div class="flex flex-col sm:flex-row gap-2 pt-2">
        <button type="submit" :disabled="loading"
          class="w-full sm:w-auto bg-emerald-600 text-white px-4 py-3 rounded hover:bg-emerald-700 disabled:opacity-50 dark:bg-emerald-500 dark:hover:bg-emerald-600 text-sm sm:text-base">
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
