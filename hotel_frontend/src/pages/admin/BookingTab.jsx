import { useState } from 'react'
import { api } from '../../api'
import { useLoad } from '../../lib/useLoad'
import { rp } from '../../lib/format'
import { Status } from '../../components/Status'
import { card, input } from '../../lib/ui'

export default function BookingTab() {
  const [tick, setTick] = useState(0)
  const [err, setErr] = useState(null)
  const s = useLoad(api.allOrders, [tick])
  async function change(b, st) {
    try { await api.setStatus(b.id, st); setTick(t => t + 1) } catch (x) { setErr(x.message) }
  }
  return (
    <div className="grid gap-3">
      {err && <p className="font-semibold text-red-700" role="alert">{err}</p>}
      <Status s={s} empty="Belum ada booking." />
      {(s.data || []).map(b => (
        <article key={b.id} className={`${card} grid gap-1 sm:grid-cols-[1fr_auto] sm:items-center`}>
          <div>
            <h3 className="font-bold">{b.booking_code}</h3>
            <p className="text-sm">{b.nama_user} ({b.email})</p>
            {b.items.map(i => <p key={i.id} className="text-sm text-slate-500">{i.nama_hotel} · {i.tipe_kamar} · {i.jumlah_kamar} kamar × {i.durasi} malam</p>)}
            <p className="text-sm text-slate-500">{b.cek_in} s/d {b.cek_out} · <b className="text-brand">{rp(b.harga_total)}</b></p>
          </div>
          <select className={input + ' sm:w-40'} value={b.status_pembayaran} onChange={e => change(b, e.target.value)} aria-label="Status booking">
            <option value="pending">pending</option>
            <option value="confirmed">confirmed</option>
            <option value="cancelled">cancelled</option>
          </select>
        </article>
      ))}
    </div>
  )
}
