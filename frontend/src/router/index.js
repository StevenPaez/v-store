import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '../views/LoginView.vue'
import RegisterView from '../views/RegisterView.vue'
import VehiclesView from '../views/VehiclesView.vue'
import VehicleFormView from '../views/VehicleFormView.vue'
import ExpensesView from '../views/ExpensesView.vue'
import ExpenseFormView from '../views/ExpenseFormView.vue'
import SparePartsView from '../views/SparePartsView.vue'
import SparePartFormView from '../views/SparePartFormView.vue'

import { useAuthStore } from '../stores/auth'

const routes = [
  { path: '/login', name: 'login', component: LoginView, meta: { guest: true } },
  { path: '/register', name: 'register', component: RegisterView, meta: { guest: true } },
  { path: '/', name: 'vehicles', component: VehiclesView, meta: { auth: true } },
  { path: '/vehicles/create', name: 'vehicles.create', component: VehicleFormView, meta: { auth: true } },
  { path: '/vehicles/:id/edit', name: 'vehicles.edit', component: VehicleFormView, meta: { auth: true } },
  { path: '/vehicles/:id', name: 'expenses', component: ExpensesView, meta: { auth: true } },
  { path: '/vehicles/:vehicleId/expenses/create', name: 'expenses.create', component: ExpenseFormView, meta: { auth: true } },
  { path: '/vehicles/:vehicleId/expenses/:id/edit', name: 'expenses.edit', component: ExpenseFormView, meta: { auth: true } },
  { path: '/vehicles/:id/spare-parts', name: 'spare-parts', component: SparePartsView, meta: { auth: true } },
  { path: '/vehicles/:vehicleId/spare-parts/create', name: 'spare-parts.create', component: SparePartFormView, meta: { auth: true } },
  { path: '/vehicles/:vehicleId/spare-parts/:id/edit', name: 'spare-parts.edit', component: SparePartFormView, meta: { auth: true } },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  if (!auth.user) {
    await auth.fetchUser()
  }

  if (to.meta.auth && !auth.user) {
    return next({ name: 'login' })
  }

  if (to.meta.guest && auth.user) {
    return next({ name: 'vehicles' })
  }

  next()
})

export default router
