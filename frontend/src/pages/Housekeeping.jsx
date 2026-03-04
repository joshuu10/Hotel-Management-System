import { useQuery } from '@tanstack/react-query'
import { Box, Card, Typography, Chip, Grid } from '@mui/material'
import { DataGrid } from '@mui/x-data-grid'
import api from '../api/client'

export default function Housekeeping() {
  const { data, isLoading } = useQuery({
    queryKey: ['housekeeping-tasks'],
    queryFn: async () => {
      const res = await api.get('/housekeeping/board')
      return res.data
    },
  })

  const rooms = Array.isArray(data) ? data : []
  const rows = rooms.map((r) => ({
    id: r.id,
    number: r.number,
    floor: r.floor,
    room_type: r.room_type?.name,
    status: r.status,
    housekeeping_status: r.housekeeping_status,
  }))

  const columns = [
    { field: 'number', headerName: 'Room #', width: 100 },
    { field: 'floor', headerName: 'Floor', width: 80 },
    { field: 'room_type', headerName: 'Type', flex: 1 },
    { field: 'status', headerName: 'Status', width: 110 },
    {
      field: 'housekeeping_status',
      headerName: 'Housekeeping',
      width: 130,
      renderCell: (params) => (
        <Chip
          label={params.value}
          color={params.value === 'clean' ? 'success' : params.value === 'dirty' ? 'warning' : 'default'}
          size="small"
        />
      ),
    },
  ]

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Housekeeping Board
      </Typography>
      <Card>
        <DataGrid
          rows={rows}
          columns={columns}
          loading={isLoading}
          pageSizeOptions={[25, 50]}
          disableRowSelectionOnClick
          autoHeight
          sx={{ border: 'none' }}
        />
      </Card>
    </Box>
  )
}
