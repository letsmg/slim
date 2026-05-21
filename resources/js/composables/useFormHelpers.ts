/**
 * Helpers para formulários - preenchimento automático e limpeza
 * 
 * Regras:
 * - Login: usa dados dos seeders (senha Mudar@123)
 * - Demais entidades: gera dados aleatórios
 * - Manutenção/Viagem: preenche combobox se listas forem fornecidas
 */

// Dados dos seeders para login
export const seedData: Record<string, any[]> = {
  users: [
    { email: 'admin@slimapp.com', password: 'Mudar@123', name: 'Admin', level: 'admin' },
    { email: 'joao@slimapp.com', password: 'Mudar@123', name: 'João Silva', level: 'operational' },
    { email: 'maria@slimapp.com', password: 'Mudar@123', name: 'Maria Souza', level: 'operational' },
    { email: 'carlos@slimapp.com', password: 'Mudar@123', name: 'Carlos Pereira', level: 'support' },
    { email: 'ana@slimapp.com', password: 'Mudar@123', name: 'Ana Oliveira', level: 'support' },
  ],
}

const rand = (min: number, max: number) => Math.floor(Math.random() * (max - min + 1)) + min
const n = () => rand(0, 9)
const randomCPF = () => `${n()}${n()}${n()}.${n()}${n()}${n()}.${n()}${n()}${n()}-${n()}${n()}`
const randomRG = () => `${n()}${n()}.${n()}${n()}${n()}.${n()}${n()}${n()}-${n()}`
const randomCNPJ = () => `${n()}${n()}.${n()}${n()}${n()}.${n()}${n()}${n()}/0001-${n()}${n()}`
const randomPhone = () => `(${rand(11, 99)}) ${rand(90000, 99999)}-${rand(1000, 9999)}`
const randomCEP = () => `${rand(10000, 99999)}-${rand(100, 999)}`
const randomCNH = () => `${rand(10000000000, 99999999999)}`

interface DriverData {
  name: string; cpf: string; rg: string; cnh: string; cnh_category: string
  address: string; neighborhood: string; city: string; state: string; zipcode: string
  toxicological: boolean; pending_issues: boolean
  photo: string; cnh_photo: string; toxicological_photo: string; nr35_photo: string; nr20_photo: string
}

function randomDriverData(): DriverData {
  const nomes = ['João', 'Maria', 'Pedro', 'Ana', 'Carlos', 'Julia', 'Lucas', 'Fernanda', 'Roberto', 'Juliana']
  const sobrenomes = ['Silva', 'Santos', 'Oliveira', 'Souza', 'Lima', 'Costa', 'Pereira', 'Martins', 'Alves', 'Barbosa']
  const cidades = ['São Paulo', 'Rio de Janeiro', 'Belo Horizonte', 'Curitiba', 'Porto Alegre', 'Salvador', 'Brasília']
  const estados = ['SP', 'RJ', 'MG', 'PR', 'RS', 'BA', 'DF']
  const categorias = ['A', 'B', 'C', 'D', 'E']
  const idx = rand(0, nomes.length - 1)
  const cidadeIdx = rand(0, cidades.length - 1)
  return {
    name: `${nomes[idx]} ${sobrenomes[rand(0, sobrenomes.length - 1)]}`,
    cpf: randomCPF(), rg: randomRG(), cnh: randomCNH(),
    cnh_category: categorias[rand(0, categorias.length - 1)],
    address: `Rua ${sobrenomes[rand(0, sobrenomes.length - 1)]}, ${rand(10, 9999)}`,
    neighborhood: `Bairro ${sobrenomes[rand(0, sobrenomes.length - 1)]}`,
    city: cidades[cidadeIdx], state: estados[cidadeIdx], zipcode: randomCEP(),
    toxicological: Math.random() > 0.3, pending_issues: Math.random() > 0.8,
    photo: '', cnh_photo: '', toxicological_photo: '', nr35_photo: '', nr20_photo: '',
  }
}

interface VehicleData {
  brand: string; model: string; plate: string; axles: number; crlv: string
  chassis: string; renavam: string; fuel_type: string
  last_maintenance_date: string; next_maintenance_date: string; purchase_date: string
  photos: string[]; antt_photo: string
}

function randomVehicleData(): VehicleData {
  const marcas = ['Fiat', 'Volkswagen', 'Mercedes-Benz', 'Scania', 'Ford', 'Volvo', 'Iveco', 'MAN']
  const modelos = ['Toro', 'Constellation', 'Actros', 'R440', 'Transit', 'FH16', 'Daily', 'TGX']
  const combustiveis = ['Diesel', 'Gasolina', 'Etanol', 'Flex', 'Elétrico']
  const idx = rand(0, marcas.length - 1)
  const randomDate = (start: Date, end: Date) => new Date(start.getTime() + Math.random() * (end.getTime() - start.getTime())).toISOString().split('T')[0]
  return {
    brand: marcas[idx], model: modelos[idx],
    plate: `${String.fromCharCode(rand(65, 90))}${String.fromCharCode(rand(65, 90))}${String.fromCharCode(rand(65, 90))}-${rand(1000, 9999)}`,
    axles: rand(2, 4), crlv: `CRLV-${new Date().getFullYear()}-${String(rand(1, 999)).padStart(3, '0')}`,
    chassis: `${String.fromCharCode(rand(65, 90))}${String.fromCharCode(rand(65, 90))}${String.fromCharCode(rand(65, 90))}${rand(100000, 999999)}${String.fromCharCode(rand(65, 90))}${String.fromCharCode(rand(65, 90))}${String.fromCharCode(rand(65, 90))}`,
    renavam: String(rand(1000000000, 9999999999)), fuel_type: combustiveis[rand(0, combustiveis.length - 1)],
    last_maintenance_date: randomDate(new Date('2025-01-01'), new Date('2026-06-01')),
    next_maintenance_date: randomDate(new Date('2026-06-01'), new Date('2027-01-01')),
    purchase_date: randomDate(new Date('2020-01-01'), new Date('2025-12-31')),
    photos: [], antt_photo: '',
  }
}

interface MaintenanceData {
  driver_id: number | string; vehicle_id: number | string; mechanic_id: number | string
  scheduled_date: string; scheduled_time: string; contact: string
  service: string; observations: string; completed: boolean; paid: boolean
}

function randomMaintenanceData(drivers?: any[], vehicles?: any[], mechanics?: any[]): MaintenanceData {
  const servicos = ['Troca de óleo e filtros', 'Revisão geral dos freios', 'Alinhamento e balanceamento', 'Troca de pneus', 'Revisão completa 50.000 km', 'Troca de correia dentada', 'Troca de pastilhas de freio', 'Revisão do sistema de arrefecimento', 'Troca de amortecedores', 'Troca de bateria']
  const observacoes = ['Utilizar óleo sintético 5W30', 'Verificar pastilhas e discos', 'Verificar geometria da suspensão', '4 pneus novos, medida 205/55R16', 'Incluir troca de correia dentada', 'Verificar nível de fluidos', 'Fazer alinhamento após troca', '', '', '']
  const idx = rand(0, servicos.length - 1)
  const futureDate = new Date()
  futureDate.setDate(futureDate.getDate() + rand(1, 60))
  return {
    driver_id: drivers?.length ? drivers[rand(0, drivers.length - 1)].id : '',
    vehicle_id: vehicles?.length ? vehicles[rand(0, vehicles.length - 1)].id : '',
    mechanic_id: mechanics?.length ? mechanics[rand(0, mechanics.length - 1)].id : '',
    scheduled_date: futureDate.toISOString().split('T')[0],
    scheduled_time: `${String(rand(7, 17)).padStart(2, '0')}:${String(rand(0, 3) * 15).padStart(2, '0')}`,
    contact: randomPhone(), service: servicos[idx], observations: observacoes[idx],
    completed: false, paid: false,
  }
}

interface TripData {
  driver_id: number | string; vehicle_id: number | string
  origin: string; destination: string; departure_forecast: string; arrival_forecast: string; status: string
}

function randomTripData(drivers?: any[], vehicles?: any[]): TripData {
  const cidades = [
    { origem: 'São Paulo, SP', destino: 'Rio de Janeiro, RJ' }, { origem: 'Belo Horizonte, MG', destino: 'Brasília, DF' },
    { origem: 'Curitiba, PR', destino: 'Porto Alegre, RS' }, { origem: 'São Paulo, SP', destino: 'Campinas, SP' },
    { origem: 'Salvador, BA', destino: 'Recife, PE' }, { origem: 'Fortaleza, CE', destino: 'Natal, RN' },
    { origem: 'Manaus, AM', destino: 'Belém, PA' }, { origem: 'Goiânia, GO', destino: 'Cuiabá, MT' },
  ]
  const statusList = ['scheduled', 'in_progress', 'completed', 'cancelled']
  const idx = rand(0, cidades.length - 1)
  const departure = new Date()
  departure.setDate(departure.getDate() + rand(1, 30))
  departure.setHours(rand(6, 10), 0, 0, 0)
  const arrival = new Date(departure)
  arrival.setDate(arrival.getDate() + rand(1, 3))
  arrival.setHours(rand(14, 20), 0, 0, 0)
  const fmt = (d: Date) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}T${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`
  return {
    driver_id: drivers?.length ? drivers[rand(0, drivers.length - 1)].id : '',
    vehicle_id: vehicles?.length ? vehicles[rand(0, vehicles.length - 1)].id : '',
    origin: cidades[idx].origem, destination: cidades[idx].destino,
    departure_forecast: fmt(departure), arrival_forecast: fmt(arrival),
    status: statusList[rand(0, statusList.length - 1)],
  }
}

interface MechanicData { name: string; address: string; document: string; phone1: string; phone2: string }

function randomMechanicData(): MechanicData {
  const nomes = ['Oficina do João', 'Mecânica do Zé', 'Auto Center SP', 'Oficina do Paulo', 'Mecânica Express', 'Auto Mecânica Silva', 'Oficina Central', 'Mecânica Rápida', 'Auto Service Lima', 'Oficina Modelo']
  const ruas = ['Rua das Oficinas', 'Av. dos Mecânicos', 'Rua das Peças', 'Av. das Reparações', 'Rua Rápida', 'Rua do Automóvel', 'Av. Central', 'Rua do Motor', 'Av. das Máquinas', 'Rua do Eixo']
  const idx = rand(0, nomes.length - 1)
  return { name: nomes[idx], address: `${ruas[idx]}, ${rand(100, 9999)}`, document: randomCNPJ(), phone1: randomPhone(), phone2: Math.random() > 0.5 ? randomPhone() : '' }
}

interface UserData { name: string; email: string; password: string; level: string; active: boolean; photo: string }

function randomUserData(): UserData {
  const nomes = ['João', 'Maria', 'Pedro', 'Ana', 'Carlos', 'Julia', 'Lucas', 'Fernanda', 'Roberto', 'Juliana']
  const sobrenomes = ['Silva', 'Santos', 'Oliveira', 'Souza', 'Lima', 'Costa', 'Pereira', 'Martins', 'Alves', 'Barbosa']
  const idx = rand(0, nomes.length - 1)
  const sobrenome = sobrenomes[rand(0, sobrenomes.length - 1)]
  return { name: `${nomes[idx]} ${sobrenome}`, email: `${nomes[idx].toLowerCase()}.${sobrenome.toLowerCase()}${Date.now()}@exemplo.com`, password: 'Mudar@123', level: 'operational', active: true, photo: '' }
}

export interface FillOptions {
  drivers?: any[]
  vehicles?: any[]
  mechanics?: any[]
}

/**
 * Preenche formulário com dados aleatórios para teste
 * @param form - Objeto reativo do Vue
 * @param entity - Nome da entidade
 * @param options - Listas relacionais para preencher combobox
 */
export function fillForm(form: Record<string, any>, entity: string, options?: FillOptions): void {
  if (!form) return
  const drivers = options?.drivers || undefined
  const vehicles = options?.vehicles || undefined
  const mechanics = options?.mechanics || undefined
  let data: Record<string, any> = {}
  switch (entity) {
    case 'drivers': data = randomDriverData(); break
    case 'vehicles': data = randomVehicleData(); break
    case 'maintenances': data = randomMaintenanceData(drivers, vehicles, mechanics); break
    case 'trips': data = randomTripData(drivers, vehicles); break
    case 'mechanics': data = randomMechanicData(); break
    case 'users': data = randomUserData(); break
    default: return
  }
  Object.keys(data).forEach(key => { if (key in form) form[key] = data[key] })
}

/**
 * Limpa campos do formulário
 */
export function clearForm(form: Record<string, any>, keepFields: string[] = []): void {
  Object.keys(form).forEach(key => {
    if (!keepFields.includes(key)) {
      if (typeof form[key] === 'boolean') form[key] = false
      else if (typeof form[key] === 'number') form[key] = 0
      else if (Array.isArray(form[key])) form[key] = []
      else form[key] = ''
    }
  })
}

/**
 * Valida senha com regras: 8+ chars, 1 maiúscula, 1 minúscula, 1 número, 1 especial
 */
export function validatePassword(password: string): { valid: boolean; checks: Record<string, boolean> } {
  const checks = {
    min8: password.length >= 8,
    hasUpper: /[A-Z]/.test(password),
    hasLower: /[a-z]/.test(password),
    hasNumber: /\d/.test(password),
    hasSpecial: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password),
  }
  return { valid: Object.values(checks).every(Boolean), checks }
}
