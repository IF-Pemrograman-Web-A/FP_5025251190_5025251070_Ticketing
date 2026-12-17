export const Status = ({ s, empty }) =>
  s.loading ? <p className="text-slate-500">Memuat data...</p>
  : s.error ? <p className="font-semibold text-red-700">{s.error}</p>
  : s.data.length === 0 ? <p className="text-slate-500">{empty}</p> : null
