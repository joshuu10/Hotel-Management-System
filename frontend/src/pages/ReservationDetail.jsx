import { useParams, useNavigate } from 'react-router-dom'
import { useQuery } from '@tanstack/react-query'
import {
  Box,
  Card,
  CardContent,
  Typography,
  Button,
  Chip,
  Grid,
  Skeleton,
} from '@mui/material'
import ArrowBackIcon from '@mui/icons-material/ArrowBack'
import ReceiptIcon from '@mui/icons-material/Receipt'
import LoginIcon from '@mui/icons-material/Login'
import LogoutIcon from '@mui/icons-material/Logout'
import api from '../api/client'
import dayjs from 'dayjs'
import { useSnackbar } from 'notistack'

export default function ReservationDetail() {
  const { id } = useParams()
  const navigate = useNavigate()
  const { enqueueSnackbar } = useSnackbar()

  const { data: reservation, isLoading } = useQuery({
    queryKey: ['reservation', id],
    queryFn: async () => {
      const res = await api.get(`/reservations/${id}`)
      return res.data.data || res.data
    },
    enabled: !!id && id !== 'new',
  })

  if (id === 'new') {
    return (
      <Box>
        <Button startIcon={<ArrowBackIcon />} onClick={() => navigate('/reservations')} sx={{ mb: 2 }}>
          Back
        </Button>
        <Card>
          <CardContent>
            <Typography>Create reservation flow: use availability search, then create with guest + room type.</Typography>
            <Button variant="contained" sx={{ mt: 2 }} onClick={() => navigate('/reservations')}>
              Go to Reservations
            </Button>
          </CardContent>
        </Card>
      </Box>
    )
  }

  if (isLoading || !reservation) {
    return (
      <Box>
        <Skeleton height={40} width={200} />
        <Skeleton variant="rectangular" height={300} sx={{ mt: 2 }} />
      </Box>
    )
  }

  const r = reservation
  const statusColors = { pending: 'warning', confirmed: 'info', checked_in: 'success', checked_out: 'default', cancelled: 'error', no_show: 'error' }

  const handleCheckIn = async () => {
    try {
      await api.post(`/reservations/${id}/check-in`, {})
      enqueueSnackbar('Checked in successfully', { variant: 'success' })
      window.location.reload()
    } catch (e) {
      enqueueSnackbar(e.response?.data?.message || 'Check-in failed', { variant: 'error' })
    }
  }

  const handleCheckOut = async () => {
    try {
      await api.post(`/reservations/${id}/check-out`, {})
      enqueueSnackbar('Checked out successfully', { variant: 'success' })
      navigate('/reservations')
    } catch (e) {
      enqueueSnackbar(e.response?.data?.message || 'Check-out failed', { variant: 'error' })
    }
  }

  return (
    <Box>
      <Button startIcon={<ArrowBackIcon />} onClick={() => navigate('/reservations')} sx={{ mb: 2 }}>
        Back
      </Button>
      <Card sx={{ mb: 2 }}>
        <CardContent>
          <Box sx={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', flexWrap: 'wrap', gap: 2 }}>
            <Box>
              <Typography variant="h5" fontWeight={700}>
                {r.confirmation_number}
              </Typography>
              <Chip label={r.status} color={statusColors[r.status] || 'default'} size="small" sx={{ mt: 1 }} />
            </Box>
            <Box sx={{ display: 'flex', gap: 1 }}>
              <Button variant="outlined" startIcon={<ReceiptIcon />} onClick={() => navigate(`/reservations/${id}/folio`)}>
                Folio
              </Button>
              {r.status === 'confirmed' && (
                <Button variant="contained" startIcon={<LoginIcon />} onClick={handleCheckIn}>
                  Check In
                </Button>
              )}
              {r.status === 'checked_in' && (
                <Button variant="contained" color="secondary" startIcon={<LogoutIcon />} onClick={handleCheckOut}>
                  Check Out
                </Button>
              )}
            </Box>
          </Box>
          <Grid container spacing={2} sx={{ mt: 1 }}>
            <Grid item xs={6} md={3}>
              <Typography variant="caption" color="text.secondary">Check-in</Typography>
              <Typography>{dayjs(r.check_in_date).format('MMM D, YYYY')}</Typography>
            </Grid>
            <Grid item xs={6} md={3}>
              <Typography variant="caption" color="text.secondary">Check-out</Typography>
              <Typography>{dayjs(r.check_out_date).format('MMM D, YYYY')}</Typography>
            </Grid>
            <Grid item xs={6} md={3}>
              <Typography variant="caption" color="text.secondary">Total</Typography>
              <Typography>${((r.total_amount || 0) / 100).toFixed(2)}</Typography>
            </Grid>
            <Grid item xs={6} md={3}>
              <Typography variant="caption" color="text.secondary">Balance</Typography>
              <Typography>${((r.balance || 0) / 100).toFixed(2)}</Typography>
            </Grid>
          </Grid>
        </CardContent>
      </Card>
      <Grid container spacing={2}>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Guests</Typography>
              {(r.guests || []).map((g) => (
                <Typography key={g.id}>{g.full_name || `${g.first_name} ${g.last_name}`} {g.email}</Typography>
              ))}
              {(!r.guests || !r.guests.length) && <Typography color="text.secondary">No guests</Typography>}
            </CardContent>
          </Card>
        </Grid>
        <Grid item xs={12} md={6}>
          <Card>
            <CardContent>
              <Typography variant="h6" gutterBottom>Rooms</Typography>
              {(r.rooms || r.reservation_rooms || []).map((room, i) => (
                <Typography key={i}>
                  {room.room?.number || room.room_number || 'TBA'} – {room.room_type?.name || 'Room'} (${((room.rate_per_night || 0) / 100).toFixed(2)}/night)
                </Typography>
              ))}
              {(!r.rooms?.length && !r.reservation_rooms?.length) && <Typography color="text.secondary">No rooms assigned</Typography>}
            </CardContent>
          </Card>
        </Grid>
      </Grid>
    </Box>
  )
}
