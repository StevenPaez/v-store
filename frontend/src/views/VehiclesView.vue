<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useConfirm } from '../composables/useConfirm'
import ConfirmModal from '../components/ConfirmModal.vue'
import api from '../api/axios'

const auth = useAuthStore()
const router = useRouter()
const { confirm } = useConfirm()

const vehicles = ref([])
const loading = ref(true)

onMounted(async () => {
  const { data } = await api.get('/api/vehicles')
  vehicles.value = data
  loading.value = false
})

async function deleteVehicle(id) {
  const ok = await confirm('¿Eliminar este vehículo?')
  if (!ok) return
  await api.delete(`/api/vehicles/${id}`)
  vehicles.value = vehicles.value.filter((v) => v.id !== id)
}

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <div class="max-w-4xl mx-auto p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-6">
      <h1 class="text-2xl font-bold">Mis Vehículos</h1>
      <div class="flex gap-2 w-full sm:w-auto">
        <button @click="router.push({ name: 'vehicles.create' })"
          class="flex-1 sm:flex-none bg-blue-600 text-white px-4 py-3 rounded hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-sm sm:text-base">
          + Nuevo
        </button>
        <button @click="handleLogout"
          class="flex-1 sm:flex-none bg-gray-300 px-4 py-3 rounded hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500 text-sm sm:text-base">
          Salir
        </button>
      </div>
    </div>

    <p v-if="loading" class="text-gray-500 dark:text-gray-400">Cargando...</p>

    <div v-else-if="vehicles.length === 0" class="text-gray-500 dark:text-gray-400 text-center py-12">
      No tienes vehículos registrados.
    </div>

    <div v-else class="grid gap-4">
      <div v-for="v in vehicles" :key="v.id"
        class="bg-white dark:bg-gray-800 rounded-lg shadow dark:shadow-gray-900/50 p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div class="min-w-0 flex-1 w-full sm:w-auto">
          <p class="font-semibold text-lg truncate">{{ v.brand }} {{ v.model }} ({{ v.year }})</p>
          <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ v.color }} · {{ v.license_plate }}</p>
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
          <button @click="router.push({ name: 'expenses', params: { id: v.id } })"
            class="flex-1 sm:flex-none bg-blue-100 text-blue-700 px-3 py-2 rounded text-sm hover:bg-blue-200 dark:bg-blue-900/50 dark:text-blue-300 dark:hover:bg-blue-900">
            Gastos
          </button>
          <button @click="router.push({ name: 'spare-parts', params: { id: v.id } })"
            class="flex-1 sm:flex-none bg-emerald-100 text-emerald-700 px-3 py-2 rounded text-sm hover:bg-emerald-200 dark:bg-emerald-900/50 dark:text-emerald-300 dark:hover:bg-emerald-900">
            Repuestos
          </button>
          <button @click="router.push({ name: 'vehicles.edit', params: { id: v.id } })"
            class="flex-1 sm:flex-none bg-yellow-100 text-yellow-700 px-3 py-2 rounded text-sm hover:bg-yellow-200 dark:bg-yellow-900/50 dark:text-yellow-300 dark:hover:bg-yellow-900">
            Editar
          </button>
          <button @click="deleteVehicle(v.id)"
            class="flex-1 sm:flex-none bg-red-100 text-red-700 px-3 py-2 rounded text-sm hover:bg-red-200 dark:bg-red-900/50 dark:text-red-300 dark:hover:bg-red-900">
            Eliminar
          </button>
        </div>
      </div>
    </div>
    <ConfirmModal />
  </div>
</template>
