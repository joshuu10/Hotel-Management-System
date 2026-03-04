const presets = {
  default: { main: '#1976d2', light: '#42a5f5', dark: '#1565c0' },
  ocean: { main: '#0288d1', light: '#03a9f4', dark: '#01579b' },
  emerald: { main: '#00897b', light: '#26a69a', dark: '#00695c' },
  sunset: { main: '#e65100', light: '#ff9800', dark: '#ef6c00' },
  midnight: { main: '#3949ab', light: '#5c6bc0', dark: '#283593' },
}

export function getDesignTokens(mode, primaryHex, presetName = 'default') {
  const preset = presets[presetName] || { main: primaryHex, light: primaryHex, dark: primaryHex }
  const main = primaryHex && primaryHex.startsWith('#') ? primaryHex : preset.main

  return {
    palette: {
      mode,
      primary: {
        main: main,
        light: preset.light,
        dark: preset.dark,
      },
      secondary: {
        main: mode === 'dark' ? '#90caf9' : '#7b1fa2',
      },
      background: {
        default: mode === 'dark' ? '#0a1929' : '#f5f7fa',
        paper: mode === 'dark' ? '#0d2137' : '#ffffff',
      },
    },
  }
}
