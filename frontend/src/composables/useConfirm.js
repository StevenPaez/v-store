import { ref } from 'vue'

const isOpen = ref(false)
const message = ref('')
let resolveCallback = null

function confirm(msg) {
  message.value = msg
  isOpen.value = true
  return new Promise((resolve) => {
    resolveCallback = resolve
  })
}

function onConfirm() {
  isOpen.value = false
  resolveCallback?.(true)
}

function onCancel() {
  isOpen.value = false
  resolveCallback?.(false)
}

export function useConfirm() {
  return { isOpen, message, confirm, onConfirm, onCancel }
}
