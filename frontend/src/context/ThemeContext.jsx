import { createContext, useContext, useState, useEffect } from 'react'

const ThemeContext = createContext(null)

export function ThemeProvider({ children }) {
  const [mode, setMode] = useState(() => localStorage.getItem('themeMode') || 'light')
  const [primaryColor, setPrimaryColor] = useState(() => localStorage.getItem('primaryColor') || '#1976d2')
  const [preset, setPreset] = useState(() => localStorage.getItem('themePreset') || 'default')

  const setThemeMode = (v) => {
    setMode(v)
    localStorage.setItem('themeMode', v)
  }
  const setThemePrimaryColor = (v) => {
    setPrimaryColor(v)
    localStorage.setItem('primaryColor', v)
  }
  const setThemePreset = (v) => {
    setPreset(v)
    localStorage.setItem('themePreset', v)
  }

  return (
    <ThemeContext.Provider value={{ mode, primaryColor, preset, setThemeMode, setThemePrimaryColor, setThemePreset }}>
      {children}
    </ThemeContext.Provider>
  )
}

export function useThemeSettings() {
  const ctx = useContext(ThemeContext)
  if (!ctx) throw new Error('useThemeSettings must be used within ThemeProvider')
  return ctx
}
