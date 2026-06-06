<template>
  <div class="login-container">
    <div class="login-card">
      <!-- Left decorative brand section -->
      <div class="login-brand">
        <div class="brand-overlay"></div>
        <div class="brand-content">
          <UGBLogo direction="col" :showText="true" style="margin-bottom: 20px; align-items: center;" />
          <h1 class="brand-title" style="text-align: center; margin-top: 10px;">CubiBook</h1>
          <p class="brand-subtitle" style="text-align: center;">Registro de Estudiante</p>
          <div class="brand-divider" style="margin: 16px auto;"></div>
          <p class="brand-desc" style="text-align: center;">Crea tu cuenta de estudiante para reservar cubículos de estudio, recibir alertas de asistencia y coordinar actividades con tu equipo académico.</p>
        </div>
      </div>

      <!-- Right form section -->
      <div class="login-form-area">
        <div class="form-header">
          <h2>Registro de Estudiante</h2>
          <p>Complete sus datos personales y académicos para crear su cuenta</p>
        </div>

        <form @submit.prevent="submit" class="login-form">
          <!-- Full Name -->
          <div class="form-group">
            <label for="name">Nombre Completo</label>
            <div class="input-wrapper">
              <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
              <input 
                id="name" 
                type="text" 
                v-model="form.name" 
                placeholder="Nombre completo" 
                :class="{ 'has-error': form.errors.name }"
                required
              />
            </div>
            <span v-if="form.errors.name" class="field-error">{{ form.errors.name }}</span>
          </div>

          <!-- Email -->
          <div class="form-group">
            <label for="email">Correo Electrónico Institucional (@ugb.edu.sv)</label>
            <div class="input-wrapper">
              <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
              <input 
                id="email" 
                type="email" 
                v-model="form.email" 
                placeholder="estudiante@ugb.edu.sv" 
                :class="{ 'has-error': form.errors.email }"
                required
              />
            </div>
            <span v-if="form.errors.email" class="field-error">{{ form.errors.email }}</span>
          </div>

          <!-- Student Code & Phone -->
          <div class="form-row">
            <div class="form-group flex-1">
              <label for="student_code">Código de Estudiante</label>
              <div class="input-wrapper">
                <input 
                  id="student_code" 
                  type="text" 
                  v-model="form.student_code" 
                  placeholder="UGB2026001" 
                  :class="{ 'has-error': form.errors.student_code }"
                  required
                />
              </div>
              <span v-if="form.errors.student_code" class="field-error">{{ form.errors.student_code }}</span>
            </div>

            <div class="form-group flex-1">
              <label for="phone">Teléfono</label>
              <div class="input-wrapper">
                <input 
                  id="phone" 
                  type="text" 
                  v-model="form.phone" 
                  placeholder="7000-0000" 
                  :class="{ 'has-error': form.errors.phone }"
                  required
                />
              </div>
              <span v-if="form.errors.phone" class="field-error">{{ form.errors.phone }}</span>
            </div>
          </div>

          <!-- Career -->
          <div class="form-group">
            <label for="career">Carrera</label>
            <div class="input-wrapper">
              <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
              </svg>
              <input 
                id="career" 
                type="text" 
                v-model="form.career" 
                placeholder="Ingeniería en Sistemas y Redes Informáticas" 
                :class="{ 'has-error': form.errors.career }"
                required
              />
            </div>
            <span v-if="form.errors.career" class="field-error">{{ form.errors.career }}</span>
          </div>

          <!-- Passwords -->
          <div class="form-row">
            <div class="form-group flex-1">
              <label for="password">Contraseña</label>
              <div class="input-wrapper">
                <input 
                  id="password" 
                  type="password" 
                  v-model="form.password" 
                  placeholder="Mín. 8 caracteres" 
                  :class="{ 'has-error': form.errors.password }"
                  required
                />
              </div>
              <span v-if="form.errors.password" class="field-error">{{ form.errors.password }}</span>
            </div>

            <div class="form-group flex-1">
              <label for="password_confirmation">Confirmar Contraseña</label>
              <div class="input-wrapper">
                <input 
                  id="password_confirmation" 
                  type="password" 
                  v-model="form.password_confirmation" 
                  placeholder="Repetir contraseña" 
                  required
                />
              </div>
            </div>
          </div>

          <button type="submit" class="submit-btn" :disabled="form.processing">
            <span v-if="form.processing">Registrando...</span>
            <span v-else>Crear Cuenta de Estudiante</span>
          </button>
        </form>

        <div class="register-links" style="text-align: center; font-size: 0.9rem;">
          <p style="color: var(--text-muted); margin-bottom: 8px;">¿Ya tienes una cuenta?</p>
          <Link href="/login" style="color: var(--primary-blue); font-weight: 700; text-decoration: none;">Iniciar Sesión</Link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import UGBLogo from '../../Components/UGBLogo.vue';

const form = useForm({
  name: '',
  email: '',
  student_code: '',
  phone: '',
  career: '',
  password: '',
  password_confirmation: '',
});

const submit = () => {
  form.post('/register/student', {
    onFinish: () => form.reset('password', 'password_confirmation'),
  });
};
</script>

<style scoped>
.login-container {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  background-color: var(--primary-dark);
  padding: 20px;
}

.login-card {
  display: flex;
  width: 950px;
  max-width: 100%;
  background-color: var(--primary-white);
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 20px 48px rgba(0, 0, 0, 0.05);
  overflow: hidden;
}

/* Left Brand Column */
.login-brand {
  flex: 1;
  background-color: var(--primary-dark);
  position: relative;
  display: flex;
  align-items: center;
  padding: 40px;
  color: var(--primary-white);
}

.brand-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
  opacity: 0.95;
  z-index: 1;
}

.brand-content {
  position: relative;
  z-index: 2;
}

.brand-title {
  font-size: 2.25rem;
  font-weight: 800;
  margin-bottom: 4px;
  letter-spacing: 0.5px;
}

.brand-subtitle {
  font-size: 1.1rem;
  color: rgba(255, 255, 255, 0.85);
  font-weight: 500;
  margin-bottom: 24px;
}

.brand-divider {
  width: 60px;
  height: 4px;
  background-color: #FFC72C;
  margin-bottom: 24px;
  border-radius: 2px;
}

.brand-desc {
  font-size: 0.95rem;
  color: rgba(255, 255, 255, 0.7);
  line-height: 1.6;
}

/* Right Form Column */
.login-form-area {
  flex: 1.3;
  padding: 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-header {
  margin-bottom: 24px;
}

.form-header h2 {
  font-size: 1.5rem;
  color: var(--primary-dark);
  font-weight: 700;
  margin-bottom: 6px;
}

.form-header p {
  color: var(--text-muted);
  font-size: 0.9rem;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin-bottom: 24px;
}

.form-row {
  display: flex;
  gap: 16px;
}

.flex-1 {
  flex: 1;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group label {
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--text-dark);
}

.input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon {
  position: absolute;
  left: 12px;
  width: 16px;
  height: 16px;
  color: var(--text-muted);
  pointer-events: none;
}

.input-wrapper input {
  width: 100%;
  padding: 10px 12px 10px 38px;
  border: 1px solid var(--border-color);
  border-radius: 8px;
  font-family: inherit;
  font-size: 0.9rem;
  color: var(--text-dark);
  outline: none;
  background-color: var(--bg-light);
  transition: all 0.2s ease-in-out;
}

.form-row .input-wrapper input {
  padding-left: 12px; /* Row inputs don't have icons */
}

.input-wrapper input:focus {
  border-color: var(--primary-blue);
  background-color: var(--primary-white);
  box-shadow: 0 0 0 3px rgba(0, 59, 115, 0.1);
}

.input-wrapper input.has-error {
  border-color: var(--danger-color);
  background-color: #FEF2F2;
}

.field-error {
  font-size: 0.75rem;
  color: var(--danger-color);
  font-weight: 500;
}

.submit-btn {
  width: 100%;
  padding: 12px;
  background-color: var(--primary-blue);
  color: var(--primary-white);
  border: none;
  border-radius: 8px;
  font-family: inherit;
  font-size: 0.95rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  box-shadow: 0 4px 12px rgba(0, 59, 115, 0.25);
  margin-top: 6px;
}

.submit-btn:hover:not(:disabled) {
  background-color: var(--btn-blue);
  box-shadow: 0 4px 16px rgba(0, 87, 184, 0.35);
}

.submit-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

@media (max-width: 768px) {
  .login-card {
    flex-direction: column;
  }
  
  .login-brand {
    padding: 30px 20px;
    text-align: center;
  }
  
  .brand-divider {
    margin: 0 auto 16px auto;
  }
  
  .login-form-area {
    padding: 30px 20px;
  }

  .form-row {
    flex-direction: column;
    gap: 16px;
  }

  .form-row .input-wrapper input {
    padding-left: 12px;
  }
}
</style>
