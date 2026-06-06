<template>
  <Layout title="Cubículos">
    <!-- Filters & Action Bar -->
    <div class="actions-bar">
      <!-- Search & Filters Form -->
      <div class="filters-panel">
        <div class="filter-group search">
          <input 
            type="text" 
            v-model="filtersForm.search" 
            placeholder="Buscar por nombre o ubicación..."
            @input="applyFilters"
          />
          <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
        </div>

        <div class="filter-group">
          <select v-model="filtersForm.capacity" @change="applyFilters">
            <option value="">Capacidad del Grupo</option>
            <option value="3">3 Personas</option>
            <option value="4">4 Personas</option>
            <option value="5">5 Personas</option>
            <option value="6">6 Personas</option>
            <option value="8">8 Personas</option>
            <option value="10">10 Personas</option>
          </select>
        </div>

        <div class="filter-group">
          <select v-model="filtersForm.status" @change="applyFilters">
            <option value="">Cualquier Estado</option>
            <option value="disponible">Disponible</option>
            <option value="ocupado">Ocupado</option>
            <option value="mantenimiento">Mantenimiento</option>
          </select>
        </div>

        <button @click="clearFilters" class="btn-clear" title="Limpiar Filtros">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 4v6h-6M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
          <span>Limpiar</span>
        </button>
      </div>

      <!-- Admin Add Button -->
      <button v-if="isAdmin" @click="openCreateModal" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="mr-6"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Nuevo Cubículo
      </button>
    </div>

    <!-- Cubicles Grid -->
    <div v-if="cubicles.length > 0" class="cubicles-grid">
      <div v-for="cubicle in cubicles" :key="cubicle.id" class="cubicle-card">
        <div class="cubicle-header">
          <h3 class="cubicle-name">{{ cubicle.name }}</h3>
          <span :class="['status-badge', cubicle.status]">{{ cubicle.status }}</span>
        </div>

        <div class="cubicle-details">
          <div class="detail-row">
            <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8z"/>
              <circle cx="12" cy="10" r="3"/>
            </svg>
            <span>Ubicación: <strong>{{ cubicle.location }}</strong></span>
          </div>

          <div class="detail-row">
            <svg class="detail-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="9" cy="7" r="4"/>
              <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span>Capacidad: <strong>{{ cubicle.min_capacity }}-{{ cubicle.max_capacity }} personas</strong></span>
          </div>
        </div>

        <p class="cubicle-description">{{ cubicle.description || 'Sin descripción disponible.' }}</p>

        <!-- Card Actions -->
        <div class="cubicle-actions">
          <!-- Student Booking Redirect -->
          <Link 
            v-if="!isAdmin && cubicle.status === 'disponible'" 
            :href="`/reservations?cubicle_id=${cubicle.id}`" 
            class="btn btn-primary btn-sm full-width-btn"
          >
            Reservar Cubículo
          </Link>
          <button 
            v-else-if="!isAdmin && cubicle.status !== 'disponible'" 
            disabled 
            class="btn btn-disabled btn-sm full-width-btn"
          >
            No disponible
          </button>

          <!-- Admin Commands -->
          <div v-if="isAdmin" class="admin-buttons-group">
            <div class="status-change-inline">
              <select 
                :value="cubicle.status" 
                @change="changeStatus(cubicle, $event.target.value)" 
                class="status-select"
              >
                <option value="disponible">Disponible</option>
                <option value="ocupado">Ocupado</option>
                <option value="mantenimiento">Mantenimiento</option>
              </select>
            </div>
            
            <div class="crud-buttons">
              <button @click="openEditModal(cubicle)" class="btn-edit" title="Editar">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
              </button>
              <button @click="deleteCubicle(cubicle.id)" class="btn-delete" title="Eliminar">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Empty State -->
    <div v-else class="empty-container">
      <svg class="empty-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
      </svg>
      <h3>No se encontraron cubículos</h3>
      <p>Intenta cambiar los parámetros de búsqueda o limpiar los filtros.</p>
    </div>

    <!-- Create / Edit Modal -->
    <div v-if="showModal" class="modal-backdrop">
      <div class="modal-card">
        <div class="modal-header">
          <h3>{{ isEditing ? 'Editar Cubículo' : 'Crear Nuevo Cubículo' }}</h3>
          <button @click="closeModal" class="modal-close-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
          </button>
        </div>

        <form @submit.prevent="saveCubicle" class="modal-form">
          <div class="form-group">
            <label for="name">Nombre del Cubículo</label>
            <input 
              id="name" 
              type="text" 
              v-model="cubicleForm.name" 
              placeholder="Ej. Cubículo A3" 
              :class="{ 'input-error': cubicleForm.errors.name }"
              required
            />
            <span v-if="cubicleForm.errors.name" class="field-error">{{ cubicleForm.errors.name }}</span>
          </div>

          <div class="form-group">
            <label for="location">Ubicación</label>
            <input 
              id="location" 
              type="text" 
              v-model="cubicleForm.location" 
              placeholder="Ej. Biblioteca Central - 2do Nivel" 
              :class="{ 'input-error': cubicleForm.errors.location }"
              required
            />
            <span v-if="cubicleForm.errors.location" class="field-error">{{ cubicleForm.errors.location }}</span>
          </div>

          <div class="form-row">
            <div class="form-group flex-1">
              <label for="min_capacity">Cap. Mínima</label>
              <input 
                id="min_capacity" 
                type="number" 
                v-model="cubicleForm.min_capacity" 
                min="3" 
                max="10" 
                :class="{ 'input-error': cubicleForm.errors.min_capacity }"
                required
              />
              <span v-if="cubicleForm.errors.min_capacity" class="field-error">{{ cubicleForm.errors.min_capacity }}</span>
            </div>

            <div class="form-group flex-1">
              <label for="max_capacity">Cap. Máxima</label>
              <input 
                id="max_capacity" 
                type="number" 
                v-model="cubicleForm.max_capacity" 
                min="3" 
                max="10" 
                :class="{ 'input-error': cubicleForm.errors.max_capacity }"
                required
              />
              <span v-if="cubicleForm.errors.max_capacity" class="field-error">{{ cubicleForm.errors.max_capacity }}</span>
            </div>

            <div class="form-group flex-1">
              <label for="status">Estado Inicial</label>
              <select id="status" v-model="cubicleForm.status" required>
                <option value="disponible">Disponible</option>
                <option value="ocupado">Ocupado</option>
                <option value="mantenimiento">Mantenimiento</option>
              </select>
              <span v-if="cubicleForm.errors.status" class="field-error">{{ cubicleForm.errors.status }}</span>
            </div>
          </div>

          <div class="form-group">
            <label for="description">Descripción</label>
            <textarea 
              id="description" 
              v-model="cubicleForm.description" 
              rows="3" 
              placeholder="Detalles sobre pizarras, tomacorrientes, aire acondicionado..."
              :class="{ 'input-error': cubicleForm.errors.description }"
            ></textarea>
            <span v-if="cubicleForm.errors.description" class="field-error">{{ cubicleForm.errors.description }}</span>
          </div>

          <div class="modal-footer">
            <button type="button" @click="closeModal" class="btn btn-outline">Cancelar</button>
            <button type="submit" class="btn btn-primary" :disabled="cubicleForm.processing">
              {{ isEditing ? 'Actualizar' : 'Guardar' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </Layout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { usePage, Link, useForm, router } from '@inertiajs/vue3';
import Layout from '../../Layouts/Layout.vue';

const props = defineProps({
  cubicles: {
    type: Array,
    required: true
  },
  filters: {
    type: Object,
    required: true
  }
});

const page = usePage();
const user = computed(() => page.props.auth.user || { role: 'student' });
const isAdmin = computed(() => user.value.role === 'admin');

// Filtering
const filtersForm = ref({
  search: props.filters.search || '',
  capacity: props.filters.capacity || '',
  status: props.filters.status || '',
});

const applyFilters = () => {
  router.get('/cubicles', filtersForm.value, { 
    preserveState: true,
    preserveScroll: true,
    replace: true
  });
};

const clearFilters = () => {
  filtersForm.value = { search: '', capacity: '', status: '' };
  router.get('/cubicles', {});
};

// Modal & Crud
const showModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

const cubicleForm = useForm({
  name: '',
  location: '',
  min_capacity: 3,
  max_capacity: 10,
  status: 'disponible',
  description: '',
});

const openCreateModal = () => {
  isEditing.value = false;
  editingId.value = null;
  cubicleForm.reset();
  cubicleForm.clearErrors();
  showModal.value = true;
};

const openEditModal = (cubicle) => {
  isEditing.value = true;
  editingId.value = cubicle.id;
  cubicleForm.name = cubicle.name;
  cubicleForm.location = cubicle.location;
  cubicleForm.min_capacity = cubicle.min_capacity;
  cubicleForm.max_capacity = cubicle.max_capacity;
  cubicleForm.status = cubicle.status;
  cubicleForm.description = cubicle.description || '';
  cubicleForm.clearErrors();
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  cubicleForm.reset();
};

const saveCubicle = () => {
  if (isEditing.value) {
    cubicleForm.put(`/cubicles/${editingId.value}`, {
      onSuccess: () => closeModal(),
    });
  } else {
    cubicleForm.post('/cubicles', {
      onSuccess: () => closeModal(),
    });
  }
};

const deleteCubicle = (id) => {
  if (confirm('¿Está seguro de eliminar este cubículo? Se cancelarán las reservas asociadas.')) {
    router.delete(`/cubicles/${id}`, {
      preserveScroll: true
    });
  }
};

const changeStatus = (cubicle, status) => {
  router.patch(`/cubicles/${cubicle.id}/status`, { status }, {
    preserveScroll: true
  });
};
</script>

<style scoped>
/* Filter and action bar */
.actions-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 20px;
  background-color: var(--primary-white);
  padding: 16px 24px;
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  border: 1px solid var(--border-color);
}

.filters-panel {
  display: flex;
  flex: 1;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
}

.filter-group {
  position: relative;
  display: flex;
  align-items: center;
}

.filter-group.search {
  flex: 1;
  min-width: 250px;
}

.filter-group input, .filter-group select {
  width: 100%;
  padding: 10px 14px;
  border: 1px solid var(--border-color);
  border-radius: 8px;
  font-family: inherit;
  font-size: 0.9rem;
  background-color: var(--bg-light);
  color: var(--text-dark);
  outline: none;
  transition: all 0.2s ease-in-out;
}

.filter-group input:focus, .filter-group select:focus {
  border-color: var(--primary-blue);
  background-color: var(--primary-white);
}

.filter-group.search input {
  padding-left: 38px;
}

.search-icon {
  position: absolute;
  left: 12px;
  width: 16px;
  height: 16px;
  color: var(--text-muted);
}

.btn-clear {
  display: flex;
  align-items: center;
  gap: 8px;
  background: none;
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 10px 14px;
  font-family: inherit;
  font-size: 0.9rem;
  color: var(--text-muted);
  cursor: pointer;
  font-weight: 500;
  transition: all 0.2s ease-in-out;
}

.btn-clear:hover {
  background-color: var(--bg-light);
  color: var(--primary-blue);
}

.mr-6 {
  margin-right: 6px;
}

/* Cubicles Grid */
.cubicles-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 24px;
}

.cubicle-card {
  background-color: var(--primary-white);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  display: flex;
  flex-direction: column;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.cubicle-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.cubicle-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 12px;
  margin-bottom: 16px;
}

.cubicle-name {
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--primary-dark);
}

.status-badge {
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: 3px 10px;
  border-radius: 9999px;
  letter-spacing: 0.5px;
}

.status-badge.disponible {
  background-color: rgba(16, 185, 129, 0.1);
  color: var(--success-color);
}

.status-badge.ocupado {
  background-color: rgba(239, 68, 68, 0.1);
  color: var(--danger-color);
}

.status-badge.mantenimiento {
  background-color: rgba(245, 158, 11, 0.1);
  color: var(--warning-color);
}

.cubicle-details {
  display: flex;
  flex-direction: column;
  gap: 8px;
  margin-bottom: 16px;
}

.detail-row {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.9rem;
  color: var(--text-dark);
}

.detail-icon {
  width: 16px;
  height: 16px;
  color: var(--text-muted);
}

.cubicle-description {
  font-size: 0.85rem;
  color: var(--text-muted);
  line-height: 1.5;
  margin-bottom: 24px;
  flex: 1;
}

.cubicle-actions {
  margin-top: auto;
}

/* Admin actions */
.admin-buttons-group {
  display: flex;
  flex-direction: column;
  gap: 12px;
  border-top: 1px solid var(--border-color);
  padding-top: 16px;
}

.status-change-inline {
  width: 100%;
}

.status-select {
  width: 100%;
  padding: 8px 12px;
  border-radius: 8px;
  border: 1px solid var(--border-color);
  background-color: var(--bg-light);
  font-family: inherit;
  font-size: 0.85rem;
  font-weight: 500;
  outline: none;
}

.status-select:focus {
  border-color: var(--primary-blue);
}

.crud-buttons {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 8px;
}

.btn-edit, .btn-delete {
  background: none;
  border: 1px solid var(--border-color);
  padding: 8px;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.btn-edit {
  color: var(--primary-blue);
}

.btn-edit:hover {
  background-color: rgba(0, 59, 115, 0.05);
  border-color: var(--primary-blue);
}

.btn-delete {
  color: var(--danger-color);
}

.btn-delete:hover {
  background-color: rgba(239, 68, 68, 0.05);
  border-color: var(--danger-color);
}

/* General Buttons */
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
  border: none;
}

.btn-primary {
  background-color: var(--primary-blue);
  color: var(--primary-white);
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

.btn-sm {
  padding: 8px 12px;
  font-size: 0.85rem;
}

.btn-disabled {
  background-color: var(--border-color);
  color: var(--text-muted);
  cursor: not-allowed;
}

.full-width-btn {
  width: 100%;
}

/* Empty State / Search Empty */
.empty-container {
  background-color: var(--primary-white);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  padding: 48px;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  color: var(--text-muted);
}

.empty-icon {
  width: 56px;
  height: 56px;
  margin-bottom: 16px;
  opacity: 0.4;
}

.empty-container h3 {
  font-size: 1.25rem;
  color: var(--primary-dark);
  margin-bottom: 8px;
}

/* Modal Styling */
.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
}

.modal-card {
  background-color: var(--primary-white);
  border-radius: 12px;
  width: 500px;
  max-width: 100%;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  overflow: hidden;
  animation: modalScale 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes modalScale {
  from {
    transform: scale(0.95);
    opacity: 0;
  }
  to {
    transform: scale(1);
    opacity: 1;
  }
}

.modal-header {
  padding: 16px 24px;
  border-bottom: 1px solid var(--border-color);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.modal-header h3 {
  font-size: 1.2rem;
  color: var(--primary-dark);
  font-weight: 700;
}

.modal-close-btn {
  background: none;
  border: none;
  color: var(--text-muted);
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 4px;
  border-radius: 4px;
  transition: all 0.2s ease;
}

.modal-close-btn:hover {
  background-color: var(--bg-light);
  color: var(--danger-color);
}

.modal-form {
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

.form-group input, .form-group select, .form-group textarea {
  padding: 10px 12px;
  border: 1px solid var(--border-color);
  border-radius: 8px;
  background-color: var(--bg-light);
  color: var(--text-dark);
  font-family: inherit;
  font-size: 0.9rem;
  outline: none;
  transition: all 0.2s ease-in-out;
}

.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
  border-color: var(--primary-blue);
  background-color: var(--primary-white);
  box-shadow: 0 0 0 3px rgba(0, 59, 115, 0.1);
}

.form-group input.input-error, .form-group select.input-error, .form-group textarea.input-error {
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

.modal-footer {
  margin-top: 12px;
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

/* Responsive */
@media (max-width: 768px) {
  .actions-bar {
    flex-direction: column;
    align-items: stretch;
    padding: 16px;
  }
  
  .filters-panel {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filter-group.search {
    min-width: 100%;
  }
  
  .form-row {
    flex-direction: column;
    gap: 16px;
  }
}
</style>
