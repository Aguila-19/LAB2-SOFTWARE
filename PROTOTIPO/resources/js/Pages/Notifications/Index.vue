<template>
  <Layout title="Notificaciones">
    <div class="notifications-container">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Buzón de Notificaciones</h3>
          <p class="card-desc">Historial de alertas, reservas y solicitudes de confirmación de asistencia</p>
        </div>

        <div v-if="notifications.length === 0" class="empty-state">
          <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
          </svg>
          <p class="empty-title">Sin Notificaciones</p>
          <p class="empty-desc">No tienes ninguna notificación pendiente en este momento.</p>
        </div>

        <div v-else class="notifications-list">
          <div 
            v-for="notification in notifications" 
            :key="notification.id" 
            :class="['notification-card', { unread: !notification.read_at }, notification.type]"
          >
            <div class="notification-body">
              <div class="notification-icon-wrapper">
                <!-- Info Icon -->
                <svg v-if="notification.type === 'info'" class="notif-icon info" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <circle cx="12" cy="12" r="10"/>
                  <line x1="12" y1="16" x2="12" y2="12"/>
                  <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                <!-- Warning / Alert Icon -->
                <svg v-else class="notif-icon warning" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                  <line x1="12" y1="9" x2="12" y2="13"/>
                  <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
              </div>

              <div class="notification-content">
                <div class="notification-meta">
                  <span class="notification-title">{{ notification.title }}</span>
                  <span class="notification-time">{{ formatTime(notification.created_at) }}</span>
                </div>
                <p class="notification-msg">{{ notification.message }}</p>

                <!-- Actions for attendance verification -->
                <div v-if="notification.type === 'attendance_check' && notification.reservation" class="attendance-actions">
                  <!-- Check if already responded -->
                  <div v-if="notification.reservation.attendance_confirmed !== null" class="status-badge" :class="notification.reservation.attendance_confirmed ? 'confirmed' : 'cancelled'">
                    <span v-if="notification.reservation.attendance_confirmed">✓ Asistencia Confirmada</span>
                    <span v-else>✗ Asistencia Cancelada (Reserva Cancelada)</span>
                  </div>
                  <div v-else-if="notification.reservation.status === 'cancelada'" class="status-badge cancelled">
                    <span>✗ Reserva Cancelada</span>
                  </div>
                  <div v-else class="action-buttons">
                    <button 
                      @click="respond(notification.id, 'yes')" 
                      class="btn btn-confirm"
                      :disabled="processingId === notification.id"
                    >
                      Sí, asistiré
                    </button>
                    <button 
                      @click="respond(notification.id, 'no')" 
                      class="btn btn-cancel"
                      :disabled="processingId === notification.id"
                    >
                      No asistiré
                    </button>
                  </div>
                </div>

                <!-- Mark as read button if unread and not attendance check with action -->
                <div v-if="!notification.read_at && notification.type !== 'attendance_check'" class="notif-actions">
                  <button @click="markAsRead(notification.id)" class="read-btn">
                    Marcar como leída
                  </button>
                </div>
                <div v-else-if="notification.read_at" class="read-receipt">
                  Leída
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import Layout from '../../Layouts/Layout.vue';

defineProps({
  notifications: {
    type: Array,
    required: true,
  }
});

const processingId = ref(null);

const markAsRead = (id) => {
  router.post(`/notifications/${id}/read`, {}, {
    preserveScroll: true
  });
};

const respond = (id, responseValue) => {
  processingId.value = id;
  router.post(`/notifications/${id}/respond`, {
    response: responseValue
  }, {
    preserveScroll: true,
    onFinish: () => {
      processingId.value = null;
    }
  });
};

const formatTime = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleString('es-ES', {
    day: '2-digit',
    month: 'short',
    hour: '2-digit',
    minute: '2-digit'
  });
};
</script>

<style scoped>
.notifications-container {
  max-width: 800px;
  margin: 0 auto;
  width: 100%;
}

.card {
  background-color: var(--primary-white);
  border-radius: 12px;
  border: 1px solid var(--border-color);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  overflow: hidden;
}

.card-header {
  padding: 24px;
  border-bottom: 1px solid var(--border-color);
}

.card-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--primary-dark);
  margin-bottom: 4px;
}

.card-desc {
  font-size: 0.9rem;
  color: var(--text-muted);
}

.empty-state {
  padding: 60px 24px;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.empty-icon {
  width: 64px;
  height: 64px;
  color: var(--text-muted);
  margin-bottom: 16px;
  opacity: 0.5;
}

.empty-title {
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--text-dark);
  margin-bottom: 4px;
}

.empty-desc {
  font-size: 0.9rem;
  color: var(--text-muted);
  max-width: 320px;
}

.notifications-list {
  display: flex;
  flex-direction: column;
}

.notification-card {
  padding: 20px 24px;
  border-bottom: 1px solid var(--border-color);
  transition: background-color 0.2s ease;
  background-color: var(--primary-white);
}

.notification-card:last-child {
  border-bottom: none;
}

.notification-card.unread {
  background-color: rgba(0, 59, 115, 0.02);
  border-left: 4px solid var(--primary-blue);
}

.notification-card.attendance_check.unread {
  background-color: rgba(245, 158, 11, 0.02);
  border-left: 4px solid var(--warning-color);
}

.notification-body {
  display: flex;
  gap: 16px;
}

.notification-icon-wrapper {
  flex-shrink: 0;
  margin-top: 2px;
}

.notif-icon {
  width: 24px;
  height: 24px;
}

.notif-icon.info {
  color: var(--primary-blue);
}

.notif-icon.warning {
  color: var(--warning-color);
}

.notification-content {
  flex: 1;
}

.notification-meta {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  gap: 12px;
  margin-bottom: 6px;
}

.notification-title {
  font-weight: 700;
  font-size: 0.95rem;
  color: var(--text-dark);
}

.notification-time {
  font-size: 0.8rem;
  color: var(--text-muted);
}

.notification-msg {
  font-size: 0.9rem;
  color: #4B5563;
  line-height: 1.5;
}

.notif-actions {
  margin-top: 12px;
}

.read-btn {
  background: none;
  border: none;
  color: var(--primary-blue);
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  padding: 0;
}

.read-btn:hover {
  color: var(--btn-blue);
  text-decoration: underline;
}

.read-receipt {
  margin-top: 12px;
  font-size: 0.75rem;
  color: var(--text-muted);
  font-weight: 500;
  text-transform: uppercase;
}

.attendance-actions {
  margin-top: 14px;
  padding: 12px;
  background-color: var(--bg-light);
  border-radius: 8px;
  border: 1px solid var(--border-color);
}

.action-buttons {
  display: flex;
  gap: 12px;
}

.btn {
  padding: 8px 16px;
  border-radius: 6px;
  font-family: inherit;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  border: none;
  transition: all 0.2s ease;
}

.btn-confirm {
  background-color: var(--btn-blue);
  color: var(--primary-white);
  box-shadow: 0 2px 4px rgba(0, 87, 184, 0.2);
}

.btn-confirm:hover:not(:disabled) {
  background-color: #004494;
}

.btn-cancel {
  background-color: var(--primary-white);
  color: var(--text-dark);
  border: 1px solid var(--border-color);
}

.btn-cancel:hover:not(:disabled) {
  background-color: #E5E7EB;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.status-badge {
  font-size: 0.85rem;
  font-weight: 700;
  padding: 6px 12px;
  border-radius: 6px;
  display: inline-block;
}

.status-badge.confirmed {
  background-color: #D1FAE5;
  color: #065F46;
}

.status-badge.cancelled {
  background-color: #FEE2E2;
  color: #991B1B;
}
</style>
