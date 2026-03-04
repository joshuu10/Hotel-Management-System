import { Box, Card, CardContent, Typography, FormControlLabel, Switch, Button, Grid, TextField } from '@mui/material'
import { useSnackbar } from 'notistack'
import { useThemeSettings } from '../context/ThemeContext'

const PRESETS = [
  { name: 'default', label: 'Default' },
  { name: 'ocean', label: 'Ocean' },
  { name: 'emerald', label: 'Emerald' },
  { name: 'sunset', label: 'Sunset' },
  { name: 'midnight', label: 'Midnight' },
]

export default function Settings() {
  const { mode, preset, primaryColor, setThemeMode, setThemePreset, setThemePrimaryColor } = useThemeSettings()
  const { enqueueSnackbar } = useSnackbar()

  const handleModeChange = (e) => {
    const v = e.target.checked ? 'dark' : 'light'
    setThemeMode(v)
    enqueueSnackbar('Theme updated.', { variant: 'success' })
  }

  const handlePreset = (name) => {
    setThemePreset(name)
    enqueueSnackbar('Preset applied.', { variant: 'success' })
  }

  const handlePrimaryColor = (e) => {
    const v = e.target.value
    setThemePrimaryColor(v)
    enqueueSnackbar('Color updated.', { variant: 'success' })
  }

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Settings
      </Typography>
      <Grid container spacing={3}>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Appearance</Typography>
              <FormControlLabel
                control={<Switch checked={mode === 'dark'} onChange={handleModeChange} />}
                label="Dark mode"
              />
              <Typography variant="body2" color="text.secondary" sx={{ mt: 1 }}>
                Toggle light/dark theme.
              </Typography>
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Theme presets</Typography>
              <Box sx={{ display: 'flex', gap: 1, flexWrap: 'wrap' }}>
                {PRESETS.map((p) => (
                  <Button
                    key={p.name}
                    variant={preset === p.name ? 'contained' : 'outlined'}
                    size="small"
                    onClick={() => handlePreset(p.name)}
                  >
                    {p.label}
                  </Button>
                ))}
              </Box>
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Primary color</Typography>
              <Box sx={{ display: 'flex', alignItems: 'center', gap: 2 }}>
                <input
                  type="color"
                  value={primaryColor}
                  onChange={handlePrimaryColor}
                  style={{ width: 48, height: 36, border: 'none', cursor: 'pointer' }}
                />
                <TextField
                  size="small"
                  value={primaryColor}
                  onChange={(e) => setThemePrimaryColor(e.target.value)}
                  sx={{ width: 120 }}
                />
              </Box>
              <Typography variant="body2" color="text.secondary" sx={{ mt: 1 }}>
                Custom primary color.
              </Typography>
            </CardContent>
          </Card>
        </Grid>
      </Grid>
    </Box>
  )
}
