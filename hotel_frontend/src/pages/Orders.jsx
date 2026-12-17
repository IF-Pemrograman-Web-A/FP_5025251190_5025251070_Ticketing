import { useEffect, useState } from 'react'
import { api } from '../api'
import { useLoad } from '../lib/useLoad'
import { rp } from '../lib/format'
import { Status } from '../components/Status'
import { btnSoft, card, wrap } from '../lib/ui'

const badge = { pending: 'bg-amber-100 text-amber-800', confirmed: 'bg-emerald-100 text-emerald-800', cancelled: 'bg-slate-200 text-slate-600' }

export default function Orders({ notice, onExpire }) {
  const [tick, setTick] = useState(0)
  const [err, setErr] = useState(null)
  const s = useLoad(api.orders, [tick])
  useEffect(() => { if (s.status === 401) onExpire() }, [s.status])

  async function cancel(b) {
    if (!window.confirm(`Batalkan booking ${b.booking_code}?`)) return
    try { await api.cancel(b.id); setTick(t => t + 1) } catch (x) { setErr(x.message) }
  }

  return (
    <section className={wrap}>
      <h1 className="my-2 text-3xl font-extrabold">Pesanan saya</h1>
      {notice && <p className="mb-3 rounded-lg bg-emerald-50 p-3 font-semibold text-emerald-800" role="status">{notice}</p>}
      {err && <p className="mb-3 font-semibold text-red-700" role="alert">{err}</p>}
      <Status s={s} empty="Belum ada pesanan. Pilih kota di beranda untuk mulai memesan." />
      <div className="grid gap-4">
        {(s.data || []).map(b => (
          <article key={b.id} className={`${card} grid gap-2`}>
            <div className="flex flex-wrap items-center justify-between gap-2">
              <h3 className="font-bold">{b.booking_code}</h3>
              <span className={'rounded-md px-2 py-0.5 text-xs font-bold ' + badge[b.status_pembayaran]}>{b.status_pembayaran}</span>
            </div>
            {b.items.map(i => (
              <p key={i.id} className="text-sm">{i.nama_hotel}, {i.nama_kota} · {i.tipe_kamar} · {i.jumlah_kamar} kamar × {i.durasi} malam</p>
            ))}
            <p className="text-sm text-slate-500">Check-in {b.cek_in} · Check-out {b.cek_out}</p>
            <div className="flex flex-wrap items-center justify-between gap-2">
              <p className="text-lg font-extrabold text-brand">{rp(b.harga_total)}</p>
              {b.status_pembayaran !== 'cancelled' && <button className={btnSoft} onClick={() => cancel(b)}>Batalkan</button>}
            </div>
          </article>
        ))}
      </div>
    </section>
  )
}
