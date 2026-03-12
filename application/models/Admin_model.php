<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function get_admin_by_username($username)
    {
        return $this->db->where('username', $username)->get('admin_users')->row_array();
    }

    public function get_stats($from = null, $to = null)
    {
        if ($from)
            $this->db->where('res_date >=', $from);
        if ($to)
            $this->db->where('res_date <=', $to);

        $total = $this->db->count_all_results('reservations');

        // Pending
        $this->db->from('reservations');
        if ($from)
            $this->db->where('res_date >=', $from);
        if ($to)
            $this->db->where('res_date <=', $to);
        $this->db->where('status', 'pending');
        $pending = $this->db->count_all_results();

        // Confirmed
        $this->db->from('reservations');
        if ($from)
            $this->db->where('res_date >=', $from);
        if ($to)
            $this->db->where('res_date <=', $to);
        $this->db->where('status', 'confirmed');
        $confirmed = $this->db->count_all_results();

        // Total earnings (sum of total_amount for confirmed or pending - you can choose)
        $this->db->select('COALESCE(SUM(total_amount),0) AS sum_total', false);
        $this->db->from('reservations');
        if ($from)
            $this->db->where('res_date >=', $from);
        if ($to)
            $this->db->where('res_date <=', $to);
        $this->db->where_in('status', ['pending', 'confirmed']);
        $sum_total = (float) $this->db->get()->row()->sum_total;

        // Paid earnings
        $this->db->select('COALESCE(SUM(paid_amount),0) AS sum_paid', false);
        $this->db->from('reservations');
        if ($from)
            $this->db->where('res_date >=', $from);
        if ($to)
            $this->db->where('res_date <=', $to);
        $this->db->where('payment_status', 'paid');
        $sum_paid = (float) $this->db->get()->row()->sum_paid;

        return compact('total', 'pending', 'confirmed', 'sum_total', 'sum_paid');
    }

    public function list_reservations($filters = [])
    {
        $this->db->from('reservations');
        $this->db->order_by('res_date', 'DESC');
        $this->db->order_by('created_at', 'DESC');

        if (!empty($filters['from']))
            $this->db->where('res_date >=', $filters['from']);
        if (!empty($filters['to']))
            $this->db->where('res_date <=', $filters['to']);
        if (!empty($filters['status']))
            $this->db->where('status', $filters['status']);
        if (!empty($filters['payment_status']))
            $this->db->where('payment_status', $filters['payment_status']);
        if (!empty($filters['schedule']))
            $this->db->where('schedule', $filters['schedule']);
        if (!empty($filters['q'])) {
            $q = $filters['q'];
            $this->db->group_start()
                ->like('booking_code', $q)
                ->or_like('full_name', $q)
                ->or_like('phone', $q)
                ->or_like('email', $q)
                ->group_end();
        }

        return $this->db->get()->result_array();
    }

    public function update_status($id, $status, $reason = null)
    {
        $data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($status === 'cancelled') {
            $data['cancellation_reason'] = $reason ?: null;

            $data['payment_status'] = 'unpaid';
            $data['paid_amount'] = 0;
            $data['paid_at'] = null;
            $data['verified_by'] = null;
            $data['verified_at'] = null;
        }

        return $this->db->where('id', $id)
            ->update('reservations', $data);
    }

    public function mark_paid($id, $isPaid)
    {
        if ($isPaid) {
            // Paid amount defaults to downpayment if not specified
            $row = $this->db->where('id', $id)->get('reservations')->row_array();
            $amount = $row ? (float) $row['downpayment'] : 0;

            return $this->db->where('id', $id)->update('reservations', [
                'payment_status' => 'paid',
                'paid_amount' => $amount,
                'paid_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->db->where('id', $id)->update('reservations', [
            'payment_status' => 'unpaid',
            'paid_amount' => 0,
            'paid_at' => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function verify_payment($id, $verifiedBy)
    {
        $row = $this->db->where('id', $id)->get('reservations')->row_array();
        if (!$row)
            return false;

        // default paid amount = downpayment (can be improved later)
        $amount = (float) $row['downpayment'];

        return $this->db->where('id', $id)->update('reservations', [
            'payment_status' => 'paid',
            'paid_amount' => $amount,
            'paid_at' => date('Y-m-d H:i:s'),
            'status' => 'confirmed',            // ✅ auto confirm
            'verified_by' => $verifiedBy,
            'verified_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function get_calendar_reservations($from = null, $to = null)
    {
        $this->db->from('reservations');
        $this->db->order_by('res_date', 'ASC');

        if ($from)
            $this->db->where('res_date >=', $from);
        if ($to)
            $this->db->where('res_date <=', $to);

        return $this->db->get()->result_array();
    }

    public function get_reservation_by_id($id)
    {
        return $this->db->where('id', $id)->get('reservations')->row_array();
    }

    public function get_blocked_events($from = null, $to = null)
    {
        $this->db->from('blocked_dates');
        $this->db->order_by('start_date', 'ASC');

        if ($from)
            $this->db->where('end_date >=', $from);
        if ($to)
            $this->db->where('start_date <=', $to);

        return $this->db->get()->result_array();
    }

    public function create_blocked_event($data)
    {
        return $this->db->insert('blocked_dates', $data);
    }

    public function update_blocked_event_dates($id, $start, $end)
    {
        return $this->db->where('id', $id)->update('blocked_dates', [
            'start_date' => $start,
            'end_date' => $end,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function delete_blocked_event($id)
    {
        return $this->db->where('id', $id)->delete('blocked_dates');
    }
}