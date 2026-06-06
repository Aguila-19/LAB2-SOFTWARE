<template>
  <div class="login-container">
    <div class="login-card">
      <!-- Left decorative brand section -->
      <div class="login-brand">
        <div class="brand-overlay"></div>
        <div class="brand-content">
          <UGBLogo direction="col" :showText="true" style="margin-bottom: 20px; align-items: center;" />
          <h1 class="brand-title" style="text-align: center; margin-top: 10px;">CubiBook</h1>
          <p class="brand-subtitle" style="text-align: center;">Reserva de Cubículos de Estudio</p>
          <div class="brand-divider" style="margin: 16px auto;"></div>
          <p class="brand-desc" style="text-align: center;">Portal universitario de gestión y reserva en tiempo real de espacios académicos de estudio de la Universidad Gerardo Barrios.</p>
        </div>
      </div>

      <!-- Right form section -->
      <div class="login-form-area">
        <div class="form-header">
          <h2>Iniciar Sesión</h2>
          <p>Ingrese sus credenciales universitarias para acceder al sistema</p>
        </div>

        <form @submit.prevent="submit" class="login-form">
          <!-- General Errors -->
          <div v-if="form.errors.email && !form.errors.password" class="form-error-banner">
            {{ form.errors.email }}
          </div>

          <div class="form-group">
            <label for="email">Correo Electrónico</label>
            <div class="input-wrapper">
              <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22,6 12,13 2,6"/>
              </svg>
              <input 
                id="email" 
                type="email" 
                v-model="form.email" 
                placeholder="ejemplo@cubibook.com" 
                :class="{ 'has-error': form.errors.email }"
                required
              />
            </div>
            <span v-if="form.errors.email" class="field-error">{{ form.errors.email }}</span>
          </div>

          <div class="form-group">
            <label for="password">Contraseña</label>
            <div class="input-wrapper">
              <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <input 
                id="password" 
                type="password" 
                v-model="form.password" 
                placeholder="••••••••" 
                :class="{ 'has-error': form.errors.password }"
                required
              />
            </div>
            <span v-if="form.errors.password" class="field-error">{{ form.errors.password }}</span>
          </div>

          <button type="submit" class="submit-btn" :disabled="form.processing">
            <span v-if="form.processing">Autenticando...</span>
            <span v-else>Acceder al Sistema</span>
          </button>
        </form>

        <div class="register-links" style="margin-bottom: 20px; text-align: center; font-size: 0.9rem;">
          <p style="color: var(--text-muted); margin-bottom: 8px;">¿No tienes una cuenta? Regístrate:</p>
          <div class="links-row" style="display: flex; justify-content: center; gap: 12px; align-items: center;">
            <Link href="/register/student" class="register-link student" style="color: var(--primary-blue); font-weight: 700; text-decoration: none;">Soy Estudiante</Link>
            <span class="divider" style="color: var(--border-color);">|</span>
            <Link href="/register/admin" class="register-link admin" style="color: var(--primary-blue); font-weight: 700; text-decoration: none;">Soy Administrador</Link>
          </div>
        </div>

        <div class="demo-credentials">
          <h4>Cuentas de Demostración:</h4>
          <div class="credential-row">
            <strong>Admin:</strong> <span>admin@cubibook.com</span> / <code>admin123</code>
          </div>
          <div class="credential-row">
            <strong>Estudiante:</strong> <span>estudiante@cubibook.com</span> / <code>estudiante123</code>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import UGBLogo from '../../Components/UGBLogo.vue';

const form = useForm({
  email: '',
  password: '',
});

const submit = () => {
  form.post('/login', {
    onFinish: () => form.reset('password'),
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
  width: 900px;
  max-width: 100%;
  background-color: var(--primary-white);
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05), 0 20px 48px rgba(0, 0, 0, 0.05);
  overflow: hidden;
  min-height: 520px;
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

.brand-icon {
  width: 50px;
  height: 50px;
  margin-bottom: 24px;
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
  background-color: var(--secondary-blue);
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
  flex: 1.2;
  padding: 50px 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-header {
  margin-bottom: 32px;
}

.form-header h2 {
  font-size: 1.75rem;
  color: var(--primary-dark);
  font-weight: 700;
  margin-bottom: 8px;
}

.form-header p {
  color: var(--text-muted);
  font-size: 0.95rem;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
  margin-bottom: 30px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-group label {
  font-size: 0.9rem;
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
  left: 14px;
  width: 18px;
  height: 18px;
  color: var(--text-muted);
  pointer-events: none;
}

.input-wrapper input {
  width: 100%;
  padding: 12px 14px 12px 42px;
  border: 1px solid var(--border-color);
  border-radius: 8px;
  font-family: inherit;
  font-size: 0.95rem;
  color: var(--text-dark);
  outline: none;
  background-color: var(--bg-light);
  transition: all 0.2s ease-in-out;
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
  font-size: 0.8rem;
  color: var(--danger-color);
  font-weight: 500;
}

.form-error-banner {
  background-color: #FEF2F2;
  border: 1px solid #FCA5A5;
  color: #991B1B;
  padding: 12px;
  border-radius: 8px;
  font-size: 0.9rem;
  font-weight: 500;
}

.submit-btn {
  width: 100%;
  padding: 14px;
  background-color: var(--primary-blue);
  color: var(--primary-white);
  border: none;
  border-radius: 8px;
  font-family: inherit;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  box-shadow: 0 4px 12px rgba(0, 59, 115, 0.25);
  margin-top: 8px;
}

.submit-btn:hover:not(:disabled) {
  background-color: var(--secondary-blue);
  box-shadow: 0 4px 16px rgba(10, 77, 143, 0.35);
}

.submit-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* Demo Credentials Box */
.demo-credentials {
  background-color: var(--bg-light);
  border: 1px solid var(--border-color);
  border-radius: 8px;
  padding: 16px;
}

.demo-credentials h4 {
  font-size: 0.85rem;
  font-weight: 700;
  color: var(--primary-dark);
  margin-bottom: 8px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.credential-row {
  font-size: 0.85rem;
  color: var(--text-dark);
  margin-bottom: 4px;
}

.credential-row strong {
  display: inline-block;
  width: 80px;
}

.credential-row code {
  background-color: rgba(0, 0, 0, 0.05);
  padding: 2px 6px;
  border-radius: 4px;
  font-family: monospace;
  font-weight: 600;
}

/* Mobile Responsive */
@media (max-width: 768px) {
  .login-card {
    flex-direction: column;
    width: 450px;
  }
  
  .login-brand {
    padding: 30px 20px;
    text-align: center;
  }
  
  .brand-icon {
    margin: 0 auto 16px auto;
  }
  
  .brand-divider {
    margin: 0 auto 16px auto;
  }
  
  .login-form-area {
    padding: 30px 20px;
  }
}
</style>
