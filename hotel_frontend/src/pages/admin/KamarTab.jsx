import { useState } from 'react'
import { api } from '../../api'
import { useLoad } from '../../lib/useLoad'
import { rp } from '../../lib/format'
import { input, lbl } from '../../lib/ui'
import Crud from './Crud'

export default function KamarTab() {
  const [tick, setTick] = useState(0)
  const [hid, setHid] = useState('')
  const hotels = useLoad(() => api.hotels(), [])
  const id = hid || hotels.data?.[0]?.id
  const s = useLoad(() => (id ? api.roomsAll(id) : Promise.resolve([])), [id, tick])
  const reload = () => setTick(t => t + 1)
  const fields = [
    { k: 'tipe_kamar', label: 'Tipe kamar' },
    { k: 'harga', label: 'Harga per malam (Rp)', type: 'number', min: 0 },
    { k: 'kuota', label: 'Kuota kamar', type: 'number', min: 0 },
    { k: 'status_kamar', label: 'Status', type: 'select', options: [{ v: 'Tersedia', t: 'Tersedia' }, { v: 'Terisi', t: 'Terisi' }] },
    { k: 'deskripsi', label: 'Deskripsi', type: 'textarea' },
    { k: 'foto', label: 'Foto', type: 'photo' },
  ]
  return (
    <>
      <label className={lbl + ' mb-4 max-w-sm'}>Hotel
        <select className={input} value={id ?? ''} onChange={e => setHid(e.target.value)}>
          {(hotels.data || []).map(h => <option key={h.id} value={h.id}>{h.nama}</option>)}
        </select>
      </label>
      {hotels.error && <p className="font-semibold text-red-700">{hotels.error}</p>}
      {id && <Crud key={id} title="kamar" fields={fields} state={s}
        blank={{ tipe_kamar: '', harga: '', kuota: 10, status_kamar: 'Tersedia', deskripsi: '', foto: '' }}
        onSave={async f => { await api.saveRoom({ ...f, hotel_id: id }); reload() }}
        onDelete={async rid => { await api.deleteRoom(rid); reload() }}
        line={k => <><b>{k.tipe_kamar}</b><p className="text-sm text-slate-500">{rp(k.harga)} · kuota {k.kuota} · {k.status_kamar}</p></>} />}
    </>
  )
}
