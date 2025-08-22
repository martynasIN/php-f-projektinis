import { useEffect, useMemo, useRef, useState } from 'react'
import axios from 'axios'

interface Room { id: number; name: string; slug: string; current_track_id?: number | null; is_playing: boolean; playback_position: number; }
interface Track { id: number; provider: string; provider_id: string; title: string; thumbnail_url?: string | null; duration?: number | null }
interface QueueItem { id: number; position: number; played: boolean; track: Track }
interface Message { id: number; content: string; created_at: string }

export default function App() {
	const [rooms, setRooms] = useState<Room[]>([])
	const [selectedRoom, setSelectedRoom] = useState<Room | null>(null)
	const [queue, setQueue] = useState<QueueItem[]>([])
	const [messages, setMessages] = useState<Message[]>([])
	const [newRoomName, setNewRoomName] = useState('')
	const [chatText, setChatText] = useState('')

	useEffect(() => {
		axios.get('/rooms').then(r => setRooms(r.data.data ?? r.data))
	}, [])

	useEffect(() => {
		if (!selectedRoom) return
		axios.get(`/rooms/${selectedRoom.id}`).then(r => {
			setSelectedRoom(r.data)
			setQueue(r.data.queue_items ?? r.data.queueItems ?? [])
			axios.get(`/rooms/${selectedRoom.id}/messages`).then(m => setMessages(m.data))
		})

		// @ts-ignore
		const echo = window.Echo
		const channel = echo.channel(`room.${selectedRoom.id}`)
			.listen('.RoomUpdated', (e: any) => {
				setSelectedRoom(e.room)
			})
			.listen('.QueueUpdated', () => {
				axios.get(`/rooms/${selectedRoom.id}`).then(r => setQueue(r.data.queue_items ?? r.data.queueItems ?? []))
			})
			.listen('.MessageCreated', (e: any) => {
				setMessages(prev => [...prev, e.message])
			})

		return () => {
			channel.stopListening('.RoomUpdated')
			channel.stopListening('.QueueUpdated')
			channel.stopListening('.MessageCreated')
		}
	}, [selectedRoom?.id])

	const createRoom = async () => {
		if (!newRoomName.trim()) return
		const r = await axios.post('/rooms', { name: newRoomName.trim() })
		setRooms(prev => [r.data, ...prev])
		setNewRoomName('')
	}

	const addYouTube = async () => {
		const url = prompt('YouTube URL or ID?')?.trim()
		if (!url || !selectedRoom) return
		// naive id parse
		const id = url.includes('youtube.com') || url.includes('youtu.be') ? (url.split('v=')[1]?.slice(0,11) || url.split('/').pop()) : url
		const title = prompt('Title?') || 'YouTube video'
		await axios.post(`/rooms/${selectedRoom.id}/queue`, {
			provider: 'youtube', provider_id: id, title
		})
	}

	const sendMessage = async () => {
		if (!chatText.trim() || !selectedRoom) return
		await axios.post(`/rooms/${selectedRoom.id}/messages`, { content: chatText.trim() })
		setChatText('')
	}

	const current = queue.find(q => !q.played) || queue[0]
	const youtubeId = current?.track.provider === 'youtube' ? current.track.provider_id : undefined

	return (
		<div style={{ display: 'grid', gridTemplateColumns: '320px 1fr', height: '100vh' }}>
			<div style={{ borderRight: '1px solid #eee', padding: 16 }}>
				<h3>Rooms</h3>
				<div style={{ display: 'flex', gap: 8 }}>
					<input value={newRoomName} onChange={e => setNewRoomName(e.target.value)} placeholder="New room name" />
					<button onClick={createRoom}>Create</button>
				</div>
				<ul>
					{rooms.map(r => (
						<li key={r.id}>
							<button onClick={() => setSelectedRoom(r)} style={{ background: selectedRoom?.id===r.id?'#eef':'#fff' }}>{r.name}</button>
						</li>
					))}
				</ul>
			</div>
			<div style={{ padding: 16 }}>
				{!selectedRoom ? (
					<p>Select a room to start</p>
				) : (
					<div style={{ display: 'grid', gridTemplateColumns: '1fr 340px', gap: 16 }}>
						<div>
							<h3>{selectedRoom.name}</h3>
							<div style={{ marginBottom: 12 }}>
								<button onClick={addYouTube}>Add YouTube</button>
							</div>
							{youtubeId && (
								<div style={{ aspectRatio: '16 / 9', marginBottom: 12 }}>
									<iframe width="100%" height="100%" src={`https://www.youtube.com/embed/${youtubeId}?autoplay=0`} title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowFullScreen />
								</div>
							)}
							<ol>
								{queue.map(q => (
									<li key={q.id}>{q.position}. {q.track.title}</li>
								))}
							</ol>
						</div>
						<div>
							<h4>Chat</h4>
							<div style={{ height: 360, overflow: 'auto', border: '1px solid #eee', padding: 8, marginBottom: 8 }}>
								{messages.map((m) => (
									<div key={m.id} style={{ marginBottom: 6 }}>{m.content}</div>
								))}
							</div>
							<div style={{ display: 'flex', gap: 8 }}>
								<input value={chatText} onChange={e => setChatText(e.target.value)} placeholder="Type a message" />
								<button onClick={sendMessage}>Send</button>
							</div>
						</div>
					</div>
				)}
			</div>
		</div>
	)
}
