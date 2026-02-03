@extends('layouts.app')

@section('title', 'Kalender Kerja')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">📅 Kalender Kerja</h1>
        <p class="page-subtitle">Jadwal task, deadline, dan kegiatan project</p>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Task
    </a>
</div>

<!-- Filter Section -->
<div class="card" style="margin-bottom: 1rem;">
    <div style="padding: 1rem; display: flex; flex-wrap: wrap; gap: 1rem; align-items: center;">
        <strong style="color: var(--text-muted); font-size: 0.9rem;">Filter:</strong>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="meeting" checked>
            <span class="badge" style="background: #3b82f6;">🤝 Meeting</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="photoshoot" checked>
            <span class="badge" style="background: #8b5cf6;">📸 Photoshoot</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="delivery" checked>
            <span class="badge" style="background: #10b981;">📦 Delivery</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="payment" checked>
            <span class="badge" style="background: #ef4444;">💰 Payment</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="development" checked>
            <span class="badge" style="background: #06b6d4;">💻 Development</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="posting" checked>
            <span class="badge" style="background: #f59e0b;">📱 Posting</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="revision" checked>
            <span class="badge" style="background: #ec4899;">🔄 Revision</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" class="task-filter" data-type="other" checked>
            <span class="badge" style="background: #6b7280;">📋 Lainnya</span>
        </label>
    </div>
</div>

<!-- Calendar -->
<div class="card">
    <div id="calendar" style="padding: 1rem;"></div>
</div>

<!-- Task Modal -->
<div id="taskModal" class="modal" style="display:none;">
    <div class="modal-overlay" onclick="closeTaskModal()"></div>
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h3 id="modalTitle">Task Details</h3>
            <button onclick="closeTaskModal()" class="btn-close">×</button>
        </div>
        <div id="modalBody" style="padding: 1rem;"></div>
    </div>
</div>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<style>
    /* Calendar container */
    .fc {
        font-size: 0.85rem;
    }
    
    /* Calendar events - EXTRA COMPACT */
    .fc-event {
        cursor: pointer;
        margin-bottom: 1px;
        border-radius: 3px;
        border: none !important;
        font-size: 0.65rem;
        padding: 1px 4px;
        line-height: 1.2;
        max-height: 18px;
        overflow: hidden;
    }
    
    .fc-event-title {
        font-weight: 400;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 0.65rem;
    }
    
    .fc-event-time {
        font-weight: 600;
        font-size: 0.6rem;
        margin-right: 2px;
    }
    
    /* Day grid events - more compact */
    .fc-daygrid-event {
        padding: 1px 4px;
        border-radius: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-height: 18px;
        line-height: 1.3;
    }
    
    .fc-daygrid-event-dot {
        display: none; /* Hide dot, we use background color */
    }
    
    /* Make "more" link smaller */
    .fc-daygrid-more-link {
        font-size: 0.65rem;
        padding: 1px 2px;
        margin-top: 1px;
    }
    
    /* Calendar header */
    .fc-toolbar-title {
        font-size: 1.5rem !important;
        font-weight: 600;
    }
    
    .fc-button {
        padding: 0.4rem 0.8rem !important;
        font-size: 0.85rem !important;
    }
    
    /* Day numbers */
    .fc-daygrid-day-number {
        font-size: 0.9rem;
        padding: 4px;
    }
    
    /* Today highlight */
    .fc-day-today {
        background: rgba(99, 102, 241, 0.1) !important;
    }
    
    /* Modal styling */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.5);
    }
    
    .modal-content {
        position: relative;
        background: var(--card-bg);
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        max-height: 90vh;
        overflow-y: auto;
        width: 90%;
        max-width: 600px;
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--dark-border);
    }
    
    .btn-close {
        background: none;
        border: none;
        font-size: 2rem;
        cursor: pointer;
        color: var(--text-muted);
        line-height: 1;
    }
    
    .btn-close:hover {
        color: var(--text-primary);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
    let calendar;
    let allEvents = [];
    let activeFilters = new Set(['meeting', 'photoshoot', 'delivery', 'payment', 'development', 'posting', 'revision', 'other']);
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOMContentLoaded fired');
        
        // Check if FullCalendar is loaded
        if (typeof FullCalendar === 'undefined') {
            console.error('FullCalendar library not loaded!');
            alert('Calendar library failed to load. Please refresh the page.');
            return;
        }
        
        console.log('FullCalendar library loaded successfully');
        const calendarEl = document.getElementById('calendar');
        
        if (!calendarEl) {
            console.error('Calendar element not found!');
            return;
        }
        
        console.log('Calendar element found, initializing...');
        
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu',
                list: 'List'
            },
            locale: 'id',
            events: function(info, successCallback, failureCallback) {
                console.log('Fetching events from:', info.startStr, 'to:', info.endStr);
                fetch(`/calendar/events?start=${info.startStr}&end=${info.endStr}`)
                    .then(response => {
                        console.log('Response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Events data received:', data);
                        console.log('Total events:', data.length);
                        allEvents = data;
                        const filtered = filterEvents(data);
                        console.log('Filtered events:', filtered.length);
                        successCallback(filtered);
                    })
                    .catch(error => {
                        console.error('Error loading events:', error);
                        failureCallback(error);
                    });
            },
            eventClick: function(info) {
                showTaskDetail(info.event);
            },
            dateClick: function(info) {
                window.location.href = `/calendar/date/${info.dateStr}`;
            },
            eventDidMount: function(info) {
                console.log('Event mounted:', info.event.title);
            }
        });
        
        calendar.render();
        console.log('Calendar rendered successfully');
        
        // Filter handlers
        document.querySelectorAll('.task-filter').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const type = this.dataset.type;
                if (this.checked) {
                    activeFilters.add(type);
                } else {
                    activeFilters.delete(type);
                }
                console.log('Filters changed, refetching events');
                calendar.refetchEvents();
            });
        });
    });
    
    function filterEvents(events) {
        return events.filter(event => activeFilters.has(event.extendedProps.type));
    }
    
    function showTaskDetail(event) {
        const props = event.extendedProps;
        const html = `
            <div style="line-height: 1.6;">
                <p><strong>${event.title}</strong></p>
                ${props.client ? `<p><i class="fas fa-user"></i> <strong>Klien:</strong> ${props.client}</p>` : ''}
                ${props.project ? `<p><i class="fas fa-briefcase"></i> <strong>Project:</strong> ${props.project}</p>` : ''}
                <p><i class="fas fa-clock"></i> <strong>Waktu:</strong> ${event.start.toLocaleString('id-ID')}</p>
                ${props.assigned_to ? `<p><i class="fas fa-users"></i> <strong>Tim:</strong> ${props.assigned_to}</p>` : ''}
                ${props.location ? `<p><i class="fas fa-map-marker-alt"></i> <strong>Lokasi:</strong> ${props.location}</p>` : ''}
                ${props.notes ? `<p><i class="fas fa-sticky-note"></i> <strong>Catatan:</strong><br>${props.notes}</p>` : ''}
                <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
                    <a href="/tasks/${event.id}/edit" class="btn btn-sm btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    ${props.status !== 'completed' ? `
                        <form action="/tasks/${event.id}/complete" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="fas fa-check"></i> Selesai
                            </button>
                        </form>
                    ` : '<span class="badge badge-success">✓ Completed</span>'}
                </div>
            </div>
        `;
        
        document.getElementById('modalTitle').textContent = `${props.icon} ${event.title}`;
        document.getElementById('modalBody').innerHTML = html;
        document.getElementById('taskModal').style.display = 'flex';
    }
    
    function closeTaskModal() {
        document.getElementById('taskModal').style.display = 'none';
    }
</script>
@endpush
