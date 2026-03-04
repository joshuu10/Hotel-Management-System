import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { useQuery } from '@tanstack/react-query'
import {
  Box,
  Button,
  Card,
  TextField,
  Typography,
  Chip,
  IconButton,
  InputAdornment,
} from '@mui/material'
import { DataGrid } from '@mui/x-data-grid'
import AddIcon from '@mui/icons-material/Add'
import SearchIcon from '@mui/icons-material/Search'
import VisibilityIcon from '@mui/icons-material/Visibility'
import api from '../api/client'
import dayjs from 'dayjs'

const statusColors = {
  pending: 'warning',
  confirmed: 'info',
  checked_in: 'success',
  checked_out: 'default',
  cancelled: 'error',
  no_show: 'error',
}

export default function Reservations() {
  const navigate = useNavigate()
  const [search, setSearch] = useState('')
  const [statusFilter, setStatusFilter] = useState('')

  const { data, isLoading } = useQuery({
    queryKey: ['reservations', statusFilter],
    queryFn: async () => {
      const params = statusFilter ? { status: statusFilter } : {}
      const res = await api.get('/reservations', { params })
      return res.data
    },
  })

  const rows = (data?.data || data || []).map((r) => ({
    id: r.id,
    confirmation_number: r.confirmation_number,
    status: r.status,
    source: r.source,
    check_in_date: r.check_in_date,
    check_out_date: r.check_out_date,
    total_amount: r.total_amount,
    balance: r.balance,
  }))

  const filteredRows = search
    ? rows.filter(
        (r) =>
          r.confirmation_number?.toLowerCase().includes(search.toLowerCase())
      )
    : rows

  const columns = [
    { field: 'confirmation_number', headerName: 'Confirmation', width: 140 },
    {
      field: 'status',
      headerName: 'Status',
      width: 120,
      renderCell: (params) => (
        <Chip label={params.value} color={statusColors[params.value] || 'default'} size="small" />
      ),
    },
    { field: 'source', headerName: 'Source', width: 100 },
    {
      field: 'check_in_date',
      headerName: 'Check-in',
      width: 110,
      valueFormatter: (v) => (v ? dayjs(v).format('MMM D, YYYY') : ''),
    },
    {
      field: 'check_out_date',
      headerName: 'Check-out',
      width: 110,
      valueFormatter: (v) => (v ? dayjs(v).format('MMM D, YYYY') : ''),
    },
    {
      field: 'total_amount',
      headerName: 'Total',
      width: 100,
      valueFormatter: (v) => (v != null ? `$${(v / 100).toFixed(2)}` : ''),
    },
    {
      field: 'balance',
      headerName: 'Balance',
      width: 100,
      valueFormatter: (v) => (v != null ? `$${(v / 100).toFixed(2)}` : ''),
    },
    {
      field: 'actions',
      headerName: '',
      width: 60,
      sortable: false,
      renderCell: (params) => (
        <IconButton size="small" onClick={() => navigate(`/reservations/${params.row.id}`)}>
          <VisibilityIcon />
        </IconButton>
      ),
    },
  ]

  return (
    <Box>
      <Box sx={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', mb: 2, flexWrap: 'wrap', gap: 2 }}>
        <Typography variant="h4" fontWeight={700}>
          Reservations
        </Typography>
        <Box sx={{ display: 'flex', gap: 1, alignItems: 'center' }}>
          <TextField
            size="small"
            placeholder="Search confirmation..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            InputProps={{
              startAdornment: (
                <InputAdornment position="start">
                  <SearchIcon />
                </InputAdornment>
              ),
            }}
            sx={{ width: 220 }}
          />
          <Button variant="contained" startIcon={<AddIcon />} onClick={() => navigate('/reservations/new')}>
            New Reservation
          </Button>
        </Box>
      </Box>
      <Card>
        <DataGrid
          rows={filteredRows}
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
