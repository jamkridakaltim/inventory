<template>
  <div class="pimpinan-page">
    <div class="pimpinan-shell">
      <aside class="sidebar">
        <div class="sidebar-brand">
          <div class="brand-icon">A</div>
          <div>
            <h5 class="mb-0">Inventory</h5>
            <small class="text-light-emphasis">Asset System</small>
          </div>
        </div>

        <nav class="sidebar-nav">
    <button
        v-for="menu in menus"
        :key="menu.label"
        class="nav-item"
        :class="{ active: activeMenu === menu.label }"
        type="button"
        @click="handleMenuClick(menu)"
    >
        <span class="nav-icon">{{ menu.icon }}</span>
        <span>{{ menu.label }}</span>
    </button>

    <!-- LOGOUT -->
    <button
        class="nav-item logout-item"
        type="button"
        @click="logout"
    >
        <span class="nav-icon">↪</span>
        <span>Logout</span>
    </button>
</nav>
      </aside>

      <main class="main-content">
        <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
  <div>
    <p class="fw-bold mb-0">RINGKASAN PENGAJUAN</p>
    <h2 class="fw-bold mb-0">Persetujuan</h2>
  </div>
</div>

          <div class="card shadow-sm border-0 mb-3">
  <div class="card-body">
    <div class="pimpinan-search-box">
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="16"
        height="16"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <circle cx="11" cy="11" r="7" />
        <path d="m21 21-4.3-4.3" />
      </svg>

      <input
        v-model="pimpinanSearch"
        type="text"
        placeholder="Cari berdasarkan no register, nama barang, merk, kategori, lokasi, atau pemakai..."
      />
    </div>
  </div>
</div>

          <div
            v-for="asset in filteredPimpinanAssets"
            :key="asset.id"
            class="card shadow-sm border-0 mb-3"
          >
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                  <p class="fw-bold fs-5 mb-0">{{ asset.name }}</p>
                </div>
                <span class="badge rounded-pill" :class="asset.statusClass">{{ asset.status }}</span>
              </div>

              
<div class="pimpinan-info-row">
  <span class="text-muted">Unit Kerja:</span>
  <span>{{ asset.unitKerja }}</span>
</div>

<div class="pimpinan-info-row">
  <span class="text-muted">Kepada Yth:</span>
  <span>{{ asset.recipientName }}</span>
</div>

<div class="pimpinan-info-row">
  <span class="text-muted">Pengaju:</span>
  <span>{{ asset.requesterName }}</span>
</div>

<div class="pimpinan-info-row">
  <span class="text-muted">Harga:</span>
  <span class="fw-semibold text-primary">
    {{ formatPrice(asset.harga) }}
  </span>
</div>


              <div class="d-flex justify-content-end gap-3 pt-3 mt-2 pimpinan-actions">
  <button
    class="pimpinan-link-btn text-primary"
    type="button"
    @click="viewPimpinanDetail(asset)"
  >
    Detail
  </button>

  <template v-if="asset.rawStatus === 'pending'">
    <button
      class="pimpinan-link-btn text-success"
      type="button"
      @click="approvePimpinanAsset(asset)"
    >
      Setuju
    </button>

    <button
      class="pimpinan-link-btn text-danger"
      type="button"
      @click="rejectPimpinanAsset(asset)"
    >
      Tidak Setuju
    </button>
  </template>
</div>
            </div>
          </div>

          <div v-if="filteredPimpinanAssets.length === 0" class="text-center text-muted py-5">
            Tidak ada aset yang cocok dengan pencarian.
          </div>

<div
  v-if="selectedPimpinanAsset"
  class="asset-modal-backdrop"
  @click.self="selectedPimpinanAsset = null"
>
<div class="asset-modal-card">
  <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
      <h6 class="fw-bold mb-1">Detail Pengajuan</h6>
      <p class="text-muted small mb-0">
        Informasi lengkap pengajuan barang
      </p>
    </div>

    <button
      class="btn btn-close"
      @click="selectedPimpinanAsset = null"
    ></button>
  </div>

  <div class="row g-3">

    <div class="col-12 col-md-6">
      <p class="small text-muted mb-1">Nomor Memo</p>
      <p class="fw-semibold mb-0">
        {{ selectedPimpinanAsset.memoNumber }}
      </p>
    </div>

    <div class="col-12 col-md-6">
      <p class="small text-muted mb-1">Tanggal Pengajuan</p>
      <p class="fw-semibold mb-0">
        {{ formatRequestDate(selectedPimpinanAsset.requestDate) }}
      </p>
    </div>

    <div class="col-12 col-md-6">
      <p class="small text-muted mb-1">Kepada Yth</p>
      <p class="fw-semibold mb-0">
        {{ selectedPimpinanAsset.recipientName }}
      </p>
    </div>

    <div class="col-12 col-md-6">
      <p class="small text-muted mb-1">Dari Bagian</p>
      <p class="fw-semibold mb-0">
        {{ selectedPimpinanAsset.senderName }}
      </p>
    </div>

    <div class="col-12 col-md-6">
      <p class="small text-muted mb-1">Pengaju</p>
      <p class="fw-semibold mb-0">
        {{ selectedPimpinanAsset.requesterName }}
      </p>
    </div>

    <div class="col-12 col-md-6">
      <p class="small text-muted mb-1">Status</p>
      <span
        class="badge rounded-pill"
        :class="selectedPimpinanAsset.statusClass"
      >
        {{ selectedPimpinanAsset.status }}
      </span>
    </div>

    <div class="col-12">
      <p class="small text-muted mb-1">Deskripsi</p>
      <p class="fw-semibold mb-0">
        {{ selectedPimpinanAsset.description }}
      </p>
    </div>

    <div class="col-12">
      <p class="small text-muted mb-1">Catatan</p>
      <p class="fw-semibold mb-0">
        {{ selectedPimpinanAsset.notes }}
      </p>
    </div>

    <div class="col-12">
      <p class="fw-bold mb-2">Daftar Barang</p>

      <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle">
          <thead>
            <tr>
              <th>Nama Barang</th>
              <th>Unit Kerja</th>
              <th>Qty</th>
              <th>Pengajuan</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="item in selectedPimpinanAsset.items"
              :key="item.id"
            >
              <td>{{ item.name }}</td>
              <td>{{ item.unit }}</td>
              <td>{{ item.quantity }}</td>
              <td class="text-end">
                {{ formatPrice(item.price * item.quantity) }}
              </td>
            </tr>
          </tbody>

          <tfoot>
            <tr>
              <th colspan="3">Total</th>
              <th class="text-end">
                {{ formatPrice(selectedPimpinanAsset.harga) }}
              </th>
            </tr>
          </tfoot>
        </table>
      </div>
      </div>
    </div>
  </div>
</div>


          <div v-if="pimpinanAssetToApprove" class="asset-modal-backdrop" @click.self="cancelPimpinanApprove">
            <div class="asset-modal-card asset-modal-card-sm">
              <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                  <h6 class="fw-bold mb-1">Setujui Pengajuan</h6>
                  <p class="text-muted small mb-0">Konfirmasi persetujuan aset ini</p>
                </div>
                <button class="btn btn-close" @click="cancelPimpinanApprove"></button>
              </div>
              <p class="mb-0">
                Setujui pengajuan aset
                <span class="fw-semibold">{{ pimpinanAssetToApprove.name }}</span>
                ?
              </p>
              <div class="d-flex justify-content-end gap-2 mt-4">
                <button class="btn btn-outline-secondary btn-sm btn-equal" @click="cancelPimpinanApprove">Batal</button>
                <button class="btn btn-success btn-sm btn-equal" @click="confirmPimpinanApprove">Setuju</button>
              </div>
            </div>
          </div>

          <div
  v-if="pimpinanAssetToReject"
  class="asset-modal-backdrop"
  @click.self="cancelPimpinanReject"
>
  <div class="asset-modal-card asset-modal-card-sm">

    <div class="d-flex justify-content-between align-items-start mb-3">
      <div>
        <h6 class="fw-bold mb-1">Tolak Pengajuan</h6>
        <p class="text-muted small mb-0">
          Berikan alasan penolakan pengajuan
        </p>
      </div>

      <button
        class="btn btn-close"
        @click="cancelPimpinanReject"
      ></button>
    </div>

    <p>
      Pengajuan:
      <strong>{{ pimpinanAssetToReject.name }}</strong>
    </p>

    <label class="form-label fw-semibold">
      Alasan Penolakan *
    </label>

    <textarea
      v-model="rejectionNote"
      class="form-control"
      rows="4"
      maxlength="1000"
      placeholder="Tuliskan alasan penolakan..."
    ></textarea>

    <small class="text-muted">
      Maksimal 1.000 karakter.
    </small>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <button
        class="btn btn-outline-secondary btn-sm"
        @click="cancelPimpinanReject"
      >
        Batal
      </button>

      <button
        class="btn btn-danger btn-sm"
        :disabled="rejectLoading || !rejectionNote.trim()"
        @click="confirmPimpinanReject"
      >
        {{ rejectLoading ? 'Memproses...' : 'Tidak Setuju' }}
      </button>
    </div>

  </div>
</div>
        </div>
      </main>
    </div>
  </div>
</template>


<script setup>
import { computed, ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../../api/axios'

const router = useRouter()

const activeMenu = ref('Persetujuan')

const menus = computed(() => [
  {
    label: 'Persetujuan',
    icon: '✎',
    path: '/direktur'
  },
  {
    label: 'Daftar Aset',
    icon: '📋',
    path: '/daftaraset'
  },
  {
    label: 'Profile',
    icon: '☺',
    path: '/profile'
  }
])

function handleMenuClick(menu) {
  router.push(menu.path)
  activeMenu.value = menu.label
}

async function logout() {
  try {
    await api.post('/logout')
  } catch (error) {
    console.error('Logout error:', error)
  } finally {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    localStorage.removeItem('loggedInUserEmail')
    router.push('/login')
  }
}

// ========================================
// DATA PENGAJUAN
// ========================================

const pimpinanSearch = ref('')
const pimpinanAssets = ref([])
const loading = ref(false)
const errorMessage = ref('')

const selectedPimpinanAsset = ref(null)
const pimpinanAssetToApprove = ref(null)
const pimpinanAssetToReject = ref(null)
const rejectionNote = ref('')
const rejectLoading = ref(false)

function mapStatus(status) {
  const statuses = {
    draft: {
      label: 'Draft',
      class: 'bg-secondary-subtle text-secondary'
    },
    pending: {
      label: 'Pending',
      class: 'bg-warning-subtle text-warning'
    },
    approved: {
      label: 'Disetujui',
      class: 'bg-success-subtle text-success'
    },
    rejected: {
      label: 'Tidak Disetujui',
      class: 'bg-danger-subtle text-danger'
    }
  }

  return statuses[status] ?? {
    label: status,
    class: 'bg-secondary-subtle text-secondary'
  }
}


function mapAssetRequest(request) {
  const items = request.items ?? []

  const quantity = items.reduce(
    (total, item) => total + Number(item.quantity || 0),
    0
  )

  const totalPrice = items.reduce(
    (total, item) =>
      total +
      Number(item.requested_amount || 0) *
      Number(item.quantity || 1),
    0
  )

  const status = mapStatus(request.status)

  const itemNames = items
    .map(item => item.item_name)
    .filter(Boolean)
    .join(', ')

  const unitKerja = [
    ...new Set(
      items
        .map(item => item.unit_name)
        .filter(Boolean)
    )
  ].join(', ')

  return {
    id: request.id,
    memoNumber: request.memo_number ?? '-',

    // Nama pengajuan diambil dari nama barang
    name: itemNames || '-',

    rawStatus: request.status,
    status: status.label,
    statusClass: status.class,

    // Informasi pengajuan
    unitKerja: unitKerja || '-',
    recipientName: request.recipient_name ?? '-',
    senderName: request.sender_name ?? '-',
    requesterName:
      request.requester?.full_name ??
      request.requester?.name ??
      '-',

    requestDate: request.request_date ?? null,

    // Perihal masuk ke deskripsi
    description: request.subject ?? '-',
    notes: request.notes ?? '-',

    quantity,
    harga: totalPrice,

    items: items.map(item => ({
      id: item.id,
      name: item.item_name ?? '-',
      quantity: Number(item.quantity ?? 0),
      unit: item.unit_name ?? 'Unit',
      price: Number(item.requested_amount ?? 0)
    }))
  }
}


// ========================================
// AMBIL DATA DARI DATABASE
// ========================================

async function fetchPimpinanAssets() {
  loading.value = true
  errorMessage.value = ''

  try {
    const response = await api.get('/asset-requests')

    if (response.data.success) {
      pimpinanAssets.value = (response.data.data ?? [])
        .map(mapAssetRequest)
        .filter(asset => asset.rawStatus !== 'draft')
    } else {
      errorMessage.value =
        response.data.message || 'Gagal mengambil data pengajuan.'
    }
  } catch (error) {
    console.error('Fetch pengajuan error:', error)

    errorMessage.value =
      error.response?.data?.message ||
      'Tidak dapat mengambil data pengajuan.'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchPimpinanAssets()
})

// ========================================
// PENCARIAN
// ========================================

const filteredPimpinanAssets = computed(() => {
  const query = pimpinanSearch.value.trim().toLowerCase()

  if (!query) return pimpinanAssets.value

  return pimpinanAssets.value.filter(asset => {
    return [
  asset.memoNumber,
  asset.name,
  asset.unitKerja,
  asset.recipientName,
  asset.requesterName,
  asset.senderName,
  asset.description,
  asset.notes
]
  .join(' ')
  .toLowerCase()
  .includes(query)
  })
})

// ========================================
// FORMAT HARGA
// ========================================

function formatPrice(value) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(Number(value || 0))
}


function formatRequestDate(value) {
  if (!value) return '-'

  const date = new Date(value)

  if (Number.isNaN(date.getTime())) return '-'

  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'long',
    year: 'numeric'
  })
}

// ========================================
// DETAIL PENGAJUAN
// ========================================

function viewPimpinanDetail(asset) {
  selectedPimpinanAsset.value = asset
}

// ========================================
// PERSETUJUAN
// ========================================

function approvePimpinanAsset(asset) {
  pimpinanAssetToApprove.value = asset
}

async function confirmPimpinanApprove() {
  const asset = pimpinanAssetToApprove.value

  if (!asset) return

  try {
    const response = await api.patch(
      `/asset-requests/${asset.id}/approve`,
      { note: '' }
    )

    if (response.data.success) {
      alert('Pengajuan berhasil disetujui.')

      pimpinanAssetToApprove.value = null

      await fetchPimpinanAssets()
    }
  } catch (error) {
    console.error('Approve error:', error)

    alert(
      error.response?.data?.message ||
      'Gagal menyetujui pengajuan.'
    )
  }
}

function cancelPimpinanApprove() {
  pimpinanAssetToApprove.value = null
}

// ========================================
// PENOLAKAN
// ========================================

function rejectPimpinanAsset(asset) {
  pimpinanAssetToReject.value = asset
  rejectionNote.value = ''
}

async function confirmPimpinanReject() {
  const asset = pimpinanAssetToReject.value

  if (!asset || !rejectionNote.value.trim()) {
    alert('Alasan penolakan wajib diisi.')
    return
  }

  rejectLoading.value = true

  try {
    const response = await api.patch(
      `/asset-requests/${asset.id}/reject`,
      {
        note: rejectionNote.value.trim()
      }
    )

    if (response.data.success) {
      alert('Pengajuan berhasil ditolak.')

      pimpinanAssetToReject.value = null
      rejectionNote.value = ''

      await fetchPimpinanAssets()
    }
  } catch (error) {
    console.error('Reject error:', error)

    alert(
      error.response?.data?.message ||
      'Gagal menolak pengajuan.'
    )
  } finally {
    rejectLoading.value = false
  }
}

function cancelPimpinanReject() {
  pimpinanAssetToReject.value = null
  rejectionNote.value = ''
}
</script>


<style scoped>
.pimpinan-page {
  min-height: 100vh;
  background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
}

.pimpinan-shell {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 260px;
  background: linear-gradient(180deg, #0b1320 0%, #111b2c 100%);
  color: #fff;
  padding: 24px 18px;
  display: flex;
  flex-direction: column;
  gap: 20px;
  font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  box-shadow: inset -1px 0 0 rgba(255, 255, 255, 0.06);
}

.sidebar-brand {
  display: flex;
  align-items: center;
  gap: 12px;
  padding-bottom: 8px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.brand-icon {
  width: 42px;
  height: 42px;
  border-radius: 9999px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  font-weight: 700;
  color: #ffffff;
  box-shadow: 0 10px 16px rgba(56, 189, 248, 0.16);
  letter-spacing: 0.02em;
}

.sidebar-nav {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.nav-item {
  border: none;
  background: transparent;
  color: #cbd5e1;
  padding: 12px 10px;
  border-radius: 10px;
  text-align: left;
  display: flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
}

.nav-item:hover,
.nav-item.active {
  background: rgba(255, 255, 255, 0.12);
  color: #fff;
}

.logout-item {
    margin-top: 10px;
    color: #fca5a5;
}

.logout-item:hover {
    background: rgba(220, 38, 38, 0.15);
    color: #fff;
}

.nav-icon {
  width: 20px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.nav-icon svg {
  display: block;
}

.main-content {
  flex: 1;
  padding: 0 8px 24px;
}

.card {
  border-radius: 14px;
}

.pimpinan-search-box {
  display: flex;
  align-items: center;
  gap: 8px;
  border: 1px solid #dee2e6;
  border-radius: 10px;
  padding: 10px 14px;
  color: #6c757d;
}

.pimpinan-search-box input {
  border: none;
  outline: none;
  flex: 1;
  font-size: 14px;
  background: transparent;
}

.pimpinan-info-row {
  display: flex;
  justify-content: space-between;
  padding: 4px 0;
  font-size: 14px;
}

.pimpinan-actions {
  border-top: 1px solid #f1f3f5;
}

.pimpinan-link-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  border: none;
  background: transparent;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  padding: 4px 2px;
}

.pimpinan-link-btn:hover {
  text-decoration: underline;
}

.asset-modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  z-index: 1050;
}

.asset-modal-card {
  width: 100%;
  max-width: 560px;
  background: #fff;
  border-radius: 16px;
  padding: 24px;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.2);
}

.asset-modal-card-sm {
  max-width: 420px;
}

.btn-equal {
  min-width: 92px;
}

@media (max-width: 768px) {
  .pimpinan-shell {
    flex-direction: column;
  }

  .sidebar {
    width: 100%;
    border-radius: 0 0 20px 20px;
  }

  .main-content {
    padding: 8px 8px 24px;
  }
}
</style>