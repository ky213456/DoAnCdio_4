<template>
  <div class="ea-layout">
    <!-- ========================================== -->
    <!-- LEFT SIDEBAR (ELECTROADMIN V2.4 PRO) -->
    <!-- ========================================== -->
    <aside class="ea-sidebar">
      <div class="ea-brand-box">
        <div class="ea-brand-icon"><i class="bi bi-cpu-fill"></i></div>
        <div>
          <div class="ea-brand-title">ElectroAdmin</div>
          <div class="ea-brand-sub">Hệ thống Quản lý Thiết bị</div>
        </div>
        <span class="badge bg-info-subtle text-primary ms-auto fw-bold" style="font-size: 10px;">V2.4 PRO</span>
      </div>

      <nav class="ea-nav-list">
        <div class="ea-nav-label">PHÂN HỆ ĐIỀU HÀNH</div>
        <router-link v-if="can('UC09')" to="/admin" exact-active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-grid-1x2-fill me-2"></i> Tổng quan
        </router-link>
        <router-link v-if="can('UC12')" to="/admin/products" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-laptop me-2"></i> Sản phẩm
        </router-link>
        <router-link v-if="can('UC22')" to="/admin/categories" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-folder2-open me-2"></i> Danh mục & Hãng
        </router-link>
        <router-link v-if="can('UC14')" to="/admin/orders" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-bag-check me-2"></i> Đơn hàng
          <span v-if="pendingOrdersCount > 0" class="badge bg-danger ms-auto rounded-pill">{{ pendingOrdersCount }}</span>
        </router-link>
        <router-link v-if="can('UC23')" to="/admin/serial" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-upc-scan me-2 text-success"></i> Kho Serial/IMEI
        </router-link>
        <router-link v-if="can('UC13')" to="/admin/vouchers" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-ticket-perforated me-2"></i> Voucher
        </router-link>
        <router-link v-if="can('UC16')" to="/admin/reviews" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-chat-square-quote me-2"></i> Bình luận
        </router-link>

        <div v-if="can('UC15') || can('UC19') || can('UC10') || can('UC11')" class="ea-nav-label mt-2">KHÁCH HÀNG & NHÂN SỰ</div>
        <router-link v-if="can('UC15')" to="/admin/customers" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-person-lines-fill me-2"></i> Khách hàng
        </router-link>
        <router-link v-if="can('UC19')" to="/admin/warranty" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-shield-check me-2"></i> Bảo hành & Đổi trả
        </router-link>
        <router-link v-if="can('UC10')" to="/admin/staff" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-people-fill me-2"></i> Nhân viên
        </router-link>
        <router-link v-if="can('UC11')" to="/admin/permissions" active-class="active" class="ea-nav-item text-decoration-none">
          <i class="bi bi-shield-lock me-2"></i> Phân quyền
        </router-link>
        <router-link to="/" class="ea-nav-item text-decoration-none text-primary mt-2">
          <i class="bi bi-box-arrow-left me-2"></i> Về Website Khách hàng
        </router-link>
      </nav>

      <!-- Bottom Data Sync Widget -->
      <div class="ea-sync-widget mt-auto">
        <div class="d-flex justify-content-between small fw-bold text-dark mb-1">
          <span>KHO DỮ LIỆU</span>
          <span class="text-primary">{{ loadedPercent }}%</span>
        </div>
        <div class="progress mb-2" style="height: 6px;">
          <div class="progress-bar bg-primary" :style="{ width: loadedPercent + '%' }"></div>
        </div>
        <div class="text-muted" style="font-size: 11px;">{{ loadError ? 'Đồng bộ chưa hoàn tất' : loadedPercent === 100 ? 'Đã tải dữ liệu quản trị' : 'Đang tải dữ liệu…' }}</div>
      </div>
    </aside>

    <!-- ========================================== -->
    <!-- MAIN WORKSPACE -->
    <!-- ========================================== -->
    <div class="ea-main-area">
      <!-- Topbar -->
      <header class="ea-topbar">
        <div class="d-flex align-items-center gap-3 flex-wrap">
          <div class="ea-search-pill">
            <i class="bi bi-search text-muted me-2"></i>
            <input v-model="globalSearch" type="text" placeholder="Tìm nhanh trong trang quản trị..." />
          </div>
          <span class="ea-date-pill d-none d-md-inline-flex">
            <i class="bi bi-calendar3 me-2 text-primary"></i>Hôm nay: {{ todayStr }}
          </span>
        </div>

        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-sm btn-outline-secondary bg-white" @click="loadTabData()" :disabled="isLoading">
            <i class="bi bi-arrow-clockwise me-1" :class="{ 'spin-anim': isLoading }"></i>
            {{ isLoading ? 'Đang tải...' : 'Làm mới' }}
          </button>
          <button v-if="can('UC14')" class="btn btn-sm btn-primary fw-semibold px-3" @click="switchTab('orders')">
            <i class="bi bi-bag-plus me-1"></i> Xử lý đơn hàng
          </button>
          <div class="ea-user-chip ms-2">
            <div class="ea-avatar">{{ adminInitial }}</div>
            <div class="d-none d-sm-block">
              <div class="fw-bold text-dark" style="font-size: 12.5px; line-height: 1.2;">{{ adminName }}</div>
              <div class="text-muted" style="font-size: 11px;">{{ roleDisplayName }}</div>
            </div>
          </div>
          <router-link to="/" class="btn btn-sm btn-outline-danger fw-semibold ms-1 text-decoration-none" title="Thoát khỏi trang quản trị về Website">
            <i class="bi bi-box-arrow-right me-1"></i> Thoát
          </router-link>
        </div>
      </header>

      <!-- Workspace Content -->
      <main class="ea-content">
        <div v-if="loadError" class="alert alert-warning" role="alert">
          {{ loadError }}
          <button v-if="authError" type="button" class="btn btn-sm btn-outline-dark ms-2" @click="loginAgain">Đăng nhập lại</button>
          <button v-else type="button" class="btn btn-sm btn-outline-dark ms-2" @click="loadTabData()" :disabled="isLoading">Thử lại</button>
        </div>
        <AdminOverviewTab
          v-if="activeTab === 'overview'"
          :admin-name="adminName"
          :kpi="kpiData"
          :orders="kpiData.orders || []"
          :products="kpiData.products || []"
          :categories="kpiData.categories || []"
          @switch-tab="switchTab"
          @export-report="notify('Đã xuất báo cáo doanh thu định dạng CSV!')"
        />

        <AdminProductsTab
          v-else-if="activeTab === 'products'"
          :products="products"
          :categories="categories"
          :brands="brands"
          :initial-sub-tab="activeSubTab"
          @refresh="loadTabData"
          @notify="notify"
        />

        <AdminOrdersTab
          v-else-if="activeTab === 'orders'"
          :orders="orders"
          @refresh="loadTabData"
          @notify="notify"
        />

        <AdminWarrantyCustomersTab
          v-else-if="activeTab === 'warranty'"
          :customers="customers"
          :tickets="warrantyTickets"
          :initial-sub-tab="activeSubTab"
          @refresh="loadTabData"
          @notify="notify"
        />

        <AdminVouchersReviewsTab
          v-else-if="activeTab === 'vouchers'"
          :vouchers="vouchers"
          :reviews="reviews"
          :initial-sub-tab="activeSubTab"
          @refresh="loadTabData"
          @notify="notify"
        />

        <AdminStaffRbacTab
          v-else-if="activeTab === 'staff'"
          :staff-list="staffList"
          :initial-sub-tab="activeSubTab"
          @refresh="loadTabData"
          @notify="notify"
        />

        <SerialWorkspace
          ref="serial" v-else-if="activeTab === 'serial'"
          :embedded="true"
        />
      </main>
    </div>

    <!-- Toast thông báo -->
    <div v-if="toastMsg" class="position-fixed bottom-0 end-0 m-3 p-3 bg-dark text-white rounded-3 shadow-lg" style="z-index: 3000;">
      <i class="bi bi-check-circle-fill text-success me-2"></i>{{ toastMsg }}
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import { apiUrl } from '@/utils/api';
import { hasPermission } from '@/utils/permissions';
import { isDark, toggleTheme } from '@/utils/theme';
import AdminOverviewTab from './tabs/AdminOverviewTab.vue';
import AdminProductsTab from './tabs/AdminProductsTab.vue';
import AdminOrdersTab from './tabs/AdminOrdersTab.vue';
import AdminWarrantyCustomersTab from './tabs/AdminWarrantyCustomersTab.vue';
import AdminVouchersReviewsTab from './tabs/AdminVouchersReviewsTab.vue';
import AdminStaffRbacTab from './tabs/AdminStaffRbacTab.vue';
import SerialWorkspace from '../serial/index.vue';

export default {
  name: 'ElectroAdminPortal',
  components: {
    AdminOverviewTab,
    AdminProductsTab,
    AdminOrdersTab,
    AdminWarrantyCustomersTab,
    AdminVouchersReviewsTab,
    AdminStaffRbacTab,
    SerialWorkspace
  },
  data() {
    return {
      activeTab: 'overview',
      activeSubTab: '',
      globalSearch: '',
      isLoading: false,
      batch: null,
      refreshedAt: {},
      pendingCount: 0,
      loadedPercent: 0,
      loadError: '',
      authError: false,
      currentUser: null,
      adminName: 'Quản trị viên',
      todayStr: new Date().toLocaleDateString('vi-VN'),
      kpiData: {},
      orders: [],
      products: [],
      categories: [],
      brands: [],
      customers: [],
      staffList: [],
      vouchers: [],
      reviews: [],
      warrantyTickets: [],
      toastMsg: '',
      toastTimer: null,
      _pollTimer: null,
      _bc: null,
      _storageHandler: null,
      _visHandler: null
    };
  },
  computed: {
    themeIsDark() {
      return isDark.value;
    },
    adminInitial() {
      return (this.adminName || 'AD').substring(0, 2).toUpperCase();
    },
    pendingOrdersCount() {
      return this.pendingCount;
    },
    roleDisplayName() {
      if (!this.currentUser) return 'Quản trị viên';
      return this.currentUser.vai_tro === 'admin' ? 'Quản trị viên cấp cao' : 'Nhân viên hệ thống';
    }
  },
  watch: {
    activeTab() {
      this.loadTabData(false, true);
    },
    '$route': {
      immediate: true,
      handler(to) {
        if (to.meta && to.meta.adminTab) {
          this.activeTab = to.meta.adminTab;
          this.activeSubTab = to.meta.subTab || '';
        } else {
          this.activeTab = 'overview';
          this.activeSubTab = '';
        }
      }
    }
  },
  created() {
    this.resolveAdminUser();
    this.loadTabData();
  },
  mounted() {
    this.initRealtimeSync();
  },
  beforeUnmount() {
    this.batch?.abort();
    if (this._pollTimer) clearInterval(this._pollTimer);
    if (this.toastTimer) clearTimeout(this.toastTimer);
    if (this._bc) {
      try { this._bc.close(); } catch (e) {}
    }
    if (this._storageHandler) window.removeEventListener('storage', this._storageHandler);
    if (this._visHandler) document.removeEventListener('visibilitychange', this._visHandler);
  },
  methods: {
    handleToggleTheme() {
      toggleTheme();
    },
    initRealtimeSync() {
      try {
        if (typeof BroadcastChannel !== 'undefined') {
          this._bc = new BroadcastChannel('techmart_realtime');
          this._bc.onmessage = (ev) => {
            if (ev.data?.type) this.loadTabData(true);
          };
        }
      } catch (e) {}

      this._storageHandler = (ev) => {
        if (ev.key === 'techmart_realtime_ping') this.loadTabData(true);
      };
      window.addEventListener('storage', this._storageHandler);

      this._visHandler = () => {
        if (!document.hidden) this.loadTabData(true, true);
      };
      document.addEventListener('visibilitychange', this._visHandler);

      this._pollTimer = setInterval(() => {
        if (!document.hidden) this.loadTabData(true);
      }, 30000);
    },
    can(permCode) {
      return hasPermission(this.currentUser, permCode);
    },
    resolveAdminUser() {
      try {
        const u = localStorage.getItem('admin_user') || localStorage.getItem('customer_user') || localStorage.getItem('techmart_user');
        if (u) {
          const parsed = JSON.parse(u);
          this.currentUser = parsed;
          if (parsed && parsed.ho_ten) this.adminName = parsed.ho_ten;
        }
      } catch (e) {}
    },
    switchTab(tab) {
      const routeMap = {
        overview: '/admin',
        products: '/admin/products',
        orders: '/admin/orders',
        serial: '/admin/serial',
        vouchers: '/admin/vouchers',
        warranty: '/admin/warranty',
        staff: '/admin/staff'
      };
      this.$router.push(routeMap[tab] || '/admin');
    },
    loginAgain() {
      const redirect = this.$route.fullPath;
      for (const key of ['admin_user', 'admin_token', 'customer_user', 'customer_token', 'user_id', 'user_name']) {
        localStorage.removeItem(key);
      }
      window.dispatchEvent(new Event('auth-change'));
      this.$router.replace({ path: '/login', query: { redirect } });
    },
    async loadTabData(silent = false, reuse = false) {
      const tab = this.activeTab;
      if (silent && this.batch) return;
      this.batch?.abort();
      this.batch = null;
      this.isLoading = false;
      if (!reuse) this.refreshedAt = {};
      if (tab === 'serial' || Date.now() - this.refreshedAt[tab] < 15000) {
        this.loadError = '';
        this.loadedPercent = 100;
        if (tab === 'serial' && !reuse && !silent) this.$refs.serial?.loadData(true);
        return;
      }
      const batch = new AbortController();
      this.batch = batch;
      if (!silent) {
        this.isLoading = true;
        this.loadError = '';
        this.loadedPercent = 0;
      }
      const fields = {
        overview: ['kpiData'],
        products: ['products', 'categories', 'brands'],
        orders: ['orders'],
        warranty: ['customers', 'warrantyTickets'],
        vouchers: ['vouchers', 'reviews'],
        staff: ['staffList']
      };
      const sources = [
        ['kpiData', 'thong-ke/kpi-dashboard?overview=1', 'Thống kê'],
        ['orders', 'don-hang/get-data', 'Đơn hàng'],
        ['products', 'san-pham/get-data', 'Sản phẩm'],
        ['categories', 'danh-muc/get-data', 'Danh mục'],
        ['brands', 'thuong-hieu/get-data', 'Thương hiệu'],
        ['customers', 'khach-hang/get-data', 'Khách hàng'],
        ['staffList', 'nhan-vien/get-data', 'Nhân viên'],
        ['vouchers', 'voucher/get-data', 'Voucher'],
        ['reviews', 'danh-gia/get-data', 'Đánh giá'],
        ['warrantyTickets', 'bao-hanh/get-data', 'Bảo hành']
      ].filter(([field]) => fields[tab].includes(field));
      let completed = 0;
      try {
        const results = await Promise.allSettled(sources.map(async ([field, path]) => {
          const { data } = await axios.get(apiUrl('/admin/' + path), { timeout: 15000, signal: batch.signal });
          if (batch.signal.aborted) return;
          if (!data?.status || (field !== 'kpiData' && !Array.isArray(data.data))) {
            throw new Error('Dữ liệu không hợp lệ');
          }
          this[field] = data.data ?? data;
          if (field === 'orders') this.pendingCount = this.orders.filter(o => o.trang_thai_don_hang === 'cho_xac_nhan').length;
          if (field === 'kpiData') this.pendingCount = this.kpiData.pending ?? 0;
          if (!silent) this.loadedPercent = Math.round(++completed * 100 / sources.length);
          if (field === 'staffList' && this.currentUser) {
            const me = this.staffList.find(s => s.id === this.currentUser.id);
            if (me) {
              this.currentUser = { ...this.currentUser, vai_tro: me.vai_tro, quyen_han: me.quyen_han };
              if (localStorage.getItem('admin_user')) localStorage.setItem('admin_user', JSON.stringify(this.currentUser));
            }
          }
        }));
        if (batch.signal.aborted) return;
        const failures = results.flatMap((r, i) => r.status === 'rejected'
          ? [{ name: sources[i][2], code: r.reason?.response?.status }] : []);
        this.loadedPercent = Math.round(100 * (sources.length - failures.length) / sources.length);
        this.authError = failures.some(f => f.code === 401);
        if (this.authError) {
          this.loadError = 'Phiên đăng nhập không còn hợp lệ. Vui lòng đăng nhập lại để tải dữ liệu.';
        } else if (failures.length) {
          const names = failures.map(f => f.name + (f.code ? ' (' + f.code + ')' : '')).join(', ');
          this.loadError = failures.every(f => f.code === 403)
            ? 'Tài khoản không có quyền truy cập các mục sau — ' + names
            : 'Chưa tải được dữ liệu — ' + names + '. Kiểm tra kết nối API và thử lại.';
        } else {
          this.loadError = '';
          this.refreshedAt[tab] = Date.now();
        }
      } finally {
        if (!batch.signal.aborted) {
          this.batch = null;
          this.isLoading = false;
        }
      }
    },
    notify(msg) {
      this.toastMsg = msg;
      clearTimeout(this.toastTimer);
      this.toastTimer = setTimeout(() => { this.toastMsg = ''; }, 3000);
    }
  }
};
</script>

<style scoped>
.ea-layout {
  display: flex;
  min-height: 100vh;
  background-color: #f4f6fa;
  font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
}

.ea-sidebar {
  width: 256px;
  flex-shrink: 0;
  background: #ffffff;
  border-right: 1px solid #e2e8f0;
  display: flex;
  flex-direction: column;
  padding: 18px 14px;
  position: sticky;
  top: 0;
  height: 100vh;
}

.ea-brand-box {
  display: flex;
  align-items: center;
  gap: 10px;
  padding-bottom: 18px;
  border-bottom: 1px solid #f1f5f9;
  margin-bottom: 16px;
}

.ea-brand-icon {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  background: #0b5ed7;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

.ea-brand-title {
  font-weight: 800;
  font-size: 15px;
  color: #0f172a;
  line-height: 1.1;
}

.ea-brand-sub {
  font-size: 11px;
  color: #64748b;
}

.ea-nav-list {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.ea-nav-label {
  font-size: 10.5px;
  font-weight: 700;
  color: #94a3b8;
  letter-spacing: 0.6px;
  padding: 6px 10px;
}

.ea-nav-item {
  display: flex;
  align-items: center;
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  border-radius: 10px;
  padding: 10px 12px;
  font-size: 13.5px;
  font-weight: 600;
  color: #475569;
  transition: all 0.2s ease;
}

.ea-nav-item:hover {
  background: #f1f5f9;
  color: #0b5ed7;
}

.ea-nav-item.active {
  background: #eff6ff;
  color: #0b5ed7;
}

.ea-sync-widget {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 12px;
}

.ea-main-area {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
}

.ea-topbar {
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  padding: 12px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  position: sticky;
  top: 0;
  z-index: 900;
}

.ea-search-pill {
  display: flex;
  align-items: center;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 6px 12px;
  width: 260px;
}

.ea-search-pill input {
  border: none;
  background: transparent;
  outline: none;
  font-size: 13px;
  width: 100%;
}

.ea-date-pill {
  align-items: center;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 6px 12px;
  font-size: 12.5px;
  font-weight: 600;
  color: #334155;
}

.ea-user-chip {
  display: flex;
  align-items: center;
  gap: 8px;
}

.ea-avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: #0b5ed7;
  color: #ffffff;
  font-weight: 700;
  font-size: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.ea-content {
  padding: 24px;
}

.spin-anim {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
</style>
