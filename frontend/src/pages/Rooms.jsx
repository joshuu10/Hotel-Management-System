import { useQuery } from '@tanstack/react-query'
import { Box, Card, Typography, Chip, Grid } from '@mui/material'
import { DataGrid } from '@mui/x-data-grid'
import api from '../api/client'

const statusColors = { available: 'success', occupied: 'warning', out_of_order: 'error', maintenance: 'default' }
const hkColors = { clean: 'success', dirty: 'warning', inspected: 'info', out_of_order: 'error' }

export default function Rooms() {
  const { data, isLoading } = useQuery({
    queryKey: ['rooms'],
    queryFn: async () => {
      const res = await api.get('/rooms')
      return res.data.data || res.data || []
    },
  })

  const rows = (Array.isArray(data) ? data : []).map((r) => ({
    id: r.id,
    number: r.number,
    floor: r.floor,
    status: r.status,
    housekeeping_status: r.housekeeping_status,
    room_type: r.room_type?.name || '-',
  }))

  const columns = [
    { field: 'number', headerName: 'Room #', width: 100 },
    { field: 'floor', headerName: 'Floor', width: 80 },
    { field: 'room_type', headerName: 'Type', flex: 1 },
    {
      field: 'status',
      headerName: 'Status',
      width: 120,
      renderCell: (params) => <Chip label={params.value} color={statusColors[params.value] || 'default'} size="small" />,
    },
    {
      field: 'housekeeping_status',
      headerName: 'Housekeeping',
      width: 130,
      renderCell: (params) => <Chip label={params.value} color={hkColors[params.value] || 'default'} size="small" />,
    },
  ]

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Rooms
      </Typography>
      <Card>
        <DataGrid
          rows={rows}
          columns={columns}
          loading={isLoading}
          pageSizeOptions={[25, 50]}
          initialState={{ pagination: { paginationModel: { pageSize: 25 } } }}
          disableRowSelectionOnClick
          autoHeight
          sx={{ border: 'none' }}
        />
      </Card>
    </Box>
  )
}
