<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Resort extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Manila');
        $this->load->model('Reservation_model');
    }

    private function render($view, $data = [])
    {
        $this->load->view('resort/header', $data);
        $this->load->view('resort/' . $view, $data);
        $this->load->view('resort/footer', $data);
    }

    private function get_day_type($dateYmd)
    {
        // Sunday=0, Monday=1 ... Saturday=6
        $dow = (int) date('w', strtotime($dateYmd));
        if ($dow === 0)
            return 'sunday';
        if ($dow === 6)
            return 'saturday_holiday';
        return 'weekday';
    }

    private function rates()
    {
        // Based on owner’s promo rates (Q1 2026)
        return [
            'weekday' => [
                'daytime' => 4500,
                'overnight' => 5500,
                '22_9_7' => 10000,
                '22_7_5' => 10000,
            ],
            'saturday_holiday' => [
                'daytime' => 6500,
                'overnight' => 7500,
                '22_9_7' => 14000,
                '22_7_5' => 14000,
            ],
            'sunday' => [
                'daytime' => 6500,
                'overnight' => 5500,
                // no 22hrs listed for Sunday in the owner info
            ],
        ];
    }

    private function schedule_label_to_key($label)
    {
        $map = [
            'Daytime (9AM–6PM)' => 'daytime',
            'Overnight (7PM–7AM)' => 'overnight',
            '22 Hours (9AM–7AM)' => '22_9_7',
            '22 Hours (7PM–5PM)' => '22_7_5',
        ];
        return isset($map[$label]) ? $map[$label] : null;
    }

    public function index()
    {
        $data['title'] = "Serene Infinity Private Resort";
        $this->render('home', $data);
    }

    public function rooms()
    {
        $data['title'] = "Rooms & Rates - Serene Infinity";

        $data['rooms'] = [
            [
                'name' => 'Day Tour (8AM–5PM)',
                'price' => 7500,
                'cap' => 25,
                'img' => base_url('assets/images/rooms/466658680_122181477092183133_1343036226096206592_n.jpg'),
                'desc' => 'Perfect for quick swimming + lunch with family/barkada.',
                'features' => ['Private pool', 'Kubo', 'Grill area', 'Parking']
            ],
            [
                'name' => 'Overnight (6PM–6AM)',
                'price' => 9900,
                'cap' => 20,
                'img' => base_url('assets/images/rooms/466783326_122181477836183133_4032448105870624970_n.jpg'),
                'desc' => 'Relaxing night swim, rooms included for a cozy stay.',
                'features' => ['Private pool', '2 Rooms', 'Kitchen', 'Videoke']
            ],
            [
                'name' => '24 Hours Package',
                'price' => 14900,
                'cap' => 30,
                'img' => base_url('assets/images/rooms/468205212_122182963112183133_8888308179578757564_n.jpg'),
                'desc' => 'Best value for celebrations and complete rest.',
                'features' => ['Private pool', '3 Rooms', 'Kitchen', 'Videoke', 'WiFi']
            ],
        ];

        $this->render('rooms', $data);
    }

    public function reserve()
    {
        $data['title'] = "Reserve a Slot - Serene Infinity";
        $data['schedules'] = [
            'daytime' => 'Daytime (9AM–6PM)',
            'overnight' => 'Overnight (7PM–7AM)',
            '22_9_7' => '22 Hours (9AM–7AM)',
            '22_7_5' => '22 Hours (7PM–5PM)',
        ];

        // Prefill from GET (Home search)
        $get = $this->input->get(NULL, TRUE);
        if (!empty($get)) {
            $data['old'] = $get;
            $data['prefill_notice'] = true;
        }

        // POST: submit reservation
        if ($this->input->method() === 'post') {

            $name = trim($this->input->post('full_name'));
            $email = trim($this->input->post('email'));
            $phone = trim($this->input->post('phone'));
            $date = trim($this->input->post('date'));
            $guests = (int) $this->input->post('guests');
            $note = trim($this->input->post('notes'));
            $scheduleKey = trim($this->input->post('schedule')); // now it is the KEY
            $scheduleLabel = isset($data['schedules'][$scheduleKey]) ? $data['schedules'][$scheduleKey] : null;
            $agree = $this->input->post('agree');

            $errors = [];

            if ($name === '')
                $errors[] = "Full name is required.";
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
                $errors[] = "Valid email is required.";
            if ($phone === '')
                $errors[] = "Phone number is required.";
            if ($date === '')
                $errors[] = "Reservation date is required.";
            if ($guests < 1)
                $errors[] = "Guests must be at least 1.";
            if ($scheduleKey === '' || $scheduleLabel === null)
                $errors[] = "Please choose a schedule.";
            if (!$agree)
                $errors[] = "You must agree to the policy summary before submitting.";

            // Optional: block past dates
            if ($date !== '' && strtotime($date) < strtotime(date('Y-m-d'))) {
                $errors[] = "Reservation date must be today or later.";
            }

            // Availability check
            if (empty($errors)) {
                $dayType = $this->get_day_type($date);
                $rates = $this->rates();

                if ($this->Reservation_model->is_blocked_by_owner($date)) {
                    $errors[] = "Sorry, this date is unavailable due to an owner event or blocked schedule.";
                }

                // schedule not available (example: Sunday 22hrs)
                if (!isset($rates[$dayType][$scheduleKey])) {
                    $errors[] = "Selected schedule is not available for that day.";
                } else {
                    // availability check per date + schedule
                    if ($this->Reservation_model->is_schedule_conflict($date, $scheduleKey)) {
                        $errors[] = "Sorry, that date and schedule conflicts with an existing reservation.";
                    }
                }
            }

            if (!empty($errors)) {
                $data['errors'] = $errors;
                $data['old'] = $this->input->post();
                return $this->render('reserve', $data);
            }

            // Pricing
            $dayType = $this->get_day_type($date);
            $base = (float) $this->rates()[$dayType][$scheduleKey];

            $excess = max(0, $guests - 25);
            $excessFee = $excess * 100;

            $total = $base + $excessFee;
            $down = $total * 0.50;

            // Create booking code
            $code = 'RSV-' . strtoupper(substr(md5(uniqid('', true)), 0, 8));

            $insert = [
                'booking_code' => $code,
                'full_name' => $name,
                'email' => $email,
                'phone' => $phone,
                'res_date' => $date,
                'package' => $scheduleLabel,      // keep for display
                'schedule' => $scheduleKey,        // key for logic
                'day_type' => $dayType,
                'base_price' => $base,
                'guests' => $guests,
                'excess_pax' => $excess,
                'excess_fee' => $excessFee,
                'total_amount' => $total,
                'downpayment' => $down,
                'notes' => $note ?: NULL,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $this->Reservation_model->create($insert);
            $data['booking'] = $this->Reservation_model->get_by_code($code);
            // ✅ Send booking code email
            /*$this->email->from('YOUR_GMAIL@gmail.com', 'Serene Infinity Resort');
            $this->email->to($email);
            $this->email->subject('Your Serene Infinity Booking Code: ' . $code);

            $trackUrl = base_url('index.php/resort/track?code=' . $code);
            $payUrl = base_url('index.php/resort/payment/' . $code);

            $message = '
  <div style="font-family:Arial,sans-serif;line-height:1.6;color:#0f172a;">
    <h2 style="margin:0 0 10px;">Reservation Submitted ✅</h2>
    <p>Hi ' . htmlspecialchars($name) . ',</p>
    <p>Thanks for your reservation request at <b>Serene Infinity</b>.</p>
    <p style="padding:12px;border:1px solid #e2e8f0;border-radius:12px;background:#f8fafc;">
      <b>Booking Code:</b> <span style="font-size:18px;">' . $code . '</span><br>
      <b>Date:</b> ' . htmlspecialchars($date) . '<br>
      <b>Schedule:</b> ' . htmlspecialchars($scheduleLabel) . '<br>
      <b>Guests:</b> ' . (int) $guests . '<br>
      <b>Downpayment (50%):</b> ₱' . number_format((float) $down, 2) . '
    </p>
    <p>
      Track your booking status here:<br>
      <a href="' . $trackUrl . '">' . $trackUrl . '</a>
    </p>
    <p>
      Upload payment proof here:<br>
      <a href="' . $payUrl . '">' . $payUrl . '</a>
    </p>
    <p style="color:#64748b;font-size:12px;margin-top:18px;">
      Please keep this booking code for future reference.
    </p>
  </div>
';

            $this->email->message($message);
            $this->email->send();*/ // you can ignore failures or log them
            return $this->render('booking_success', $data);
        }

        $this->render('reserve', $data);
    }
    public function booked_dates()
    {
        $schedule = trim($this->input->get('schedule', TRUE));

        if ($schedule === '') {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['ok' => false, 'dates' => []]));
        }

        $from = date('Y-m-d');
        $to = date('Y-m-d', strtotime('+350 days'));

        $reservationDates = $this->Reservation_model->get_conflict_dates_by_schedule($schedule, $from, $to);
        $ownerBlockedDates = $this->Reservation_model->get_blocked_owner_dates($from, $to);

        $dates = array_values(array_unique(array_merge($reservationDates, $ownerBlockedDates)));
        sort($dates);

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['ok' => true, 'dates' => $dates, 'from' => $from, 'to' => $to]));
    }
    public function info()
    {
        $data['title'] = "Resort Information - Serene Infinity";
        $this->render('info', $data);
    }

    public function payment($code)
    {
        $code = trim($code);
        $booking = $this->Reservation_model->get_by_code($code);

        if (!$booking)
            show_404();

        $data['title'] = "Upload Payment Proof - Serene Infinity";
        $data['booking'] = $booking;

        $this->render('payment', $data);
    }

    public function upload_payment()
    {
        if ($this->input->method() !== 'post')
            show_404();

        $code = trim($this->input->post('booking_code'));
        $method = trim($this->input->post('payment_method'));
        $ref = trim($this->input->post('payment_reference'));

        $booking = $this->Reservation_model->get_by_code($code);
        if (!$booking)
            show_404();

        $errors = [];
        if (!in_array($method, ['gcash', 'bdo', 'other'], true))
            $errors[] = "Please select a valid payment method.";
        if ($ref === '')
            $errors[] = "Reference number is required.";

        if (empty($_FILES['proof']['name']))
            $errors[] = "Please upload your payment screenshot.";

        if (!empty($errors)) {
            $data['title'] = "Upload Payment Proof - Serene Infinity";
            $data['booking'] = $booking;
            $data['errors'] = $errors;
            return $this->render('payment', $data);
        }

        // Upload config
        $config['upload_path'] = FCPATH . 'uploads/payments/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 4096; // 4MB
        $config['encrypt_name'] = true;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('proof')) {
            $data['title'] = "Upload Payment Proof - Serene Infinity";
            $data['booking'] = $booking;
            $data['errors'] = [$this->upload->display_errors('', '')];
            return $this->render('payment', $data);
        }

        $up = $this->upload->data();

        // Save relative path
        $relativePath = 'uploads/payments/' . $up['file_name'];

        $this->Reservation_model->save_payment_proof((int) $booking['id'], [
            'payment_method' => $method,
            'payment_reference' => $ref,
            'payment_proof_path' => $relativePath,
            'payment_uploaded_at' => date('Y-m-d H:i:s'),
            'payment_status' => 'unpaid', // stays unpaid until admin verifies
        ]);

        redirect(base_url('index.php/resort/payment/' . $code . '?uploaded=1'));
    }

    public function track()
    {
        $data['title'] = "Track Booking - Serene Infinity";
        $data['booking'] = null;
        $data['not_found'] = false;

        $code = trim($this->input->get('code', TRUE));

        if ($code !== '') {
            $code = strtoupper($code);
            $booking = $this->Reservation_model->get_by_code($code);

            if (!$booking) {
                $data['not_found'] = true;
            } else {
                $data['booking'] = $booking;
            }
        }

        $this->render('track', $data);
    }
    public function track_status_json()
    {
        $code = strtoupper(trim($this->input->get('code', TRUE)));

        if ($code === '') {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'ok' => false,
                    'message' => 'Missing booking code.'
                ]));
        }

        $booking = $this->Reservation_model->get_by_code($code);

        if (!$booking) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'ok' => false,
                    'message' => 'Booking not found.'
                ]));
        }

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'ok' => true,
                'booking' => $booking
            ]));
    }
}