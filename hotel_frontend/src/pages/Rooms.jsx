import { useState } from 'react'
import { api } from '../api'
import { useLoad } from '../lib/useLoad'
import { fmt, addDays, rp } from '../lib/format'
import { Status } from '../components/Status'
import { Cover } from '../components/Cover'
import { btn, card, input, lbl, linkBtn, wrap } from '../lib/ui'

export default function Rooms({ hotel, city, user, go, onExpire }) {
  const [cekIn, setIn] = useState(fmt(new Date()))
  const [malam, setMalam] = useState(1)
  const cekOut = addDays(cekIn, malam)
  const s = useLoad(() => api.rooms(hotel.id, cekIn, cekOut), [hotel.id, cekIn, cekOut])
  return (
    <section className={wrap}>
      <button className={linkBtn} onClick={() => go('hotels', { city })}>‹ Kembali ke hotel di {city.nama_kota}</button>
      <h1 className="my-2 text-3xl font-extrabold">{hotel.nama}</h1>
      <p className="tracking-widest text-amber-500">{'★'.repeat(hotel.bintang)}</p>
      <div className={`${card} mt-4 grid items-end gap-3 sm:grid-cols-3`}>
        <label className={lbl}>Check-in<input className={input} type="date" min={fmt(new Date())} value={cekIn} onChange={e => e.target.value && setIn(e.target.value)} /></label>
        <label className={lbl}>Lama menginap (malam)<input className={input} type="number" min="1" max="30" value={malam} onChange={e => setMalam(Math.min(30, Math.max(1, +e.target.value || 1)))} /></label>
        <p className="pb-2.5 text-slate-500">Check-out <b className="text-slate-900">{cekOut}</b></p>
      </div>
      <div className="mt-4"><Status s={s} empty="Belum ada kamar untuk hotel ini." /></div>
      <div className="mt-4 grid gap-4">
        {(s.data || []).map(r => (
          <Room key={r.id} room={r} user={user} cekIn={cekIn} cekOut={cekOut} malam={malam}
            onLogin={() => go('login', { next: { name: 'rooms', hotel, city } })}
            onBooked={d => go('orders', { notice: `Booking berhasil. Kode booking Anda: ${d.booking_code}` })}
            onExpire={onExpire} />
        ))}
      </div>
    </section>
  )
}

function Room({ room, user, cekIn, cekOut, malam, onLogin, onBooked, onExpire }) {
  const [jml, setJml] = useState(1)
  const [busy, setBusy] = useState(false)
  const [err, setErr] = useState(null)
  const sisa = room.sisa_kuota ?? room.kuota
  const ok = room.status_kamar === 'Tersedia' && sisa > 0
  const qty = Math.max(1, Math.min(jml, sisa))
  const total = Number(room.harga) * malam * qty

  async function submit(e) {
    e.preventDefault()
    setBusy(true); setErr(null)
    try {
      onBooked(await api.book({ cek_in: cekIn, cek_out: cekOut, items: [{ kamar_id: room.id, jumlah_kamar: qty }] }))
    } catch (x) {
      x.status === 401 ? onExpire() : setErr(x.message)
      setBusy(false)
    }
  }

  return (
    <article className={`${card} flex flex-wrap items-center gap-5`}>
      <Cover src={room.foto} id={+room.id} label={room.tipe_kamar} />
      <div className="min-w-64 flex-1">
        <h3 className="font-bold">{room.tipe_kamar}
          <span className={'ml-2 rounded-md px-2 py-0.5 align-middle text-xs ' + (ok ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700')}>
            {ok ? `Sisa ${sisa}` : room.status_kamar !== 'Tersedia' ? room.status_kamar : 'Penuh di tanggal ini'}
          </span>
        </h3>
        <p className="text-sm text-slate-500">{room.deskripsi}</p>
        <p className="mt-1 text-xl font-extrabold text-brand">{rp(room.harga)} <small className="text-xs font-medium text-slate-500">/ malam</small></p>
      </div>
      {ok && (
        <form className="grid w-full items-end gap-3 border-t border-dashed border-slate-200 pt-4 sm:grid-cols-3" onSubmit={submit}>
          <label className={lbl}>Jumlah kamar<input className={input} type="number" min="1" max={sisa} value={qty} onChange={e => setJml(+e.target.value || 1)} /></label>
          <p className="text-lg font-extrabold">Total {rp(total)} <small className="block text-xs font-medium text-slate-500">{malam} malam × {qty} kamar</small></p>
          {user
            ? <button className={btn} disabled={busy}>{busy ? 'Memproses...' : 'Pesan sekarang'}</button>
            : <button type="button" className={btn} onClick={onLogin}>Masuk untuk memesan</button>}
          {err && <p className="font-semibold text-red-700 sm:col-span-3" role="alert">{err}</p>}
        </form>
      )}
    </article>
  )
}
