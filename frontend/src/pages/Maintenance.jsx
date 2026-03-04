import { useQuery } from '@tanstack/react-query'
import { Box, Card, Typography, Chip } from '@mui/material'
import { DataGrid } from '@mui/x-data-grid'
import api from '../api/client'
import dayjs from 'dayjs'

const statusColors = { open: 'info', assigned: 'warning', in_progress: 'primary', completed: 'success', closed: 'default' }

export default function Maintenance() {
  const { data, isLoading } = useQuery({
    queryKey: ['maintenance-tickets'],
    queryFn: async () => {
      const res = await api.get('/maintenance-tickets')
      return res.data
    },
  })

  const list = data?.data || data || []
  const rows = (Array.isArray(list) ? list : []).map((t) => ({
    id: t.id,
    ticket_number: t.ticket_number,
    title: t.title,
    status: t.status,
    priority: t.priority,
    room_id: t.room?.number,
    created_at: t.created_at,
  }))

  const columns = [
    { field: 'ticket_number', headerName: 'Ticket #', width: 130 },
    { field: 'title', headerName: 'Title', flex: 1 },
    { field: 'room_id', headerName: 'Room', width: 90 },
    {
      field: 'status',
      headerName: 'Status',
      width: 120,
      renderCell: (params) => <Chip label={params.value} color={statusColors[params.value] || 'default'} size="small" />,
    },
    { field: 'priority', headerName: 'Priority', width: 100 },
    {
      field: 'created_at',
      headerName: 'Created',
      width: 120,
      valueFormatter: (v) => (v ? dayjs(v).format('MMM D, YYYY') : ''),
    },
  ]

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Maintenance Tickets
      </Typography>
      <Card>
        <DataGrid
          rows={rows}
          columns={columns}
          loading={isLoading}
          pageSizeOptions={[10, 25, 50]}
          initialState={{ pagination: { paginationModel: { pageSize: 25 } } }}
          disableRowSelectionOnClick
          autoHeight
          sx={{ border: 'none' }}
        />
      </Card>
    </Box>
  )
}
