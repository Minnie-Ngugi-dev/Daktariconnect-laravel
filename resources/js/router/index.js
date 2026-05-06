import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import GuestLayout    from '../layouts/GuestLayout.vue'
import PatientLayout  from '../layouts/PatientLayout.vue'
import HospitalLayout from '../layouts/HospitalLayout.vue'
import AdminLayout    from '../layouts/AdminLayout.vue'

import LoginView          from '../views/auth/LoginView.vue'
import RegisterView       from '../views/auth/RegisterView.vue'
import ForgotPasswordView from '../views/auth/ForgotPasswordView.vue'
import ResetPasswordView from '../views/auth/ResetPasswordView.vue'
import HomeView           from '../views/HomeView.vue'
import HospitalsView      from '../views/HospitalsView.vue'
import HospitalDetailView from '../views/HospitalDetailView.vue'

import PatientDashboard   from '../views/patient/DashboardView.vue'
import BookAppointment    from '../views/patient/BookAppointmentView.vue'
import MyAppointments     from '../views/patient/MyAppointmentsView.vue'
import PaymentView        from '../views/patient/PaymentView.vue'
import PatientProfile     from '../views/patient/ProfileView.vue'
import QueueTrackerView   from '../views/patient/QueueTrackerView.vue'
import ShaCheckerView     from '../views/patient/ShaCheckerView.vue'

import HospitalDashboard    from '../views/hospital/DashboardView.vue'
import HospitalAppointments from '../views/hospital/AppointmentsView.vue'
import HospitalDoctors      from '../views/hospital/DoctorsView.vue'
import HospitalClaims       from '../views/hospital/ClaimsView.vue'
import HospitalDisputes     from '../views/hospital/DisputesView.vue'
import HospitalProfile      from '../views/hospital/ProfileView.vue'

import AdminDashboard    from '../views/admin/DashboardView.vue'
import AdminHospitals    from '../views/admin/HospitalsView.vue'
import AdminDoctors      from '../views/admin/DoctorsView.vue'
import AdminUsers        from '../views/admin/UsersView.vue'
import AdminClaims       from '../views/admin/ClaimsView.vue'
import AdminDisputes     from '../views/admin/DisputesView.vue'
import AdminAppointments from '../views/admin/AppointmentsView.vue'
import AdminAnalytics    from '../views/admin/AnalyticsView.vue'
import AdminSettings     from '../views/admin/SettingsView.vue'

const routes = [
  {
    path: '/', component: GuestLayout,
    children: [
      { path: '',                name: 'home',            component: HomeView },
      { path: 'hospitals',       name: 'hospitals',       component: HospitalsView },
      { path: 'hospitals/:id',   name: 'hospital-detail', component: HospitalDetailView },
      { path: 'login',           name: 'login',           component: LoginView,          meta: { guestOnly: true } },
      { path: 'register',        name: 'register',        component: RegisterView,       meta: { guestOnly: true } },
      { path: 'forgot-password', name: 'forgot-password', component: ForgotPasswordView, meta: { guestOnly: true } },
      // FIX: Added reset-password route — was completely missing
      { path: 'reset-password',  name: 'reset-password',  component: ResetPasswordView,  meta: { guestOnly: true } },
    ],
  },
  {
    path: '/patient', component: PatientLayout,
    meta: { requiresAuth: true, role: 'patient' },
    children: [
      { path: 'dashboard',          name: 'patient-dashboard', component: PatientDashboard  },
      // FIX: /hospitals/:hospitalId — when no hospitalId, redirect to hospitals list
      { path: 'book',               name: 'book-select',       redirect: '/hospitals'        },
      { path: 'book/:hospitalId',   name: 'book-appointment',  component: BookAppointment   },
      { path: 'appointments',       name: 'my-appointments',   component: MyAppointments    },
      { path: 'pay/:appointmentId', name: 'payment',           component: PaymentView       },
      { path: 'profile',            name: 'patient-profile',   component: PatientProfile    },
      { path: 'queue/:id',          name: 'queue-tracker',     component: QueueTrackerView  },
      { path: 'sha-check',          name: 'sha-checker',       component: ShaCheckerView    },
    ],
  },
  {
    path: '/hospital', component: HospitalLayout,
    meta: { requiresAuth: true, role: 'hospital_admin' },
    children: [
      { path: 'dashboard',    name: 'hospital-dashboard',    component: HospitalDashboard    },
      { path: 'appointments', name: 'hospital-appointments', component: HospitalAppointments },
      { path: 'doctors',      name: 'hospital-doctors',      component: HospitalDoctors      },
      { path: 'claims',       name: 'hospital-claims',       component: HospitalClaims       },
      { path: 'disputes',     name: 'hospital-disputes',     component: HospitalDisputes     },
      { path: 'profile',      name: 'hospital-profile',      component: HospitalProfile      },
    ],
  },
  {
    path: '/admin', component: AdminLayout,
    meta: { requiresAuth: true, role: 'system_admin' },
    children: [
      { path: 'dashboard',    name: 'admin-dashboard',    component: AdminDashboard    },
      { path: 'hospitals',    name: 'admin-hospitals',    component: AdminHospitals    },
      { path: 'doctors',      name: 'admin-doctors',      component: AdminDoctors      },
      { path: 'users',        name: 'admin-users',        component: AdminUsers        },
      { path: 'claims',       name: 'admin-claims',       component: AdminClaims       },
      { path: 'disputes',     name: 'admin-disputes',     component: AdminDisputes     },
      { path: 'appointments', name: 'admin-appointments', component: AdminAppointments },
      { path: 'analytics',    name: 'admin-analytics',    component: AdminAnalytics    },
      { path: 'settings',     name: 'admin-settings',     component: AdminSettings     },
    ],
  },
  { path: '/:pathMatch(.*)*', redirect: '/' },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior: () => ({ top: 0 }),
})

router.beforeEach((to, from, next) => {
  const auth = useAuthStore()
  if (to.meta.guestOnly && auth.isLoggedIn) {
    if (auth.isSystemAdmin)   return next('/admin/dashboard')
    if (auth.isHospitalAdmin) return next('/hospital/dashboard')
    return next('/patient/dashboard')
  }
  if (to.meta.requiresAuth && !auth.isLoggedIn) {
    return next({ name: 'login', query: { redirect: to.fullPath } })
  }
  if (to.meta.role && auth.user?.role !== to.meta.role) {
    if (auth.isSystemAdmin)   return next('/admin/dashboard')
    if (auth.isHospitalAdmin) return next('/hospital/dashboard')
    if (auth.isPatient)       return next('/patient/dashboard')
    return next('/')
  }
  next()
})

export default router