import { AuthProvider } from './context/AuthContext'
import { Routes, Route, Navigate } from 'react-router-dom'
import Layout from './layouts/Layout'
import Login from './pages/Login'
import Dashboard from './pages/Dashboard'
import Reservations from './pages/Reservations'
import ReservationDetail from './pages/ReservationDetail'
import Guests from './pages/Guests'
import Rooms from './pages/Rooms'
import RoomTypes from './pages/RoomTypes'
import Housekeeping from './pages/Housekeeping'
import Maintenance from './pages/Maintenance'
import Folio from './pages/Folio'
import Reports from './pages/Reports'
import Users from './pages/Users'
import Settings from './pages/Settings'
import { useAuth } from './context/AuthContext'

function PrivateRoute({ children }) {
  const { user, loading } = useAuth()
  if (loading) return <div style={{ display: 'flex', justifyContent: 'center', alignItems: 'center', height: '100vh' }}>Loading...</div>
  if (!user) return <Navigate to="/login" replace />
  return children
}

export default function App() {
  return (
    <AuthProvider>
      <Routes>
        <Route path="/login" element={<Login />} />
        <Route
          path="/*"
          element={
            <PrivateRoute>
              <Layout>
                <Routes>
                  <Route path="/" element={<Dashboard />} />
                  <Route path="/reservations" element={<Reservations />} />
                  <Route path="/reservations/:id" element={<ReservationDetail />} />
                  <Route path="/guests" element={<Guests />} />
                  <Route path="/rooms" element={<Rooms />} />
                  <Route path="/room-types" element={<RoomTypes />} />
                  <Route path="/housekeeping" element={<Housekeeping />} />
                  <Route path="/maintenance" element={<Maintenance />} />
                  <Route path="/reservations/:id/folio" element={<Folio />} />
                  <Route path="/reports" element={<Reports />} />
                  <Route path="/users" element={<Users />} />
                  <Route path="/settings" element={<Settings />} />
                </Routes>
              </Layout>
            </PrivateRoute>
          }
        />
      </Routes>
    </AuthProvider>
  )
}
