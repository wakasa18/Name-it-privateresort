<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Manila');
        $this->load->model('Admin_model');
    }

    private function admin_render($view, $data = [])
    {
        $this->load->view('admin/header', $data);
        $this->load->view('admin/' . $view, $data);
        $this->load->view('admin/footer', $data);
    }

    private function require_login()
    {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect(base_url('index.php/admin/login'));
            exit;
        }
    }

    public function login()
    {
        $data['title'] = 'Admin Login - Serene Infinity';

        if ($this->input->method() === 'post') {
            $username = trim($this->input->post('username'));
            $password = (string) $this->input->post('password');

            $admin = $this->Admin_model->get_admin_by_username($username);

            if (!$admin || !password_verify($password, $admin['password_hash'])) {
                $data['error'] = 'Invalid username or password.';
                return $this->admin_render('login', $data);
            }

            $this->session->set_userdata([
                'admin_logged_in' => true,
                'admin_username' => $admin['username'],
            ]);

            redirect(base_url('index.php/admin/dashboard'));
            return;
        }

        $this->admin_render('login', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url('index.php/admin/login'));
    }

    public function dashboard()
    {
        $this->require_login();

        $from = $this->input->get('from', TRUE);
        $to = $this->input->get('to', TRUE);

        $data['title'] = 'Admin Dashboard - Serene Infinity';
        $data['from'] = $from;
        $data['to'] = $to;

        $data['stats'] = $this->Admin_model->get_stats($from ?: null, $to ?: null);

        $this->admin_render('dashboard', $data);
    }

    public function reservations()
    {
        $this->require_login();

        $filters = [
            'from' => $this->input->get('from', TRUE),
            'to' => $this->input->get('to', TRUE),
            'status' => $this->input->get('status', TRUE),
            'payment_status' => $this->input->get('payment_status', TRUE),
            'schedule' => $this->input->get('schedule', TRUE),
            'q' => $this->input->get('q', TRUE), // ✅ add this
        ];

        $data['title'] = 'Reservations - Admin';
        $data['filters'] = $filters;
        $data['rows'] = $this->Admin_model->list_reservations($filters);

        $this->admin_render('reservations', $data);
    }

    public function update_status($id)
    {
        $this->require_login();

        $id = (int) $id;
        $status = trim($this->input->post('status', TRUE));
        $reason = trim($this->input->post('cancellation_reason', TRUE));

        $allowed = ['pending', 'confirmed', 'cancelled'];

        if (!in_array($status, $allowed)) {
            show_error('Invalid status.');
        }

        $this->Admin_model->update_status($id, $status, $reason);

        redirect($_SERVER['HTTP_REFERER'] ?? base_url('index.php/admin/reservations'));
    }

    public function mark_paid($id)
    {
        $this->require_login();

        $paid = $this->input->post('paid', TRUE); // '1' or '0'
        $isPaid = ($paid === '1');

        $this->Admin_model->mark_paid((int) $id, $isPaid);
        redirect($_SERVER['HTTP_REFERER'] ?? base_url('index.php/admin/reservations'));
    }

    public function verify($id)
    {
        $this->require_login();

        $who = (string) $this->session->userdata('admin_username');
        $this->Admin_model->verify_payment((int) $id, $who);

        redirect($_SERVER['HTTP_REFERER'] ?? base_url('index.php/admin/reservations'));
    }
    public function stats_json()
    {
        $this->require_login();

        $from = $this->input->get('from', TRUE);
        $to = $this->input->get('to', TRUE);

        $stats = $this->Admin_model->get_stats($from ?: null, $to ?: null);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'ok' => true,
                'stats' => $stats
            ]));
    }

    public function reservations_json()
    {
        $this->require_login();

        $filters = [
            'from' => $this->input->get('from', TRUE),
            'to' => $this->input->get('to', TRUE),
            'status' => $this->input->get('status', TRUE),
            'payment_status' => $this->input->get('payment_status', TRUE),
            'schedule' => $this->input->get('schedule', TRUE),
            'q' => $this->input->get('q', TRUE),
        ];

        $rows = $this->Admin_model->list_reservations($filters);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'ok' => true,
                'rows' => $rows
            ]));
    }

    public function calendar()
    {
        $this->require_login();

        $data['title'] = 'Reservation Calendar - Admin';
        $this->admin_render('calendar', $data);
    }

    public function calendar_json()
    {
        $this->require_login();

        $start = $this->input->get('start', TRUE);
        $end = $this->input->get('end', TRUE);

        $rows = $this->Admin_model->get_calendar_reservations($start, $end);

        $events = [];

        foreach ($rows as $r) {
            $color = '#f59e0b'; // pending
            if ($r['status'] === 'confirmed')
                $color = '#22c55e';
            if ($r['status'] === 'cancelled')
                $color = '#ef4444';

            $events[] = [
                'id' => $r['id'],
                'title' => $r['full_name'] . ' - ' . $r['package'],
                'start' => $r['res_date'],
                'allDay' => true,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'booking_code' => $r['booking_code'],
                    'name' => $r['full_name'],
                    'phone' => $r['phone'],
                    'schedule' => $r['package'],
                    'guests' => $r['guests'],
                    'status' => $r['status'],
                    'payment_status' => $r['payment_status'],
                    'total_amount' => $r['total_amount'],
                    'downpayment' => $r['downpayment'],
                    'payment_proof_path' => $r['payment_proof_path'],
                    'cancellation_reason' => $r['cancellation_reason'] ?? '',
                ]
            ];
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($events));
    }

    public function blocked_dates_json()
    {
        $this->require_login();

        $start = $this->input->get('start', TRUE);
        $end = $this->input->get('end', TRUE);

        $rows = $this->Admin_model->get_blocked_events($start, $end);

        $events = [];

        foreach ($rows as $r) {
            $color = '#64748b';
            if ($r['event_type'] === 'owner_event')
                $color = '#8b5cf6';
            if ($r['event_type'] === 'maintenance')
                $color = '#f97316';
            if ($r['event_type'] === 'closed')
                $color = '#ef4444';
            if ($r['event_type'] === 'private_use')
                $color = '#0ea5a4';

            $events[] = [
                'id' => 'blocked_' . $r['id'],
                'title' => '[BLOCKED] ' . $r['title'],
                'start' => $r['start_date'],
                'end' => date('Y-m-d', strtotime($r['end_date'] . ' +1 day')), // FullCalendar end is exclusive
                'allDay' => true,
                'backgroundColor' => $color,
                'borderColor' => $color,
                'editable' => true,
                'extendedProps' => [
                    'source_type' => 'blocked',
                    'blocked_id' => $r['id'],
                    'event_type' => $r['event_type'],
                    'notes' => $r['notes'],
                ]
            ];
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($events));
    }

    public function create_blocked_event()
    {
        $this->require_login();

        $title = trim($this->input->post('title', TRUE));
        $type = trim($this->input->post('event_type', TRUE));
        $start = trim($this->input->post('start_date', TRUE));
        $end = trim($this->input->post('end_date', TRUE));
        $notes = trim($this->input->post('notes', TRUE));

        if ($title === '' || $start === '' || $end === '') {
            show_error('Missing required fields.');
        }

        $this->Admin_model->create_blocked_event([
            'title' => $title,
            'event_type' => in_array($type, ['owner_event', 'maintenance', 'closed', 'private_use'], true) ? $type : 'owner_event',
            'start_date' => $start,
            'end_date' => $end,
            'notes' => $notes ?: null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        redirect(base_url('index.php/admin/calendar'));
    }

    public function move_blocked_event()
    {
        $this->require_login();

        $id = (int) $this->input->post('id');
        $start = trim($this->input->post('start', TRUE));
        $end = trim($this->input->post('end', TRUE));

        if ($id < 1 || $start === '' || $end === '') {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['ok' => false]));
        }

        $this->Admin_model->update_blocked_event_dates($id, $start, $end);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['ok' => true]));
    }

    public function delete_blocked_event($id)
    {
        $this->require_login();
        $this->Admin_model->delete_blocked_event((int) $id);
        redirect(base_url('index.php/admin/calendar'));
    }

    public function create_blocked_event_ajax()
    {
        $this->require_login();

        $title = trim($this->input->post('title', TRUE));
        $type = trim($this->input->post('event_type', TRUE));
        $start = trim($this->input->post('start_date', TRUE));
        $end = trim($this->input->post('end_date', TRUE));
        $notes = trim($this->input->post('notes', TRUE));

        if ($title === '' || $start === '' || $end === '') {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'ok' => false,
                    'message' => 'Missing required fields.'
                ]));
        }

        if (strtotime($end) < strtotime($start)) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'ok' => false,
                    'message' => 'End date cannot be earlier than start date.'
                ]));
        }

        if (!in_array($type, ['owner_event', 'maintenance', 'closed', 'private_use'], true)) {
            $type = 'owner_event';
        }

        $this->Admin_model->create_blocked_event([
            'title' => $title,
            'event_type' => $type,
            'start_date' => $start,
            'end_date' => $end,
            'notes' => $notes ?: null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'ok' => true
            ]));
    }
}