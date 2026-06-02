<script setup>
import { useConfirm } from '../composables/useConfirm'

const { isOpen, message, onConfirm, onCancel } = useConfirm()
</script>

<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-black/50 dark:bg-black/70" @click="onCancel"></div>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl dark:shadow-gray-900/50 p-6 z-10 max-w-sm w-full">
      <p class="text-lg mb-6 break-words">{{ message }}</p>
      <div class="flex flex-col-reverse sm:flex-row justify-end gap-2">
        <button @click="onCancel"
          class="w-full sm:w-auto px-4 py-3 rounded bg-gray-300 hover:bg-gray-400 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500 text-sm sm:text-base">
          Cancelar
        </button>
        <button @click="onConfirm"
          class="w-full sm:w-auto px-4 py-3 rounded bg-red-600 text-white hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-sm sm:text-base">
          Eliminar
        </button>
      </div>
    </div>
  </div>
</template>
