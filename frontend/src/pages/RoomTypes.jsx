import { useQuery } from '@tanstack/react-query'
import { Box, Card, Typography } from '@mui/material'
import { DataGrid } from '@mui/x-data-grid'
import api from '../api/client'

export default function RoomTypes() {
  const { data, isLoading } = useQuery({
    queryKey: ['room-types'],
    queryFn: async () => {
      const res = await api.get('/room-types')
      return res.data.data || res.data || []
    },
  })

  const rows = (Array.isArray(data) ? data : []).map((r) => ({
    id: r.id,
    name: r.name,
    code: r.code,
    max_occupancy: r.max_occupancy,
    base_price: r.base_price,
    size_sqm: r.size_sqm,
  }))

  const columns = [
    { field: 'name', headerName: 'Name', flex: 1 },
    { field: 'code', headerName: 'Code', width: 100 },
    { field: 'max_occupancy', headerName: 'Max Occupancy', width: 120 },
    {
      field: 'base_price',
      headerName: 'Base Price',
      width: 120,
      valueFormatter: (v) => (v != null ? `$${(v / 100).toFixed(2)}` : ''),
    },
    { field: 'size_sqm', headerName: 'Size (m²)', width: 100 },
  ]

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Room Types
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
