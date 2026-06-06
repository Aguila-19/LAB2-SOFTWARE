<template>
  <div class="app-container">
    <!-- Sidebar -->
    <aside :class="['sidebar', { 'sidebar-open': isSidebarOpen }]">
      <div class="sidebar-header">
        <Link href="/dashboard" style="text-decoration: none; display: block; width: 100%;">
          <UGBLogo direction="row" :showText="true" />
        </Link>
        <button class="mobile-close-btn" @click="toggleSidebar">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <nav class="sidebar-nav">
        <Link href="/dashboard" :class="['nav-item', { active: $page.component === 'Dashboard' }]">
          <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            <polyline points="9 22 9 12 15 12 15 22"/>
          </svg>
          <span>Inicio</span>
        </Link>

        <Link href="/cubicles" :class="['nav-item', { active: $page.component === 'Cubicles/Index' }]">
          <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="9" rx="1"/>
            <rect x="14" y="3" width="7" height="5" rx="1"/>
            <rect x="14" y="12" width="7" height="9" rx="1"/>
            <rect x="3" y="16" width="7" height="5" rx="1"/>
          </svg>
          <span>Cubículos</span>
        </Link>

        <Link href="/reservations" :class="['nav-item', { active: $page.component === 'Reservations/Index' }]">
          <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <span>{{ isAdmin ? 'Reservas' : 'Mis reservas' }}</span>
        </Link>

        <Link href="/notifications" :class="['nav-item', { active: $page.component === 'Notifications/Index' }]">
          <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
          <span style="flex: 1;">Notificaciones</span>
          <span v-if="unreadNotificationsCount > 0" class="badge-count">{{ unreadNotificationsCount }}</span>
        </Link>

        <Link v-if="isAdmin" href="/users" :class="['nav-item', { active: $page.component === 'Users/Index' }]">
          <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
          <span>Administración</span>
        </Link>
      </nav>

      <div class="sidebar-footer">
        <button @click="logout" class="logout-btn">
          <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
          <span>Cerrar sesión</span>
        </button>
      </div>
    </aside>

    <!-- Overlay for mobile -->
    <div v-if="isSidebarOpen" class="sidebar-overlay" @click="toggleSidebar"></div>

    <!-- Main Content Area -->
    <div class="main-layout">
      <!-- Header -->
      <header class="top-header">
        <div class="header-left">
          <button class="mobile-toggle-btn" @click="toggleSidebar">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
          <h2 class="page-title">{{ title }}</h2>
        </div>
        <div class="header-right">
          <div class="user-profile">
            <div class="user-avatar" :class="user.role">
              {{ userInitial }}
            </div>
            <div class="user-info">
              <span class="user-name">{{ user.name }}</span>
              <span class="user-role" :class="user.role">{{ roleLabel }}</span>
            </div>
          </div>
          <button @click="logout" class="header-logout-btn" title="Cerrar Sesión">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
          </button>
        </div>
      </header>

      <!-- Main Page Content -->
      <main class="page-content">
        <!-- Success Alert -->
        <div v-if="successMessage" class="alert alert-success">
          <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
          </svg>
          <div class="alert-content">
            <span class="alert-text">{{ successMessage }}</span>
          </div>
          <button class="alert-close" @click="clearSuccess">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
          </button>
        </div>

        <!-- Error Alert -->
        <div v-if="errorMessage" class="alert alert-danger">
          <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/>
            <line x1="15" y1="9" x2="9" y2="15"/>
            <line x1="9" y1="9" x2="15" y2="15"/>
          </svg>
          <div class="alert-content">
            <span class="alert-text">{{ errorMessage }}</span>
          </div>
          <button class="alert-close" @click="clearError">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
          </button>
        </div>

        <slot />
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import UGBLogo from '../Components/UGBLogo.vue';

defineProps({
  title: {
    type: String,
    default: 'Panel Principal'
  }
});

const page = usePage();
const user = computed(() => page.props.auth.user || { name: 'Invitado', role: 'student' });
const isAdmin = computed(() => user.value.role === 'admin');
const roleLabel = computed(() => user.value.role === 'admin' ? 'Administrador' : 'Estudiante');
const unreadNotificationsCount = computed(() => page.props.auth.unread_notifications_count || 0);
const userInitial = computed(() => user.value.name ? user.value.name.charAt(0).toUpperCase() : 'U');

const isSidebarOpen = ref(false);
const toggleSidebar = () => {
  isSidebarOpen.value = !isSidebarOpen.value;
};

// Flash messages handling
const successMessage = ref(null);
const errorMessage = ref(null);

const clearSuccess = () => successMessage.value = null;
const clearError = () => errorMessage.value = null;

const checkFlash = () => {
  if (page.props.flash.success) {
    successMessage.value = page.props.flash.success;
    setTimeout(() => {
      clearSuccess();
    }, 5000);
  }
  if (page.props.flash.error) {
    errorMessage.value = page.props.flash.error;
  }
};

watch(() => page.props.flash, () => {
  checkFlash();
}, { deep: true });

onMounted(() => {
  checkFlash();
});

const logout = () => {
  router.post('/logout');
};
</script>

<style scoped>
.app-container {
  display: flex;
  min-height: 100vh;
  position: relative;
}

/* Sidebar Styling */
.sidebar {
  width: 260px;
  background-color: var(--primary-dark);
  color: var(--primary-white);
  display: flex;
  flex-direction: column;
  position: fixed;
  top: 0;
  bottom: 0;
  left: 0;
  z-index: 50;
  box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease-in-out;
}

.sidebar-header {
  height: 70px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 24px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.logo-container {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-icon {
  width: 28px;
  height: 28px;
  color: var(--primary-white);
}

.logo-text {
  font-size: 1.25rem;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.mobile-close-btn {
  display: none;
  background: none;
  border: none;
  color: var(--primary-white);
  cursor: pointer;
}

.sidebar-nav {
  flex: 1;
  padding: 24px 16px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  color: rgba(255, 255, 255, 0.7);
  text-decoration: none;
  border-radius: 8px;
  font-weight: 500;
  font-size: 0.95rem;
  transition: all 0.2s ease-in-out;
}

.nav-item:hover {
  background-color: rgba(255, 255, 255, 0.05);
  color: var(--primary-white);
}

.nav-item.active {
  background-color: var(--primary-blue);
  color: var(--primary-white);
  box-shadow: 0 4px 12px rgba(0, 59, 115, 0.3);
}

.nav-icon {
  width: 20px;
  height: 20px;
}

.sidebar-footer {
  padding: 16px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.logout-btn {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  background: none;
  border: none;
  color: #F87171;
  font-family: inherit;
  font-weight: 500;
  font-size: 0.95rem;
  text-align: left;
  cursor: pointer;
  border-radius: 8px;
  transition: all 0.2s ease-in-out;
}

.logout-btn:hover {
  background-color: rgba(239, 68, 68, 0.1);
}

/* Sidebar Overlay */
.sidebar-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.4);
  z-index: 40;
}

/* Main Layout Area */
.main-layout {
  flex: 1;
  margin-left: 260px;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background-color: var(--bg-light);
  overflow-x: hidden;
}

/* Header Styling */
.top-header {
  height: 70px;
  background-color: var(--primary-white);
  border-bottom: 1px solid var(--border-color);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 32px;
  position: sticky;
  top: 0;
  z-index: 30;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 16px;
}

.mobile-toggle-btn {
  display: none;
  background: none;
  border: none;
  color: var(--primary-dark);
  cursor: pointer;
}

.page-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--primary-dark);
}

.header-right {
  display: flex;
  align-items: center;
  gap: 24px;
}

.user-profile {
  display: flex;
  align-items: center;
  gap: 12px;
}

.user-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  color: var(--primary-white);
}

.user-avatar.admin {
  background-color: var(--primary-blue);
}

.user-avatar.student {
  background-color: var(--secondary-blue);
}

.user-info {
  display: flex;
  flex-direction: column;
}

.user-name {
  font-size: 0.95rem;
  font-weight: 600;
  color: var(--text-dark);
}

.user-role {
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 2px 8px;
  border-radius: 9999px;
  width: fit-content;
}

.user-role.admin {
  background-color: rgba(0, 59, 115, 0.1);
  color: var(--primary-blue);
}

.user-role.student {
  background-color: rgba(10, 77, 143, 0.1);
  color: var(--secondary-blue);
}

.header-logout-btn {
  background: none;
  border: none;
  color: var(--text-muted);
  cursor: pointer;
  padding: 8px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease-in-out;
}

.header-logout-btn:hover {
  background-color: var(--bg-light);
  color: var(--danger-color);
}

/* Page Content Area */
.page-content {
  flex: 1;
  padding: 32px;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

/* Alerts */
.alert {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 16px;
  border-radius: 8px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  animation: slideDown 0.3s ease-out;
  position: relative;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.alert-success {
  background-color: #ECFDF5;
  border: 1px solid #A7F3D0;
  color: #065F46;
}

.alert-success .alert-icon {
  color: var(--success-color);
}

.alert-danger {
  background-color: #FEF2F2;
  border: 1px solid #FCA5A5;
  color: #991B1B;
}

.alert-danger .alert-icon {
  color: var(--danger-color);
}

.alert-icon {
  width: 22px;
  height: 22px;
  flex-shrink: 0;
}

.alert-content {
  flex: 1;
}

.alert-text {
  font-size: 0.95rem;
  font-weight: 500;
}

.alert-close {
  background: none;
  border: none;
  color: currentColor;
  opacity: 0.6;
  cursor: pointer;
  padding: 2px;
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.alert-close:hover {
  opacity: 1;
}

/* Responsive Design */
@media (max-width: 1024px) {
  .sidebar {
    transform: translateX(-100%);
  }
  
  .sidebar.sidebar-open {
    transform: translateX(0);
  }
  
  .sidebar-overlay {
    display: block;
  }
  
  .mobile-close-btn {
    display: flex;
  }
  
  .main-layout {
    margin-left: 0;
  }
  
  .mobile-toggle-btn {
    display: flex;
  }
  
  .top-header {
    padding: 0 20px;
  }
  
  .page-content {
    padding: 20px;
  }
}
.badge-count {
  background-color: var(--danger-color);
  color: white;
  font-size: 0.75rem;
  font-weight: 700;
  padding: 2px 8px;
  border-radius: 9999px;
  line-height: 1;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin-left: auto;
}
</style>
