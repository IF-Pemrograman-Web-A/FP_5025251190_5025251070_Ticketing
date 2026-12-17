import { useState } from 'react'
import { api } from '../../api'
import { Status } from '../../components/Status'
import { btn, btnSoft, card, input, lbl } from '../../lib/ui'

// Form tambah/ubah + daftar data, dipakai untuk hotel dan kamar
export default function Crud({ title, fields, blank, state, onSave, onDelete, line }) {
  const [form, setForm] = useState(blank)
  const [msg, setMsg] = useState(null)
  const [busy, setBusy] = useState(false)
  const set = (k, v) => setForm(f => ({ ...f, [k]: v }))
  const fail = x => setMsg({ text: x.message, err: true })

  async function submit(e) {
    e.preventDefault(); setBusy(true); setMsg(null)
    try { await onSave(form); setForm(blank); setMsg({ text: 'Tersimpan.' }) } catch (x) { fail(x) } finally { setBusy(false) }
  }
  async function remove(r) {
    if (!window.confirm('Hapus data ini?')) return
    try { await onDelete(r.id) } catch (x) { fail(x) }
  }
  async function pick(file) {
    if (file) try { set('foto', await api.upload(file)) } catch (x) { fail(x) }
  }

  return (
    <div className="grid gap-6 lg:grid-cols-[1fr_1.2fr]">
      <form className={`${card} grid content-start gap-3`} onSubmit={submit}>
        <h3 className="text-lg font-bold">{form.id ? 'Ubah' : 'Tambah'} {title}</h3>
        {fields.map(f => (
          <label key={f.k} className={lbl}>{f.label}
            {f.type === 'select' ? (
              <select className={input} value={form[f.k] ?? ''} onChange={e => set(f.k, e.target.value)} required>
                <option value="">Pilih</option>
                {f.options.map(o => <option key={o.v} value={o.v}>{o.t}</option>)}
              </select>
            ) : f.type === 'textarea' ? (
              <textarea className={input} rows="3" value={form[f.k] ?? ''} onChange={e => set(f.k, e.target.value)} />
            ) : f.type === 'photo' ? (
              <>
                <input className={input} type="file" accept="image/*" onChange={e => pick(e.target.files[0])} />
                <span className="text-xs font-normal text-slate-500">{form.foto || 'Belum ada foto (maks 2 MB, jpg/png/webp)'}</span>
              </>
            ) : (
              <input className={input} type={f.type || 'text'} min={f.min} max={f.max} value={form[f.k] ?? ''} onChange={e => set(f.k, e.target.value)} required={f.k !== 'foto'} />
            )}
          </label>
        ))}
        {msg && <p className={'text-sm font-semibold ' + (msg.err ? 'text-red-700' : 'text-emerald-700')} role="status">{msg.text}</p>}
        <div className="flex gap-2">
          <button className={btn} disabled={busy}>{busy ? 'Menyimpan...' : 'Simpan'}</button>
          {form.id && <button type="button" className={btnSoft} onClick={() => setForm(blank)}>Batal</button>}
        </div>
      </form>
      <div className="grid content-start gap-3">
        <Status s={state} empty={`Belum ada data ${title}.`} />
        {(state.data || []).map(r => (
          <div key={r.id} className={`${card} flex items-center justify-between gap-3`}>
            <div>{line(r)}</div>
            <div className="flex flex-none gap-2">
              <button className={btnSoft} onClick={() => setForm({ ...blank, ...r })}>Ubah</button>
              <button className={btnSoft + ' !text-red-700'} onClick={() => remove(r)}>Hapus</button>
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
