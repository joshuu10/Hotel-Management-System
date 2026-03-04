import { useState } from 'react'
import { useQuery } from '@tanstack/react-query'
import { Box, Card, TextField, Typography, InputAdornment } from '@mui/material'
import { DataGrid } from '@mui/x-data-grid'
import SearchIcon from '@mui/icons-material/Search'
import api from '../api/client'

export default function Guests() {
  const [search, setSearch] = useState('')

  const { data, isLoading } = useQuery({
    queryKey: ['guests', search],
    queryFn: async () => {
      const params = search ? { search } : {}
      const res = await api.get('/guests', { params })
      return res.data
    },
  })

  const rows = (data?.data || data || []).map((g) => ({
    id: g.id,
    full_name: g.full_name || `${g.first_name || ''} ${g.last_name || ''}`.trim(),
    email: g.email,
    phone: g.phone,
    nationality: g.nationality,
  }))

  const columns = [
    { field: 'full_name', headerName: 'Name', flex: 1 },
    { field: 'email', headerName: 'Email', flex: 1 },
    { field: 'phone', headerName: 'Phone', width: 140 },
    { field: 'nationality', headerName: 'Nationality', width: 120 },
  ]

  return (
    <Box>
      <Typography variant="h4" fontWeight={700} gutterBottom>
        Guests
      </Typography>
      <TextField
        size="small"
        placeholder="Search guests..."
        value={search}
        onChange={(e) => setSearch(e.target.value)}
        InputProps={{
          startAdornment: (
            <InputAdornment position="start">
              <SearchIcon />
            </InputAdornment>
          ),
        }}
        sx={{ mb: 2, width: 320 }}
      />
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
