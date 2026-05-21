<template>
  <div>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Veículos</h1>
        <p class="mt-1 text-sm text-gray-500">Gerencie os veículos cadastrados</p>
      </div>
      <button @click="openCreateModal" class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Novo Veículo
      </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="vehicle in vehicles" :key="vehicle.id" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
        <div class="h-48 bg-gradient-to-br from-blue-100 to-cyan-100 flex items-center justify-center">
          <svg class="w-16 h-16 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
          </svg>
        </div>
        <div class="p-5">
          <h3 class="text-lg font-semibold text-gray-900 mb-1">{{ vehicle.brand }} {{ vehicle.model }}</h3>
          <div class="space-y-2 text-sm text-gray-600">
            <p v-if="vehicle.plate"><span class="font-medium">Placa:</span> {{ vehicle.plate }}</p>
            <p><span class="font-medium">CRLV:</span> {{ vehicle.crlv }}</p>
            <p v-if="vehicle.chassis"><span class="font-medium">Chassi:</span> {{ vehicle.chassis }}</p>
            <p v-if="vehicle.renavam"><span class="font-medium">Renavam:</span> {{ vehicle.renavam }}</p>
            <p><span class="font-medium">Eixos:</span> {{ vehicle.axles }}</p>
            <p><span class="font-medium">Combustível:</span> {{ vehicle.fuel_type }}</p>
            <p v-if="vehicle.last_maintenance_date"><span class="font-medium">Últ. Revisão:</span> {{ vehicle.last_maintenance_date }}</p>
            <p v-if="vehicle.next_maintenance_date"><span class="font-medium">Próx. Revisão:</span> {{ vehicle.next_maintenance_date }}</p>
            <p v-if="vehicle.purchase_date"><span class="font-medium">Compra:</span> {{ vehicle.purchase_date }}</p>
          </div>
          <div class="mt-4 flex space-x-2">
            <button @click="editVehicle(vehicle)" class="flex-1 px-3 py-2 text-sm font-medium text-indigo-600 bg-indigo-50 rounded-md hover:bg-indigo-100 transition-colors">Editar</button>
            <button @click="deleteVehicle(vehicle)" class="flex-1 px-3 py-2 text-sm font-medium text-red-600 bg-red-50 rounded-md hover:bg-red-100 transition-colors">Excluir</button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="vehicles.length === 0" class="text-center py-12">
      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
      </svg>
      <p class="mt-4 text-gray-500 text-sm">Nenhum veículo encontrado.</p>
    </div>

    <!-- Modal -->
    <FormModal :open="modalOpen" :title="editing ? 'Editar Veículo' : 'Novo Veículo'" :form="form" entity="vehicles" :drivers="drivers" :vehicles="vehicles" :mechanics="mechanics" @close="closeModal">
      <!-- Erros de validacao -->
      <div v-if="validationErrors" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm mb-4">
        <ul class="list-disc list-inside space-y-1">
          <li v-for="(msg, field) in validationErrors" :key="field">{{ msg }}</li>
        </ul>
      </div>
      <form class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Marca</label>
            <input v-model="form.brand" type="text" required placeholder="Ex: Fiat" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Modelo</label>
            <input v-model="form.model" type="text" required placeholder="Ex: Toro" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Placa</label>
            <input v-model="form.plate" type="text" placeholder="ABC-1234" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">CRLV</label>
            <input v-model="form.crlv" type="text" placeholder="CRLV-2026-001" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Chassi</label>
            <input v-model="form.chassis" type="text" placeholder="9BWZZZ377VT004251" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Renavam</label>
            <input v-model="form.renavam" type="text" placeholder="1234567890" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Eixos</label>
            <input v-model="form.axles" type="number" min="2" max="9" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Combustível</label>
            <select v-model="form.fuel_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
              <option value="Diesel">Diesel</option>
              <option value="Gasolina">Gasolina</option>
              <option value="Etanol">Etanol</option>
              <option value="Flex">Flex</option>
              <option value="Elétrico">Elétrico</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Data de Compra</label>
            <input v-model="form.purchase_date" type="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div></div>
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Última Revisão</label>
            <input v-model="form.last_maintenance_date" type="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Próxima Revisão</label>
            <input v-model="form.next_maintenance_date" type="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent" />
          </div>
        </div>

        <!-- Fotos do Veiculo -->
        <div class="border-t border-gray-200 pt-4">
          <h4 class="text-sm font-semibold text-gray-700 mb-3">Fotos do Veículo</h4>
          <GalleryUpload v-model="form.photos" label="Galeria de Fotos" />
          <div class="mt-4">
            <PhotoUpload v-model="form.antt_photo" label="Foto ANTT" />
          </div>
        </div>
      </form>

      <template #footer>
        <button type="button" @click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">Cancelar</button>
        <button type="button" @click="saveVehicle" :disabled="saving" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 disabled:opacity-50">
          {{ saving ? 'Salvando...' : 'Salvar' }}
        </button>
      </template>
    </FormModal>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '@/services/api'
import FormModal from '@components/FormModal.vue'
import PhotoUpload from '@components/PhotoUpload.vue'
import GalleryUpload from '@components/GalleryUpload.vue'

const vehicles = ref([])
const drivers = ref([])
const mechanics = ref([])
const modalOpen = ref(false)
const editing = ref(null)
const saving = ref(false)
const validationErrors = ref(null)

const form = reactive({
  brand: '', model: '', plate: '', axles: 2, crlv: '', chassis: '', renavam: '',
  fuel_type: 'Diesel',
  last_maintenance_date: '', next_maintenance_date: '', purchase_date: '',
  photos: [], // Array de fotos (base64)
  antt_photo: '',
})

onMounted(async () => {
  try {
    const res = await api.get('/api/vehicles')
    vehicles.value = res.data?.vehicles ?? []
  } catch (e) {
    console.error('Erro ao carregar veículos:', e)
  }
})

function openCreateModal() {
  editing.value = null
  validationErrors.value = null
  Object.assign(form, {
    brand: '', model: '', plate: '', axles: 2, crlv: '', chassis: '', renavam: '',
    fuel_type: 'Diesel',
    last_maintenance_date: '', next_maintenance_date: '', purchase_date: '',
    photos: [], antt_photo: '',
  })
  modalOpen.value = true
}

function editVehicle(v) {
  editing.value = v
  validationErrors.value = null
  // Converte as fotos existentes (photo1..photo6) em array para o GalleryUpload
  const existingPhotos = []
  for (let i = 1; i <= 6; i++) {
    if (v[`photo${i}`]) existingPhotos.push(v[`photo${i}`])
  }
  Object.assign(form, {
    brand: v.brand, model: v.model, plate: v.plate || '', axles: v.axles,
    crlv: v.crlv, chassis: v.chassis || '', renavam: v.renavam || '',
    fuel_type: v.fuel_type,
    last_maintenance_date: v.last_maintenance_date || '',
    next_maintenance_date: v.next_maintenance_date || '', purchase_date: v.purchase_date || '',
    photos: existingPhotos, antt_photo: v.antt_photo || '',
  })
  modalOpen.value = true
}

function closeModal() { modalOpen.value = false; editing.value = null; validationErrors.value = null }

async function saveVehicle() {
  saving.value = true
  validationErrors.value = null
  try {
    // Monta payload: converte array photos de volta para photo1..photo6
    const payload = { ...form }
    for (let i = 1; i <= 6; i++) {
      payload[`photo${i}`] = form.photos[i - 1] || null
    }
    delete payload.photos

    if (editing.value) {
      const res = await api.put(`/api/vehicles/${editing.value.id}`, payload)
      const idx = vehicles.value.findIndex(v => v.id === editing.value.id)
      if (idx !== -1) vehicles.value[idx] = { ...vehicles.value[idx], ...res.data?.vehicle }
    } else {
      const res = await api.post('/api/vehicles', payload)
      vehicles.value.push(res.data?.vehicle || { ...payload, id: Date.now() })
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

async function deleteVehicle(v) {
  if (!confirm(`Excluir veículo ${v.brand} ${v.model}?`)) return
  try {
    await api.delete(`/api/vehicles/${v.id}`)
    vehicles.value = vehicles.value.filter(x => x.id !== v.id)
  } catch (e) { console.error('Erro ao excluir:', e) }
}
</script>
