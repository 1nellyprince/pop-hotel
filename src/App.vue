<script setup>
import { ref } from 'vue'
import Admin from './views/Admin.vue'

const isAdminDashboard = new URLSearchParams(window.location.search).get('view') === 'admin'

const menuOpen = ref(false)
const rooms = [
  {
    name: 'Standard Room',
    price: 50,
    image: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900'
  },
  {
    name: 'Deluxe Room',
    price: 85,
    image: 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=900'
  },
  {
    name: 'Luxury Suite',
    price: 120,
    image: 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=900'
  }
]

const booking = ref({
  guest_name: '',
  email: '',
  phone: '',
  room_id: 1,
  check_in: '',
  check_out: '',
  guests: 1
})

const bookingMessage = ref('')

async function submitBooking() {
  bookingMessage.value = 'Submitting...'

  try {
    const response = await fetch(
      'http://localhost/Pop_hotel/backend/api/booking.php',
      {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(booking.value)
      }
    )

    const result = await response.json()

    bookingMessage.value = result.message || result.error

  } catch (error) {
    bookingMessage.value = 'Connection error. Try again later.'
  }
}

</script>


<template>
  <Admin v-if="isAdminDashboard" />
  <div v-else>
    <header class="navbar">
      <a class="brand" href="#home" aria-label="Pop Hotel home">
        <span class="brand-mark">P</span>
        <span class="brand-name">POP<span>HOTEL</span></span>
      </a>
      <nav :class="{ open: menuOpen }">
        <a href="#home" @click="menuOpen=false">Home</a>
        <a href="#rooms" @click="menuOpen=false">Rooms</a>
        <a href="#about" @click="menuOpen=false">About</a>
        <a href="#contact" @click="menuOpen=false">Contact</a>
        <a class="admin-dashboard-link" href="?view=admin" @click="menuOpen=false">Admin Dashboard</a>
      </nav>
      <a class="nav-btn" href="#booking">Book a stay</a>
      <button
        class="menu-btn"
        type="button"
        :aria-expanded="menuOpen"
        aria-label="Toggle navigation menu"
        @click="menuOpen=!menuOpen"
      >☰</button>
    </header>

    <section class="hero" id="home">
      <div class="hero-content">
        <p class="tag">WELCOME TO POP HOTEL</p>
        <h1>Experience Luxury.<br />Feel at Home.</h1>
        <p>Discover comfort, elegance and unforgettable hospitality.</p>
        <a href="#rooms" class="main-btn">Explore Rooms →</a>
      </div>
    </section>

    <section class="intro" id="about">
      <p class="tag">WELCOME TO OUR HOTEL</p>
      <h2>Your Perfect Stay Starts Here</h2>
      <p>Enjoy beautiful rooms, excellent services and unforgettable moments at Pop Hotel.</p>
    </section>

    <section class="rooms" id="rooms">
      <div class="section-title">
        <p class="tag">OUR ACCOMMODATION</p>
        <h2>Explore Our Rooms</h2>
      </div>

      <div class="room-grid">
        <article class="room-card" v-for="room in rooms" :key="room.name">
          <img :src="room.image" :alt="room.name">
          <div class="room-info">
            <h3>{{ room.name }}</h3>
            <p>Comfortable room with premium facilities.</p>
            <div class="room-bottom">
              <strong>${{ room.price }} / night</strong>
              <a href="#booking">Book →</a>
            </div>
          </div>
        </article>
      </div>
    </section>
      
<section class="booking" id="booking">
  <p class="tag">RESERVE YOUR STAY</p>
  <h2>Book Your Room</h2>

  <form @submit.prevent="submitBooking" class="booking-form">

    <input v-model="booking.guest_name"
      placeholder="Full Name" required>

    <input v-model="booking.email"
      type="email" placeholder="Email" required>

    <input v-model="booking.phone"
      placeholder="Phone Number">

    <select v-model="booking.room_id">
      <option :value="1">Standard Room - $50</option>
      <option :value="2">Deluxe Room - $85</option>
      <option :value="3">Luxury Suite - $120</option>
    </select>

    <label>Check In</label>
    <input v-model="booking.check_in"
      type="date" required>

    <label>Check Out</label>
    <input v-model="booking.check_out"
      type="date" required>

    <input v-model.number="booking.guests"
      type="number" min="1" placeholder="Guests">

    <button type="submit" class="main-btn">
      Submit Booking
    </button>

    <p>{{ bookingMessage }}</p>

  </form>

    </section>

    <footer id="contact">
      <h2>POP<span>HOTEL.</span></h2>
      <p>Comfort • Luxury • Hospitality</p>
      <p>© 2026 Pop Hotel. All rights reserved.</p>
    </footer>
  </div>
</template>

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body { font-family: Arial, sans-serif; color: #222; }
.navbar {
  min-height: 78px; display: flex; align-items: center;
  justify-content: space-between; gap: 30px; padding: 0 7%;
  background: #ffffffed; position: sticky; top: 0; z-index: 10;
  border-bottom: 1px solid #e8ebe7;
  box-shadow: 0 4px 18px #173e350a;
  backdrop-filter: blur(12px);
}
.brand {
  display: inline-flex; flex: 0 0 auto; align-items: center; gap: 10px;
  color: #173e35; text-decoration: none;
}
.brand-mark {
  display: grid; width: 36px; height: 36px; place-items: center;
  border-radius: 11px; background: #173e35; color: #e2bd78;
  font-family: Georgia, serif; font-size: 22px; font-weight: bold;
}
.brand-name { font-size: 14px; font-weight: 800; letter-spacing: 1.5px; }
.brand-name span, footer span { color: #c69b55; }
nav { display: flex; align-items: center; gap: clamp(14px, 2vw, 27px); }
nav a {
  color: #49534b; font-size: 12px; font-weight: 600;
  text-decoration: none; transition: color 160ms ease;
}
nav a:hover { color: #a47d39; }
.admin-dashboard-link {
  padding: 10px 12px; border: 1px solid #dfe6df; border-radius: 6px;
  color: #173e35;
}
.admin-dashboard-link:hover { border-color: #b7c8bb; background: #f7faf7; }
.nav-btn, .main-btn {
  background: #c69b55; color: white; padding: 14px 25px;
  text-decoration: none; display: inline-block; border-radius: 5px;
  font-size: 12px; font-weight: 700; white-space: nowrap;
  transition: background 160ms ease, transform 160ms ease;
}
.nav-btn:hover, .main-btn:hover { background: #ae8849; transform: translateY(-1px); }
.menu-btn {
  display: none; border: 0; background: transparent; color: #173e35;
  cursor: pointer; font-size: 25px;
}
.hero {
  min-height: 570px; display: flex; align-items: center;
  padding: 70px 10%; color: white;
  background: linear-gradient(90deg, #102d27dd, #102d2733),
  url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1800') center/cover;
}
.hero-content { max-width: 600px; }
.tag { color: #c69b55; letter-spacing: 3px; font-size: 12px; font-weight: bold; }
.hero h1 { font-size: clamp(40px, 6vw, 68px); margin: 22px 0; line-height: 1.15; }
.hero-content > p:not(.tag) { margin-bottom: 30px; line-height: 1.8; }
.intro, .section-title { text-align: center; padding: 75px 20px 35px; }
.intro h2, .section-title h2, .booking h2 {
  font-size: 35px; margin: 18px 0;
}
.intro > p:last-child { color: #777; line-height: 1.8; }
.rooms { padding: 20px 8% 85px; background: #faf9f6; }
.room-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-top: 35px; }
.room-card { background: white; box-shadow: 0 5px 25px #0000000d; }
.room-card img { width: 100%; height: 230px; object-fit: cover; }
.room-info { padding: 23px; }
.room-info h3 { margin-bottom: 12px; }
.room-info p { color: #777; font-size: 14px; line-height: 1.7; }
.room-bottom { display: flex; justify-content: space-between; margin-top: 22px; }
.room-bottom strong { color: #b88b45; }
.room-bottom a { color: #173e35; text-decoration: none; }
.booking { background: #173e35; color: white; text-align: center; padding: 75px 20px; }
footer { text-align: center; padding: 40px 20px; line-height: 2; }
footer p { color: #777; font-size: 13px; }
@media(max-width: 768px) {
  .navbar { min-height: 68px; gap: 12px; padding: 0 5%; }
  nav {
    display: none; position: absolute; top: 68px; left: 0; width: 100%;
    align-items: stretch; gap: 0; padding: 10px 5% 18px;
    border-bottom: 1px solid #e8ebe7; background: white;
    box-shadow: 0 10px 18px #173e3512; flex-direction: column;
  }
  nav.open { display: flex; }
  nav a { padding: 12px 4px; }
  .admin-dashboard-link { margin-top: 5px; padding: 11px 12px; text-align: center; }
  .menu-btn { display: block; }
  .nav-btn { display: none; }
  .room-grid { grid-template-columns: 1fr; }
  .hero { min-height: 500px; padding: 50px 7%; }
}
</style>
