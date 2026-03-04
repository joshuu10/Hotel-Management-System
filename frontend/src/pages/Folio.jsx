import { useParams, useNavigate } from 'react-router-dom'
import { useQuery } from '@tanstack/react-query'
import { Box, Card, CardContent, Typography, Button, Table, TableBody, TableRow, TableCell } from '@mui/material'
import ArrowBackIcon from '@mui/icons-material/ArrowBack'
import api from '../api/client'
import dayjs from 'dayjs'

export default function Folio() {
  const { id } = useParams()
  const navigate = useNavigate()

  const { data, isLoading } = useQuery({
    queryKey: ['folio', id],
    queryFn: async () => {
      const res = await api.get(`/folios/${id}`)
      return res.data.data || res.data
    },
    enabled: !!id,
  })

  if (isLoading || !data) {
    return <Box>Loading folio...</Box>
  }

  const items = data.items || []
  const payments = data.payments || []

  return (
    <Box>
      <Button startIcon={<ArrowBackIcon />} onClick={() => navigate(`/reservations/${id}`)} sx={{ mb: 2 }}>
        Back to Reservation
      </Button>
      <Card>
        <CardContent>
          <Typography variant="h5" gutterBottom>
            Folio {data.folio_number}
          </Typography>
          <Typography variant="body2" color="text.secondary">
            Total Charges: ${((data.total_charges || 0) / 100).toFixed(2)} | Payments: ${((data.total_payments || 0) / 100).toFixed(2)} | Balance: ${((data.balance || 0) / 100).toFixed(2)}
          </Typography>
          <Typography variant="h6" sx={{ mt: 2 }}>Charges</Typography>
          <Table size="small">
            <TableBody>
              {items.map((item) => (
                <TableRow key={item.id}>
                  <TableCell>{dayjs(item.transaction_date).format('MMM D')}</TableCell>
                  <TableCell>{item.description}</TableCell>
                  <TableCell>{item.quantity} × ${((item.unit_price || 0) / 100).toFixed(2)}</TableCell>
                  <TableCell align="right">${((item.total_amount || 0) / 100).toFixed(2)}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
          <Typography variant="h6" sx={{ mt: 2 }}>Payments</Typography>
          <Table size="small">
            <TableBody>
              {payments.map((p) => (
                <TableRow key={p.id}>
                  <TableCell>{p.payment_number}</TableCell>
                  <TableCell>{p.type} - {p.method}</TableCell>
                  <TableCell align="right">${((p.amount || 0) / 100).toFixed(2)}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </CardContent>
      </Card>
    </Box>
  )
}
