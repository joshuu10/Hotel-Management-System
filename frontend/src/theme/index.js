import { useMemo } from 'react'
import { createTheme } from '@mui/material/styles'
import { getDesignTokens } from './palette'
import { useThemeSettings } from '../context/ThemeContext'

export function useTheme() {
  const { mode, primaryColor, preset } = useThemeSettings()

  return useMemo(() => {
    const tokens = getDesignTokens(mode, primaryColor, preset)
    return createTheme({
      palette: tokens.palette,
      typography: {
        fontFamily: '"Inter", "Roboto", "Helvetica", "Arial", sans-serif',
        h1: { fontSize: '2rem', fontWeight: 600 },
        h2: { fontSize: '1.75rem', fontWeight: 600 },
        h3: { fontSize: '1.5rem', fontWeight: 600 },
        h4: { fontSize: '1.25rem', fontWeight: 600 },
        h5: { fontSize: '1.125rem', fontWeight: 600 },
        h6: { fontSize: '1rem', fontWeight: 600 },
      },
      shape: { borderRadius: 8 },
      components: {
        MuiButton: {
          styleOverrides: {
            root: { textTransform: 'none', fontWeight: 600 },
          },
        },
        MuiCard: {
          styleOverrides: {
            root: {
              boxShadow: '0 1px 3px rgba(0,0,0,0.08)',
              '&:hover': { boxShadow: '0 4px 12px rgba(0,0,0,0.1)' },
            },
          },
        },
      },
    })
  }, [mode, primaryColor, preset])
}
