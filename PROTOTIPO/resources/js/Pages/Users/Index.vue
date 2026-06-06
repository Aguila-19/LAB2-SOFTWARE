<template>
  <Layout title="Administración de Usuarios">
    <!-- Actions Bar -->
    <div class="actions-bar">
      <h3>Lista de Usuarios</h3>
      <button @click="openCreateModal" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="mr-6"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Nuevo Usuario
      </button>
    </div>

    <!-- Users Table -->
    <div class="card">
      <div class="table-container">
        <table class="academic-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre Completo</th>
              <th>Correo Electrónico</th>
              <th>Rol del Sistema</th>
              <th>Fecha de Registro</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="u in users" :key="u.id">
              <td>#{{ u.id }}</td>
              <td class="font-semibold">{{ u.name }}</td>
              <td>{{ u.email }}</td>
              <td>
                <span :class="['role-badge', u.role]">{{ u.role }}</span>
              </td>
              <td>{{ formatDate(u.created_at) }}</td>
              <td>
                <div class="table-actions">
                  <button @click="openEditModal(u)" class="btn-table-edit" title="Editar">
                    Editar
                  </button>
                  <button 
                    v-if="u.id !== currentUser.id" 
                    @click="deleteUser(u.id)" 
                    class="btn-table-delete"
                    title="Eliminar"
                  >
                    Eliminar
                  </button>
                  <span v-else class="self-badge">Actual</span>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Create / Edit Modal -->
    <div v-if="showModal" class="modal-backdrop">
      <div class="modal-card">
        <div class="modal-header">
          <h3>{{ isEditing ? 'Editar Usuario' : 'Crear Nuevo Usuario' }}</h3>
          <button @click="closeModal" class="modal-close-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
          </button>
        </div>

        <form @submit.prevent="saveUser" class="modal-form">
          <div class="form-group">
            <label for="name">Nombre Completo</label>
            <input 
              id="name" 
              type="text" 
              v-model="userForm.name" 
              placeholder="Ej. Ana María Gómez" 
              :class="{ 'input-error': userForm.errors.name }"
              required
            />
            <span v-if="userForm.errors.name" class="field-error">{{ userForm.errors.name }}</span>
          </div>

          <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <input 
              id="email" 
              type="email" 
              v-model="userForm.email" 
              placeholder="ejemplo@cubibook.com" 
              :class="{ 'input-error': userForm.errors.email }"
              required
            />
            <span v-if="userForm.errors.email" class="field-error">{{ userForm.errors.email }}</span>
          </div>

          <div class="form-row">
            <div class="form-group flex-1">
              <label for="role">Rol del Sistema</label>
              <select id="role" v-model="userForm.role" required>
                <option value="student">Estudiante</option>
                <option value="admin">Administrador</option>
              </select>
              <span v-if="userForm.errors.role" class="field-error">{{ userForm.errors.role }}</span>
            </div>

            <div class="form-group flex-1">
              <label for="password">
                Contraseña
                <span v-if="isEditing" class="label-info">(Dejar vacío para no cambiar)</span>
              </label>
              <input 
                id="password" 
                type="password" 
                v-model="userForm.password" 
                placeholder="••••••••" 
                :class="{ 'input-error': userForm.errors.password }"
                :required="!isEditing"
              />
              <span v-if="userForm.errors.password" class="field-error">{{ userForm.errors.password }}</span>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" @click="closeModal" class="btn btn-outline">Cancelar</button>
            <button type="submit" class="btn btn-primary" :disabled="userForm.processing">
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
import { usePage, useForm, router } from '@inertiajs/vue3';
import Layout from '../../Layouts/Layout.vue';

defineProps({
  users: {
    type: Array,
    required: true
  }
});

const page = usePage();
const currentUser = computed(() => page.props.auth.user || {});

const showModal = ref(false);
const isEditing = ref(false);
const editingId = ref(null);

const userForm = useForm({
  name: '',
  email: '',
  role: 'student',
  password: '',
});

const openCreateModal = () => {
  isEditing.value = false;
  editingId.value = null;
  userForm.reset();
  userForm.clearErrors();
  showModal.value = true;
};

const openEditModal = (user) => {
  isEditing.value = true;
  editingId.value = user.id;
  userForm.name = user.name;
  userForm.email = user.email;
  userForm.role = user.role;
  userForm.password = '';
  userForm.clearErrors();
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  userForm.reset();
};

const saveUser = () => {
  if (isEditing.value) {
    userForm.put(`/users/${editingId.value}`, {
      onSuccess: () => closeModal(),
    });
  } else {
    userForm.post('/users', {
      onSuccess: () => closeModal(),
    });
  }
};

const deleteUser = (id) => {
  if (confirm('¿Está seguro de eliminar este usuario?')) {
    router.delete(`/users/${id}`, {
      preserveScroll: true
    });
  }
};

const formatDate = (dateStr) => {
  if (!dateStr) return '';
  const date = new Date(dateStr);
  return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'short', year: 'numeric' });
};
</script>

<style scoped>
.actions-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: var(--primary-white);
  padding: 16px 24px;
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  border: 1px solid var(--border-color);
}

.actions-bar h3 {
  font-size: 1.2rem;
  color: var(--primary-dark);
  font-weight: 700;
}

.card {
  background-color: var(--primary-white);
  border: 1px solid var(--border-color);
  border-radius: 12px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
  overflow: hidden;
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

.role-badge {
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  padding: 3px 8px;
  border-radius: 9999px;
  letter-spacing: 0.5px;
  display: inline-block;
}

.role-badge.admin {
  background-color: rgba(0, 59, 115, 0.1);
  color: var(--primary-blue);
}

.role-badge.student {
  background-color: rgba(10, 77, 143, 0.1);
  color: var(--secondary-blue);
}

.table-actions {
  display: flex;
  align-items: center;
  gap: 8px;
}

.btn-table-edit, .btn-table-delete {
  background: none;
  border: 1px solid var(--border-color);
  padding: 6px 12px;
  border-radius: 6px;
  font-family: inherit;
  font-size: 0.8rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.btn-table-edit {
  color: var(--primary-blue);
}

.btn-table-edit:hover {
  background-color: rgba(0, 59, 115, 0.05);
  border-color: var(--primary-blue);
}

.btn-table-delete {
  color: var(--danger-color);
}

.btn-table-delete:hover {
  background-color: #FEF2F2;
  border-color: var(--danger-color);
}

.self-badge {
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--text-muted);
  background-color: var(--bg-light);
  padding: 4px 10px;
  border-radius: 6px;
}

.mr-6 {
  margin-right: 6px;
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

.label-info {
  font-size: 0.75rem;
  font-weight: 400;
  color: var(--text-muted);
}

.form-group input, .form-group select {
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

.modal-footer {
  margin-top: 12px;
  display: flex;
  justify-content: flex-end;
  gap: 12px;
}

/* General Button */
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

/* Responsive */
@media (max-width: 768px) {
  .actions-bar {
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
  }
  
  .form-row {
    flex-direction: column;
    gap: 16px;
  }
}
</style>
