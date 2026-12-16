<template>
  <section class="delivery" aria-label="Bản đồ giao hàng">
    <div class="frame">
      <div ref="canvas" class="canvas"></div>
      <div class="bar">
        <form class="lookup" @submit.prevent="search(query)" @keydown.esc="results = []">
          <button aria-label="Tìm địa chỉ" title="Tìm địa chỉ"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></button>
          <input v-model="query" placeholder="Tìm đường, số nhà…" aria-label="Tìm địa điểm"
            autocomplete="off" @input="$event.target.value ? suggest($event.target.value) : reset()" @compositionend="$event.target.value ? suggest($event.target.value) : reset()" />
          <button v-if="query" type="button" aria-label="Xóa tìm kiếm" @click="query = ''; reset()">&times;</button>
          <button type="button" class="gps" title="Vị trí của tôi" aria-label="Vị trí của tôi" @click="locate">
            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M12 1v3m0 16v3M1 12h3m16 0h3"/></svg>
          </button>
        </form>
        <div v-if="results.length" class="choices">
          <button v-for="item in results" :key="item.id" type="button" @click="select(item)">
            <span>⌖</span><div><b>{{ item.title }}</b><small>{{ item.label }}</small></div>
          </button>
        </div>
      </div>
    </div>
    <div class="status" role="status">{{ message }}</div>
    <div v-if="selected" class="pick">
      <div><b>{{ selected.title }}</b><div>{{ selected.label }}</div>
        <small v-if="!selected.number">Chưa xác định số nhà. Vui lòng kiểm tra và bổ sung nếu cần.</small>
      </div>
      <button v-if="selected.street" type="button" class="btn btn-primary btn-sm" @click="apply">Dùng địa chỉ này</button>
    </div>
  </section>
</template>

<script setup>
import { nextTick, ref, onMounted, onBeforeUnmount, watch } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import 'maplibre-gl/dist/maplibre-gl.css'

const props = defineProps({ street: String, area: Array, province: Object })
const emit = defineEmits(['apply', 'locating', 'sync-area'])
const canvas = ref(), query = ref(''), results = ref([]), selected = ref(null)
const hint = 'Nhập địa chỉ, chạm vào bản đồ hoặc kéo ghim để chọn điểm giao.'
const message = ref(hint)
let map, pin, vector, timer, timeout, controller, disposed, applying, pinned
let revision = 0, syncing = false
const center = () => ({ lat: props.province?.lat ?? 16.0544, lng: props.province?.lng ?? 108.2022 })

function move(point, zoom) {
  if (vector) map.easeTo({ center: point, zoom, duration: 400 })
  else map?.setView(point, zoom)
}

function show(point, zoom = 17) {
  pinned = point
  if (!pin) return
  if (vector) pin.setLngLat(point).addTo(map)
  else pin.setLatLng(point).addTo(map)
  move(point, zoom)
}

function fallback() {
  clearTimeout(timeout)
  if (disposed || vector === false) return
  map?.remove()
  canvas.value.replaceChildren()
  vector = false
  map = L.map(canvas.value, { zoomControl: false }).setView(center(), 12)
  L.control.zoom({ position: 'bottomright' }).addTo(map)
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  }).addTo(map)
  const icon = L.divIcon({ className: 'delivery-pin', html: '<svg width="32" height="36" viewBox="0 0 32 36"><path fill="#da342c" d="M16 36 Q2 20 2 14 A14 14 0 1 1 30 14 Q30 20 16 36Z"/><circle cx="16" cy="14" r="5" fill="white"/></svg>',
    iconSize: [32, 36], iconAnchor: [16, 35] })
  pin = L.marker(center(), { draggable: true, icon })
  map.on('click', e => reverse(e.latlng))
  pin.on('dragend', () => reverse(pin.getLatLng()))
  if (pinned) show(pinned)
}

onMounted(async () => {
  try {
    if (!document.createElement('canvas').getContext('webgl2')) return fallback()
    const gl = await import('maplibre-gl')
    if (disposed) return
    vector = true
    map = new gl.Map({ container: canvas.value, center: center(), zoom: 11.7, maxZoom: 19,
      style: 'https://basemaps.cartocdn.com/gl/voyager-gl-style/style.json',
      dragRotate: false, pitchWithRotate: false, attributionControl: false })
    map.addControl(new gl.AttributionControl({ compact: true }), 'bottom-left')
    map.addControl(new gl.NavigationControl({ showCompass: false }), 'bottom-right')
    pin = new gl.Marker({ color: '#e43d33', draggable: true })
    map.on('click', e => reverse(e.lngLat))
    pin.on('dragend', () => reverse(pin.getLngLat()))
    timeout = setTimeout(fallback, 12000)
    map.once('load', () => clearTimeout(timeout))
    if (pinned) show(pinned)
  } catch { fallback() }
})
onBeforeUnmount(() => {
  disposed = true
  clearTimeout(timeout)
  reset()
  map?.remove()
})

function reset() {
  revision++
  clearTimeout(timer)
  controller?.abort()
  results.value = []
  selected.value = null
  message.value = hint
  pinned = null
  pin?.remove()
}
watch(() => props.street, () => {
  if (applying || syncing) return
  query.value = ''
  suggest()
})
watch(() => props.area.join(), () => {
  if (!applying && !syncing) reset()
})
watch(() => props.province?.code, () => {
  if (!applying && !syncing) move(center(), vector ? 11.7 : 12)
})

const fold = s => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replaceAll('đ', 'd').trim()
const clean = s => s.toLowerCase().replace(/^(thành phố|tỉnh|quận|huyện|phường|thị xã|thị trấn|xã)\s+/i, '').trim()
function suggest(text = '') {
  reset()
  const term = text || props.street
  if (term.trim().length < 3 || (!text && query.value)) return
  timer = setTimeout(() => search(text, true), 650)
}

function search(text = '', automatic = false) {
  const area = props.area.map(clean)
  const term = text.trim() || props.street.trim()
  if (!term) { reset(); return }
  const city = area.at(-1)
  const typed = !text && !query.value
  const withCity = value => city && !value.includes(',') && !fold(value).includes(fold(city)) ? value + ', ' + city : value
  const road = term.split(',')[0].replace(/^(?:số\s+)?\d+[a-z]?(?:[/-]\d+[a-z]?)*\s+/i, '')
  const house = term.slice(0, term.indexOf(road)).trim()
  lookup({ q: withCity(term), limit: 10, lat: center().lat, lon: center().lng }, automatic,
    typed && road ? { road, house, fallback: house ? withCity(road) : '' } : null)
}
function reverse(point) {
  lookup({ lat: point.lat, lon: point.lng, limit: 1 })
}

function result(feature) {
  const p = feature.properties
  const [lng, lat] = feature.geometry.coordinates
  const street = [p.housenumber, p.street || (p.type === 'street' ? p.name : '')].filter(Boolean).join(' ')
  const parts = [p.locality, p.district, p.city, p.county, p.state].filter(Boolean)
  const title = p.name || street || parts[0]
  const label = [...new Set([street, ...parts].filter(x => x && x !== title))].join(', ')
  const score = props.area.filter(a => parts.some(b => clean(a) === clean(b))).length
  return { id: p.osm_type + ':' + p.osm_id, point: { lat, lng }, title, label, parts, score,
    locality: p.locality, district: p.district || p.county, road: p.street || (p.type === 'street' ? p.name : ''),
    number: p.housenumber, street: street || (p.type === 'house' ? p.name : '') }
}

async function lookup(params, automatic = false, typed = null) {
  reset()
  const id = revision
  const point = params.q ? null : { lat: params.lat, lng: params.lon }
  if (point) show(point)
  message.value = 'Đang tìm địa chỉ…'
  controller = new AbortController()
  const abort = controller
  const deadline = setTimeout(() => abort.abort(), 10000)
  try {
    const url = 'https://photon.komoot.io/' + (point ? 'reverse/' : 'api/') + '?' + new URLSearchParams({ ...params, lang: 'default' })
    const response = await fetch(url, { signal: controller.signal })
    if (!response.ok) throw Error()
    const data = await response.json()
    if (id !== revision) return
    const rows = data.features.filter(f => f.properties.countrycode === 'VN').map(result)
      .sort((a,b) => b.score - a.score)
    if (typed) {
      const roadKey = value => fold(value).replace(/^(duong|pho)\s+/, '')
      const matches = rows.filter(r => r.road && roadKey(r.road) === roadKey(typed.road))
      const exact = matches.filter(r => r.number && fold(r.number) === fold(typed.house))
      if (!exact.length && typed.fallback) {
        return lookup({ ...params, q: typed.fallback }, automatic, { ...typed, fallback: '' })
      }
      const candidates = exact.length ? exact : matches.filter(r => !r.number)
      candidates.sort((a,b) => b.score - a.score || Number(!!b.locality) - Number(!!a.locality))
      const best = candidates[0]
      const ties = best && candidates.filter(r => r.score === best.score && !!r.locality === !!best.locality)
      const areaKey = r => r.parts.map(fold).join(',').replace(/^to dan pho \d+ /, '')
      if (best && ties.every(r => areaKey(r) === areaKey(best))) {
        show(best.point, exact.length ? 17 : 15)
        emit('sync-area', best, () => id === revision, commit => {
          syncing = true
          try { commit() } finally { nextTick(() => { syncing = false }) }
        }, complete => {
          if (id !== revision) return
          message.value = complete
            ? (exact.length ? 'Đã đồng bộ khu vực. Hãy kiểm tra địa chỉ giao hàng.' : 'Đã đồng bộ theo tên đường. Ghim chỉ mang tính tham khảo, hãy kiểm tra số nhà và phường/xã.')
            : 'Chưa xác định đủ khu vực. Vui lòng chọn phần còn thiếu hoặc kiểm tra trên bản đồ.'
          if (!complete) results.value = rows.slice(0, 5)
        })
        return
      }
    }
    if (!rows.length) message.value = 'Không thấy địa chỉ. Thử tên đường hoặc chọn trên bản đồ.'
    else if (point || (!automatic && rows.length === 1)) select(rows[0], point)
    else {
      results.value = rows.slice(0, 5)
      message.value = 'Chọn một địa chỉ trong danh sách để xem vị trí.'
    }
  } catch {
    if (id === revision) message.value = 'Chưa tra được vị trí. Bạn có thể nhập địa chỉ thủ công hoặc thử lại.'
  } finally { clearTimeout(deadline) }
}

function select(row, point) {
  results.value = []
  selected.value = row
  query.value = row.title
  if (!point) show(row.point, row.street ? 17 : 14)
  message.value = row.street ? 'Kiểm tra ghim trước khi thay địa chỉ giao hàng.' : 'Mới xác định được khu vực. Hãy chọn sát tuyến đường hơn.'
}
function apply() {
  applying = true
  emit('apply', selected.value, () => { applying = false })
  selected.value = null
  message.value = 'Kiểm tra lại số nhà, căn hộ và các mục quận, phường trước khi đặt hàng.'
}
function locate() {
  if (!navigator.geolocation) { message.value = 'Thiết bị không hỗ trợ GPS.'; return }
  reset()
  const id = revision
  emit('locating', true)
  navigator.geolocation.getCurrentPosition(({ coords }) => {
    emit('locating', false)
    if (id === revision) reverse({ lat: coords.latitude, lng: coords.longitude })
  }, () => {
    emit('locating', false)
    if (id === revision) message.value = 'Không lấy được vị trí. Hãy kiểm tra quyền GPS.'
  }, { enableHighAccuracy: true, timeout: 10000 })
}
defineExpose({ search, locate })
</script>

<style scoped>
.delivery { margin-top: 16px; color: #264156; }
.frame { position: relative; isolation: isolate; border-radius: 18px; overflow: hidden; border: 1px solid #cfdde6; }
.canvas { height: clamp(370px, 50vh, 490px); background: #e5eff4; }
.bar { position: absolute; inset: 14px auto auto 14px; width: min(405px, calc(100% - 28px)); z-index: 1001; }
.lookup, .choices { background: white; border-radius: 28px; box-shadow: 0 2px 9px #17324d38; }
.lookup { display: flex; align-items: center; padding: 3px 5px; }
.lookup:focus-within { box-shadow: 0 0 0 2px #12828a, 0 3px 10px #17324d33; }
.lookup input { flex: 1; width: 0; border: none; outline: none; font-size: 15px; background: white; color: #203040; }
.bar button { border: none; background: transparent; color: #335364; }
.lookup button { width: 38px; height: 38px; font-size: 18px; }
.lookup .gps { border-radius: 50%; color: white; background: #007e85; }
.choices { max-height: 224px; overflow: auto; margin-top: 7px; border-radius: 16px; }
.choices button { display: flex; gap: 12px; width: 100%; text-align: left; font-size: 14px; padding: 11px 16px; border-bottom: 1px solid #edf1f4; }
.choices small { display:block; color: #586b7a; }
.choices span { font-size: 22px; color: #008890; }
.choices button:hover, .choices button:focus { background: #ebf8fa; }
.status { font-size: 13px; margin-top: 10px; }
.pick { display: flex; gap: 10px; flex-wrap: wrap; justify-content: space-between; align-items: center; border-radius: 14px; background: #eaf7f6; padding: 14px; font-size: 14px; margin-top: 10px; }
:deep(.maplibregl-ctrl-group), :deep(.leaflet-control-zoom) { border-radius: 13px; overflow: hidden; box-shadow: 0 2px 8px #17324d40; border: none; }
:deep(.maplibregl-ctrl-group button) { width: 36px; height: 36px; }
@media (max-width: 480px) {
  .bar { inset: 9px auto auto 9px; width: calc(100% - 18px); }
  .lookup input { font-size: 16px; }
}
</style>
