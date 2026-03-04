import { useQuery } from '@tanstack/react-query'
import { Box, Card, Typography } from '@mui/material'
import { DataGrid } from '@mui/x-data-grid'
import api from '../api/client'

export default function Users() {
  const { data, isLoading } = useQuery({
    queryKey: ['users'],
    queryFn: async () => {
      const res = await api.get('/users')
      return res.data
    },
  })

  const list = data?.data || data || []
  const rows = (Array.isArray(list) ? list : []).map((u) => ({
    id: u.id,
    name: u.name,
    email: u.email,
    department: u.department,
    roles: (u.roles || []).join(', ') || '-',
    is_active: u.is_active,
  }))

  const columns = [
    { field: 'name', headerName: 'Name', flex: 1 },
    { field: 'email', headerName: 'Email', flex: 1 },
    { field: 'department', headerName: 'Department', width: 140 },
    { field: 'roles', headerName: 'Roles', flex: 1 },
    { field: 'is_active', headerName: 'Active', type: 'boolean', width: 80 },
  ]

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Users & Roles
      </Typography>
      <Card>
        <DataGrid
          rows={rows}
          columns={columns}
          loading={isLoading}
          pageSizeOptions={[10, 25]}
          disableRowSelectionOnClick
          autoHeight
          sx={{ border: 'none' }}
        />
      </Card>
    </Box>
  )
}
