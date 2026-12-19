import { api } from '../api'
import { useLoad } from '../lib/useLoad'
import { Status } from '../components/Status'
import { Cover } from '../components/Cover'
import { btn, card, linkBtn, wrap } from '../lib/ui'

export default function Hotels({ city, go }) {
  const s = useLoad(() => api.hotels(city.id), [city.id])
  return (
    <section className={wrap}>
      <button className={linkBtn} onClick={() => go('home')}>‹ Ganti kota</button>
      <h1 className="my-2 text-3xl font-extrabold">Hotel di {city.nama_kota}</h1>
      <Status s={s} empty="Belum ada hotel di kota ini." />
      <div className="mt-4 grid gap-4">
        {(s.data || []).map(h => (
          <article className={`${card} flex flex-wrap items-center gap-5`} key={h.id}>
            <Cover src={h.foto} id={+h.id} label={h.nama} />
            <div className="min-w-64 flex-1">
              <h3 className="font-bold">{h.nama}</h3>
              <p className="tracking-widest text-amber-500" aria-label={`Bintang ${h.bintang}`}>{'★'.repeat(h.bintang)}</p>
              <p className="text-sm text-slate-500">{h.deskripsi}</p>
            </div>
            <button className={btn} onClick={() => go('rooms', { hotel: h, city })}>Lihat kamar</button>
          </article>
        ))}
      </div>
    </section>
  )
}
