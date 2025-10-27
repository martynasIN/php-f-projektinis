import React from 'react'
import ReactDOM from 'react-dom/client'
import App from './App.tsx'
import './index.css'
import axios from 'axios'
import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

axios.defaults.baseURL = 'http://localhost:8000/api'

// @ts-ignore
window.Pusher = Pusher

// @ts-ignore
window.Echo = new Echo({
	broadcaster: 'pusher',
	key: 'local-key',
	wsHost: '127.0.0.1',
	wsPort: 8080,
	forceTLS: false,
	disabledStats: true,
	wsPath: '',
	// Enable presence channels
	authEndpoint: 'http://localhost:8000/broadcasting/auth',
	csrfToken: undefined,
});

ReactDOM.createRoot(document.getElementById('root')!).render(
  <React.StrictMode>
    <App />
  </React.StrictMode>,
)
