import { useEffect, useState } from 'react'

export function useLoad(fn, deps) {
  const [s, set] = useState({ loading: true })
  useEffect(() => {
    let on = true
    set({ loading: true })
    fn().then(data => on && set({ data })).catch(e => on && set({ error: e.message, status: e.status }))
    return () => { on = false }
  }, deps)
  return s
}
