<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useConfirm } from '../composables/useConfirm'
import ConfirmModal from '../components/ConfirmModal.vue'
import { formatCurrency } from '../utils/format'
import api from '../api/axios'

const route = useRoute()
const router = useRouter()
const vehicleId = route.params.id

const vehicle = ref(null)
const expenses = ref([])
const loading = ref(true)
const { confirm } = useConfirm()

onMounted(async () => {
  const [vRes, eRes] = await Promise.all([
    api.get(`/api/vehicles/${vehicleId}`),
    api.get(`/api/vehicles/${vehicleId}/expenses`),
  ])
  vehicle.value = vRes.data
  expenses.value = eRes.data
  loading.value = false
})

async function deleteExpense(id) {
  const ok = await confirm('¿Eliminar este gasto?')
  if (!ok) return
  await api.delete(`/api/vehicles/${vehicleId}/expenses/${id}`)
  expenses.value = expenses.value.filter((e) => e.id !== id)
}

const typeLabels = {
  gasolina: 'Gasolina',
  llantas: 'Llantas',
  frenos: 'Frenos',
  aceite: 'Aceite',
  mantenimiento: 'Mantenimiento',
  seguro: 'Seguro',
  impuestos: 'Impuestos',
  otro: 'Otro',
}
</script>

<template>
  <div class="max-w-4xl mx-auto p-4 sm:p-6">
    <button @click="router.push({ name: 'vehicles' })"
      class="mb-4 inline-flex items-center gap-1 px-3 py-2 rounded text-sm bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
      ← Volver
    </button>

    <div v-if="loading" class="text-gray-500 dark:text-gray-400">Cargando...</div>

    <template v-else-if="vehicle">
      <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
        <div class="min-w-0">
          <h1 class="text-2xl font-bold break-words">{{ vehicle.brand }} {{ vehicle.model }}</h1>
          <p class="text-sm text-gray-500 dark:text-gray-400">{{ vehicle.color }} · {{ vehicle.license_plate }} · {{ vehicle.year }}</p>
        </div>
        <button @click="router.push({ name: 'expenses.create', params: { vehicleId } })"
          class="w-full sm:w-auto bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-sm sm:text-base">
          + Nuevo Gasto
        </button>
      </div>

      <div v-if="expenses.length === 0" class="text-gray-500 dark:text-gray-400 text-center py-12">
        Sin gastos registrados.
      </div>

      <div v-else class="space-y-3">
        <div v-for="e in expenses" :key="e.id"
          class="bg-white dark:bg-gray-800 rounded-lg shadow dark:shadow-gray-900/50 p-4 flex flex-col sm:flex-row justify-between items-start gap-3">
          <div class="min-w-0 flex-1 w-full sm:w-auto">
            <p class="font-semibold break-words">{{ typeLabels[e.type] || e.type }}</p>
            <p v-if="e.description" class="text-sm text-gray-500 dark:text-gray-400 break-words">{{ e.description }}</p>
            <p class="text-xs text-gray-400 dark:text-gray-500">{{ e.date }}{{ e.mileage ? ` · ${e.mileage} km` : '' }}</p>
            <p v-if="e.notes" class="text-xs text-gray-400 dark:text-gray-500 mt-1 break-words">{{ e.notes }}</p>
          </div>
          <div class="text-right w-full sm:w-auto flex sm:flex-col items-center justify-between sm:items-end gap-2">
            <p class="text-lg font-bold text-green-700 dark:text-green-400 whitespace-nowrap">{{ formatCurrency(e.amount) }}</p>
            <div class="flex gap-2">
              <button @click="router.push({ name: 'expenses.edit', params: { vehicleId, id: e.id } })"
                class="bg-yellow-100 text-yellow-700 px-3 py-2 rounded text-sm hover:bg-yellow-200 dark:bg-yellow-900/50 dark:text-yellow-300 dark:hover:bg-yellow-900">
                Editar
              </button>
              <button @click="deleteExpense(e.id)"
                class="bg-red-100 text-red-700 px-3 py-2 rounded text-sm hover:bg-red-200 dark:bg-red-900/50 dark:text-red-300 dark:hover:bg-red-900">
                Eliminar
              </button>
            </div>
          </div>
        </div>
      </div>
    </template>
    <ConfirmModal />
  </div>
</template>
