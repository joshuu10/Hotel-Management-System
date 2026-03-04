import { useState } from 'react'
import { useNavigate, useLocation } from 'react-router-dom'
import {
  Box,
  Drawer,
  AppBar,
  Toolbar,
  IconButton,
  List,
  ListItemButton,
  ListItemIcon,
  ListItemText,
  Typography,
  useTheme,
  useMediaQuery,
} from '@mui/material'
import MenuIcon from '@mui/icons-material/Menu'
import DashboardIcon from '@mui/icons-material/Dashboard'
import BookOnlineIcon from '@mui/icons-material/BookOnline'
import PeopleIcon from '@mui/icons-material/People'
import MeetingRoomIcon from '@mui/icons-material/MeetingRoom'
import BedIcon from '@mui/icons-material/Bed'
import CleaningServicesIcon from '@mui/icons-material/CleaningServices'
import BuildIcon from '@mui/icons-material/Build'
import ReceiptIcon from '@mui/icons-material/Receipt'
import AssessmentIcon from '@mui/icons-material/Assessment'
import SettingsIcon from '@mui/icons-material/Settings'
import PersonIcon from '@mui/icons-material/Person'
import { useAuth } from '../context/AuthContext'

const DRAWER_WIDTH = 260

const menuItems = [
  { path: '/', label: 'Dashboard', icon: <DashboardIcon />, permission: 'reports.view' },
  { path: '/reservations', label: 'Reservations', icon: <BookOnlineIcon />, permission: 'reservation.view' },
  { path: '/guests', label: 'Guests', icon: <PeopleIcon /> },
  { path: '/rooms', label: 'Rooms', icon: <MeetingRoomIcon /> },
  { path: '/room-types', label: 'Room Types', icon: <BedIcon /> },
  { path: '/housekeeping', label: 'Housekeeping', icon: <CleaningServicesIcon />, permission: 'housekeeping.view' },
  { path: '/maintenance', label: 'Maintenance', icon: <BuildIcon />, permission: 'maintenance.view' },
  { path: '/reports', label: 'Reports', icon: <AssessmentIcon />, permission: 'reports.view' },
  { path: '/users', label: 'Users & Roles', icon: <PersonIcon />, permission: 'users.manage' },
  { path: '/settings', label: 'Settings', icon: <SettingsIcon />, permission: 'settings.manage' },
]

export default function Layout({ children }) {
  const [open, setOpen] = useState(true)
  const theme = useTheme()
  const isMobile = useMediaQuery(theme.breakpoints.down('md'))
  const navigate = useNavigate()
  const location = useLocation()
  const { user } = useAuth()

  const canAccess = (item) => {
    if (!item.permission) return true
    const permissions = user?.permissions || []
    const roles = user?.roles || []
    if (roles.includes('Super Admin')) return true
    return permissions.includes(item.permission)
  }

  const filteredMenu = menuItems.filter(canAccess)

  const drawer = (
    <Box sx={{ py: 2, px: 1 }}>
      <Typography variant="h6" sx={{ px: 2, mb: 2, fontWeight: 700 }}>
        HMS
      </Typography>
      <List>
        {filteredMenu.map((item) => (
          <ListItemButton
            key={item.path}
            selected={location.pathname === item.path || (item.path !== '/' && location.pathname.startsWith(item.path))}
            onClick={() => navigate(item.path)}
          >
            <ListItemIcon>{item.icon}</ListItemIcon>
            <ListItemText primary={item.label} />
          </ListItemButton>
        ))}
      </List>
    </Box>
  )

  return (
    <Box sx={{ display: 'flex', minHeight: '100vh' }}>
      <AppBar position="fixed" sx={{ zIndex: (t) => t.zIndex.drawer + 1 }}>
        <Toolbar>
          <IconButton color="inherit" onClick={() => setOpen(!open)} edge="start" sx={{ mr: 2 }}>
            <MenuIcon />
          </IconButton>
          <Typography variant="h6" noWrap component="div" sx={{ flexGrow: 1 }}>
            Hotel Management System
          </Typography>
          <Typography variant="body2">{user?.name}</Typography>
        </Toolbar>
      </AppBar>
      <Drawer
        variant={isMobile ? 'temporary' : 'persistent'}
        open={isMobile ? open : true}
        onClose={() => isMobile && setOpen(false)}
        sx={{
          width: DRAWER_WIDTH,
          flexShrink: 0,
          '& .MuiDrawer-paper': {
            width: DRAWER_WIDTH,
            boxSizing: 'border-box',
            top: 64,
            height: 'calc(100% - 64px)',
            borderRight: '1px solid',
            borderColor: 'divider',
          },
        }}
      >
        {drawer}
      </Drawer>
      <Box
        component="main"
        sx={{
          flexGrow: 1,
          p: 3,
          mt: 8,
          ml: isMobile ? 0 : open ? 0 : 0,
          width: '100%',
          maxWidth: '100%',
        }}
      >
        {children}
      </Box>
    </Box>
  )
}
