import { useState } from 'react'

export function Cover({ src, id, label }) {
  const [bad, setBad] = useState(false)
  const url = src ? (/^https?:/.test(src) ? src : '/uploads/' + src.replace(/^uploads\//, '')) : null
  const size = 'h-28 w-full flex-none rounded-xl sm:w-40'
  return url && !bad
    ? <img className={size + ' object-cover'} src={url} alt="" onError={() => setBad(true)} />
    : <div className={size + ' grid place-items-center text-4xl font-extrabold text-white'} style={{ background: `linear-gradient(135deg, hsl(${(id * 47) % 360} 45% 38%), hsl(${(id * 47 + 40) % 360} 50% 62%))` }}>{label[0]}</div>
}
