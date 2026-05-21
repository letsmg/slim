<template>
  <div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Motoristas</h1>
        <p class="mt-1 text-sm text-gray-500">Gerencie os motoristas cadastrados</p>
      </div>
      <button @click="openCreateModal" class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Novo Motorista
      </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="driver in drivers" :key="driver.id" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
        <div class="h-48 bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center">
          <svg class="w-16 h-16 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
          </svg>
        </div>
        <div class="p-5">
          <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ driver.name }}</h3>
          <div class="space-y-2 text-sm text-gray-600">
            <p><span class="font-medium">CPF:</span> {{ driver.cpf }}</p>
            <p><span class="font-medium">CNH:</span> {{ driver.cnh }} ({{ driver.cnh_category }})</p>
            <p><span class="font-medium">RG:</span> {{ driver.rg }}</p>
            <p><span class="font-medium">Endereço:</span> {{ driver.address }}, {{ driver.city }}/{{ driver.state }}</p>
            <p><span class="font-medium">Toxicológico:</span> {{ driver.toxicological ? 'Em dia' : 'Pendente' }}</p>
            <p><span class="font-medium">Pendências:</span> {{ driver.pending_issues ? 'Sim' : 'Não' }}</p>
          </div>
          <div class="mt-4 flex space-x-2">
            <button @click="editDriver(driver)" class="flex-1 px-3 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-md hover:bg-indigo-100 transition-colors">Editar</button>
            <button v-if="isAdmin" @click="deleteDriver(driver)" class="flex-1 px-3 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100 transition-colors">Excluir</button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="drivers.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
      </svg>
      <p class="mt-4 text-gray-500 text-sm">Nenhum motorista encontrado.</p>
    </div>

    <!-- Modal -->
    <FormModal :open="modalOpen" :title="editing ? 'Editar Motorista' : 'Novo Motorista'" :form="form" entity="drivers" :drivers="drivers" :vehicles="vehicles" :mechanics="mechanics" @close="closeModal">
      <!-- Erros de validacao -->
      <div v-if="validationErrors" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
        <ul class="list-disc list-inside space-y-1">
          <li v-for="(msg, field) in validationErrors" :key="field">{{ msg }}</li>
        </ul>
      </div>
      <form class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
          <input v-model="form.name" type="text" required placeholder="Nome completo" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
            <input v-model="form.cpf" type="text" placeholder="000.000.000-00" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">RG</label>
            <input v-model="form.rg" type="text" placeholder="00.000.000-0" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">CNH</label>
            <input v-model="form.cnh" type="text" placeholder="Número da CNH" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Categoria CNH</label>
            <select v-model="form.cnh_category" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
              <option value="A">A</option>
              <option value="B">B</option>
              <option value="C">C</option>
              <option value="D">D</option>
              <option value="E">E</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Endereço</label>
          <input v-model="form.address" type="text" placeholder="Rua, número" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
        </div>
        <div class="grid grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Bairro</label>
            <input v-model="form.neighborhood" type="text" placeholder="Bairro" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
            <input v-model="form.city" type="text" placeholder="Cidade" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
            <select v-model="form.state" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
              <option value="">Selecione</option>
              <option value="SP">SP</option>
              <option value="RJ">RJ</option>
              <option value="MG">MG</option>
              <option value="RS">RS</option>
              <option value="PR">PR</option>
              <option value="BA">BA</option>
              <option value="DF">DF</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
            <input v-model="form.zipcode" type="text" placeholder="00000-000" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
        </div>
        <div class="flex space-x-6">
          <div class="flex items-center">
            <input v-model="form.toxicological" type="checkbox" id="driver-toxico" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
            <label for="driver-toxico" class="ml-2 text-sm text-gray-700">Toxicológico em dia</label>
          </div>
          <div class="flex items-center">
            <input v-model="form.pending_issues" type="checkbox" id="driver-pendencias" class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
            <label for="driver-pendencias" class="ml-2 text-sm text-gray-700">Possui pendências</label>
          </div>
        </div>

        <!-- Fotos do Motorista -->
        <div class="border-t border-gray-200 pt-4">
          <h4 class="text-sm font-semibold text-gray-700 mb-3">Fotos e Documentos</h4>
          <div class="grid grid-cols-2 gap-4">
            <PhotoUpload v-model="form.photo" label="Foto do Motorista" />
            <PhotoUpload v-model="form.cnh_photo" label="Foto da CNH" />
            <PhotoUpload v-model="form.toxicological_photo" label="Toxicológico" />
            <PhotoUpload v-model="form.nr35_photo" label="NR-35" />
            <PhotoUpload v-model="form.nr20_photo" label="NR-20" />
          </div>
        </div>
      </form>

      <template #footer>
        <button type="button" @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Cancelar</button>
        <button type="button" @click="saveDriver" :disabled="saving" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 disabled:opacity-50">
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

const drivers = ref([])
const vehicles = ref([])
const mechanics = ref([])
const modalOpen = ref(false)
const editing = ref(null)
const saving = ref(false)
const validationErrors = ref(null)

/**
 * Nível do usuário logado (vem do sessionStorage setado no login)
 */
const userLevel = computed(() => sessionStorage.getItem('user_level') || '')
const isAdmin = computed(() => userLevel.value === 'admin')

const form = reactive({
  name: '', cpf: '', rg: '', cnh: '', cnh_category: 'D',
  address: '', neighborhood: '', city: '', state: 'SP', zipcode: '',
  toxicological: false, pending_issues: false,
  photo: '', cnh_photo: '', toxicological_photo: '', nr35_photo: '', nr20_photo: '',
})

onMounted(async () => {
  try {
    const res = await api.get('/api/drivers')
    drivers.value = res.data?.drivers ?? []
  } catch (e) { console.error('Erro ao carregar motoristas:', e) }
})

function openCreateModal() {
  editing.value = null
  validationErrors.value = null
  Object.assign(form, {
    name: '', cpf: '', rg: '', cnh: '', cnh_category: 'D',
    address: '', neighborhood: '', city: '', state: 'SP', zipcode: '',
    toxicological: false, pending_issues: false,
    photo: '', cnh_photo: '', toxicological_photo: '', nr35_photo: '', nr20_photo: '',
  })
  modalOpen.value = true
}

function editDriver(d) {
  editing.value = d
  validationErrors.value = null
  Object.assign(form, {
    name: d.name, cpf: d.cpf, rg: d.rg || '', cnh: d.cnh,
    cnh_category: d.cnh_category || 'D',
    address: d.address || '', neighborhood: d.neighborhood || '',
    city: d.city || '', state: d.state || 'SP', zipcode: d.zipcode || '',
    toxicological: !!d.toxicological, pending_issues: !!d.pending_issues,
    photo: d.photo || '', cnh_photo: d.cnh_photo || '',
    toxicological_photo: d.toxicological_photo || '',
    nr35_photo: d.nr35_photo || '', nr20_photo: d.nr20_photo || '',
  })
  modalOpen.value = true
}

function closeModal() { modalOpen.value = false; editing.value = null; validationErrors.value = null }

async function saveDriver() {
  saving.value = true
  validationErrors.value = null
  try {
    if (editing.value) {
      const res = await api.put(`/api/drivers/${editing.value.id}`, form)
      const idx = drivers.value.findIndex(d => d.id === editing.value.id)
      if (idx !== -1) drivers.value[idx] = { ...drivers.value[idx], ...res.data?.driver }
    } else {
      const res = await api.post('/api/drivers', form)
      drivers.value.push(res.data?.driver || { ...form, id: Date.now() })
    }
    closeModal()
  } catch (e) {
    const errors = e.response?.data?.errors
    if (errors) {
      validationErrors.value = errors
    } else {
      alert('Erro ao salvar. Verifique os dados e tente novamente.')
    }
  } finally { saving.value = false }
}

async function deleteDriver(d) {
    if (!confirm(`Excluir motorista ${d.name}?`)) return
  try {
    await api.delete(`/api/drivers/${d.id}`)
    drivers.value = drivers.value.filter(x => x.id !== d.id)
  } catch (e) { console.error('Erro ao excluir:', e) }
}
</script>
