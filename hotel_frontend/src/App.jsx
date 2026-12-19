import { useEffect, useState } from 'react'
import { api } from './api'
import { btn, btnSoft, linkBtn, wrap } from './lib/ui'
import Home from './pages/Home'
import Hotels from './pages/Hotels'
import Rooms from './pages/Rooms'
import Orders from './pages/Orders'
import Login from './pages/Login'
import Register from './pages/Register'
import Admin from './pages/Admin'

export default function App() {
  const [user, setUser] = useState(null)
  const [ready, setReady] = useState(false)
  const [page, setPage] = useState(() => {
  try { return JSON.parse(sessionStorage.getItem('page')) || { name: 'home' } } catch { return { name: 'home' } }
  })
  const go = (name, extra = {}) => {
    const p = { name, ...extra }
    sessionStorage.setItem('page', JSON.stringify(p))
    setPage(p)
    window.scrollTo(0, 0)
  }

  useEffect(() => { api.me().then(setUser).catch(() => setUser(null)).finally(() => setReady(true)) }, [])

  const expire = () => { setUser(null); go('login', { next: page, notice: 'Sesi berakhir. Silakan masuk lagi.' }) }
  const logout = async () => { try { await api.logout() } catch { /* sesi tetap dibersihkan di browser */ } setUser(null); go('home') }

  return (
    <>
      <header className="sticky top-0 z-10 flex h-16 items-center justify-between border-b border-slate-200 bg-white px-[clamp(1rem,4vw,3rem)]">
        <button className="text-2xl font-extrabold tracking-tight text-brand" onClick={() => go('home')}>
          TCariHotel
        </button>
        <nav className="flex items-center gap-2">
          {ready && (user ? (
            <>
              <button className={linkBtn + ' mr-2'} onClick={() => go('orders')}>Pesanan saya</button>
              {user.hak === 'admin' && <button className={linkBtn + ' mr-2'} onClick={() => go('admin')}>Admin</button>}
              <span className="hidden font-medium text-slate-500 md:inline">Halo, {user.nama}</span>
              <button className={btnSoft} onClick={logout}>Keluar</button>
            </>
          ) : (
            <>
              <button className={btnSoft} onClick={() => go('login')}>Masuk</button>
              <button className={btn} onClick={() => go('register')}>Daftar</button>
            </>
          ))}
        </nav>
      </header>
      <main>
        {page.name === 'home' && <Home go={go} />}
        {page.name === 'hotels' && <Hotels city={page.city} go={go} />}
        {page.name === 'rooms' && <Rooms hotel={page.hotel} city={page.city} user={user} go={go} onExpire={expire} />}
        {page.name === 'orders' && (ready && !user
          ? <Login next={{ name: 'orders' }} notice="Masuk dulu untuk melihat pesanan." setUser={setUser} go={go} />
          : user && <Orders notice={page.notice} onExpire={expire} />)}
        {page.name === 'admin' && ready && (user?.hak === 'admin' ? <Admin /> : <p className={wrap}>Halaman ini khusus admin. Masuk dengan akun admin.</p>)}
        {page.name === 'login' && <Login next={page.next} notice={page.notice} setUser={setUser} go={go} />}
        {page.name === 'register' && <Register next={page.next} go={go} />}
      </main>
    </>
  )
}
