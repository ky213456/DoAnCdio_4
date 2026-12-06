<script setup>
import { computed, onMounted, ref } from 'vue'
import axios from 'axios'
import { apiUrl } from '@/utils/api'
import { checkCompatibility, readMemoryType, readSocket } from '@/utils/pcCompatibility'

const products = ref([])
const catalogStatus = ref('loading')
const cpuId = ref('')
const ramId = ref('')
const cpuSocket = ref('')
const boardSocket = ref('')
const ramType = ref('')
const boardRamType = ref('')
const psuWatts = ref('')
const requiredWatts = ref('')
const memoryTypes = ['DDR2', 'DDR3', 'DDR4', 'DDR5']

const cpus = computed(() => products.value.filter(product =>
  product.category?.slug === 'cpu' || /^CPU\s/i.test(product.ten_san_pham)
))
const ramKits = computed(() => products.value.filter(product =>
  product.category?.slug === 'ram' || /^RAM\s/i.test(product.ten_san_pham)
))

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
  const product = cpus.value.find(item => item.id === cpuId.value)
  cpuSocket.value = readSocket(product?.specification?.cong_ket_noi)
}

function selectRam() {
  const product = ramKits.value.find(item => item.id === ramId.value)
  ramType.value = readMemoryType(product?.specification?.ram || product?.ten_san_pham)
}

const results = computed(() => {
  const { socket, memory, power } = checkCompatibility({
    cpuSocket: cpuSocket.value,
    boardSocket: boardSocket.value,
    ramType: ramType.value,
    boardRamType: boardRamType.value,
    psuWatts: psuWatts.value,
    requiredWatts: requiredWatts.value,
  })

  return [
    { label: 'Socket CPU và bo mạch', status: socket, messages: {
      unknown: 'Nhập socket của CPU và bo mạch.',
      match: 'CPU và bo mạch có cùng chuẩn socket.',
      mismatch: 'CPU và bo mạch khác socket.',
    } },
    { label: 'Thế hệ RAM và bo mạch', status: memory, messages: {
      unknown: 'Chọn thế hệ RAM và thế hệ RAM mà bo mạch hỗ trợ.',
      match: 'Thế hệ RAM phù hợp với bo mạch.',
      mismatch: 'Thế hệ RAM khác với loại bo mạch hỗ trợ.',
    } },
    { label: 'Công suất nguồn', status: power, messages: {
      unknown: 'Nhập công suất định mức của nguồn và mức công suất yêu cầu.',
      match: 'Nguồn đạt mức công suất yêu cầu đã nhập.',
      mismatch: power === 'mismatch' ? `Nguồn thiếu ${Number(requiredWatts.value) - Number(psuWatts.value)} W.` : '',
    } },
  ]
})

onMounted(loadProducts)
</script>

<template>
  <main class="container py-4 py-md-5">
    <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Điều hướng">
      <router-link to="/">Trang chủ</router-link>
      <router-link to="/catalog">Danh mục sản phẩm</router-link>
      <router-link to="/cart">Giỏ hàng</router-link>
    </nav>

    <h1 class="h2 fw-bold">Kiểm tra tương thích linh kiện</h1>
    <p class="mb-4">Chọn linh kiện từ danh mục hoặc nhập thông số của cấu hình bạn định lắp. Kết quả cập nhật khi bạn thay đổi thông số.</p>

    <p v-if="catalogStatus === 'loading'" role="status">Đang tải danh mục linh kiện…</p>
    <p v-else-if="catalogStatus === 'error'" role="status">
      Không tải được danh mục. Bạn vẫn có thể nhập thông số thủ công.
      <button type="button" class="btn btn-sm btn-outline-primary ms-2" @click="loadProducts">Tải lại</button>
    </p>

    <div class="row g-4">
      <div class="col-lg-7">
        <div class="border rounded-3 p-3 p-md-4">
          <div class="row g-3">
            <div v-if="cpus.length" class="col-md-6">
              <label for="pc-cpu" class="form-label">CPU trong danh mục</label>
              <select id="pc-cpu" v-model="cpuId" class="form-select" @change="selectCpu">
                <option value="">Nhập thủ công</option>
                <option v-for="product in cpus" :key="product.id" :value="product.id">{{ product.ten_san_pham }}</option>
              </select>
            </div>
            <div v-if="ramKits.length" class="col-md-6">
              <label for="pc-ram" class="form-label">RAM trong danh mục</label>
              <select id="pc-ram" v-model="ramId" class="form-select" @change="selectRam">
                <option value="">Nhập thủ công</option>
                <option v-for="product in ramKits" :key="product.id" :value="product.id">{{ product.ten_san_pham }}</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="pc-cpu-socket" class="form-label">Socket CPU</label>
              <input id="pc-cpu-socket" v-model="cpuSocket" class="form-control" placeholder="Ví dụ AM5" @input="cpuId = ''">
            </div>
            <div class="col-md-6">
              <label for="pc-board-socket" class="form-label">Socket bo mạch chủ</label>
              <input id="pc-board-socket" v-model="boardSocket" class="form-control" placeholder="Ví dụ LGA1700">
            </div>
            <div class="col-md-6">
              <label for="pc-ram-type" class="form-label">Thế hệ của thanh RAM</label>
              <select id="pc-ram-type" v-model="ramType" class="form-select" @change="ramId = ''">
                <option value="">Chọn thế hệ RAM</option>
                <option v-for="type in memoryTypes" :key="type">{{ type }}</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="pc-board-ram" class="form-label">Thế hệ RAM bo mạch hỗ trợ</label>
              <select id="pc-board-ram" v-model="boardRamType" class="form-select">
                <option value="">Chọn thế hệ RAM</option>
                <option v-for="type in memoryTypes" :key="type">{{ type }}</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="pc-psu" class="form-label">Công suất định mức của nguồn (W)</label>
              <input id="pc-psu" v-model="psuWatts" type="number" min="1" class="form-control" placeholder="Ví dụ 550">
            </div>
            <div class="col-md-6">
              <label for="pc-required" class="form-label">Công suất nguồn yêu cầu (W)</label>
              <input id="pc-required" v-model="requiredWatts" type="number" min="1" class="form-control" placeholder="Ví dụ 650" aria-describedby="pc-power-help">
              <div id="pc-power-help" class="form-text">Dùng mức công suất nguồn tối thiểu cho toàn bộ cấu hình.</div>
            </div>
          </div>
        </div>
      </div>
      <section class="col-lg-5" aria-labelledby="pc-results">
        <div class="border rounded-3 p-3 p-md-4">
          <h2 id="pc-results" class="h5 fw-bold mb-3">Kết quả kiểm tra</h2>
          <div aria-live="polite">
            <div v-for="result in results" :key="result.label" class="alert mb-2"
              :class="{ 'alert-success': result.status === 'match', 'alert-danger': result.status === 'mismatch', 'alert-secondary': result.status === 'unknown' }">
              <strong class="d-block">{{ result.label }}</strong>
              {{ result.messages[result.status] }}
            </div>
          </div>
          <p class="small mb-0 mt-3">Đối chiếu thêm danh sách CPU và phiên bản BIOS bo mạch hỗ trợ, kích thước linh kiện và đầu cắm nguồn trước khi mua.</p>
        </div>
      </section>
    </div>
  </main>
</template>
