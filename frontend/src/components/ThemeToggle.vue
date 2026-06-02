<script setup>
import { ref, onMounted } from 'vue'

const isDark = ref(false)

function toggle() {
  isDark.value = !isDark.value
  document.documentElement.classList.toggle('dark', isDark.value)
  localStorage.setItem('theme', isDark.value ? 'dark' : 'light')
}

onMounted(() => {
  isDark.value = document.documentElement.classList.contains('dark')
})
</script>

<template>
  <button @click="toggle"
    class="fixed bottom-4 right-4 sm:top-4 sm:right-4 z-50 w-10 h-10 rounded-full flex items-center justify-center text-lg shadow-lg
           bg-white text-gray-700 hover:bg-gray-100
           dark:bg-gray-700 dark:text-yellow-300 dark:hover:bg-gray-600
           transition-colors">
    {{ isDark ? '☀️' : '🌙' }}
  </button>
</template>
