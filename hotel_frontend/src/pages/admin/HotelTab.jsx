import { useState } from 'react'
import { api } from '../../api'
import { useLoad } from '../../lib/useLoad'
import Crud from './Crud'

export default function HotelTab() {
  const [tick, setTick] = useState(0)
  const locs = useLoad(api.locations, [])
  const s = useLoad(() => api.hotels(), [tick])
  const reload = () => setTick(t => t + 1)
  const fields = [
    { k: 'lokasi_id', label: 'Kota', type: 'select', options: (locs.data || []).map(l => ({ v: l.id, t: l.nama_kota })) },
    { k: 'nama', label: 'Nama hotel' },
    { k: 'bintang', label: 'Bintang', type: 'number', min: 1, max: 5 },
    { k: 'jumlah_kamar', label: 'Jumlah kamar', type: 'number', min: 1 },
    { k: 'deskripsi', label: 'Deskripsi', type: 'textarea' },
    { k: 'foto', label: 'Foto', type: 'photo' },
  ]
  return <Crud title="hotel" fields={fields} state={s}
    blank={{ lokasi_id: '', nama: '', bintang: 3, jumlah_kamar: 100, deskripsi: '', foto: '' }}
    onSave={async f => { await api.saveHotel(f); reload() }}
    onDelete={async id => { await api.deleteHotel(id); reload() }}
    line={h => <><b>{h.nama}</b><p className="text-sm text-slate-500">{h.nama_kota} · {'★'.repeat(h.bintang)}</p></>} />
}
