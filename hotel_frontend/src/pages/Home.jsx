import { useEffect, useState } from 'react'
import { api } from '../api'
import { useLoad } from '../lib/useLoad'
import { btn, card, input, lbl } from '../lib/ui'

const SLIDES = 
  ['/image/aston_jakarta.jpg', 
  '/image/alana_surabaya.jpg', 
  '/image/ciputraworld_surabaya.jpg', 
  '/image/doubletree_jakarta.jpg', 
  '/image/elhotel_jakarta.jpg', 
  '/image/grandmercure_yogyakarta.jpg', 
  '/image/grandswiss_surabaya.jpg', 
  '/image/royalmalioboro_yogyakarta.jpg', 
  '/image/swissbelboutique_yogyakarta.jpg']

function HeroSlides() {
  const [i, setI] = useState(0)

  useEffect(() => {
    const t = setInterval(() => setI(n => (n + 1) % SLIDES.length), 5000) 
    return () => clearInterval(t)
  }, [])

  return (
    <>
      <div className="absolute inset-0 -z-10" aria-hidden="true">
        {SLIDES.map((src, n) => (
          <img key={src} src={src} alt=""
            className={'absolute inset-0 h-full w-full object-cover transition-opacity duration-1000 motion-reduce:transition-none ' + (n === i ? 'opacity-100' : 'opacity-0')} />
        ))}
        <div className="absolute inset-0 bg-slate-900/55" /> {/* lapisan gelap agar teks putih tetap terbaca */}
      </div>
      <div className="absolute bottom-6 left-1/2 flex -translate-x-1/2 gap-2">
        {SLIDES.map((_, n) => (
          <button key={n} type="button" onClick={() => setI(n)} aria-label={`Foto ${n + 1}`} aria-current={n === i}
            className={'size-3 rounded-full ' + (n === i ? 'bg-white' : 'bg-white/50 hover:bg-white/80')} />
        ))}
      </div>
    </>
  )
}
export default function Home({ go }) {
  const s = useLoad(api.locations, [])
  const [id, setId] = useState('')
  const cities = s.data || []
  const city = cities.find(c => String(c.id) === String(id))
  return (
    <section className="relative isolate overflow-hidden bg-navy grid min-h-[calc(100vh-4rem)] items-center gap-8 px-[clamp(1rem,6vw,5rem)] py-12 text-white lg:grid-cols-[1.2fr_1fr]">  
      <HeroSlides />
      <div>
        <h1 className="max-w-[15em] text-4xl leading-tight font-extrabold tracking-tight sm:text-8xl">Satu website,</h1>
        <h1 className="max-w-[15em] text-4xl leading-tight font-extrabold tracking-tight sm:text-7xl">banyak hotel.</h1>
        <p className="mt-4 max-w-md text-lg text-blue-100">TCariHotel solusi dari segala pemesanan hotel.</p>
      </div>
      <form className={`${card} grid gap-4 text-slate-900 shadow-2xl`} onSubmit={e => { e.preventDefault(); city && go('hotels', { city }) }}>
        <h2 className="text-xl font-bold">Mau menginap di mana?</h2>
        {s.error && <p className="font-semibold text-red-700">{s.error}</p>}
        <label className={lbl}>Kota
          <select className={input} value={id} onChange={e => setId(e.target.value)} disabled={s.loading}>
            <option value="">{s.loading ? 'Memuat kota...' : 'Pilih kota'}</option>
            {cities.map(c => <option key={c.id} value={c.id}>{c.nama_kota}</option>)}
          </select>
        </label>
        <button className={btn + ' w-full py-3.5'} disabled={!city}>Ayo cari</button>
      </form>
    </section>
  )
}
