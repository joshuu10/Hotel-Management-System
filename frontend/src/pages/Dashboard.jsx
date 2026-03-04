import { useQuery } from '@tanstack/react-query'
import {
  Box,
  Grid,
  Card,
  CardContent,
  Typography,
  Skeleton,
  useTheme,
} from '@mui/material'
import {
  LineChart,
  Line,
  BarChart,
  Bar,
  PieChart,
  Pie,
  Cell,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  Legend,
  ResponsiveContainer,
} from 'recharts'
import api from '../api/client'
import TrendingUpIcon from '@mui/icons-material/TrendingUp'
import MeetingRoomIcon from '@mui/icons-material/MeetingRoom'
import PersonIcon from '@mui/icons-material/Person'
import ReceiptIcon from '@mui/icons-material/Receipt'

export default function Dashboard() {
  const theme = useTheme()
  const { data, isLoading } = useQuery({
    queryKey: ['dashboard'],
    queryFn: async () => {
      const res = await api.get('/dashboard')
      return res.data
    },
  })

  if (isLoading) {
    return (
      <Box>
        <Typography variant="h4" gutterBottom>Dashboard</Typography>
        <Grid container spacing={3}>
          {[1, 2, 3, 4].map((i) => (
            <Grid item xs={12} sm={6} md={3} key={i}>
              <Card><CardContent><Skeleton height={80} /></CardContent></Card>
            </Grid>
          ))}
        </Grid>
      </Box>
    )
  }

  const occupancy = data?.occupancy || {}
  const today = data?.today || {}
  const metrics = data?.metrics || {}
  const housekeeping = data?.housekeeping || {}
  const revenueBySource = data?.revenue_by_source || []

  const COLORS = [theme.palette.primary.main, theme.palette.secondary.main, '#4caf50', '#ff9800']

  const cards = [
    { title: 'Occupancy Rate', value: `${occupancy.rate?.toFixed(1) || 0}%`, sub: `${occupancy.occupied || 0} / ${occupancy.total || 0} rooms`, icon: <MeetingRoomIcon /> },
    { title: 'Check-ins Today', value: today.check_ins ?? 0, sub: 'Arrivals', icon: <PersonIcon /> },
    { title: 'Check-outs Today', value: today.check_outs ?? 0, sub: 'Departures', icon: <PersonIcon /> },
    { title: 'Revenue Today', value: `$${((today.revenue || 0) / 100).toFixed(2)}`, sub: 'Payments', icon: <ReceiptIcon /> },
  ]

  const hkData = Object.entries(housekeeping).map(([name, value]) => ({ name, value }))

  return (
    <Box>
      <Typography variant="h4" gutterBottom fontWeight={700}>
        Dashboard
      </Typography>
      <Grid container spacing={3}>
        {cards.map((card, i) => (
          <Grid item xs={12} sm={6} md={3} key={i}>
            <Card>
              <CardContent>
                <Box sx={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between' }}>
                  <Box>
                    <Typography color="text.secondary" variant="body2">{card.title}</Typography>
                    <Typography variant="h4" fontWeight={700}>{card.value}</Typography>
                    <Typography variant="caption" color="text.secondary">{card.sub}</Typography>
                  </Box>
                  <Box sx={{ color: 'primary.main' }}>{card.icon}</Box>
                </Box>
              </CardContent>
            </Card>
          </Grid>
        ))}

        <Grid item xs={12} md={8}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Revenue by Source</Typography>
              <ResponsiveContainer width="100%" height={280}>
                <BarChart data={revenueBySource}>
                  <CartesianGrid strokeDasharray="3 3" />
                  <XAxis dataKey="source" />
                  <YAxis />
                  <Tooltip formatter={(v) => [`$${(v / 100).toFixed(2)}`, 'Revenue']} />
                  <Bar dataKey="revenue" fill={theme.palette.primary.main} name="Revenue" />
                </BarChart>
              </ResponsiveContainer>
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={4}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Housekeeping Status</Typography>
              <ResponsiveContainer width="100%" height={280}>
                <PieChart>
                  <Pie
                    data={hkData.length ? hkData : [{ name: 'No data', value: 1 }]}
                    dataKey="value"
                    nameKey="name"
                    cx="50%"
                    cy="50%"
                    outerRadius={80}
                    label
                  >
                    {hkData.map((_, i) => (
                      <Cell key={i} fill={COLORS[i % COLORS.length]} />
                    ))}
                  </Pie>
                  <Tooltip />
                </PieChart>
              </ResponsiveContainer>
            </CardContent>
          </Card>
        </Grid>

        <Grid item xs={12}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>ADR & RevPAR</Typography>
              <Grid container spacing={2}>
                <Grid item xs={6} md={3}>
                  <Typography color="text.secondary">ADR</Typography>
                  <Typography variant="h5">${(metrics.adr / 100 || 0).toFixed(2)}</Typography>
                </Grid>
                <Grid item xs={6} md={3}>
                  <Typography color="text.secondary">RevPAR</Typography>
                  <Typography variant="h5">${(metrics.revpar / 100 || 0).toFixed(2)}</Typography>
                </Grid>
                <Grid item xs={6} md={3}>
                  <Typography color="text.secondary">Open Maintenance</Typography>
                  <Typography variant="h5">{data?.maintenance?.open_tickets ?? 0}</Typography>
                </Grid>
              </Grid>
            </CardContent>
          </Card>
        </Grid>
      </Grid>
    </Box>
  )
}
