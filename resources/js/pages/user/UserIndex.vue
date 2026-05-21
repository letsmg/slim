<template>
  <div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Usuarios</h1>
        <p class="mt-1 text-sm text-gray-500">Gerencie os usuarios do sistema</p>
      </div>
      <button v-if="isAdmin" @click="openCreateModal" class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Novo Usuario
      </button>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nivel</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acoes</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-gray-50 transition-colors">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#{{ user.id }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                    <span class="text-sm font-medium text-indigo-600">{{ user.name?.charAt(0)?.toUpperCase() }}</span>
                  </div>
                  <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900">{{ user.name }}</p>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.email }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs font-medium rounded-full" :class="levelClass(user.level)">
                  {{ levelLabel(user.level) }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 text-xs font-medium rounded-full" :class="user.active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'">
                  {{ user.active ? 'Ativo' : 'Inativo' }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button v-if="canEdit(user)" @click="editUser(user)" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</button>
                <button v-if="canResetPassword(user)" @click="resetPassword(user)" class="text-amber-600 hover:text-amber-900 mr-3" title="Resetar senha para Mudar@123">&#x1f511;</button>
                <button v-if="canDelete(user)" @click="deleteUser(user)" class="text-red-600 hover:text-red-900">Excluir</button>
              </td>
            </tr>
            <tr v-if="filteredUsers.length === 0">
              <td colspan="6" class="px-6 py-12 text-center text-gray-500 text-sm">Nenhum usuario encontrado.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <FormModal :open="modalOpen" :title="editing ? 'Editar Usuario' : 'Novo Usuario'" :form="form" entity="users" :drivers="drivers" :vehicles="vehicles" :mechanics="mechanics" @close="closeModal">
      <div v-if="validationErrors" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
        <ul class="list-disc list-inside space-y-1">
          <li v-for="(msg, field) in validationErrors" :key="field">{{ msg }}</li>
        </ul>
      </div>
      <form @submit.prevent="saveUser" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
          <input v-model="form.name" type="text" required placeholder="Nome completo" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <input v-model="form.email" type="email" required placeholder="email@exemplo.com" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
          <div class="relative">
            <input v-model="form.password" :type="showPass ? 'text' : 'password'" :required="!editing" placeholder="Minimo 8 caracteres" class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
            <button type="button" @click="togglePass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600" tabindex="-1">
              <svg v-if="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
              </svg>
            </button>
          </div>
          <!-- Checklist de validacao de senha -->
          <div v-if="form.password" class="mt-2 space-y-1">
            <div v-for="item in passwordChecks" :key="item.key" class="flex items-center text-xs" :class="item.pass ? 'text-green-600' : 'text-gray-400'">
              <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path v-if="item.pass" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              {{ item.label }}
            </div>
          </div>
        </div>
        <div v-if="isAdmin && editing?.level !== 'admin'">
          <label class="block text-sm font-medium text-gray-700 mb-1">Nivel de Acesso</label>
          <select v-model="form.level" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <option value="admin">Admin</option>
            <option value="operational">Operacional</option>
            <option value="support">Suporte</option>
          </select>
        </div>
        <div class="flex items-center">
          <input v-model="form.active" type="checkbox" id="user-active" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
          <label for="user-active" class="ml-2 text-sm text-gray-700">Usuario ativo</label>
        </div>
        <PhotoUpload v-model="form.photo" label="Foto do Usuario" />
      </form>

      <template #footer>
        <button type="button" @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Cancelar</button>
        <button type="button" @click="saveUser" :disabled="saving" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 disabled:opacity-50">
          {{ saving ? 'Salvando...' : 'Salvar' }}
        </button>
      </template>
    </FormModal>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import api from '@/services/api'
import FormModal from '@components/FormModal.vue'
import PhotoUpload from '@components/PhotoUpload.vue'
import { validatePassword } from '@/composables/useFormHelpers.js'

const users = ref([])
const drivers = ref([])
const vehicles = ref([])
const mechanics = ref([])
const modalOpen = ref(false)
const editing = ref(null)
const saving = ref(false)
const validationErrors = ref(null)
const showPass = ref(false)

const userLevel = computed(() => sessionStorage.getItem('user_level') || '')
const userEmail = computed(() => sessionStorage.getItem('user_email') || '')
const isAdmin = computed(() => userLevel.value === 'admin')

const filteredUsers = computed(() => {
  const level = userLevel.value
  const myEmail = userEmail.value
  if (level === 'admin') return users.value
  if (level === 'operational') return users.value.filter(u => u.level === 'operational' || u.level === 'support')
  if (level === 'support') return users.value.filter(u => u.level === 'support')
  return users.value.filter(u => u.email === myEmail)
})

const form = reactive({ name: '', email: '', password: '', level: 'operational', active: true, photo: '' })

// Checklist de validacao de senha reativa
const passwordChecks = computed(() => {
  const { checks } = validatePassword(form.password)
  return [
    { key: 'min8', label: 'Mínimo 8 caracteres', pass: checks.min8 },
    { key: 'hasUpper', label: '1 letra maiúscula', pass: checks.hasUpper },
    { key: 'hasLower', label: '1 letra minúscula', pass: checks.hasLower },
    { key: 'hasNumber', label: '1 número', pass: checks.hasNumber },
    { key: 'hasSpecial', label: '1 caractere especial', pass: checks.hasSpecial },
  ]
})

function togglePass() { showPass.value = !showPass.value }

onMounted(async () => {
  try { const res = await api.get('/api/users'); users.value = res.data?.users ?? [] }
  catch (e) { console.error('Erro ao carregar usuarios:', e) }
})

function openCreateModal() {
  editing.value = null; validationErrors.value = null
  Object.assign(form, { name: '', email: '', password: '', level: 'operational', active: true, photo: '' })
  modalOpen.value = true
}

function editUser(user) {
  editing.value = user; validationErrors.value = null
  Object.assign(form, { name: user.name, email: user.email, password: '', level: user.level || 'operational', active: !!user.active, photo: user.photo || '' })
  modalOpen.value = true
}

function closeModal() { modalOpen.value = false; editing.value = null; validationErrors.value = null }

async function saveUser() {
  saving.value = true; validationErrors.value = null
  try {
    const payload = { ...form }
    if (!isAdmin.value || editing.value?.level === 'admin') delete payload.level
    if (editing.value && !payload.password) delete payload.password
    if (editing.value) {
      const res = await api.put(`/api/users/${editing.value.id}`, payload)
      const idx = users.value.findIndex(u => u.id === editing.value.id)
      if (idx !== -1) users.value[idx] = { ...users.value[idx], ...res.data?.user, password: undefined }
    } else {
      const res = await api.post('/api/users', payload)
      users.value.push(res.data?.user || { ...payload, id: Date.now(), password: undefined })
    }
    closeModal()
  } catch (e) {
    const errors = e.response?.data?.errors
    if (errors) validationErrors.value = errors
    else alert('Erro ao salvar. Verifique os dados e tente novamente.')
  } finally { saving.value = false }
}

async function deleteUser(user) {
  if (!confirm(`Excluir usuario ${user.name}?`)) return
  try { await api.delete(`/api/users/${user.id}`); users.value = users.value.filter(u => u.id !== user.id) }
  catch (e) { console.error('Erro ao excluir:', e) }
}

function levelClass(level) {
  const map = { admin: 'bg-purple-100 text-purple-800', operational: 'bg-blue-100 text-blue-800', support: 'bg-gray-100 text-gray-800' }
  return map[level] || 'bg-gray-100 text-gray-800'
}
function levelLabel(level) {
  const map = { admin: 'Admin', operational: 'Operacional', support: 'Suporte' }
  return map[level] || level
}

function canEdit(user) {
  const level = userLevel.value; const myEmail = userEmail.value
  if (level === 'admin' && user.level === 'admin') return false
  if (level === 'admin') return true
  return user.email === myEmail
}

function canResetPassword(user) {
  const level = userLevel.value
  if (level === 'admin') return true
  if (level === 'operational') return user.level === 'operational' || user.level === 'support'
  if (level === 'support') return user.level === 'support'
  return false
}

function canDelete(user) {
  if (!isAdmin.value) return false
  if (user.email === userEmail.value) return false
  if (user.level === 'admin') return false
  return true
}

async function resetPassword(user) {
  if (!confirm(`Resetar senha do usuario ${user.name} para Mudar@123?`)) return
  try { await api.put(`/api/users/${user.id}/reset-password`, { password: 'Mudar@123' }); alert('Senha resetada com sucesso para Mudar@123.') }
  catch (e) { console.error('Erro ao resetar senha:', e); alert('Erro ao resetar senha.') }
}
</script>
