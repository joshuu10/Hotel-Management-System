import { useState } from 'react'
import { useQuery } from '@tanstack/react-query'
import { Box, Card, CardContent, Typography, TextField, Button, Grid } from '@mui/material'
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer } from 'recharts'
import api from '../api/client'
import dayjs from 'dayjs'

export default function Reports() {
  const [from, setFrom] = useState(dayjs().subtract(30, 'day').format('YYYY-MM-DD'))
  const [to, setTo] = useState(dayjs().format('YYYY-MM-DD'))

  const { data: occupancy } = useQuery({
    queryKey: ['report-occupancy', from, to],
    queryFn: async () => {
      const res = await api.get('/reports/occupancy', { params: { from, to } })
      return res.data
    },
  })

  const { data: revenue } = useQuery({
    queryKey: ['report-revenue', from, to],
    queryFn: async () => {
      const res = await api.get('/reports/revenue', { params: { from, to } })
      return res.data
    },
  })

  const occData = (Array.isArray(occupancy) ? occupancy : []).map((o) => ({
    date: o.date,
    reservations: o.reservations,
    room_nights: o.room_nights,
    adr: (o.adr || 0) / 100,
  }))

  const revData = (Array.isArray(revenue) ? revenue : []).map((r) => ({
    date: r.date,
    revenue: (r.revenue || 0) / 100,
    transactions: r.transactions,
  }))

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Reports
      </Typography>
      <Box sx={{ display: 'flex', gap: 2, mb: 3, flexWrap: 'wrap' }}>
        <TextField type="date" label="From" value={from} onChange={(e) => setFrom(e.target.value)} size="small" InputLabelProps={{ shrink: true }} />
        <TextField type="date" label="To" value={to} onChange={(e) => setTo(e.target.value)} size="small" InputLabelProps={{ shrink: true }} />
      </Box>
      <Grid container spacing={3}>
        <Grid item xs={12}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Occupancy</Typography>
              <ResponsiveContainer width="100%" height={300}>
                <LineChart data={occData}>
                  <CartesianGrid strokeDasharray="3 3" />
                  <XAxis dataKey="date" />
                  <YAxis />
                  <Tooltip />
                  <Line type="monotone" dataKey="reservations" stroke="#1976d2" name="Reservations" />
                  <Line type="monotone" dataKey="room_nights" stroke="#2e7d32" name="Room Nights" />
                </LineChart>
              </ResponsiveContainer>
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Revenue</Typography>
              <ResponsiveContainer width="100%" height={300}>
                <LineChart data={revData}>
                  <CartesianGrid strokeDasharray="3 3" />
                  <XAxis dataKey="date" />
                  <YAxis />
                  <Tooltip formatter={(v) => (typeof v === 'number' ? `$${v.toFixed(2)}` : v)} />
                  <Line type="monotone" dataKey="revenue" stroke="#1976d2" name="Revenue ($)" />
                </LineChart>
              </ResponsiveContainer>
            </CardContent>
          </Card>
        </Grid>
      </Grid>
    </Box>
  )
}
