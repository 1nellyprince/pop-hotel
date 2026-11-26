<script setup>
import { computed, onMounted, ref } from 'vue'

const bookings = ref([])
const loading = ref(false)
const error = ref('')
const searchQuery = ref('')
const statusFilter = ref('all')

const stats = computed(() => ({
  bookings: bookings.value.length,
  pending: bookings.value.filter((booking) => booking.status === 'pending').length,
  confirmed: bookings.value.filter((booking) => booking.status === 'confirmed').length,
  guests: bookings.value.reduce((total, booking) => total + Number(booking.guests || 0), 0)
}))

const filteredBookings = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()

  return bookings.value.filter((booking) => {
    const matchesStatus = statusFilter.value === 'all' || booking.status === statusFilter.value
    const searchableText = [
      booking.guest_name,
      booking.email,
      booking.room_name,
      booking.room_id
    ].join(' ').toLowerCase()

    return matchesStatus && searchableText.includes(query)
  })
})

const currentDate = new Intl.DateTimeFormat('en', {
  weekday: 'long',
  month: 'long',
  day: 'numeric',
  year: 'numeric'
}).format(new Date())

async function loadBookings() {
  loading.value = true
  error.value = ''

  try {
    const response = await fetch(
      'http://localhost/Pop_hotel/backend/api/admin-bookings.php'
    )

    if (!response.ok) throw new Error(`Request failed with status ${response.status}`)

    const data = await response.json()
    if (!Array.isArray(data)) throw new Error('The bookings response was not a list')

    bookings.value = data
  } catch {
    error.value = 'We could not load reservations. Check the backend connection and try again.'
  } finally {
    loading.value = false
  }
}

function formatDate(value) {
  if (!value) return '—'

  const date = new Date(`${value}T12:00:00`)
  if (Number.isNaN(date.getTime())) return value

  return new Intl.DateTimeFormat('en', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  }).format(date)
}

function statusClass(status) {
  const normalized = ['pending', 'confirmed', 'cancelled'].includes(status)
    ? status
    : 'pending'

  return `status-pill--${normalized}`
}

onMounted(loadBookings)
</script>

<template>
  <div class="admin-shell">
    <aside class="sidebar">
      <a class="brand" href="#overview" aria-label="Pop Hotel dashboard">
        <span class="brand-mark">P</span>
        <span class="brand-name">POP<span>HOTEL</span></span>
      </a>

      <p class="sidebar-label">WORKSPACE</p>
      <nav class="sidebar-nav" aria-label="Admin navigation">
        <a class="nav-link nav-link--active" href="#overview">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5" />
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.5" />
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.5" />
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.5" />
          </svg>
          Overview
        </a>
        <a class="nav-link" href="#reservations">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3.5" y="5" width="17" height="15.5" rx="2" />
            <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h3M8 16h6" />
          </svg>
          Reservations
          <span class="nav-count">{{ bookings.length }}</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="sidebar-footer-icon" aria-hidden="true">?</div>
        <div>
          <strong>Need a hand?</strong>
          <span>Your hotel, in good hands.</span>
        </div>
      </div>
    </aside>

    <div class="main-panel" id="overview">
      <header class="topbar">
        <span class="topbar-context">Hotel management <span>/</span> Overview</span>
        <div class="topbar-actions">
          <a class="site-link" href="?view=site">
            View hotel site
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M14 4h6v6M20 4l-9 9" />
              <path d="M18 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5" />
            </svg>
          </a>
          <div class="account">
            <div class="account-copy">
              <strong>Administrator</strong>
              <span>Hotel manager</span>
            </div>
            <div class="avatar" aria-label="Administrator">A</div>
          </div>
        </div>
      </header>

      <main class="content">
        <section class="welcome-row">
          <div>
            <p class="eyebrow">YOUR PROPERTY AT A GLANCE</p>
            <h1>Good day, Admin<span>.</span></h1>
            <p class="welcome-subtitle">{{ currentDate }} <span class="date-divider">·</span> Here’s what’s happening at your hotel.</p>
          </div>
          <button class="refresh-button" type="button" :disabled="loading" @click="loadBookings">
            <svg :class="{ 'is-spinning': loading }" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M20 7v5h-5M4.6 9a7.5 7.5 0 0 1 12.7-2L20 12M4 17v-5h5m10.4 3a7.5 7.5 0 0 1-12.7 2L4 12" />
            </svg>
            {{ loading ? 'Refreshing' : 'Refresh data' }}
          </button>
        </section>

        <section class="stats-grid" aria-label="Reservation statistics">
          <article class="stat-card">
            <div class="stat-icon stat-icon--gold">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="3.5" y="5" width="17" height="15.5" rx="2" />
                <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h3M8 16h6" />
              </svg>
            </div>
            <div class="stat-copy">
              <span>Total reservations</span>
              <strong>{{ stats.bookings }}</strong>
              <small>All time</small>
            </div>
          </article>
          <article class="stat-card">
            <div class="stat-icon stat-icon--amber">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="8.5" />
                <path d="M12 7v5l3 2" />
              </svg>
            </div>
            <div class="stat-copy">
              <span>Awaiting approval</span>
              <strong>{{ stats.pending }}</strong>
              <small>Pending reservations</small>
            </div>
          </article>
          <article class="stat-card">
            <div class="stat-icon stat-icon--green">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m5 12.5 4.5 4.5L19 7.5" />
                <circle cx="12" cy="12" r="9" />
              </svg>
            </div>
            <div class="stat-copy">
              <span>Confirmed</span>
              <strong>{{ stats.confirmed }}</strong>
              <small>Ready for arrival</small>
            </div>
          </article>
          <article class="stat-card">
            <div class="stat-icon stat-icon--blue">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="9" cy="8" r="3.5" />
                <path d="M2.5 20v-1.5a6.5 6.5 0 0 1 13 0V20zM16 5a3.5 3.5 0 0 1 0 6.8M18 14a5 5 0 0 1 3.5 4.8V20h-3" />
              </svg>
            </div>
            <div class="stat-copy">
              <span>Guests expected</span>
              <strong>{{ stats.guests }}</strong>
              <small>Across all reservations</small>
            </div>
          </article>
        </section>

        <section class="reservations-card" id="reservations">
          <div class="card-heading">
            <div>
              <p class="eyebrow">GUEST MANAGEMENT</p>
              <h2>Recent reservations</h2>
              <p class="card-subtitle">Keep track of your guests and upcoming stays.</p>
            </div>
            <span class="record-count">{{ filteredBookings.length }} records</span>
          </div>

          <div v-if="error" class="error-banner" role="alert">
            <span>{{ error }}</span>
            <button type="button" @click="loadBookings">Try again</button>
          </div>

          <div class="table-toolbar">
            <label class="search-field">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="10.8" cy="10.8" r="6.8" />
                <path d="m16 16 4.5 4.5" />
              </svg>
              <input v-model="searchQuery" type="search" placeholder="Search guests or rooms" aria-label="Search reservations">
            </label>
            <label class="filter-field">
              <span>Status</span>
              <select v-model="statusFilter" aria-label="Filter by reservation status">
                <option value="all">All statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </label>
          </div>

          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th scope="col">GUEST</th>
                  <th scope="col">ROOM</th>
                  <th scope="col">STAY</th>
                  <th scope="col">GUESTS</th>
                  <th scope="col">STATUS</th>
                </tr>
              </thead>
              <tbody v-if="filteredBookings.length">
                <tr v-for="booking in filteredBookings" :key="booking.id">
                  <td>
                    <div class="guest-cell">
                      <span class="guest-avatar">{{ (booking.guest_name || '?').charAt(0).toUpperCase() }}</span>
                      <span class="guest-details">
                        <strong>{{ booking.guest_name || 'Guest' }}</strong>
                        <span>{{ booking.email || '—' }}</span>
                      </span>
                    </div>
                  </td>
                  <td>
                    <span class="room-name">{{ booking.room_name || `Room ${booking.room_id || ''}` }}</span>
                  </td>
                  <td>
                    <span class="stay-dates">{{ formatDate(booking.check_in) }}</span>
                    <span class="stay-separator">to</span>
                    <span class="stay-dates">{{ formatDate(booking.check_out) }}</span>
                  </td>
                  <td>{{ booking.guests || 1 }} {{ booking.guests === 1 ? 'guest' : 'guests' }}</td>
                  <td>
                    <span class="status-pill" :class="statusClass(booking.status)">
                      <span class="status-dot"></span>
                      {{ booking.status || 'pending' }}
                    </span>
                  </td>
                </tr>
              </tbody>
              <tbody v-else>
                <tr>
                  <td class="empty-cell" colspan="5">
                    <div class="empty-state">
                      <div class="empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                          <rect x="3.5" y="5" width="17" height="15.5" rx="2" />
                          <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h3M8 16h6" />
                        </svg>
                      </div>
                      <strong>{{ loading ? 'Loading reservations' : 'No reservations to show' }}</strong>
                      <span>{{ searchQuery || statusFilter !== 'all' ? 'Try adjusting your search or filters.' : 'New guest reservations will appear here.' }}</span>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="table-footer">
            <span>Showing {{ filteredBookings.length }} of {{ bookings.length }} reservations</span>
            <span class="secure-note">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="10" width="14" height="11" rx="2" />
                <path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" />
              </svg>
              Private hotel dashboard
            </span>
          </div>
        </section>
      </main>
    </div>
  </div>
</template>

<style scoped>
:global(*) {
  box-sizing: border-box;
}

:global(body) {
  margin: 0;
  min-width: 320px;
  background: #f5f6f4;
  color: #202820;
  font-family: Inter, "Segoe UI", Arial, sans-serif;
}

button,
input,
select {
  font: inherit;
}

.admin-shell {
  min-height: 100vh;
  background: #f5f6f4;
}

.sidebar {
  position: fixed;
  inset: 0 auto 0 0;
  z-index: 2;
  display: flex;
  width: 248px;
  flex-direction: column;
  padding: 28px 18px 22px;
  background: #173e35;
  color: #fff;
}

.brand {
  display: flex;
  align-items: center;
  gap: 11px;
  margin: 0 8px 55px;
  color: inherit;
  text-decoration: none;
}

.brand-mark {
  display: grid;
  width: 36px;
  height: 36px;
  place-items: center;
  border-radius: 11px;
  background: #d3a85e;
  color: #173e35;
  font-family: Georgia, serif;
  font-size: 23px;
  font-weight: 700;
}

.brand-name {
  font-size: 15px;
  font-weight: 800;
  letter-spacing: 1.7px;
}

.brand-name span {
  color: #d3a85e;
}

.sidebar-label {
  margin: 0 12px 12px;
  color: #a9beb7;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.5px;
}

.sidebar-nav {
  display: grid;
  gap: 7px;
}

.nav-link {
  display: flex;
  min-height: 45px;
  align-items: center;
  gap: 12px;
  padding: 0 12px;
  border-radius: 8px;
  color: #c4d2cc;
  font-size: 13px;
  text-decoration: none;
  transition: background 160ms ease, color 160ms ease;
}

.nav-link:hover,
.nav-link--active {
  background: #285447;
  color: #fff;
}

.nav-link--active {
  box-shadow: inset 3px 0 #d3a85e;
}

.nav-link svg,
.stat-icon svg,
.refresh-button svg,
.search-field svg,
.secure-note svg,
.empty-icon svg {
  width: 19px;
  height: 19px;
  flex: 0 0 auto;
  fill: none;
  stroke: currentColor;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke-width: 1.7;
}

.nav-count {
  display: grid;
  min-width: 22px;
  height: 22px;
  place-items: center;
  margin-left: auto;
  border-radius: 20px;
  background: #ffffff19;
  color: inherit;
  font-size: 11px;
}

.sidebar-footer {
  display: flex;
  align-items: center;
  gap: 11px;
  margin-top: auto;
  padding: 14px 12px;
  border: 1px solid #ffffff20;
  border-radius: 10px;
}

.sidebar-footer-icon {
  display: grid;
  width: 29px;
  height: 29px;
  flex: 0 0 auto;
  place-items: center;
  border-radius: 50%;
  background: #ffffff19;
  color: #e6c27f;
  font-size: 14px;
  font-weight: 700;
}

.sidebar-footer strong,
.sidebar-footer span {
  display: block;
}

.sidebar-footer strong {
  font-size: 11px;
}

.sidebar-footer span {
  margin-top: 4px;
  color: #bbcbc4;
  font-size: 10px;
}

.main-panel {
  min-height: 100vh;
  margin-left: 248px;
}

.topbar {
  display: flex;
  height: 72px;
  align-items: center;
  justify-content: space-between;
  padding: 0 42px;
  border-bottom: 1px solid #e8ebe7;
  background: #fff;
}

.topbar-context {
  color: #808981;
  font-size: 12px;
}

.topbar-context span {
  padding: 0 8px;
  color: #c3c9c3;
}

.topbar-actions {
  display: flex;
  align-items: center;
  gap: 20px;
}

.site-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: #526457;
  font-size: 11px;
  font-weight: 600;
  text-decoration: none;
}

.site-link:hover {
  color: #a27a38;
}

.site-link svg {
  width: 14px;
  height: 14px;
  fill: none;
  stroke: currentColor;
  stroke-linecap: round;
  stroke-linejoin: round;
  stroke-width: 1.7;
}

.account {
  display: flex;
  align-items: center;
  gap: 12px;
}

.account-copy {
  text-align: right;
}

.account-copy strong,
.account-copy span {
  display: block;
}

.account-copy strong {
  color: #2b352d;
  font-size: 12px;
}

.account-copy span {
  margin-top: 3px;
  color: #89918a;
  font-size: 10px;
}

.avatar {
  display: grid;
  width: 36px;
  height: 36px;
  place-items: center;
  border: 1px solid #eadcbd;
  border-radius: 50%;
  background: #f6efdf;
  color: #795d2d;
  font-size: 13px;
  font-weight: 700;
}

.content {
  width: min(1320px, 100%);
  margin: 0 auto;
  padding: 38px 42px 48px;
}

.welcome-row {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 20px;
  margin-bottom: 27px;
}

.eyebrow {
  margin: 0 0 9px;
  color: #a27a38;
  font-size: 10px;
  font-weight: 750;
  letter-spacing: 1.5px;
}

h1,
h2,
p {
  margin-top: 0;
}

.welcome-row h1 {
  margin-bottom: 8px;
  color: #1d2c22;
  font-family: Georgia, "Times New Roman", serif;
  font-size: clamp(29px, 3vw, 38px);
  font-weight: 500;
  letter-spacing: -0.8px;
}

.welcome-row h1 span {
  color: #bf9654;
}

.welcome-subtitle {
  margin: 0;
  color: #7d867f;
  font-size: 12px;
}

.date-divider {
  padding: 0 5px;
  color: #c4a36a;
}

.refresh-button {
  display: inline-flex;
  min-height: 40px;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 0 14px;
  border: 1px solid #dfe4de;
  border-radius: 7px;
  background: #fff;
  color: #394a3e;
  cursor: pointer;
  font-size: 11px;
  font-weight: 650;
  transition: border-color 160ms ease, background 160ms ease;
}

.refresh-button:hover:not(:disabled) {
  border-color: #b7c8bb;
  background: #fbfcfa;
}

.refresh-button:disabled {
  cursor: wait;
  opacity: 0.7;
}

.refresh-button svg {
  width: 16px;
  height: 16px;
}

.is-spinning {
  animation: spin 900ms linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 25px;
}

.stat-card {
  display: flex;
  min-height: 132px;
  align-items: flex-start;
  gap: 14px;
  padding: 20px 17px;
  border: 1px solid #e9ece8;
  border-radius: 10px;
  background: #fff;
  box-shadow: 0 3px 12px #25382708;
}

.stat-icon {
  display: grid;
  width: 38px;
  height: 38px;
  flex: 0 0 auto;
  place-items: center;
  border-radius: 9px;
}

.stat-icon--gold {
  background: #f6efdf;
  color: #a47d39;
}

.stat-icon--amber {
  background: #fff3e4;
  color: #c17d32;
}

.stat-icon--green {
  background: #e8f3ec;
  color: #49805e;
}

.stat-icon--blue {
  background: #eaf1f6;
  color: #567d99;
}

.stat-copy {
  min-width: 0;
}

.stat-copy span,
.stat-copy strong,
.stat-copy small {
  display: block;
}

.stat-copy span {
  overflow: hidden;
  margin: 2px 0 9px;
  color: #778078;
  font-size: 10px;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.stat-copy strong {
  color: #243127;
  font-size: 25px;
  font-weight: 650;
  line-height: 1;
}

.stat-copy small {
  margin-top: 8px;
  color: #a0a7a0;
  font-size: 10px;
}

.reservations-card {
  overflow: hidden;
  border: 1px solid #e8ebe7;
  border-radius: 10px;
  background: #fff;
  box-shadow: 0 3px 12px #25382708;
}

.card-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 24px 24px 20px;
}

.card-heading .eyebrow {
  margin-bottom: 7px;
}

.card-heading h2 {
  margin-bottom: 6px;
  color: #26342a;
  font-family: Georgia, "Times New Roman", serif;
  font-size: 21px;
  font-weight: 500;
}

.card-subtitle {
  margin: 0;
  color: #89918a;
  font-size: 11px;
}

.record-count {
  flex: 0 0 auto;
  padding: 6px 9px;
  border-radius: 20px;
  background: #f1f4f0;
  color: #68756b;
  font-size: 10px;
}

.error-banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  margin: 0 24px 16px;
  padding: 11px 13px;
  border: 1px solid #f0d7d2;
  border-radius: 7px;
  background: #fff8f6;
  color: #874c42;
  font-size: 11px;
}

.error-banner button {
  border: 0;
  background: transparent;
  color: #874c42;
  cursor: pointer;
  font-size: 11px;
  font-weight: 700;
  text-decoration: underline;
}

.table-toolbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  padding: 14px 24px;
  border-top: 1px solid #f0f2ef;
  border-bottom: 1px solid #edf0ec;
  background: #fcfdfc;
}

.search-field {
  display: flex;
  width: min(310px, 100%);
  height: 36px;
  align-items: center;
  gap: 8px;
  padding: 0 10px;
  border: 1px solid #e3e8e2;
  border-radius: 6px;
  background: #fff;
  color: #909a91;
}

.search-field svg {
  width: 15px;
  height: 15px;
}

.search-field input {
  width: 100%;
  min-width: 0;
  border: 0;
  outline: 0;
  background: transparent;
  color: #344137;
  font-size: 11px;
}

.search-field input::placeholder {
  color: #a4aca5;
}

.filter-field {
  display: flex;
  align-items: center;
  gap: 9px;
  color: #8a938b;
  font-size: 10px;
}

.filter-field select {
  height: 36px;
  min-width: 120px;
  padding: 0 25px 0 10px;
  border: 1px solid #e3e8e2;
  border-radius: 6px;
  outline-color: #9eb4a3;
  background: #fff;
  color: #445047;
  font-size: 11px;
}

.table-wrap {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
}

thead {
  background: #fff;
}

th {
  padding: 12px 16px;
  color: #89918a;
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 0.9px;
  white-space: nowrap;
}

th:first-child,
td:first-child {
  padding-left: 24px;
}

th:last-child,
td:last-child {
  padding-right: 24px;
}

td {
  padding: 14px 16px;
  border-top: 1px solid #f0f2ef;
  color: #606b62;
  font-size: 11px;
  white-space: nowrap;
}

tbody tr:hover:not(:has(.empty-state)) {
  background: #fcfdfb;
}

.guest-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.guest-avatar {
  display: grid;
  width: 32px;
  height: 32px;
  flex: 0 0 auto;
  place-items: center;
  border-radius: 50%;
  background: #edf2eb;
  color: #45634b;
  font-size: 11px;
  font-weight: 700;
}

.guest-details strong,
.guest-details span {
  display: block;
}

.guest-details strong {
  margin-bottom: 4px;
  color: #344037;
  font-size: 11px;
  font-weight: 650;
}

.guest-details span {
  color: #929a93;
  font-size: 10px;
}

.room-name {
  color: #465349;
  font-weight: 600;
}

.stay-dates {
  color: #58655b;
}

.stay-separator {
  padding: 0 5px;
  color: #a6aea7;
}

.status-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 8px;
  border-radius: 20px;
  font-size: 9px;
  font-weight: 650;
  text-transform: capitalize;
}

.status-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: currentColor;
}

.status-pill--pending {
  background: #fff3df;
  color: #a87525;
}

.status-pill--confirmed {
  background: #e8f3eb;
  color: #4a805a;
}

.status-pill--cancelled {
  background: #f8eaea;
  color: #a65c58;
}

.empty-cell {
  padding: 0 !important;
}

.empty-state {
  display: flex;
  min-height: 200px;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 8px;
  text-align: center;
  white-space: normal;
}

.empty-icon {
  display: grid;
  width: 42px;
  height: 42px;
  place-items: center;
  margin-bottom: 3px;
  border-radius: 12px;
  background: #f2f5f1;
  color: #7d9280;
}

.empty-icon svg {
  width: 20px;
  height: 20px;
}

.empty-state strong {
  color: #4b584e;
  font-size: 12px;
}

.empty-state span {
  color: #949c95;
  font-size: 10px;
}

.table-footer {
  display: flex;
  min-height: 47px;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 0 24px;
  border-top: 1px solid #edf0ec;
  color: #929a93;
  font-size: 10px;
}

.secure-note {
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

.secure-note svg {
  width: 13px;
  height: 13px;
  color: #809383;
}

@media (min-width: 1500px) {
  .content {
    padding-top: 48px;
  }

  .stat-card {
    min-height: 145px;
    padding: 23px 20px;
  }
}

@media (max-width: 1100px) {
  .sidebar {
    width: 218px;
  }

  .main-panel {
    margin-left: 218px;
  }

  .content {
    padding-right: 26px;
    padding-left: 26px;
  }

  .topbar {
    padding: 0 26px;
  }

  .stats-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 720px) {
  .sidebar {
    position: static;
    width: auto;
    min-height: auto;
    padding: 13px 18px;
  }

  .brand {
    margin: 0;
  }

  .sidebar-label,
  .sidebar-footer {
    display: none;
  }

  .sidebar-nav {
    display: flex;
    gap: 7px;
    margin-top: 13px;
  }

  .nav-link {
    min-height: 37px;
    padding: 0 10px;
    font-size: 11px;
  }

  .nav-link svg {
    width: 16px;
    height: 16px;
  }

  .main-panel {
    margin-left: 0;
  }

  .topbar {
    height: 58px;
    padding: 0 18px;
  }

  .topbar-context {
    font-size: 10px;
  }

  .topbar-actions {
    gap: 12px;
  }

  .site-link {
    font-size: 10px;
  }

  .account-copy {
    display: none;
  }

  .content {
    padding: 27px 18px 36px;
  }

  .welcome-row {
    align-items: flex-start;
  }

  .welcome-row h1 {
    font-size: 29px;
  }

  .welcome-subtitle {
    max-width: 260px;
    line-height: 1.6;
  }

  .refresh-button {
    min-height: 36px;
    gap: 5px;
    padding: 0 9px;
    font-size: 0;
  }

  .refresh-button svg {
    width: 17px;
    height: 17px;
  }

  .stats-grid {
    gap: 10px;
  }

  .stat-card {
    min-height: 115px;
    gap: 9px;
    padding: 13px 10px;
  }

  .stat-icon {
    width: 31px;
    height: 31px;
  }

  .stat-icon svg {
    width: 16px;
    height: 16px;
  }

  .stat-copy span {
    font-size: 9px;
  }

  .stat-copy strong {
    font-size: 22px;
  }

  .stat-copy small {
    font-size: 9px;
  }

  .card-heading {
    padding: 19px 16px 16px;
  }

  .table-toolbar {
    align-items: stretch;
    padding: 12px 16px;
  }

  .filter-field {
    gap: 5px;
  }

  .filter-field > span {
    display: none;
  }

  .filter-field select {
    min-width: 104px;
    padding-left: 7px;
  }

  .search-field {
    width: auto;
    flex: 1;
  }

  th:first-child,
  td:first-child {
    padding-left: 16px;
  }

  th:last-child,
  td:last-child {
    padding-right: 16px;
  }

  .table-footer {
    padding: 0 16px;
  }
}

@media (max-width: 420px) {
  .welcome-row {
    gap: 8px;
  }

  .welcome-row h1 {
    font-size: 25px;
  }

  .stats-grid {
    grid-template-columns: 1fr 1fr;
  }

  .stat-card {
    min-height: 108px;
  }

  .card-heading h2 {
    font-size: 18px;
  }

  .record-count {
    padding: 5px 7px;
    font-size: 9px;
  }

  .table-footer {
    align-items: flex-start;
    flex-direction: column;
    justify-content: center;
    gap: 5px;
    padding: 9px 16px;
  }
}
</style>
