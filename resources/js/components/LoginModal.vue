<template>
  <div
    v-if="!authStore.isAuthenticated"
    class="fixed inset-0 z-50 bg-slate-950 flex flex-col items-center justify-center p-4"
  >
    <!-- Background gradient -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-20">
      <div
        class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-brand-500 rounded-full blur-[150px]"
      ></div>
    </div>

    <!-- Login Card -->
    <div
      class="bg-slate-900 border border-slate-800 rounded-3xl p-8 w-full max-w-sm shadow-2xl relative z-10 text-center"
    >
      <div
        class="w-16 h-16 bg-gradient-to-tr from-brand-500 to-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg"
      >
        <i class="fa-solid fa-user-shield text-white text-3xl"></i>
      </div>

      <h2 class="text-2xl font-black text-white mb-2">Acceso al Sistema</h2>
      <p class="text-xs text-slate-400 mb-8">Indicadores de Gestión de Desempeño</p>

      <div class="space-y-4">
        <input
          v-model="username"
          type="email"
          class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 text-white placeholder-slate-500"
          placeholder="Email"
          @keyup.enter="handleLogin"
          :disabled="authStore.isLoading"
        />
        <input
          v-model="password"
          type="password"
          class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 text-white placeholder-slate-500"
          placeholder="Contraseña"
          @keyup.enter="handleLogin"
          :disabled="authStore.isLoading"
        />
        <button
          @click="handleLogin"
          :disabled="authStore.isLoading"
          class="w-full bg-brand-500 hover:bg-brand-600 disabled:bg-slate-700 text-white font-bold py-3 rounded-xl transition shadow-lg mt-2"
        >
          {{ authStore.isLoading ? 'Autenticando...' : 'Iniciar Sesión' }}
        </button>
      </div>

      <!-- Error message -->
      <div v-if="authStore.error" class="mt-4 text-red-400 text-xs font-bold">
        {{ authStore.error }}
      </div>
    </div>

    <div class="mt-8 text-[10px] text-slate-500 relative z-10">
      Realizado por Webgeoapm
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useAuthStore } from '../stores/auth';
import { useDashboardStore } from '../stores/dashboard';

const authStore = useAuthStore();
const dashboardStore = useDashboardStore();

const username = ref('');
const password = ref('');

const handleLogin = async () => {
  const result = await authStore.login(username.value, password.value);

  if (result.success) {
    username.value = '';
    password.value = '';
    // Initialize dashboard after login
    dashboardStore.initDashboard();
  }
};
</script>

<style scoped>
.watermark {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
  pointer-events: none;
  opacity: 0.04;
  background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='350' height='350' viewBox='0 0 350 350'><text x='50%' y='50%' fill='%23ffffff' font-size='12' font-family='Inter, sans-serif' font-weight='bold' text-anchor='middle' transform='rotate(-30 175 175)' opacity='0.8'>ISAURO ROBERTO SALAS CASTILLO</text></svg>");
  background-repeat: repeat;
}
</style>
