import { useState } from 'react'
import BookingTab from './admin/BookingTab'
import HotelTab from './admin/HotelTab'
import KamarTab from './admin/KamarTab'

export default function Admin() {
  const [tab, setTab] = useState('booking')
  const tabs = [['booking', 'Booking'], ['hotel', 'Hotel'], ['kamar', 'Kamar']]
  return (
    <section className="mx-auto max-w-6xl px-4 pt-8 pb-16">
      <h1 className="mb-4 text-3xl font-extrabold">Panel admin</h1>
      <div className="mb-6 flex gap-2">
        {tabs.map(([k, t]) => <button key={k} onClick={() => setTab(k)} className={'rounded-lg px-5 py-2 font-bold ' + (tab === k ? 'bg-brand text-white' : 'bg-white text-slate-700 hover:bg-slate-50')}>{t}</button>)}
      </div>
      {tab === 'booking' && <BookingTab />}
      {tab === 'hotel' && <HotelTab />}
      {tab === 'kamar' && <KamarTab />}
    </section>
  )
}
