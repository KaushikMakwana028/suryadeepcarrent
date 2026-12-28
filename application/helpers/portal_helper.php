<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('app_default_vehicle_image')) {
    function app_default_vehicle_image()
    {
        return 'uploads/defaults/vehicle-default.svg';
    }
}

if (!function_exists('app_default_profile_image')) {
    function app_default_profile_image()
    {
        return 'uploads/defaults/profile-default.svg';
    }
}

if (!function_exists('app_vehicle_image_url')) {
    function app_vehicle_image_url($image_path = '')
    {
        return base_url(!empty($image_path) ? $image_path : app_default_vehicle_image());
    }
}

if (!function_exists('app_profile_image_url')) {
    function app_profile_image_url($image_path = '')
    {
        return base_url(!empty($image_path) ? $image_path : app_default_profile_image());
    }
}

if (!function_exists('app_user_initials')) {
    function app_user_initials($name = '')
    {
        $name = trim((string) $name);
        if ($name === '') {
            return 'U';
        }

        $parts = preg_split('/\s+/', $name);
        $initials = '';

        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }

            $initials .= strtoupper(substr($part, 0, 1));
            if (strlen($initials) >= 2) {
                break;
            }
        }

        return $initials !== '' ? $initials : 'U';
    }
}

if (!function_exists('app_booking_is_active_on_date')) {
    function app_booking_is_active_on_date($pickup_date = '', $return_date = '', $reference_date = '')
    {
        $reference_stamp = !empty($reference_date) ? strtotime($reference_date) : strtotime(date('Y-m-d'));
        $pickup_stamp = !empty($pickup_date) ? strtotime($pickup_date) : false;
        $return_stamp = !empty($return_date) ? strtotime($return_date) : false;

        if ($reference_stamp === false || $pickup_stamp === false) {
            return false;
        }

        if ($return_stamp === false) {
            $return_stamp = $pickup_stamp;
        }

        return $pickup_stamp <= $reference_stamp && $return_stamp >= $reference_stamp;
    }
}

if (!function_exists('app_booking_bill_token')) {
    function app_booking_bill_token($booking_id)
    {
        $booking_id = (int) $booking_id;
        return substr(hash_hmac('sha256', 'suryadeep_bill_' . $booking_id, 'sdcr_bill_2026_key'), 0, 24);
    }
}

if (!function_exists('app_booking_bill_url')) {
    function app_booking_bill_url($booking_id)
    {
        $booking_id = (int) $booking_id;
        if ($booking_id <= 0) {
            return '';
        }

        return base_url('booking/bill/' . $booking_id . '/' . app_booking_bill_token($booking_id));
    }
}

if (!function_exists('app_booking_confirmation_whatsapp_message')) {
    function app_booking_confirmation_whatsapp_message($booking = array())
    {
        $ci = function_exists('get_instance') ? get_instance() : null;
        $public_contact = array(
            'full_name' => '',
            'phone' => '',
        );
        if ($ci && isset($ci->General_model)) {
            $public_contact = (array) $ci->General_model->get_public_contact_details();
        }

        $booking_id = !empty($booking['booking_id']) ? (int) $booking['booking_id'] : (isset($booking['id']) ? (int) $booking['id'] : 0);
        $customer_name = trim(isset($booking['customer_name']) ? (string) $booking['customer_name'] : '');
        $pickup_location = trim(isset($booking['pickup_location']) ? (string) $booking['pickup_location'] : '');
        $drop_location = trim(isset($booking['drop_location']) ? (string) $booking['drop_location'] : '');
        $vehicle_name = trim(isset($booking['vehicle_name']) ? (string) $booking['vehicle_name'] : '');
        $registration_no = trim(isset($booking['registration_no']) ? (string) $booking['registration_no'] : '');
        $booking_code = trim(isset($booking['booking_code']) ? (string) $booking['booking_code'] : '');

        $pickup_date = !empty($booking['pickup_date']) ? date('d/m/Y', strtotime($booking['pickup_date'])) : '';
        $return_date = !empty($booking['return_date']) ? date('d/m/Y', strtotime($booking['return_date'])) : '';
        $pickup_time = !empty($booking['pickup_time']) ? date('h:i A', strtotime($booking['pickup_time'])) : '';
        $return_time = !empty($booking['return_time']) ? date('h:i A', strtotime($booking['return_time'])) : '';

        $amount = isset($booking['booking_amount']) ? (float) $booking['booking_amount'] : (isset($booking['amount']) ? (float) $booking['amount'] : 0);
        $paid_amount = isset($booking['paid_amount']) ? (float) $booking['paid_amount'] : (isset($booking['advance_amount']) ? (float) $booking['advance_amount'] : 0);
        $balance_amount = $amount > 0 ? max(0, $amount - $paid_amount) : 0;
        $is_fully_paid = ($amount > 0 && $paid_amount >= $amount);

        $support_name = trim(isset($public_contact['full_name']) ? (string) $public_contact['full_name'] : '');
        $support_phone = trim(isset($public_contact['phone']) ? (string) $public_contact['phone'] : '');
        $customer_label = $customer_name !== '' ? $customer_name . ' bhai' : 'Customer';

        $lines = array();
        $lines[] = '*SURYA DEEP CAR RENT*';
        $lines[] = 'Hello *' . $customer_label . '*,';
        $lines[] = '';
        $lines[] = $is_fully_paid
            ? 'Thank you! Your payment is complete and your trip is confirmed. Here are your booking details:'
            : 'Your trip has been confirmed! Here are your booking details:';
        $lines[] = '';

        if ($booking_code !== '') {
            $lines[] = '• *Booking ID:* ' . $booking_code;
        }

        if ($vehicle_name !== '') {
            $car_label = $vehicle_name . ($registration_no !== '' ? ' (' . $registration_no . ')' : '');
            $lines[] = '• *Car:* ' . $car_label;
        }

        if ($pickup_location !== '') {
            $lines[] = '• *Pickup:* ' . $pickup_location;
        }

        if ($drop_location !== '') {
            $lines[] = '• *Drop:* ' . $drop_location;
        }

        if ($pickup_date !== '') {
            $lines[] = '• *Pickup Date:* ' . $pickup_date . ($pickup_time !== '' ? ' ' . $pickup_time : '');
        }

        if ($return_date !== '' && ($return_date !== $pickup_date || $return_time !== '')) {
            $lines[] = '• *Return Date:* ' . $return_date . ($return_time !== '' ? ' ' . $return_time : '');
        }

        if ($amount > 0) {
            $lines[] = '• *Trip Fare:* ₹' . number_format($amount, 2);
        }

        if ($paid_amount > 0) {
            $lines[] = '• *Paid Amount:* ₹' . number_format($paid_amount, 2);
        }

        if ($amount > 0) {
            $lines[] = $is_fully_paid
                ? '• *Balance Due:* ₹0.00 (Paid in Full)'
                : '• *Balance Due:* ₹' . number_format($balance_amount, 2);
        }

        if ($is_fully_paid && $booking_id > 0) {
            $bill_url = app_booking_bill_url($booking_id);
            if ($bill_url !== '') {
                $lines[] = '';
                $lines[] = '*View / Download Bill PDF:*';
                $lines[] = $bill_url;
            }
        }

        if ($support_phone !== '') {
            $lines[] = '';
            $lines[] = 'For any support, please contact:';
            $lines[] = '*' . ($support_name !== '' ? $support_name : 'Support') . ':* ' . $support_phone;
        }

        $lines[] = '';
        $lines[] = 'Thank you for choosing us. Have a safe journey!';

        return implode("\n", $lines);
    }
}
