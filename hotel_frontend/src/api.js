// Semua pemanggilan ke back end PHP ada di sini.
async function req(path, { method = 'GET', body } = {}) {
  const res = await fetch('/api' + path, {
    method,
    credentials: 'include',
    headers: body && !(body instanceof FormData) ? { 'Content-Type': 'application/json' } : undefined,
    body: body instanceof FormData ? body : body ? JSON.stringify(body) : undefined,
  })
  let json
  try { json = await res.json() } catch {
    const e = new Error(`Respons server tidak valid (HTTP ${res.status}). Cek apakah Apache menyala dan path BACKEND benar.`)
    e.status = res.status
    throw e
  }
  if (!res.ok || json.status !== 'success') {
    const e = new Error(json.message || 'Terjadi kesalahan.')
    e.status = res.status
    throw e
  }
  return json
}

export const api = {
  locations: () => req('/locations.php').then(r => r.data),
  hotels: (lokasiId) => req('/hotel.php' + (lokasiId ? `?lokasi_id=${lokasiId}` : '')).then(r => r.data),
  rooms: (hotelId, cekIn, cekOut) => req(`/kamar.php?hotel_id=${hotelId}&cek_in=${cekIn}&cek_out=${cekOut}`).then(r => r.data),
  login: (email, sandi) => req('/login.php', { method: 'POST', body: { email, sandi } }).then(r => r.data),
  register: (b) => req('/register.php', { method: 'POST', body: b }).then(r => r.message),
  me: () => req('/me.php').then(r => r.data),
  logout: () => req('/logout.php', { method: 'POST' }),
  book: (b) => req('/bookings.php', { method: 'POST', body: b }).then(r => r.data),
  orders: () => req('/bookings.php').then(r => r.data),
  cancel: (id) => req('/bookings.php', { method: 'PUT', body: { id, action: 'cancel' } }),

  roomsAll: (hotelId) => req(`/kamar.php?hotel_id=${hotelId}`).then(r => r.data),
  saveHotel: (h) => req('/hotel.php', { method: h.id ? 'PUT' : 'POST', body: h }),
  deleteHotel: (id) => req(`/hotel.php?id=${id}`, { method: 'DELETE' }),
  saveRoom: (k) => req('/kamar.php', { method: k.id ? 'PUT' : 'POST', body: k }),
  deleteRoom: (id) => req(`/kamar.php?id=${id}`, { method: 'DELETE' }),
  allOrders: () => req('/bookings.php?all=1').then(r => r.data),
  setStatus: (id, status_pembayaran) => req('/bookings.php', { method: 'PUT', body: { id, status_pembayaran } }),
  upload: (file) => { const fd = new FormData(); fd.append('foto', file); return req('/uploads.php', { method: 'POST', body: fd }).then(r => r.data.foto) },
}
