import { useEffect, useState } from 'react'
import { api } from '../api'
import { btn, btnSoft, card, input, lbl } from '../lib/ui'


const SLIDES = [
  '/image/aston_jakarta.jpg',
  '/image/alana_surabaya.jpg',
  '/image/ciputraworld_surabaya.jpg',
  '/image/doubletree_jakarta.jpg',
  '/image/elhotel_jakarta.jng',
  '/image/grandmercure_yogyakarta.jpg',
  '/image/grandswiss_surabaya.jpg',
  '/image/royalmalioboro_yogyakarta.jpg',
  '/image/swissbelboutique_yogyakarta.jpg',
]


export default function Register({ next, go }) {
  const [form, setForm] = useState({
    nama: '',
    email: '',
    nomor_telp: '',
    sandi: '',
  })
  const [err, setErr] = useState('')
  const [loading, setLoading] = useState(false)
  const [slide, setSlide] = useState(0)

  useEffect(() => {
    const t = setInterval(() => setSlide(n => (n + 1) % SLIDES.length), 5000)
    return () => clearInterval(t)
  }, [])

  const set = (key) => (e) => setForm((f) => ({ ...f, [key]: e.target.value }))

  const submit = async (e) => {
    e.preventDefault()
    setErr('')
    if (form.sandi.length < 6) {
      setErr('Sandi minimal 6 karakter.')
      return
    }
    setLoading(true)
    try {
      await api.register({
        nama: form.nama.trim(),
        email: form.email.trim(),
        nomor_telp: form.nomor_telp.trim(),
        sandi: form.sandi,
      })
      go('login', {
        next,
        notice: 'Registrasi berhasil! Silakan masuk dengan akun baru Anda.',
      })
    } catch (e) {
      setErr(e.message || 'Registrasi gagal.')
    } finally {
      setLoading(false)
    }
  }

  return (
    <section className="relative isolate grid min-h-[calc(100vh-4rem)] place-items-center overflow-hidden px-4 py-12 text-white">
      <div className="absolute inset-0 -z-10" aria-hidden="true">
        {SLIDES.map((src, n) => (
          <img
            key={src}
            src={src}
            alt=""
            className={
              'absolute inset-0 h-full w-full object-cover transition-opacity duration-1000 motion-reduce:transition-none ' +
              (n === slide ? 'opacity-100' : 'opacity-0')
            }
          />
        ))}
        <div className="absolute inset-0 bg-slate-900/60" />
      </div>

      <div className="absolute bottom-6 left-1/2 flex -translate-x-1/2 gap-2">
        {SLIDES.map((_, n) => (
          <button
            key={n}
            type="button"
            onClick={() => setSlide(n)}
            aria-label={`Foto ${n + 1}`}
            aria-current={n === slide}
            className={
              'size-3 rounded-full ' +
              (n === slide ? 'bg-white' : 'bg-white/50 hover:bg-white/80')
            }
          />
        ))}
      </div>

      <form
        onSubmit={submit}
        className={`${card} grid w-full max-w-md gap-4 text-slate-900 shadow-2xl`}
      >
        <div>
          <h1 className="text-2xl font-extrabold tracking-tight">Daftar</h1>
          <p className="mt-1 text-sm text-slate-500">
            Buat akun untuk mulai memesan kamar hotel.
          </p>
        </div>

        {err && (
          <p className="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700">
            {err}
          </p>
        )}

        <label className={lbl}>
          Nama lengkap
          <input
            type="text"
            className={input}
            value={form.nama}
            onChange={set('nama')}
            placeholder="Nama Anda"
            required
            autoFocus
            disabled={loading}
          />
        </label>

        <label className={lbl}>
          Email
          <input
            type="email"
            className={input}
            value={form.email}
            onChange={set('email')}
            placeholder="nama@email.com"
            required
            disabled={loading}
          />
        </label>

        <label className={lbl}>
          Nomor telepon
          <input
            type="tel"
            className={input}
            value={form.nomor_telp}
            onChange={set('nomor_telp')}
            placeholder="08xxxxxxxxxx"
            required
            disabled={loading}
          />
        </label>

        <label className={lbl}>
          Sandi
          <input
            type="password"
            className={input}
            value={form.sandi}
            onChange={set('sandi')}
            placeholder="Minimal 6 karakter"
            minLength={6}
            required
            disabled={loading}
          />
        </label>

        <button type="submit" className={btn + ' w-full py-3'} disabled={loading}>
          {loading ? 'Memproses...' : 'Daftar'}
        </button>

        <div className="flex items-center justify-between text-sm">
          <span className="text-slate-500">Sudah punya akun?</span>
          <button
            type="button"
            className={btnSoft}
            onClick={() => go('login', { next })}
            disabled={loading}
          >
            Masuk
          </button>
        </div>
      </form>
    </section>
  )
}