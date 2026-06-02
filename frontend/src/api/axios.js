import axios from 'axios'
import { useAuthStore } from '../stores/auth'

const api = axios.create({
  withCredentials: true,
  headers: {
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  },
})

api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      const auth = useAuthStore()
      auth.user = null
    }
    return Promise.reject(error)
  },
)

export default api
