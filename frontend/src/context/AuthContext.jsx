import { createContext, useContext, useState, useEffect } from 'react'
import { getMe } from '../api/auth'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => {
    try {
      const stored = localStorage.getItem('user')
      return stored ? JSON.parse(stored) : null
    } catch {
      return null
    }
  })
  const [loading, setLoading] = useState(!!localStorage.getItem('auth_token'))

  useEffect(() => {
    if (!localStorage.getItem('auth_token')) {
      setLoading(false)
      return
    }
    getMe()
      .then((data) => {
        setUser(data.data || data)
        localStorage.setItem('user', JSON.stringify(data.data || data))
      })
      .catch(() => {
        localStorage.removeItem('auth_token')
        localStorage.removeItem('user')
        setUser(null)
      })
      .finally(() => setLoading(false))
  }, [])

  const updateUser = (u) => {
    setUser(u)
    if (u) localStorage.setItem('user', JSON.stringify(u))
  }

  return (
    <AuthContext.Provider value={{ user, loading, setUser: updateUser }}>
      {children}
    </AuthContext.Provider>
  )
}

export function useAuth() {
  const ctx = useContext(AuthContext)
  if (!ctx) throw new Error('useAuth must be used within AuthProvider')
  return ctx
}
