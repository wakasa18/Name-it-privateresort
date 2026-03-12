<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservation_model extends CI_Model
{
    private $table = 'reservations';

    private function active_paid_reservation_filter()
    {
        $this->db->where('status', 'confirmed');
        $this->db->where('payment_status', 'paid');
    }

    public function is_taken($date, $package)
    {
        $this->db->where('res_date', $date);
        $this->db->where('package', $package);
        $this->active_paid_reservation_filter();

        return $this->db->count_all_results($this->table) > 0;
    }

    public function get_booked_dates_by_package($package, $fromDate, $toDate)
    {
        $this->db->select('res_date');
        $this->db->from($this->table);
        $this->db->where('package', $package);
        $this->db->where('res_date >=', $fromDate);
        $this->db->where('res_date <=', $toDate);
        $this->active_paid_reservation_filter();
        $this->db->order_by('res_date', 'ASC');

        $rows = $this->db->get()->result_array();

        return array_map(function ($r) {
            return $r['res_date'];
        }, $rows);
    }

    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function get_by_code($code)
    {
        return $this->db->where('booking_code', $code)->get($this->table)->row_array();
    }

    public function is_taken_schedule($date, $schedule)
    {
        $this->db->where('res_date', $date);
        $this->db->where('schedule', $schedule);
        $this->active_paid_reservation_filter();

        return $this->db->count_all_results($this->table) > 0;
    }

    public function get_booked_dates_by_schedule($schedule, $fromDate, $toDate)
    {
        $this->db->select('res_date');
        $this->db->from($this->table);
        $this->db->where('schedule', $schedule);
        $this->db->where('res_date >=', $fromDate);
        $this->db->where('res_date <=', $toDate);
        $this->active_paid_reservation_filter();
        $this->db->order_by('res_date', 'ASC');

        $rows = $this->db->get()->result_array();

        return array_map(function ($r) {
            return $r['res_date'];
        }, $rows);
    }

    public function save_payment_proof($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function is_blocked_by_owner($date)
    {
        return $this->db
            ->where('start_date <=', $date)
            ->where('end_date >=', $date)
            ->count_all_results('blocked_dates') > 0;
    }

    public function get_blocked_owner_dates($fromDate, $toDate)
    {
        $rows = $this->db->from('blocked_dates')
            ->where('start_date <=', $toDate)
            ->where('end_date >=', $fromDate)
            ->get()
            ->result_array();

        $dates = [];

        foreach ($rows as $row) {
            $start = strtotime($row['start_date']);
            $end = strtotime($row['end_date']);

            for ($d = $start; $d <= $end; $d = strtotime('+1 day', $d)) {
                $ymd = date('Y-m-d', $d);
                if ($ymd >= $fromDate && $ymd <= $toDate) {
                    $dates[] = $ymd;
                }
            }
        }

        return array_values(array_unique($dates));
    }

    public function is_schedule_conflict($date, $schedule)
    {
        // same-date same-schedule already blocked
        if ($this->is_taken_schedule($date, $schedule)) {
            return true;
        }

        if ($schedule === '22_9_7') {
            return $this->db
                ->where('res_date', $date)
                ->where_in('schedule', ['daytime', 'overnight', '22_9_7', '22_7_5'])
                ->where('status', 'confirmed')
                ->where('payment_status', 'paid')
                ->count_all_results($this->table) > 0;
        }

        if ($schedule === '22_7_5') {
            $nextDate = date('Y-m-d', strtotime($date . ' +1 day'));

            $sameDayConflict = $this->db
                ->where('res_date', $date)
                ->where_in('schedule', ['overnight', '22_9_7', '22_7_5'])
                ->where('status', 'confirmed')
                ->where('payment_status', 'paid')
                ->count_all_results($this->table) > 0;

            if ($sameDayConflict) {
                return true;
            }

            $nextDayConflict = $this->db
                ->where('res_date', $nextDate)
                ->where_in('schedule', ['daytime'])
                ->where('status', 'confirmed')
                ->where('payment_status', 'paid')
                ->count_all_results($this->table) > 0;

            return $nextDayConflict;
        }

        if ($schedule === 'daytime') {
            $prevDate = date('Y-m-d', strtotime($date . ' -1 day'));

            $sameDay = $this->db
                ->where('res_date', $date)
                ->where_in('schedule', ['daytime', '22_9_7'])
                ->where('status', 'confirmed')
                ->where('payment_status', 'paid')
                ->count_all_results($this->table) > 0;

            if ($sameDay) {
                return true;
            }

            $prevDay = $this->db
                ->where('res_date', $prevDate)
                ->where('schedule', '22_7_5')
                ->where('status', 'confirmed')
                ->where('payment_status', 'paid')
                ->count_all_results($this->table) > 0;

            return $prevDay;
        }

        if ($schedule === 'overnight') {
            return $this->db
                ->where('res_date', $date)
                ->where_in('schedule', ['overnight', '22_9_7', '22_7_5'])
                ->where('status', 'confirmed')
                ->where('payment_status', 'paid')
                ->count_all_results($this->table) > 0;
        }

        return false;
    }

    public function get_conflict_dates_by_schedule($schedule, $from, $to)
    {
        $dates = [];
        $start = strtotime($from);
        $end = strtotime($to);

        for ($d = $start; $d <= $end; $d = strtotime('+1 day', $d)) {
            $date = date('Y-m-d', $d);
            if ($this->is_schedule_conflict($date, $schedule)) {
                $dates[] = $date;
            }
        }

        return $dates;
    }
}