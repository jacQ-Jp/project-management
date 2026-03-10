@extends('layouts.app')

@section('title', 'Kalender & Deadline')

@push('styles')
<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">
<style>
    /* Custom Calendar Styles */
    .fc-theme-standard .fc-scrollgrid {
        border-radius: 12px;
        overflow: hidden;
        border-color: rgba(55, 65, 81, 0.5);
    }
    
    .fc-theme-standard td, 
    .fc-theme-standard th {
        border-color: rgba(55, 65, 81, 0.3);
    }
    
    .fc-col-header-cell {
        background-color: rgba(31, 41, 55, 0.5);
        padding: 12px 0;
    }
    
    .fc-col-header-cell-cushion {
        color: #93c5fd;
        font-weight: 600;
        text-decoration: none;
        padding: 8px;
    }
    
    .fc-daygrid-day {
        background-color: rgba(17, 24, 39, 0.3);
        transition: all 0.2s ease;
    }
    
    .fc-daygrid-day:hover {
        background-color: rgba(31, 41, 55, 0.5);
    }
    
    .fc-daygrid-day.fc-day-today {
        background-color: rgba(59, 130, 246, 0.1);
    }
    
    .fc-daygrid-day-number {
        color: #e5e7eb;
        padding: 8px;
        font-weight: 500;
    }
    
    .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        color: #93c5fd;
        font-weight: 700;
    }
    
    .fc-event {
        border-radius: 6px;
        padding: 2px 6px;
        margin-bottom: 2px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        border-left: 4px solid transparent;
    }
    
    .fc-event:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .fc-event-title {
        color: white;
        font-size: 0.85rem;
    }
    
    .fc-daygrid-event-harness {
        margin-bottom: 2px;
    }
    
    .fc-button {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.8), rgba(139, 92, 246, 0.8));
        border: none;
        color: white;
        border-radius: 8px;
        padding: 6px 12px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .fc-button:hover {
        background: linear-gradient(135deg, rgba(59, 130, 246, 1), rgba(139, 92, 246, 1));
        transform: translateY(-1px);
    }
    
    .fc-button-primary:not(:disabled):active, 
    .fc-button-primary:not(:disabled).fc-button-active {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.9), rgba(99, 102, 241, 0.9));
    }
    
    .fc-button .fc-icon {
        vertical-align: middle;
    }
    
    .fc-toolbar-title {
        color: white;
        font-size: 1.4rem;
        font-weight: 700;
    }
    
    .fc-button-group {
        gap: 4px;
    }
    
    .fc-button-primary {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }
    
    /* Custom scrollbar for calendar */
    .fc-scroller::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    
    .fc-scroller::-webkit-scrollbar-track {
        background: rgba(31, 41, 55, 0.3);
        border-radius: 3px;
    }
    
    .fc-scroller::-webkit-scrollbar-thumb {
        background: rgba(59, 130, 246, 0.5);
        border-radius: 3px;
    }
    
    .fc-scroller::-webkit-scrollbar-thumb:hover {
        background: rgba(59, 130, 246, 0.7);
    }
    
    /* Modal Styles */
    #cardModal {
        backdrop-filter: blur(8px);
        background-color: rgba(0, 0, 0, 0.7);
    }
    
    #cardModal .bg-gray-800 {
        background: linear-gradient(135deg, rgba(31, 41, 55, 0.9), rgba(17, 24, 39, 0.9));
        border: 1px solid rgba(59, 130, 246, 0.3);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
    }
    
    /* Calendar header enhancement */
    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .calendar-stats {
        display: flex;
        gap: 1rem;
    }
    
    .stat-card {
        background: rgba(31, 41, 55, 0.5);
        border: 1px solid rgba(59, 130, 246, 0.2);
        border-radius: 10px;
        padding: 0.75rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .stat-card .stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stat-card .stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: white;
    }
    
    .stat-card .stat-label {
        font-size: 0.75rem;
        color: #9ca3af;
    }
    
    /* Event priority indicators */
    .priority-high {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.8), rgba(220, 38, 38, 0.8));
        border-left-color: #ef4444 !important;
    }
    
    .priority-medium {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.8), rgba(217, 119, 6, 0.8));
        border-left-color: #f59e0b !important;
    }
    
    .priority-low {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.8), rgba(5, 150, 105, 0.8));
        border-left-color: #10b981 !important;
    }
    
    /* Legend */
    .calendar-legend {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #d1d5db;
    }
    
    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 4px;
    }
    
    /* Animation for modal */
    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    #cardModal .bg-gray-800 {
        animation: modalFadeIn 0.3s ease-out;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-white mb-2 flex items-center">
            <i class="fas fa-calendar-alt mr-3 text-blue-400"></i> 
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-500">Kalender & Deadline</span>
        </h1>
        <p class="text-gray-400">Visualisasi deadline dan jadwal tugas</p>
    </div>

    <div class="calendar-header">
        <div class="calendar-stats">
            <div class="stat-card">
                <div class="stat-icon bg-gradient-to-br from-red-500 to-red-700">
                    <i class="fas fa-exclamation-circle text-white"></i>
                </div>
                <div>
                    <div class="stat-value" id="highPriorityCount">0</div>
                    <div class="stat-label">High Priority</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-gradient-to-br from-yellow-500 to-yellow-700">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <div>
                    <div class="stat-value" id="mediumPriorityCount">0</div>
                    <div class="stat-label">Medium Priority</div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon bg-gradient-to-br from-green-500 to-green-700">
                    <i class="fas fa-check-circle text-white"></i>
                </div>
                <div>
                    <div class="stat-value" id="lowPriorityCount">0</div>
                    <div class="stat-label">Low Priority</div>
                </div>
            </div>
        </div>
        
        <div>
            <button onclick="calendar.today()" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-lg hover:opacity-90 transition-opacity">
                <i class="fas fa-calendar-day mr-2"></i> Today
            </button>
        </div>
    </div>

    <div class="bg-gray-800/50 backdrop-blur-lg rounded-xl border border-gray-700/50 p-6 shadow-xl">
        <div id="calendar"></div>
        
        <div class="calendar-legend">
            <div class="legend-item">
                <div class="legend-color priority-high"></div>
                <span>High Priority</span>
            </div>
            <div class="legend-item">
                <div class="legend-color priority-medium"></div>
                <span>Medium Priority</span>
            </div>
            <div class="legend-item">
                <div class="legend-color priority-low"></div>
                <span>Low Priority</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Card -->
<div id="cardModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="bg-gray-800 rounded-xl shadow-2xl border border-gray-700 max-w-2xl w-full mx-4 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 id="modalTitle" class="text-2xl font-bold text-white"></h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div id="modalContent" class="text-gray-300"></div>
    </div>
</div>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var events = @json($events);

    // Count priorities
    let highCount = 0, mediumCount = 0, lowCount = 0;
    events.forEach(event => {
        if (event.priority === 'high') highCount++;
        else if (event.priority === 'medium') mediumCount++;
        else if (event.priority === 'low') lowCount++;
    });
    
    document.getElementById('highPriorityCount').textContent = highCount;
    document.getElementById('mediumPriorityCount').textContent = mediumCount;
    document.getElementById('lowPriorityCount').textContent = lowCount;

    window.calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: events,
        eventDidMount: function(info) {
            // Add priority class
            if (info.event.extendedProps.priority === 'high') {
                info.el.classList.add('priority-high');
            } else if (info.event.extendedProps.priority === 'medium') {
                info.el.classList.add('priority-medium');
            } else if (info.event.extendedProps.priority === 'low') {
                info.el.classList.add('priority-low');
            }
            
            // Add subtle animation
            info.el.style.opacity = '0';
            setTimeout(() => {
                info.el.style.transition = 'opacity 0.3s ease';
                info.el.style.opacity = '1';
            }, 100);
        },
        themeSystem: 'standard',
        dayMaxEvents: 3,
        displayEventTime: false,
        height: 'auto',
        firstDay: 1, // Monday
    });

    calendar.render();
});

function showCardDetails(cardId) {
    fetch(`/calendar/${cardId}/details`)
        .then(response => response.json())
        .then(card => {
            document.getElementById('modalTitle').textContent = card.card_title;
            
            let statusBadge = '';
            if (card.status === 'pending') statusBadge = '<span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-sm font-medium">Pending</span>';
            else if (card.status === 'accept') statusBadge = '<span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-sm font-medium">Accepted</span>';
            else if (card.status === 'reject') statusBadge = '<span class="px-3 py-1 bg-red-600/20 text-red-400 rounded-full text-sm font-medium">Rejected</span>';

            let priorityBadge = '';
            if (card.priority === 'high') priorityBadge = '<span class="px-3 py-1 bg-red-600/20 text-red-400 rounded-full text-sm font-medium">High</span>';
            else if (card.priority === 'medium') priorityBadge = '<span class="px-3 py-1 bg-yellow-600/20 text-yellow-400 rounded-full text-sm font-medium">Medium</span>';
            else priorityBadge = '<span class="px-3 py-1 bg-green-600/20 text-green-400 rounded-full text-sm font-medium">Low</span>';

            document.getElementById('modalContent').innerHTML = `
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <strong>Status:</strong> ${statusBadge}
                        </div>
                        <div>
                            <strong>Priority:</strong> ${priorityBadge}
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-700/50 p-3 rounded-lg">
                            <div class="text-gray-400 text-sm">Project</div>
                            <div class="font-medium">${card.board.project.project_name}</div>
                        </div>
                        <div class="bg-gray-700/50 p-3 rounded-lg">
                            <div class="text-gray-400 text-sm">Deadline</div>
                            <div class="font-medium">${new Date(card.due_date).toLocaleDateString('en-US', { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' })}</div>
                        </div>
                    </div>
                    
                    ${card.description ? `
                    <div class="bg-gray-700/50 p-3 rounded-lg">
                        <div class="text-gray-400 text-sm mb-1">Description</div>
                        <div class="text-gray-300">${card.description}</div>
                    </div>
                    ` : ''}
                    
                    <div class="bg-gray-700/50 p-3 rounded-lg">
                        <div class="text-gray-400 text-sm mb-2">Assigned to</div>
                        <div class="flex flex-wrap gap-2">
                            ${card.assignees.map(a => `
                                <div class="flex items-center gap-2 px-3 py-1 bg-blue-600/20 text-blue-400 rounded-full">
                                    <div class="w-6 h-6 rounded-full bg-blue-500 flex items-center justify-center text-xs text-white">
                                        ${a.full_name.charAt(0).toUpperCase()}
                                    </div>
                                    <span>${a.full_name}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                    
                    <div class="pt-4 flex gap-3">
                        <a href="/member/cards/${card.card_id}" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-lg hover:opacity-90 transition-opacity flex items-center">
                            <i class="fas fa-eye mr-2"></i> View Details
                        </a>
                        <button onclick="closeModal()" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            Close
                        </button>
                    </div>
                </div>
            `;
            
            document.getElementById('cardModal').classList.remove('hidden');
        });
} 

function closeModal() {
    document.getElementById('cardModal').classList.add('hidden');
}
</script>
@endsection