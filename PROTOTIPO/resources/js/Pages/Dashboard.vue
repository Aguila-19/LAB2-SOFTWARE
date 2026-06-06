<template>
  <Layout title="Inicio">
    <div class="dashboard-grid">
      <!-- Welcome Card -->
      <section class="welcome-card">
        <div class="welcome-text">
          <h1>¡Bienvenido, {{ user.name }}!</h1>
          <p class="welcome-desc">Portal académico CubiBook. Aquí puedes ver y gestionar las reservas de cubículos en tiempo real.</p>
          <div class="welcome-meta">
            <span class="role-badge" :class="user.role">{{ roleLabel }}</span>
            <span class="date-now">{{ currentDateString }}</span>
          </div>
        </div>
        <div class="welcome-art">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2zM22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
          </svg>
        </div>
      </section>

      <!-- Stats Row -->
      <section class="stats-row">
        <div class="stat-card">
          <div class="stat-icon-wrapper available">
            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
              <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
          </div>
          <div class="stat-details">
            <span class="stat-label">Disponibles</span>
            <h2 class="stat-value">{{ stats.available_cubicles }}</h2>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon-wrapper occupied">
            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
          <div class="stat-details">
            <span class="stat-label">Ocupados</span>
            <h2 class="stat-value">{{ stats.occupied_cubicles }}</h2>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon-wrapper maintenance">
            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
            </svg>
          </div>
          <div class="stat-details">
            <span class="stat-label">Mantenimiento</span>
            <h2 class="stat-value">{{ stats.maintenance_cubicles }}</h2>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon-wrapper active-res">
            <svg class="stat-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          <div class="stat-details">
            <span class="stat-label">{{ isAdmin ? 'Reservas Activas' : 'Mis Reservas' }}</span>
            <h2 class="stat-value">{{ stats.active_reservations }}</h2>
          </div>
        </div>
      </section>

      <!-- Main Columns -->
      <div class="columns-grid">
        <!-- Next Booking Card -->
        <div class="dashboard-col">
          <div class="card">
            <div class="card-header">
              <h3>Próxima Reserva</h3>
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div class="card-body">
              <div v-if="next_reservation" class="next-booking-info">
                <div class="booking-cubicle-header">
                  <span class="cubicle-name-highlight">{{ next_reservation.cubicle.name }}</span>
                  <span class="cubicle-location-highlight">{{ next_reservation.cubicle.location }}</span>
                </div>
                <div class="booking-details-grid">
                  <div class="detail-item">
                    <span class="detail-label">Fecha</span>
                    <span class="detail-val">{{ formatDate(next_reservation.reservation_date) }}</span>
                  </div>
                  <div class="detail-item">
                    <span class="detail-label">Horario</span>
                    <span class="detail-val">{{ formatTime(next_reservation.start_time) }} - {{ formatTime(next_reservation.end_time) }}</span>
                  </div>
                  <div v-if="isAdmin && next_reservation.user" class="detail-item full-width">
                    <span class="detail-label">Reservado por</span>
                    <span class="detail-val font-semibold">{{ next_reservation.user.name }} ({{ next_reservation.user.email }})</span>
                  </div>
                </div>
                <div class="booking-footer-actions">
                  <Link href="/reservations" class="btn btn-outline full-width">
                    Ver todas las reservas
                  </Link>
                </div>
              </div>
              <div v-else class="empty-state-card">
                <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                  <line x1="16" y1="2" x2="16" y2="6"/>
                  <line x1="8" y1="2" x2="8" y2="6"/>
                  <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <p>No tienes reservas activas programadas próximamente.</p>
                <Link v-if="!isAdmin" href="/reservations" class="btn btn-primary btn-sm mt-12">
                  Reservar Ahora
                </Link>
              </div>
            </div>
          </div>
        </div>

        <!-- Available Cubicles Preview -->
        <div class="dashboard-col">
          <div class="card">
            <div class="card-header">
              <h3>Disponibilidad de Cubículos</h3>
              <span class="header-count">{{ stats.available_cubicles }} libres</span>
            </div>
            <div class="card-body">
              <div v-if="available_cubicles_list.length > 0" class="cubicle-preview-list">
                <div v-for="cubicle in available_cubicles_list" :key="cubicle.id" class="cubicle-preview-item">
                  <div class="c-info">
                    <span class="c-name">{{ cubicle.name }}</span>
                    <span class="c-loc">{{ cubicle.location }}</span>
                  </div>
                  <div class="c-meta">
                    <span class="c-cap">Capacidad: <strong>{{ cubicle.min_capacity }}-{{ cubicle.max_capacity }} pers.</strong></span>
                    <span class="status-indicator disponible">Disponible</span>
                  </div>
                </div>
              </div>
              <div v-else class="empty-state-card">
                <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p>No hay cubículos disponibles en este momento.</p>
              </div>
              <div class="preview-footer-actions">
                <Link href="/cubicles" class="btn btn-outline full-width">
                  Ver todos los cubículos
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import Layout from '../Layouts/Layout.vue';

defineProps({
  stats: {
    type: Object,
    required: true
  },
  next_reservation: {
    type: Object,
    default: null
  },
  available_cubicles_list: {
    type: Array,
    required: true
  }
});

const page = usePage();
const user = computed(() => page.props.auth.user || { name: 'Usuario', role: 'student' });
const isAdmin = computed(() => user.value.role === 'admin');
const roleLabel = computed(() => user.value.role === 'admin' ? 'Administrador' : 'Estudiante');

const currentDateString = computed(() => {
  const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
  return new Date().toLocaleDateString('es-ES', options);
});

// Format functions
const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const [year, month, day] = dateStr.split('-');
  const date = new Date(year, month - 1, day);
  return date.toLocaleDateString('es-ES', { weekday: 'short', day: 'numeric', month: 'short' });
};

const formatTime = (timeStr) => {
  if (!timeStr) return '';
  // Convert HH:MM:SS to HH:MM
  const parts = timeStr.split(':');
  if (parts.length >= 2) {
    return `${parts[0]}:${parts[1]}`;
  }
  return timeStr;
};
</script>

<style scoped>
.dashboard-grid {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

/* Welcome Card */
.welcome-card {
  background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
  color: var(--primary-white);
  border-radius: 12px;
  padding: 32px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 15px rgba(0, 43, 91, 0.15);
  position: relative;
  overflow: hidden;
}

.welcome-text {
  z-index: 2;
  max-width: 70%;
}

.welcome-text h1 {
  font-size: 1.85rem;
  font-weight: 700;
  margin-bottom: 8px;
}

.welcome-desc {
  color: rgba(255, 255, 255, 0.8);
  font-size: 1rem;
  margin-bottom: 20px;
  line-height: 1.5;
}

.welcome-meta {
  display: flex;
  align-items: center;
  gap: 12px;
}

.role-badge {
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: 4px 12px;
  border-radius: 9999px;
  background-color: rgba(255, 255, 255, 0.2);
  color: var(--primary-white);
}

.role-badge.admin {
  background-color: var(--warning-color);
  color: var(--primary-dark);
}

.date-now {
  font-size: 0.85rem;
  color: rgba(255, 255, 255, 0.7);
  text-transform: capitalize;
}

.welcome-art {
  width: 120px;
  height: 120px;
  opacity: 0.15;
  color: var(--primary-white);
  z-index: 1;
}

.welcome-art svg {
  width: 100%;
  height: 100%;
}

/* Stats Cards */
.stats-row {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}

.stat-card {
  background-color: var(--primary-white);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 16px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.stat-icon-wrapper {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.stat-icon {
  width: 24px;
  height: 24px;
}

.stat-icon-wrapper.available {
  background-color: rgba(16, 185, 129, 0.1);
  color: var(--success-color);
}

.stat-icon-wrapper.occupied {
  background-color: rgba(239, 68, 68, 0.1);
  color: var(--danger-color);
}

.stat-icon-wrapper.maintenance {
  background-color: rgba(245, 158, 11, 0.1);
  color: var(--warning-color);
}

.stat-icon-wrapper.active-res {
  background-color: rgba(0, 59, 115, 0.1);
  color: var(--primary-blue);
}

.stat-details {
  display: flex;
  flex-direction: column;
}

.stat-label {
  font-size: 0.85rem;
  color: var(--text-muted);
  font-weight: 500;
}

.stat-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--primary-dark);
}

/* Main Content Columns */
.columns-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
}

.card {
  background-color: var(--primary-white);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  display: flex;
  flex-direction: column;
  height: 100%;
}

.card-header {
  padding: 20px 24px;
  border-bottom: 1px solid var(--border-color);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.card-header h3 {
  font-size: 1.15rem;
  font-weight: 700;
  color: var(--primary-dark);
}

.header-count {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--success-color);
  background-color: rgba(16, 185, 129, 0.1);
  padding: 2px 10px;
  border-radius: 9999px;
}

.card-body {
  padding: 24px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  flex: 1;
}

/* Next Booking details */
.next-booking-info {
  display: flex;
  flex-direction: column;
  gap: 16px;
  flex: 1;
}

.booking-cubicle-header {
  background-color: var(--bg-light);
  padding: 16px;
  border-radius: 8px;
  border-left: 4px solid var(--primary-blue);
  display: flex;
  flex-direction: column;
}

.cubicle-name-highlight {
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--primary-dark);
}

.cubicle-location-highlight {
  font-size: 0.85rem;
  color: var(--text-muted);
}

.booking-details-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

.detail-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.detail-item.full-width {
  grid-column: span 2;
  border-top: 1px dashed var(--border-color);
  padding-top: 12px;
}

.detail-label {
  font-size: 0.8rem;
  color: var(--text-muted);
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-weight: 600;
}

.detail-val {
  font-size: 1rem;
  color: var(--text-dark);
  font-weight: 500;
}

.font-semibold {
  font-weight: 600;
}

.booking-footer-actions {
  margin-top: 16px;
}

/* Cubicle availability preview */
.cubicle-preview-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 20px;
}

.cubicle-preview-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 16px;
  border: 1px solid var(--border-color);
  border-radius: 8px;
  transition: all 0.2s ease-in-out;
}

.cubicle-preview-item:hover {
  border-color: var(--primary-blue);
  background-color: rgba(0, 59, 115, 0.02);
}

.c-info {
  display: flex;
  flex-direction: column;
}

.c-name {
  font-weight: 600;
  color: var(--text-dark);
  font-size: 0.95rem;
}

.c-loc {
  font-size: 0.8rem;
  color: var(--text-muted);
}

.c-meta {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 4px;
}

.c-cap {
  font-size: 0.8rem;
  color: var(--text-muted);
}

.status-indicator {
  font-size: 0.75rem;
  font-weight: 700;
  padding: 1px 8px;
  border-radius: 9999px;
  text-transform: capitalize;
}

.status-indicator.disponible {
  background-color: rgba(16, 185, 129, 0.1);
  color: var(--success-color);
}

.preview-footer-actions {
  margin-top: auto;
}

/* Buttons */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 10px 18px;
  font-family: inherit;
  font-weight: 600;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  text-decoration: none;
  font-size: 0.95rem;
}

.btn-primary {
  background-color: var(--primary-blue);
  color: var(--primary-white);
  border: 1px solid var(--primary-blue);
}

.btn-primary:hover {
  background-color: var(--secondary-blue);
  border-color: var(--secondary-blue);
}

.btn-outline {
  background-color: transparent;
  color: var(--primary-blue);
  border: 1px solid var(--primary-blue);
}

.btn-outline:hover {
  background-color: rgba(0, 59, 115, 0.05);
}

.btn-sm {
  padding: 6px 12px;
  font-size: 0.85rem;
}

.full-width {
  width: 100%;
}

.mt-12 {
  margin-top: 12px;
}

/* Empty State Card */
.empty-state-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 40px 20px;
  color: var(--text-muted);
  flex: 1;
}

.empty-icon {
  width: 48px;
  height: 48px;
  margin-bottom: 12px;
  color: var(--text-muted);
  opacity: 0.5;
}

.empty-state-card p {
  font-size: 0.95rem;
}

/* Responsive */
@media (max-width: 1024px) {
  .stats-row {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .columns-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .welcome-card {
    padding: 24px;
  }
  
  .welcome-text {
    max-width: 100%;
  }
  
  .welcome-art {
    display: none;
  }
  
  .stats-row {
    grid-template-columns: 1fr;
  }
}
</style>
