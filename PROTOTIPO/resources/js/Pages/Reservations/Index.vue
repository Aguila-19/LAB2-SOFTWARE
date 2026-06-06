<template>
  <Layout :title="isAdmin ? 'Administración de Reservas' : 'Mis Reservas'">
    <div class="reservations-container">
      <!-- STUDENT VIEW -->
      <div v-if="!isAdmin" class="student-grid">
        <!-- Booking Form Card (Left Column) -->
        <div class="form-card">
          <div class="card-header">
            <h3>Reservar un Cubículo</h3>
            <svg class="header-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/>
              <line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          
          <form @submit.prevent="submitReservation" class="booking-form">
            <!-- Student Information (Pre-filled but editable) -->
            <div class="form-row">
              <div class="form-group flex-1">
                <label for="full_name">Nombre Completo</label>
                <input 
                  id="full_name" 
                  type="text" 
                  v-model="bookingForm.full_name"
                  placeholder="Nombre del estudiante"
                  :class="{ 'input-error': bookingForm.errors.full_name }"
                  required
                />
                <span v-if="bookingForm.errors.full_name" class="field-error">{{ bookingForm.errors.full_name }}</span>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group flex-1">
                <label for="student_code">Código de Estudiante</label>
                <input 
                  id="student_code" 
                  type="text" 
                  v-model="bookingForm.student_code"
                  placeholder="UGB2026..."
                  :class="{ 'input-error': bookingForm.errors.student_code }"
                  required
                />
                <span v-if="bookingForm.errors.student_code" class="field-error">{{ bookingForm.errors.student_code }}</span>
              </div>

              <div class="form-group flex-1">
                <label for="phone">Teléfono de Contacto</label>
                <input 
                  id="phone" 
                  type="text" 
                  v-model="bookingForm.phone"
                  placeholder="7000-0000"
                  :class="{ 'input-error': bookingForm.errors.phone }"
                  required
                />
                <span v-if="bookingForm.errors.phone" class="field-error">{{ bookingForm.errors.phone }}</span>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group flex-1">
                <label for="career">Carrera</label>
                <input 
                  id="career" 
                  type="text" 
                  v-model="bookingForm.career"
                  placeholder="Carrera académica"
                  :class="{ 'input-error': bookingForm.errors.career }"
                  required
                />
                <span v-if="bookingForm.errors.career" class="field-error">{{ bookingForm.errors.career }}</span>
              </div>
            </div>

            <!-- Cubicle & Capacity selection -->
            <div class="form-row">
              <div class="form-group flex-1">
                <label for="cubicle">Seleccionar Cubículo</label>
                <select 
                  id="cubicle" 
                  v-model="bookingForm.cubicle_id"
                  :class="{ 'input-error': bookingForm.errors.cubicle_id }"
                  required
                >
                  <option value="" disabled>Seleccione un cubículo disponible</option>
                  <option 
                    v-for="cubicle in cubicles" 
                    :key="cubicle.id" 
                    :value="cubicle.id"
                  >
                    {{ cubicle.name }} (Límites: {{ cubicle.min_capacity }}-{{ cubicle.max_capacity }} pers.)
                  </option>
                </select>
                <span v-if="bookingForm.errors.cubicle_id" class="field-error">{{ bookingForm.errors.cubicle_id }}</span>
              </div>

              <div class="form-group" style="width: 120px;">
                <label for="students_quantity">Integrantes</label>
                <input 
                  id="students_quantity" 
                  type="number" 
                  min="3"
                  max="10"
                  v-model="bookingForm.students_quantity"
                  :class="{ 'input-error': bookingForm.errors.students_quantity }"
                  required
                />
                <span v-if="bookingForm.errors.students_quantity" class="field-error">{{ bookingForm.errors.students_quantity }}</span>
              </div>
            </div>

            <!-- Date & Time Row -->
            <div class="form-group">
              <label for="date">Fecha de la Reserva</label>
              <input 
                id="date" 
                type="date" 
                v-model="bookingForm.reservation_date"
                :min="minDate"
                :class="{ 'input-error': bookingForm.errors.reservation_date }"
                required
              />
              <span v-if="bookingForm.errors.reservation_date" class="field-error">{{ bookingForm.errors.reservation_date }}</span>
            </div>

            <div class="form-row">
              <div class="form-group flex-1">
                <label for="start_time">Hora de Inicio</label>
                <input 
                  id="start_time" 
                  type="time" 
                  v-model="bookingForm.start_time"
                  :class="{ 'input-error': bookingForm.errors.start_time }"
                  required
                />
                <span v-if="bookingForm.errors.start_time" class="field-error">{{ bookingForm.errors.start_time }}</span>
              </div>

              <div class="form-group flex-1">
                <label for="end_time">Hora de Fin</label>
                <input 
                  id="end_time" 
                  type="time" 
                  v-model="bookingForm.end_time"
                  :class="{ 'input-error': bookingForm.errors.end_time }"
                  required
                />
                <span v-if="bookingForm.errors.end_time" class="field-error">{{ bookingForm.errors.end_time }}</span>
              </div>
            </div>

            <!-- Reason of use -->
            <div class="form-group">
              <label for="reason">Motivo de Uso</label>
              <textarea 
                id="reason" 
                v-model="bookingForm.reason"
                placeholder="Describa brevemente el motivo del uso (ej. Estudio para examen de programación)"
                :class="{ 'input-error': bookingForm.errors.reason }"
                rows="3"
                style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color); background-color: var(--bg-light); font-family: inherit; font-size: 0.9rem;"
                required
              ></textarea>
              <span v-if="bookingForm.errors.reason" class="field-error">{{ bookingForm.errors.reason }}</span>
            </div>

            <button type="submit" class="btn btn-primary btn-booking" :disabled="bookingForm.processing">
              <span v-if="bookingForm.processing">Procesando Reserva...</span>
              <span v-else>Confirmar Reserva</span>
            </button>
          </form>
        </div>

        <!-- My Bookings List Card (Right Column) -->
        <div class="list-card">
          <div class="card-header">
            <h3>Mis Reservas Activas y Pasadas</h3>
            <span class="header-count">{{ activeReservationsCount }} activas</span>
          </div>

          <div class="card-body">
            <div v-if="reservations.length > 0" class="bookings-list">
              <div v-for="res in reservations" :key="res.id" class="booking-item">
                <div class="booking-item-header">
                  <span class="cubicle-title">{{ res.cubicle.name }}</span>
                  <span :class="['res-status-badge', res.status]">{{ res.status }}</span>
                </div>

                <div class="booking-item-body" style="grid-template-columns: 1fr 1fr; gap: 8px 16px;">
                  <div class="item-detail">
                    <svg class="item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                      <line x1="16" y1="2" x2="16" y2="6"/>
                      <line x1="8" y1="2" x2="8" y2="6"/>
                      <line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    <span>Fecha: <strong>{{ formatDate(res.reservation_date) }}</strong></span>
                  </div>

                  <div class="item-detail">
                    <svg class="item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Horario: <strong>{{ formatTime(res.start_time) }} - {{ formatTime(res.end_time) }}</strong></span>
                  </div>

                  <div class="item-detail">
                    <svg class="item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"/>
                      <circle cx="12" cy="10" r="3"/>
                    </svg>
                    <span>Ubicación: <span>{{ res.cubicle.location }}</span></span>
                  </div>

                  <div class="item-detail">
                    <svg class="item-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                      <path d="M17 21v-2a4 4 0 0 0-3-3.87M9 21v-2a4 4 0 0 0-3-3.87"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <circle cx="9" cy="7" r="4"/>
                    </svg>
                    <span>Integrantes: <strong>{{ res.students_quantity }}</strong></span>
                  </div>

                  <div class="item-detail" style="grid-column: span 2; border-top: 1px dashed var(--border-color); padding-top: 6px; margin-top: 4px;">
                    <span style="font-size: 0.85rem;">Motivo: <em style="color: var(--text-muted);">{{ res.reason }}</em></span>
                  </div>
                </div>

                <div class="booking-item-footer" v-if="res.status === 'activa'">
                  <button @click="cancelReservation(res.id)" class="btn-cancel">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    Cancelar Reserva
                  </button>
                </div>
              </div>
            </div>
            
            <div v-else class="empty-bookings">
              <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
              <p>No tienes reservas registradas en el sistema.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- ADMIN VIEW -->
      <div v-else class="admin-full-view">
        <div class="card">
          <div class="card-header">
            <h3>Historial General de Reservas</h3>
            <span class="header-count">{{ reservations.length }} registradas</span>
          </div>

          <div class="table-container">
            <table class="academic-table" v-if="reservations.length > 0">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Estudiante / Código</th>
                  <th>Contacto / Carrera</th>
                  <th>Cubículo</th>
                  <th>Fecha y Horario</th>
                  <th style="text-align: center;">Int.</th>
                  <th>Motivo</th>
                  <th>Asistencia</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="res in reservations" :key="res.id">
                  <td>#{{ res.id }}</td>
                  <td>
                    <div class="font-semibold">{{ res.full_name || (res.user ? res.user.name : 'N/A') }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ res.student_code || 'N/A' }}</div>
                  </td>
                  <td>
                    <div style="font-size: 0.85rem;">{{ res.phone || 'N/A' }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ res.career || 'N/A' }}</div>
                  </td>
                  <td class="font-semibold text-primary">{{ res.cubicle ? res.cubicle.name : 'N/A' }}</td>
                  <td>
                    <div>{{ formatDate(res.reservation_date) }}</div>
                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ formatTime(res.start_time) }} - {{ formatTime(res.end_time) }}</div>
                  </td>
                  <td style="text-align: center;">{{ res.students_quantity }}</td>
                  <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" :title="res.reason">{{ res.reason }}</td>
                  <td>
                    <span v-if="res.attendance_confirmed === 1 || res.attendance_confirmed === true" style="color: var(--success-color); font-weight: 700;">✓ Confirmada</span>
                    <span v-else-if="res.attendance_confirmed === 0 || res.attendance_confirmed === false" style="color: var(--danger-color); font-weight: 700;">✗ Cancelada</span>
                    <span v-else style="color: var(--warning-color); font-weight: 700;">⏱ Pendiente</span>
                  </td>
                  <td>
                    <span :class="['status-cell-badge', res.status]">{{ res.status }}</span>
                  </td>
                  <td>
                    <button 
                      v-if="res.status === 'activa'" 
                      @click="cancelReservation(res.id)" 
                      class="btn-table-cancel"
                      title="Cancelar Reserva"
                    >
                      Cancelar
                    </button>
                    <span v-else class="action-placeholder">-</span>
                  </td>
                </tr>
              </tbody>
            </table>

            <div v-else class="empty-bookings">
              <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
              <p>No se han registrado reservas en el sistema.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { usePage, useForm, router } from '@inertiajs/vue3';
import Layout from '../../Layouts/Layout.vue';

const props = defineProps({
  reservations: {
    type: Array,
    required: true
  },
  cubicles: {
    type: Array,
    required: true
  }
});

const page = usePage();
const user = computed(() => page.props.auth.user || { role: 'student' });
const isAdmin = computed(() => user.value.role === 'admin');

const activeReservationsCount = computed(() => {
  return props.reservations.filter(r => r.status === 'activa').length;
});

// Student Form setup
const bookingForm = useForm({
  cubicle_id: '',
  full_name: user.value.name || '',
  career: user.value.career || '',
  student_code: user.value.student_code || '',
  phone: user.value.phone || '',
  reason: '',
  reservation_date: '',
  start_time: '',
  end_time: '',
  students_quantity: 3,
});

// Set minimum date to today (preventing past date reservations)
const minDate = computed(() => {
  const today = new Date();
  const yyyy = today.getFullYear();
  let mm = today.getMonth() + 1;
  let dd = today.getDate();
  if (dd < 10) dd = '0' + dd;
  if (mm < 10) mm = '0' + mm;
  return `${yyyy}-${mm}-${dd}`;
});

// Pre-fill cubicle selection from query parameter if available
onMounted(() => {
  const urlParams = new URLSearchParams(window.location.search);
  const cubicleIdParam = urlParams.get('cubicle_id');
  if (cubicleIdParam && !isAdmin.value) {
    bookingForm.cubicle_id = parseInt(cubicleIdParam);
  }
  
  // Set default date to today
  if (!bookingForm.reservation_date) {
    bookingForm.reservation_date = minDate.value;
  }
});

const submitReservation = () => {
  bookingForm.post('/reservations', {
    onSuccess: () => {
      bookingForm.reset('cubicle_id', 'start_time', 'end_time', 'reason', 'students_quantity');
      // Keep reservation_date as today for ease of repeat booking
      bookingForm.reservation_date = minDate.value;
    }
  });
};

const cancelReservation = (id) => {
  if (confirm('¿Está seguro de que desea cancelar esta reserva?')) {
    router.post(`/reservations/${id}/cancel`, {}, {
      preserveScroll: true
    });
  }
};

// Formatting helpers
const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const [year, month, day] = dateStr.split('-');
  const date = new Date(year, month - 1, day);
  return date.toLocaleDateString('es-ES', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
};

const formatTime = (timeStr) => {
  if (!timeStr) return '';
  const parts = timeStr.split(':');
  if (parts.length >= 2) {
    return `${parts[0]}:${parts[1]}`;
  }
  return timeStr;
};
</script>

<style scoped>
.reservations-container {
  display: flex;
  flex-direction: column;
}

/* Student 2-column Grid */
.student-grid {
  display: grid;
  grid-template-columns: 1fr 1.5fr;
  gap: 24px;
  align-items: start;
}

.form-card, .list-card, .card {
  background-color: var(--primary-white);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  overflow: hidden;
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

.header-icon {
  width: 22px;
  height: 22px;
  color: var(--primary-blue);
}

.header-count {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--primary-blue);
  background-color: rgba(0, 59, 115, 0.1);
  padding: 2px 10px;
  border-radius: 9999px;
}

.booking-form {
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--text-dark);
}

.form-group input, .form-group select {
  padding: 11px 12px;
  border: 1px solid var(--border-color);
  border-radius: 8px;
  background-color: var(--bg-light);
  color: var(--text-dark);
  font-family: inherit;
  font-size: 0.9rem;
  outline: none;
  transition: all 0.2s ease-in-out;
}

.form-group input:focus, .form-group select:focus {
  border-color: var(--primary-blue);
  background-color: var(--primary-white);
  box-shadow: 0 0 0 3px rgba(0, 59, 115, 0.1);
}

.form-group input.input-error, .form-group select.input-error {
  border-color: var(--danger-color);
  background-color: #FEF2F2;
}

.form-row {
  display: flex;
  gap: 16px;
}

.flex-1 {
  flex: 1;
}

.field-error {
  font-size: 0.75rem;
  color: var(--danger-color);
  font-weight: 500;
}

.btn-booking {
  margin-top: 8px;
  width: 100%;
}

/* My Bookings List */
.card-body {
  padding: 24px;
}

.bookings-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.booking-item {
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  transition: all 0.2s ease-in-out;
}

.booking-item:hover {
  border-color: var(--primary-blue);
  background-color: rgba(0, 59, 115, 0.01);
}

.booking-item-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.cubicle-title {
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--primary-dark);
}

.res-status-badge {
  font-size: 0.7rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 2px 8px;
  border-radius: 9999px;
}

.res-status-badge.activa {
  background-color: rgba(16, 185, 129, 0.1);
  color: var(--success-color);
}

.res-status-badge.cancelada {
  background-color: rgba(100, 116, 139, 0.1);
  color: var(--text-muted);
}

.res-status-badge.finalizada {
  background-color: rgba(10, 77, 143, 0.1);
  color: var(--secondary-blue);
}

.booking-item-body {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
}

.item-detail {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 0.85rem;
  color: var(--text-dark);
}

.item-icon {
  width: 15px;
  height: 15px;
  color: var(--text-muted);
  flex-shrink: 0;
}

.booking-item-footer {
  display: flex;
  justify-content: flex-end;
  border-top: 1px dashed var(--border-color);
  padding-top: 12px;
}

.btn-cancel {
  display: flex;
  align-items: center;
  gap: 4px;
  background-color: transparent;
  color: var(--danger-color);
  border: 1px solid rgba(239, 68, 68, 0.2);
  padding: 6px 12px;
  border-radius: 6px;
  font-family: inherit;
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.btn-cancel:hover {
  background-color: #FEF2F2;
  border-color: var(--danger-color);
}

/* Admin Table View */
.admin-full-view {
  width: 100%;
}

.table-container {
  width: 100%;
  overflow-x: auto;
}

.academic-table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
  font-size: 0.9rem;
}

.academic-table th {
  background-color: var(--bg-light);
  color: var(--primary-dark);
  font-weight: 700;
  padding: 16px;
  border-bottom: 2px solid var(--border-color);
}

.academic-table td {
  padding: 16px;
  border-bottom: 1px solid var(--border-color);
  color: var(--text-dark);
}

.academic-table tr:hover {
  background-color: rgba(244, 246, 249, 0.5);
}

.font-semibold {
  font-weight: 600;
}

.text-primary {
  color: var(--primary-blue);
}

.status-cell-badge {
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: 3px 8px;
  border-radius: 9999px;
  letter-spacing: 0.5px;
  display: inline-block;
}

.status-cell-badge.activa {
  background-color: rgba(16, 185, 129, 0.1);
  color: var(--success-color);
}

.status-cell-badge.cancelada {
  background-color: rgba(100, 116, 139, 0.1);
  color: var(--text-muted);
}

.status-cell-badge.finalizada {
  background-color: rgba(10, 77, 143, 0.1);
  color: var(--secondary-blue);
}

.btn-table-cancel {
  background-color: transparent;
  color: var(--danger-color);
  border: 1px solid rgba(239, 68, 68, 0.2);
  padding: 4px 10px;
  border-radius: 4px;
  font-family: inherit;
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.btn-table-cancel:hover {
  background-color: #FEF2F2;
  border-color: var(--danger-color);
}

.action-placeholder {
  color: var(--text-muted);
}

/* Empty Bookings State */
.empty-bookings {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 48px;
  color: var(--text-muted);
}

.empty-icon {
  width: 56px;
  height: 56px;
  margin-bottom: 16px;
  opacity: 0.4;
}

.empty-bookings p {
  font-size: 0.95rem;
}

/* General button */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 11px 18px;
  font-family: inherit;
  font-weight: 600;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  text-decoration: none;
  font-size: 0.95rem;
  border: none;
}

.btn-primary {
  background-color: var(--primary-blue);
  color: var(--primary-white);
  box-shadow: 0 4px 12px rgba(0, 59, 115, 0.2);
}

.btn-primary:hover {
  background-color: var(--secondary-blue);
}

.btn-outline {
  background-color: transparent;
  color: var(--primary-blue);
  border: 1px solid var(--primary-blue);
}

.btn-outline:hover {
  background-color: rgba(0, 59, 115, 0.05);
}

/* Responsive */
@media (max-width: 1024px) {
  .student-grid {
    grid-template-columns: 1fr;
  }
  
  .booking-item-body {
    grid-template-columns: 1fr;
    gap: 8px;
  }
}
</style>
