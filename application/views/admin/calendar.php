<section class="page-head">
    <div class="container">
        <div class="dashboard-page-head">
            <div>
                <h2 class="h2">Calendar</h2>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container admin-calendar-grid">

        <!-- SIDEBAR -->
        <aside class="admin-calendar-sidebar">

            <div class="card card-pad sidebar-card">
                <div class="sidebar-card-head">
                    <div>
                        <div class="card-title">Add Blocked Date</div>
                        <div class="muted">Create owner events, maintenance, closure, or private-use blocks.</div>
                    </div>
                    <div class="side-badge">Manual</div>
                </div>

                <div class="divider"></div>

                <form method="post" action="<?= base_url('index.php/admin/create_blocked_event') ?>" class="form">
                    <div class="field">
                        <label>Title</label>
                        <input type="text" name="title" placeholder="e.g. Owner Event, Maintenance" required>
                    </div>

                    <div class="field">
                        <label>Type</label>
                        <select name="event_type">
                            <option value="owner_event">Owner Event</option>
                            <option value="maintenance">Maintenance</option>
                            <option value="closed">Closed</option>
                            <option value="private_use">Private Use</option>
                        </select>
                    </div>

                    <div class="grid2">
                        <div class="field">
                            <label>Start Date</label>
                            <input type="date" name="start_date" required>
                        </div>
                        <div class="field">
                            <label>End Date</label>
                            <input type="date" name="end_date" required>
                        </div>
                    </div>

                    <div class="field">
                        <label>Notes (optional)</label>
                        <textarea name="notes" rows="4" placeholder="Additional notes"></textarea>
                    </div>

                    <button class="btn btn-primary btn-wide" type="submit">Save Blocked Event</button>
                </form>
            </div>

            <div class="card card-pad sidebar-card">
                <div class="sidebar-card-head">
                    <div>
                        <div class="card-title">Legend</div>
                        <div class="muted">Colors used in the calendar.</div>
                    </div>
                </div>

                <div class="divider"></div>

                <div class="legend-grid">
                    <span class="legend-item"><span class="legend-dot pending"></span> Pending</span>
                    <span class="legend-item"><span class="legend-dot confirmed"></span> Confirmed</span>
                    <span class="legend-item"><span class="legend-dot cancelled"></span> Cancelled</span>
                    <span class="legend-item"><span class="legend-dot owner-event"></span> Owner Event</span>
                    <span class="legend-item"><span class="legend-dot maintenance"></span> Maintenance</span>
                    <span class="legend-item"><span class="legend-dot private-use"></span> Private Use</span>
                    <span class="legend-item"><span class="legend-dot closed"></span> Closed</span>
                </div>
            </div>

            <div class="card card-pad sidebar-card">
                <div class="sidebar-card-head">
                    <div>
                        <div class="card-title">Quick Guide</div>
                        <div class="muted">Fast ways to manage the calendar.</div>
                    </div>
                </div>

                <div class="divider"></div>

                <ul class="policy-list">
                    <li>Desktop: drag across days to open the blocked-date popup.</li>
                    <li>Mobile: tap a date to create a blocked event for that day.</li>
                    <li>Click an event to view booking or blocked-date details.</li>
                    <li>Blocked dates prevent customers from reserving those days.</li>
                </ul>
            </div>

        </aside>

        <!-- MAIN -->
        <div class="admin-calendar-main">
            <div class="card card-pad calendar-shell">
                <div class="calendar-shell-head">
                    <div>
                        <div class="card-title">Calendar View</div>
                        <div class="muted">Reservation and blocked-date scheduling.</div>
                    </div>
                </div>

                <div class="divider"></div>

                <div id="adminCalendar"></div>
            </div>
        </div>

    </div>
</section>

<style>
    .calendar-page-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
    }

    .calendar-page-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .admin-calendar-grid {
        display: grid;
        grid-template-columns: 360px minmax(0, 1fr);
        gap: 18px;
        align-items: start;
    }

    .admin-calendar-sidebar {
        display: grid;
        gap: 16px;
    }

    .sidebar-card {
        border-radius: 20px;
        box-shadow: 0 10px 28px rgba(2, 6, 23, .05);
    }

    .sidebar-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .side-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 900;
        color: #0f766e;
        background: rgba(14, 165, 164, .08);
        border: 1px solid rgba(14, 165, 164, .18);
    }

    .legend-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .legend-item {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-weight: 800;
        color: #0f172a;
        font-size: 13px;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 999px;
        display: inline-block;
        flex-shrink: 0;
    }

    .legend-dot.pending {
        background: #f59e0b;
    }

    .legend-dot.confirmed {
        background: #22c55e;
    }

    .legend-dot.cancelled {
        background: #ef4444;
    }

    .legend-dot.owner-event {
        background: #8b5cf6;
    }

    .legend-dot.maintenance {
        background: #f97316;
    }

    .legend-dot.private-use {
        background: #0ea5a4;
    }

    .legend-dot.closed {
        background: #dc2626;
    }

    .admin-calendar-main {
        min-width: 0;
    }

    .calendar-shell {
        border-radius: 24px;
        box-shadow: 0 16px 36px rgba(2, 6, 23, .06);
        min-height: 760px;
    }

    .calendar-shell-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .calendar-live-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        background: rgba(34, 197, 94, .10);
        border: 1px solid rgba(34, 197, 94, .18);
        color: #15803d;
        font-weight: 900;
        font-size: 12px;
    }

    .calendar-live-chip::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        animation: pulseLive 1.2s infinite;
    }

    @keyframes pulseLive {
        0% {
            transform: scale(1);
            opacity: 1;
        }

        50% {
            transform: scale(1.25);
            opacity: .65;
        }

        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    #adminCalendar {
        min-height: 720px;
    }

    .fc {
        --fc-border-color: rgba(226, 232, 240, .95);
        --fc-neutral-bg-color: #f8fafc;
        --fc-page-bg-color: #fff;
        --fc-list-event-hover-bg-color: #f8fafc;
    }

    .fc,
    .fc * {
        touch-action: manipulation;
    }

    .fc .fc-toolbar {
        margin-bottom: 1.25rem !important;
        gap: 10px;
        flex-wrap: wrap;
    }

    .fc .fc-toolbar-title {
        font-size: 22px;
        font-weight: 950;
        color: #0f172a;
        letter-spacing: -.2px;
    }

    .fc .fc-toolbar-chunk {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .fc .fc-button {
        background: #0ea5a4 !important;
        border-color: #0ea5a4 !important;
        box-shadow: none !important;
        border-radius: 12px !important;
        padding: .5rem .85rem !important;
        font-weight: 800 !important;
        font-size: 13px !important;
    }

    .fc .fc-button:hover {
        filter: brightness(1.04);
    }

    .fc .fc-button-primary:not(:disabled).fc-button-active {
        background: #0b8a89 !important;
        border-color: #0b8a89 !important;
    }

    .fc .fc-daygrid-day-number,
    .fc .fc-col-header-cell-cushion {
        color: #0f172a;
        font-weight: 800;
        text-decoration: none !important;
    }

    .fc .fc-day-today {
        background: rgba(14, 165, 164, .06) !important;
    }

    .fc .fc-highlight {
        background: rgba(14, 165, 164, .14) !important;
        border: 1px dashed rgba(14, 165, 164, .35);
    }

    .fc .fc-daygrid-day-frame {
        min-height: 95px;
        cursor: pointer;
    }

    .fc .fc-daygrid-day-top {
        position: relative;
        z-index: 3;
    }

    .fc .fc-daygrid-day-events {
        position: relative;
        z-index: 2;
    }

    .fc .fc-daygrid-day-number {
        padding: 6px 8px !important;
    }

    .fc .fc-daygrid-event {
        border-radius: 10px;
        padding: 3px 7px;
        font-weight: 800;
        font-size: 12px;
        box-shadow: 0 4px 10px rgba(2, 6, 23, .08);
    }

    .fc .fc-scrollgrid {
        border-radius: 18px;
        overflow: hidden;
    }

    .fc .fc-list {
        border-radius: 16px;
        overflow: hidden;
    }

    .fc .fc-list-event-title,
    .fc .fc-list-event-time {
        font-size: 13px;
    }

    #eventModal[hidden],
    #createBlockModal[hidden] {
        display: none !important;
    }

    #eventModal,
    #createBlockModal {
        position: fixed !important;
        inset: 0 !important;
        z-index: 999999 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 20px !important;
        background: rgba(15, 23, 42, .45) !important;
        backdrop-filter: blur(4px) !important;
    }

    #eventModal .event-modal-box,
    #createBlockModal .event-modal-box {
        width: min(720px, 92vw) !important;
        max-height: 85vh !important;
        overflow: auto !important;
        background: #fff !important;
        border-radius: 22px !important;
        border: 1px solid rgba(226, 232, 240, .95) !important;
        box-shadow: 0 30px 70px rgba(2, 6, 23, .28) !important;
        padding: 20px !important;
        transform: scale(.92);
        transition: transform .2s ease;
        -webkit-overflow-scrolling: touch;
    }

    #eventModal:not([hidden]) .event-modal-box,
    #createBlockModal:not([hidden]) .event-modal-box {
        transform: scale(1);
    }

    .event-modal-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .event-modal-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 1100px) {
        .admin-calendar-grid {
            grid-template-columns: 1fr;
        }

        .admin-calendar-sidebar {
            order: 2;
        }

        .admin-calendar-main {
            order: 1;
        }

        .calendar-shell {
            min-height: auto;
        }
    }

    @media (max-width: 768px) {
        .admin-calendar-grid {
            gap: 14px;
        }

        .sidebar-card,
        .calendar-shell {
            border-radius: 18px;
        }

        .calendar-shell,
        .sidebar-card {
            box-shadow: 0 10px 24px rgba(2, 6, 23, .06);
        }

        .calendar-shell-head,
        .sidebar-card-head,
        .event-modal-head {
            align-items: flex-start;
        }

        #adminCalendar {
            min-height: 560px;
        }

        .fc .fc-toolbar {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .fc .fc-toolbar-chunk {
            justify-content: center;
        }

        .fc .fc-toolbar-title {
            font-size: 18px;
            text-align: center;
            width: 100%;
        }

        .fc .fc-button {
            padding: .45rem .7rem !important;
            font-size: 12px !important;
            border-radius: 10px !important;
        }

        .fc .fc-daygrid-day-number,
        .fc .fc-col-header-cell-cushion {
            font-size: 12px;
        }

        .fc .fc-daygrid-event {
            font-size: 11px;
            padding: 2px 5px;
        }

        .fc .fc-daygrid-day-frame {
            min-height: 78px;
        }

        .legend-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px 12px;
        }

        .legend-item {
            font-size: 12px;
        }

        #eventModal,
        #createBlockModal {
            padding: 12px !important;
        }

        #eventModal .event-modal-box,
        #createBlockModal .event-modal-box {
            width: 100% !important;
            max-height: 88vh !important;
            border-radius: 18px !important;
            padding: 16px !important;
        }

        .event-modal-actions,
        .upload-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .event-modal-actions .btn,
        .upload-actions .btn {
            width: 100%;
        }

        .grid2 {
            grid-template-columns: 1fr !important;
        }

        .form .field input,
        .form .field select,
        .form .field textarea {
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .legend-grid {
            grid-template-columns: 1fr;
        }

        .fc .fc-toolbar-title {
            font-size: 16px;
        }

        .fc .fc-button {
            font-size: 11px !important;
            padding: .42rem .6rem !important;
        }

        .fc .fc-daygrid-day-frame {
            min-height: 68px;
        }

        .fc .fc-daygrid-day-number {
            font-size: 11px;
        }

        .fc .fc-daygrid-event {
            font-size: 10px;
            padding: 2px 4px;
        }

        #adminCalendar {
            min-height: 500px;
        }

        #eventModal .event-modal-box,
        #createBlockModal .event-modal-box {
            padding: 14px !important;
        }
    }
</style>

<!-- Event Details Modal -->
<div id="eventModal" hidden>
    <div class="event-modal-box">
        <div class="event-modal-head">
            <div>
                <div class="card-title">Event Details</div>
                <div class="muted">Reservation or blocked-date information.</div>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" id="closeEventModal">Close</button>
        </div>

        <div class="divider"></div>
        <div id="eventDetails"></div>
    </div>
</div>

<!-- Create Blocked Date Modal -->
<div id="createBlockModal" hidden>
    <div class="event-modal-box">
        <div class="event-modal-head">
            <div>
                <div class="card-title">Create Blocked Date</div>
                <div class="muted">Add a blocked range directly from your selected calendar dates.</div>
            </div>
            <button type="button" class="btn btn-ghost btn-sm" id="closeCreateBlockModal">Close</button>
        </div>

        <div class="divider"></div>

        <form id="createBlockForm" class="form">
            <div class="field">
                <label>Title</label>
                <input type="text" name="title" id="blockTitle" placeholder="e.g. Owner Event, Maintenance" required>
            </div>

            <div class="field">
                <label>Type</label>
                <select name="event_type" id="blockType">
                    <option value="owner_event">Owner Event</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="closed">Closed</option>
                    <option value="private_use">Private Use</option>
                </select>
            </div>

            <div class="grid2">
                <div class="field">
                    <label>Start Date</label>
                    <input type="date" name="start_date" id="blockStart" required>
                </div>
                <div class="field">
                    <label>End Date</label>
                    <input type="date" name="end_date" id="blockEnd" required>
                </div>
            </div>

            <div class="field">
                <label>Notes (optional)</label>
                <textarea name="notes" id="blockNotes" rows="4" placeholder="Additional notes"></textarea>
            </div>

            <div class="upload-actions">
                <button class="btn btn-primary" type="submit" id="saveBlockBtn">Save Blocked Event</button>
                <button class="btn btn-ghost" type="button" id="cancelCreateBlockBtn">Cancel</button>
            </div>

            <div id="createBlockMsg" class="micro" style="margin-top:10px;"></div>
        </form>
    </div>
</div>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<script>
    (function () {
        const calendarEl = document.getElementById('adminCalendar');
        const isMobile = window.innerWidth <= 768;

        const modal = document.getElementById('eventModal');
        const details = document.getElementById('eventDetails');
        const closeBtn = document.getElementById('closeEventModal');

        const createBlockModal = document.getElementById('createBlockModal');
        const closeCreateBlockModal = document.getElementById('closeCreateBlockModal');
        const cancelCreateBlockBtn = document.getElementById('cancelCreateBlockBtn');
        const createBlockForm = document.getElementById('createBlockForm');
        const createBlockMsg = document.getElementById('createBlockMsg');
        const saveBlockBtn = document.getElementById('saveBlockBtn');

        const blockTitle = document.getElementById('blockTitle');
        const blockType = document.getElementById('blockType');
        const blockStart = document.getElementById('blockStart');
        const blockEnd = document.getElementById('blockEnd');
        const blockNotes = document.getElementById('blockNotes');

        function money(v) {
            return '₱' + Number(v || 0).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function formatLocalYmd(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function setCreateMessage(text, isError) {
            createBlockMsg.textContent = text || '';
            createBlockMsg.style.color = isError ? '#dc2626' : '#64748b';
        }

        function fillBlockForm(start, end) {
            blockStart.value = start;
            blockEnd.value = end;
            blockTitle.value = '';
            blockType.value = 'owner_event';
            blockNotes.value = '';
            setCreateMessage('', false);
        }

        function openEventModal() {
            modal.hidden = false;
            document.body.style.overflow = 'hidden';
        }

        function closeEventModal() {
            modal.hidden = true;
            document.body.style.overflow = '';
        }

        function openCreateBlockModal() {
            createBlockModal.hidden = false;
            document.body.style.overflow = 'hidden';
        }

        function closeBlockModal() {
            createBlockModal.hidden = true;
            document.body.style.overflow = '';
            setCreateMessage('', false);
        }

        function openModal(event) {
            const p = event.extendedProps;

            if (p.source_type === 'blocked') {
                let endDate = event.startStr;

                if (event.end) {
                    const localEnd = new Date(event.end);
                    localEnd.setDate(localEnd.getDate() - 1);
                    endDate = formatLocalYmd(localEnd);
                }

                details.innerHTML = `
                <div class="track-badges" style="margin-bottom:12px;">
                    <span class="badge">${(p.event_type || '').replace('_', ' ')}</span>
                </div>

                <div class="info-row">
                    <div class="info-k">Title</div>
                    <div class="info-v">${event.title.replace('[BLOCKED] ', '')}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Start</div>
                    <div class="info-v">${event.startStr}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">End</div>
                    <div class="info-v">${endDate}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Notes</div>
                    <div class="info-v">${p.notes || '-'}</div>
                </div>

                <div class="divider"></div>

                <form method="post"
                      action="<?= base_url('index.php/admin/delete_blocked_event') ?>/${p.blocked_id}"
                      onsubmit="return confirm('Delete this blocked event?');">
                    <button class="btn btn-danger btn-sm" type="submit">Delete Blocked Event</button>
                </form>
            `;
            } else {
                let proofHtml = '<span class="muted">None</span>';
                if (p.payment_proof_path) {
                    proofHtml = `<a class="link" target="_blank" href="<?= base_url() ?>${p.payment_proof_path}">View Proof</a>`;
                }

                let cancelHtml = '';
                if (p.status === 'cancelled' && p.cancellation_reason) {
                    cancelHtml = `
                    <div class="info-row">
                        <div class="info-k">Reason</div>
                        <div class="info-v">${p.cancellation_reason}</div>
                    </div>
                `;
                }

                details.innerHTML = `
                <div class="track-badges" style="margin-bottom:12px;">
                    <span class="badge b-${p.status}">Status: ${p.status}</span>
                    <span class="badge b-${p.payment_status}">Payment: ${p.payment_status}</span>
                </div>

                <div class="info-row">
                    <div class="info-k">Booking Code</div>
                    <div class="info-v"><b>${p.booking_code}</b></div>
                </div>
                <div class="info-row">
                    <div class="info-k">Name</div>
                    <div class="info-v">${p.name}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Phone</div>
                    <div class="info-v">${p.phone}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Date</div>
                    <div class="info-v">${event.startStr}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Schedule</div>
                    <div class="info-v">${p.schedule}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Guests</div>
                    <div class="info-v">${p.guests}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Total</div>
                    <div class="info-v">${money(p.total_amount)}</div>
                </div>
                <div class="info-row">
                    <div class="info-k">Proof</div>
                    <div class="info-v">${proofHtml}</div>
                </div>
                ${cancelHtml}
            `;
            }

            openEventModal();
        }

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: isMobile ? 'listWeek' : 'dayGridMonth',
            selectable: !isMobile,
            editable: true,
            height: 'auto',
            longPressDelay: 120,
            selectLongPressDelay: 120,
            eventLongPressDelay: 120,
            headerToolbar: isMobile
                ? {
                    left: 'prev,next',
                    center: 'title',
                    right: 'today dayGridMonth,listWeek'
                }
                : {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,listWeek'
                },
            eventSources: [
                {
                    url: "<?= base_url('index.php/admin/calendar_json') ?>",
                    method: 'GET'
                },
                {
                    url: "<?= base_url('index.php/admin/blocked_dates_json') ?>",
                    method: 'GET'
                }
            ],
            select: function (info) {
                const start = info.startStr;
                const endDate = new Date(info.end);
                endDate.setDate(endDate.getDate() - 1);
                const end = formatLocalYmd(endDate);

                fillBlockForm(start, end);
                openCreateBlockModal();
                calendar.unselect();
            },
            dateClick: function (info) {
                if (!isMobile) return;

                fillBlockForm(info.dateStr, info.dateStr);
                openCreateBlockModal();
            },
            eventClick: function (info) {
                openModal(info.event);
            }
        });

        calendar.render();

        closeBtn.addEventListener('click', closeEventModal);
        closeCreateBlockModal.addEventListener('click', closeBlockModal);
        cancelCreateBlockBtn.addEventListener('click', closeBlockModal);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeEventModal();
        });

        createBlockModal.addEventListener('click', function (e) {
            if (e.target === createBlockModal) closeBlockModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeEventModal();
                closeBlockModal();
            }
        });

        createBlockForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const title = blockTitle.value.trim();
            const start = blockStart.value.trim();
            const end = blockEnd.value.trim();

            if (!title || !start || !end) {
                setCreateMessage('Please complete all required fields.', true);
                return;
            }

            if (end < start) {
                setCreateMessage('End date cannot be earlier than start date.', true);
                return;
            }

            setCreateMessage('Saving blocked event...', false);
            saveBlockBtn.disabled = true;

            const formData = new FormData(createBlockForm);

            fetch("<?= base_url('index.php/admin/create_blocked_event_ajax') ?>", {
                method: 'POST',
                body: formData
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (data) {
                    if (data.ok) {
                        createBlockForm.reset();
                        closeBlockModal();
                        calendar.refetchEvents();
                    } else {
                        setCreateMessage(data.message || 'Failed to save blocked event.', true);
                    }
                })
                .catch(function () {
                    setCreateMessage('Something went wrong while saving.', true);
                })
                .finally(function () {
                    saveBlockBtn.disabled = false;
                });
        });
    })();
</script>