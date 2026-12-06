<script setup>
import { computed, onMounted, ref } from 'vue'
import axios from 'axios'
import { apiUrl } from '@/utils/api'
import { checkCompatibility, readMemoryType, readSocket } from '@/utils/pcCompatibility'

const props = defineProps({
  motherboard: { type: Object, default: null },
})

const products = ref([])
const catalogStatus = ref('loading')
const cpuId = ref('')
const ramId = ref('')
const boardId = ref('')
const cpuSocket = ref('')
const boardSocket = ref('')
const ramType = ref('')
const boardRamType = ref('')
const psuWatts = ref('')
const requiredWatts = ref('')
const memoryTypes = ['DDR2', 'DDR3', 'DDR4', 'DDR5']
const powerOptions = [450, 550, 650, 750, 850, 1000]
const statusIcons = {
  match: 'bi-check-circle-fill',
  mismatch: 'bi-x-circle-fill',
  unknown: 'bi-dash-circle',
}

const cpus = computed(() => products.value.filter(product =>
  product.category?.slug === 'cpu' || /^CPU\s/i.test(product.ten_san_pham)
))
const ramKits = computed(() => products.value.filter(product =>
  product.category?.slug === 'ram' || /^RAM\s/i.test(product.ten_san_pham)
))
const boards = computed(() => products.value.filter(product =>
  product.category?.slug === 'bo-mach-chu'
))
const selectedBoard = computed(() =>
  props.motherboard ?? boards.value.find(item => item.id === boardId.value)
)
const selectedCpu = computed(() => cpus.value.find(item => item.id === cpuId.value))
const boardCpuBrand = computed(() => selectedBoard.value?.specification?.thong_so_them?.hang_cpu_ho_tro)
const referenceWatts = computed(() => {
  const watts = Number(selectedBoard.value?.specification?.thong_so_them?.nguon_tham_khao_w)
  return Number.isFinite(watts) && watts > 0 ? watts : null
})

async function loadProducts() {
  catalogStatus.value = 'loading'
  try {
    const { data } = await axios.get(apiUrl('/client/san-pham/get-data'))
    if (!Array.isArray(data.data)) throw new Error('Invalid product catalog')
    products.value = data.data
    catalogStatus.value = 'ready'
  } catch {
    catalogStatus.value = 'error'
  }
}

function selectCpu() {
  cpuSocket.value = readSocket(selectedCpu.value?.specification?.cong_ket_noi)
}

function selectRam() {
  const product = ramKits.value.find(item => item.id === ramId.value)
  ramType.value = readMemoryType(product?.specification?.ram || product?.ten_san_pham)
}

function selectBoard() {
  const product = selectedBoard.value
  boardSocket.value = readSocket(product?.specification?.cong_ket_noi)
  boardRamType.value = readMemoryType(product?.specification?.ram)
  requiredWatts.value = referenceWatts.value ?? ''
}

function useManualBoard() {
  if (!boardId.value) return
  boardId.value = ''
  requiredWatts.value = ''
}

const compatibility = computed(() => checkCompatibility({
    cpuSocket: cpuSocket.value,
    boardSocket: boardSocket.value,
    cpuBrand: selectedCpu.value?.brand?.ten_thuong_hieu,
    boardCpuBrand: boardCpuBrand.value,
    ramType: ramType.value,
    boardRamType: boardRamType.value,
    psuWatts: psuWatts.value,
    requiredWatts: requiredWatts.value,
}))

const results = computed(() => {
  const { socket, memory, power } = compatibility.value
  return [
    { label: 'Socket CPU và bo mạch', status: socket, messages: {
      unknown: 'Nhập socket của CPU và bo mạch.',
      match: 'CPU phù hợp theo thông số hãng và socket hiện có.',
      mismatch: 'Hãng CPU hoặc socket không phù hợp với bo mạch.',
    } },
    { label: 'Thế hệ RAM và bo mạch', status: memory, messages: {
      unknown: 'Chọn thế hệ RAM và thế hệ RAM mà bo mạch hỗ trợ.',
      match: 'Thế hệ RAM phù hợp với bo mạch.',
      mismatch: 'Thế hệ RAM khác với loại bo mạch hỗ trợ.',
    } },
    { label: 'Công suất nguồn', status: power, messages: {
      unknown: 'Nhập công suất định mức của nguồn và mức công suất yêu cầu.',
      match: 'Nguồn đạt mức công suất đang dùng để so sánh.',
      mismatch: power === 'mismatch' ? `Nguồn thiếu ${Number(requiredWatts.value) - Number(psuWatts.value)} W.` : '',
    } },
  ]
})

onMounted(() => {
  if (props.motherboard) selectBoard()
  loadProducts()
})
</script>

<template>
  <component :is="motherboard ? 'section' : 'main'" class="compatibility-view" :class="motherboard ? 'mb-5' : 'container py-4 py-md-5'">
    <nav v-if="!motherboard" class="compatibility-nav d-flex flex-wrap gap-3 mb-3" aria-label="Điều hướng">
      <router-link to="/">Trang chủ</router-link>
      <router-link to="/catalog">Danh mục sản phẩm</router-link>
      <router-link to="/cart">Giỏ hàng</router-link>
    </nav>

    <header class="compatibility-header">
      <div class="compatibility-heading">
        <i class="bi bi-motherboard header-icon" aria-hidden="true"></i>
        <div>
          <component :is="motherboard ? 'h2' : 'h1'" class="compatibility-title">Kiểm tra tương thích linh kiện</component>
          <p class="compatibility-subtitle">
            {{ selectedBoard ? selectedBoard.ten_san_pham : 'Chọn bo mạch chủ và linh kiện để xem kết quả ngay.' }}
          </p>
        </div>
      </div>
      <dl v-if="selectedBoard" class="board-specs">
        <div><dt>Nền tảng CPU</dt><dd>{{ boardCpuBrand || 'Chưa rõ hãng' }} · {{ boardSocket || 'Chưa rõ socket' }}</dd></div>
        <div><dt>RAM hỗ trợ</dt><dd>{{ boardRamType || 'Chưa rõ' }}</dd></div>
        <div v-if="referenceWatts"><dt>Nguồn tham khảo</dt><dd>{{ referenceWatts }} W</dd></div>
      </dl>
    </header>

    <p v-if="catalogStatus === 'loading'" class="catalog-notice" role="status">Đang tải danh mục linh kiện…</p>
    <p v-else-if="catalogStatus === 'error'" class="catalog-notice" role="status">
      Không tải được danh mục. Bạn vẫn có thể nhập thông số thủ công.
      <button type="button" class="btn btn-sm btn-outline-primary ms-2" @click="loadProducts">Tải lại</button>
    </p>

    <div class="compatibility-layout">
      <div class="compatibility-card">
          <h3 class="card-heading"><i class="bi bi-sliders" aria-hidden="true"></i> Linh kiện để kiểm tra</h3>
          <div class="row g-3">
            <div v-if="!motherboard && boards.length" class="col-12">
              <label for="pc-board" class="form-label">Bo mạch chủ trong danh mục</label>
              <select id="pc-board" v-model="boardId" class="form-select" @change="selectBoard">
                <option value="">Chọn bo mạch hoặc nhập thủ công</option>
                <option v-for="product in boards" :key="product.id" :value="product.id">{{ product.ten_san_pham }}</option>
              </select>
            </div>
            <div v-if="cpus.length" class="col-md-6">
              <label for="pc-cpu" class="form-label">CPU trong danh mục</label>
              <select id="pc-cpu" v-model="cpuId" class="form-select" @change="selectCpu">
                <option value="">Chọn CPU hoặc nhập socket</option>
                <option v-for="product in cpus" :key="product.id" :value="product.id">{{ product.ten_san_pham }}</option>
              </select>
              <div v-if="selectedBoard && cpuId" class="selection-status" :data-state="compatibility.socket" role="status">
                <i class="bi" :class="statusIcons[compatibility.socket]" aria-hidden="true"></i>
                {{ compatibility.socket === 'match' ? 'Phù hợp theo hãng và socket' : compatibility.socket === 'mismatch' ? 'Không phù hợp' : 'Thiếu thông số CPU' }}
              </div>
            </div>
            <div v-if="ramKits.length" class="col-md-6">
              <label for="pc-ram" class="form-label">RAM trong danh mục</label>
              <select id="pc-ram" v-model="ramId" class="form-select" @change="selectRam">
                <option value="">Chọn RAM hoặc nhập thế hệ</option>
                <option v-for="product in ramKits" :key="product.id" :value="product.id">{{ product.ten_san_pham }}</option>
              </select>
              <div v-if="selectedBoard && ramId" class="selection-status" :data-state="compatibility.memory" role="status">
                <i class="bi" :class="statusIcons[compatibility.memory]" aria-hidden="true"></i>
                {{ compatibility.memory === 'match' ? 'Phù hợp theo thế hệ RAM' : compatibility.memory === 'mismatch' ? 'Không phù hợp' : 'Thiếu thông số RAM' }}
              </div>
            </div>
            <div class="col-md-6">
              <label for="pc-cpu-socket" class="form-label">Socket CPU</label>
              <input id="pc-cpu-socket" v-model="cpuSocket" class="form-control" placeholder="Ví dụ AM5" @input="cpuId = ''">
            </div>
            <div v-if="!motherboard" class="col-md-6">
              <label for="pc-board-socket" class="form-label">Socket bo mạch chủ</label>
              <input id="pc-board-socket" v-model="boardSocket" class="form-control" placeholder="Ví dụ LGA1700" @input="useManualBoard">
            </div>
            <div class="col-md-6">
              <label for="pc-ram-type" class="form-label">Thế hệ của thanh RAM</label>
              <select id="pc-ram-type" v-model="ramType" class="form-select" @change="ramId = ''">
                <option value="">Chọn thế hệ RAM</option>
                <option v-for="type in memoryTypes" :key="type">{{ type }}</option>
              </select>
            </div>
            <div v-if="!motherboard" class="col-md-6">
              <label for="pc-board-ram" class="form-label">Thế hệ RAM bo mạch hỗ trợ</label>
              <select id="pc-board-ram" v-model="boardRamType" class="form-select" @change="useManualBoard">
                <option value="">Chọn thế hệ RAM</option>
                <option v-for="type in memoryTypes" :key="type">{{ type }}</option>
              </select>
            </div>
            <div class="col-12 power-heading">
              <h3 class="card-heading"><i class="bi bi-lightning-charge" aria-hidden="true"></i> Nguồn điện</h3>
            </div>
            <div class="col-md-6">
              <label for="pc-psu" class="form-label">Công suất định mức của nguồn (W)</label>
              <input id="pc-psu" v-model="psuWatts" type="number" min="1" class="form-control" placeholder="Ví dụ 550">
            </div>
            <div class="col-md-6">
              <label for="pc-required" class="form-label">Công suất nguồn yêu cầu (W)</label>
              <input id="pc-required" v-model="requiredWatts" type="number" min="1" class="form-control" placeholder="Ví dụ 650" aria-describedby="pc-power-help">
              <div id="pc-power-help" class="form-text">
                <span v-if="referenceWatts">{{ referenceWatts }} W là mốc tham khảo của cấu hình mẫu. </span>
                Điều chỉnh theo mức công suất yêu cầu của toàn bộ cấu hình, đặc biệt là CPU và card đồ họa.
              </div>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2" aria-label="Chọn nhanh công suất nguồn" role="group">
              <button v-for="watts in powerOptions" :key="watts" type="button" class="watt-button"
                :aria-pressed="psuWatts === watts" :class="{ active: psuWatts === watts }" @click="psuWatts = watts">
                {{ watts }} W
              </button>
            </div>
          </div>
      </div>
      <section class="compatibility-card result-card" aria-labelledby="pc-results">
          <h3 id="pc-results" class="card-heading"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Kết quả kiểm tra</h3>
          <div class="result-list" aria-live="polite">
            <div v-for="result in results" :key="result.label" class="result-item" :data-state="result.status">
              <i class="bi" :class="statusIcons[result.status]" aria-hidden="true"></i>
              <div>
                <strong>{{ result.label }}</strong>
                <p>{{ result.messages[result.status] }}</p>
              </div>
            </div>
          </div>
          <p class="result-note">Kiểm tra danh sách CPU, phiên bản BIOS, kích thước linh kiện và đầu cắm nguồn trước khi mua.</p>
      </section>
    </div>
  </component>
</template>

<style scoped>
.compatibility-view {
  --pc-border: var(--bs-border-color);
  --pc-muted: var(--bs-secondary-color);
  --pc-surface: var(--bs-body-bg);
  --pc-inset: var(--bs-tertiary-bg);
  --pc-accent: var(--bs-primary-text-emphasis);
  --pc-accent-bg: var(--bs-primary-bg-subtle);
  color: var(--bs-body-color);
}

.compatibility-nav a {
  color: var(--pc-accent);
  font-size: .875rem;
  text-underline-offset: .2em;
}

.compatibility-header {
  margin-bottom: 1.25rem;
  padding: clamp(1.25rem, 3vw, 2.25rem);
  border: 1px solid #2c4e74;
  border-radius: 1.25rem;
  background: radial-gradient(ellipse at top right, #18456f, transparent 68%), #101f35;
  color: #f6faff;
}

.compatibility-heading {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
}

.header-icon {
  flex: 0 0 auto;
  display: grid;
  width: 2.75rem;
  aspect-ratio: 1;
  place-items: center;
  border: 1px solid #5283ae;
  border-radius: .8rem;
  background: #1e4164;
  color: #bce5ff;
  font-size: 1.35rem;
}

.compatibility-title {
  margin: 0;
  font-size: clamp(1.25rem, 2.6vw, 2rem);
  font-weight: 750;
  line-height: 1.22;
}

.compatibility-subtitle {
  margin: .45rem 0 0;
  color: #c4d7eb;
}

.board-specs {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 9rem), 1fr));
  gap: .65rem;
  margin: 1.25rem 0 0;
}

.board-specs > div {
  padding: .65rem .85rem;
  border: 1px solid #42668a;
  border-radius: .75rem;
  background: #142a43;
}

.board-specs dt {
  color: #c4d7eb;
  font-size: .8rem;
  font-weight: 500;
}

.board-specs dd {
  margin: .2rem 0 0;
  font-size: 1.05rem;
  font-weight: 700;
}

.catalog-notice {
  color: var(--pc-muted);
  font-size: .9rem;
}

.compatibility-layout {
  display: grid;
  grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
  align-items: start;
  gap: 1.25rem;
}

.compatibility-card {
  min-width: 0;
  padding: clamp(1rem, 2vw, 1.5rem);
  border: 1px solid var(--pc-border);
  border-radius: 1rem;
  background: var(--pc-surface);
  box-shadow: var(--bs-box-shadow-sm);
}

.card-heading {
  display: flex;
  align-items: center;
  gap: .55rem;
  margin: 0 0 1rem;
  font-size: 1.1rem;
  font-weight: 700;
}

.card-heading .bi {
  color: var(--pc-accent);
}

.form-label {
  margin-bottom: .4rem;
  font-size: .875rem;
  font-weight: 650;
}

.form-control,
.form-select {
  min-height: 2.75rem;
  border-radius: .65rem;
}

.power-heading {
  margin-top: 1.35rem;
}

.power-heading .card-heading {
  margin: 0;
  padding-top: 1rem;
  border-top: 1px solid var(--pc-border);
}

.watt-button {
  padding: .45rem .75rem;
  border: 1px solid var(--pc-border);
  border-radius: .55rem;
  background: var(--pc-inset);
  color: var(--bs-body-color);
  font-size: .875rem;
  font-weight: 650;
}

.watt-button:hover,
.watt-button.active {
  border-color: var(--pc-accent);
  background: var(--pc-accent-bg);
  color: var(--pc-accent);
}

.selection-status,
.result-item {
  --status-text: var(--pc-muted);
  --status-bg: var(--pc-inset);
  --status-border: var(--pc-border);
  display: flex;
  align-items: flex-start;
  gap: .55rem;
  border: 1px solid var(--status-border);
  background: var(--status-bg);
  color: var(--status-text);
}

[data-state='match'] {
  --status-text: var(--bs-success-text-emphasis);
  --status-bg: var(--bs-success-bg-subtle);
  --status-border: var(--bs-success-border-subtle);
}

[data-state='mismatch'] {
  --status-text: var(--bs-danger-text-emphasis);
  --status-bg: var(--bs-danger-bg-subtle);
  --status-border: var(--bs-danger-border-subtle);
}

.selection-status {
  margin-top: .5rem;
  padding: .4rem .6rem;
  border-radius: .5rem;
  font-size: .8rem;
  font-weight: 650;
}

.result-list {
  display: grid;
  gap: .65rem;
}

.result-item {
  padding: .8rem;
  border-radius: .75rem;
}

.result-item p,
.result-note {
  margin: .25rem 0 0;
  font-size: .875rem;
}

.result-note {
  margin-top: 1rem;
  color: var(--pc-muted);
}

@media (max-width: 991px) {
  .compatibility-layout {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
