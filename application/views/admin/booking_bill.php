<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$booking = !empty($booking) ? $booking : array();
$customer = !empty($customer) ? $customer : array();
$vehicle = !empty($vehicle) ? $vehicle : array();
$payments = !empty($payments) ? $payments : array();
$public_contact = !empty($public_contact) ? $public_contact : array();
$auto_print = !empty($auto_print);

$booking_id = isset($booking['id']) ? (int) $booking['id'] : 0;
$booking_code = !empty($booking['booking_code']) ? $booking['booking_code'] : ('#' . $booking_id);
$invoice_no = 'INV-' . $booking_code;

$total_amount = isset($booking['amount']) ? (float) $booking['amount'] : 0.0;
$paid_amount = 0.0;
$latest_payment_date = '';

foreach ($payments as $p) {
    $paid_amount += isset($p['amount']) ? (float) $p['amount'] : 0.0;
    $p_date = !empty($p['payment_date']) ? $p['payment_date'] : (!empty($p['created_at']) ? substr($p['created_at'], 0, 10) : '');
    if ($p_date !== '' && ($latest_payment_date === '' || $p_date > $latest_payment_date)) {
        $latest_payment_date = $p_date;
    }
}

$balance_amount = max(0, $total_amount - $paid_amount);
$is_fully_paid = ($total_amount > 0 && $balance_amount <= 0.01);
$bill_date_raw = $latest_payment_date !== '' ? $latest_payment_date : date('Y-m-d');
$bill_date_formatted = date('d M Y', strtotime($bill_date_raw));

$company_name = 'SURYA DEEP CAR RENT';
$company_phone = !empty($public_contact['phone']) ? $public_contact['phone'] : '';
$company_email = !empty($public_contact['email']) ? $public_contact['email'] : '';
$company_address = !empty($public_contact['address']) ? $public_contact['address'] : 'Amreli, Gujarat';

$customer_name = !empty($customer['full_name']) ? $customer['full_name'] : (!empty($booking['customer_name']) ? $booking['customer_name'] : 'Customer');
$customer_phone = !empty($customer['phone']) ? $customer['phone'] : (!empty($booking['customer_phone']) ? $booking['customer_phone'] : 'N/A');
$customer_email = !empty($customer['email']) && strpos($customer['email'], '@local.customer') === false ? $customer['email'] : '';
$customer_address = !empty($customer['address']) ? $customer['address'] : '';
$customer_aadhaar = !empty($customer['aadhaar_number']) ? $customer['aadhaar_number'] : '';
$customer_dl = !empty($customer['driving_license_number']) ? $customer['driving_license_number'] : '';

$vehicle_name = !empty($vehicle['name']) ? $vehicle['name'] : (!empty($booking['vehicle_name']) ? $booking['vehicle_name'] : 'Vehicle');
$vehicle_reg = !empty($vehicle['registration_no']) ? $vehicle['registration_no'] : (!empty($booking['registration_no']) ? $booking['registration_no'] : '');

$pickup_date_str = !empty($booking['pickup_date']) ? date('d M Y', strtotime($booking['pickup_date'])) : 'N/A';
$return_date_str = !empty($booking['return_date']) ? date('d M Y', strtotime($booking['return_date'])) : 'N/A';
$pickup_time_str = !empty($booking['pickup_time']) ? date('h:i A', strtotime($booking['pickup_time'])) : '';
$return_time_str = !empty($booking['return_time']) ? date('h:i A', strtotime($booking['return_time'])) : '';

$booking_type = !empty($booking['booking_type']) ? $booking['booking_type'] : 'km';
$trip_mode_str = $booking_type === 'hours'
    ? ('Hour Package (' . (!empty($booking['hours_slot']) ? (int) $booking['hours_slot'] . ' Hrs' : 'Package') . ')')
    : ('KM Basis (' . (!empty($booking['estimated_km']) ? (int) $booking['estimated_km'] . ' km' : 'N/A') . ')');

$fuel_expense = isset($booking['fuel_expense']) ? (float) $booking['fuel_expense'] : 0;
$toll_expense = isset($booking['toll_expense']) ? (float) $booking['toll_expense'] : 0;
$driver_expense = isset($booking['driver_expense']) ? (float) $booking['driver_expense'] : 0;
$parking_expense = isset($booking['parking_expense']) ? (float) $booking['parking_expense'] : 0;
$accident_expense = isset($booking['accident_expense']) ? (float) $booking['accident_expense'] : 0;
$other_expenses = isset($booking['other_expenses']) ? (float) $booking['other_expenses'] : 0;
$total_expenses = $fuel_expense + $toll_expense + $driver_expense + $parking_expense + $accident_expense + $other_expenses;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo html_escape($invoice_no . ' - ' . $company_name); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Gujarati:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: #e9eff6;
            color: #0f172a;
            font-family: 'Plus Jakarta Sans', 'Noto Sans Gujarati', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .bill-toolbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: #0f172a;
            color: #fff;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.22);
        }

        .bill-toolbar-title {
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .bill-toolbar-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            background: #10b981;
            color: #fff;
        }

        .bill-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tb-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.15s ease;
        }

        .tb-btn-close {
            background: rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
        }

        .tb-btn-close:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
        }

        .tb-btn-print {
            background: #2563eb;
            color: #fff;
        }

        .tb-btn-print:hover {
            background: #1d4ed8;
        }

        .bill-container {
            max-width: 820px;
            margin: 26px auto 44px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .bill-sheet {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.09);
            border: 1px solid #dbe4f0;
            overflow: hidden;
        }

        .bill-accent-bar {
            height: 6px;
            background: linear-gradient(90deg, #0f3b74 0%, #235ea7 65%, #f1c14f 100%);
        }

        .bill-sheet-inner {
            padding: 26px 32px 28px;
        }

        /* Header */
        .bill-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 1.5px solid #e2e8f0;
        }

        .brand-block {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand-logo {
            height: 64px;
            width: auto;
            max-width: 170px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
        }

        .brand-name {
            margin: 0;
            font-size: 19px;
            font-weight: 800;
            color: #0f3b74;
            letter-spacing: 0.02em;
        }

        .brand-meta {
            margin-top: 4px;
            font-size: 11.8px;
            color: #475569;
            line-height: 1.55;
        }

        .invoice-meta-block {
            text-align: right;
            flex-shrink: 0;
        }

        .invoice-tag {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .invoice-number {
            margin-top: 4px;
            font-size: 13px;
            font-weight: 700;
            color: #1e40af;
            font-family: monospace;
        }

        .invoice-date {
            margin-top: 3px;
            font-size: 12px;
            color: #64748b;
        }

        .paid-stamp {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .paid-stamp.paid {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .paid-stamp.partial {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        /* Info Grid */
        .info-two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-top: 18px;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 13px 16px;
        }

        .info-card-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #0f3b74;
            margin-bottom: 8px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 12.2px;
            padding: 3px 0;
        }

        .info-row .k {
            color: #64748b;
            font-weight: 500;
            flex-shrink: 0;
        }

        .info-row .v {
            color: #0f172a;
            font-weight: 700;
            text-align: right;
            word-break: break-word;
        }

        /* Tables */
        .section-heading {
            margin: 18px 0 8px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #0f3b74;
        }

        .table-frame {
            border: 1px solid #dbe4f0;
            border-radius: 10px;
            overflow: hidden;
        }

        table.bill-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.3px;
            font-variant-numeric: tabular-nums;
        }

        table.bill-table th {
            background: #0f3b74;
            color: #ffffff;
            text-align: left;
            padding: 9px 12px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        table.bill-table th.right,
        table.bill-table td.right {
            text-align: right;
        }

        table.bill-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
            vertical-align: top;
        }

        table.bill-table tbody tr:last-child td {
            border-bottom: none;
        }

        table.bill-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        /* Totals */
        .totals-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            margin-top: 16px;
        }

        .thankyou-note {
            font-size: 12px;
            color: #475569;
            line-height: 1.55;
            max-width: 360px;
        }

        .thankyou-note strong {
            color: #0f3b74;
            display: block;
            margin-bottom: 2px;
        }

        .totals-box {
            width: 300px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 16px;
            font-variant-numeric: tabular-nums;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            font-size: 12.8px;
            padding: 4px 0;
            color: #334155;
        }

        .total-line.grand {
            border-top: 1.5px solid #cbd5e1;
            margin-top: 6px;
            padding-top: 8px;
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
        }

        .total-line.balance-zero {
            color: #166534;
        }

        /* Signatures */
        .signature-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            margin-top: 26px;
        }

        .sig-box {
            text-align: center;
        }

        .sig-line {
            border-top: 1.5px dashed #94a3b8;
            margin-top: 32px;
            padding-top: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
        }

        .sig-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Gujarati Terms & Conditions (Page 2) */
        .tc-page {
            page-break-before: always;
            break-before: page;
        }

        .tc-header {
            border-bottom: 2px solid #0f3b74;
            padding-bottom: 10px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .tc-title {
            margin: 0;
            font-size: 16.5px;
            font-weight: 800;
            color: #0f3b74;
            font-family: 'Noto Sans Gujarati', 'Plus Jakarta Sans', sans-serif;
        }

        .tc-subtitle {
            margin-top: 3px;
            font-size: 11.5px;
            color: #475569;
            font-family: 'Noto Sans Gujarati', 'Plus Jakarta Sans', sans-serif;
        }

        .tc-mini-logo {
            height: 42px;
            width: auto;
            object-fit: contain;
        }

        .tc-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-family: 'Noto Sans Gujarati', 'Plus Jakarta Sans', sans-serif;
        }

        .tc-item {
            display: flex;
            gap: 10px;
            padding: 6.5px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 11.3px;
            line-height: 1.48;
            color: #1e293b;
        }

        .tc-item.warn {
            background: #fffbeb;
            border-color: #fcd34d;
        }

        .tc-item.agree {
            background: #f0fdf4;
            border-color: #86efac;
        }

        .tc-num {
            flex-shrink: 0;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: #0f3b74;
            color: #fff;
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 1px;
        }

        .tc-item.warn .tc-num {
            background: #b45309;
        }

        .tc-item.agree .tc-num {
            background: #15803d;
        }

        @page {
            size: A4;
            margin: 9mm;
        }

        @media print {
            body {
                background: #ffffff;
            }

            .bill-toolbar {
                display: none !important;
            }

            .bill-container {
                margin: 0;
                max-width: 100%;
                gap: 0;
            }

            .bill-sheet {
                box-shadow: none;
                border: none;
                border-radius: 0;
            }

            .bill-sheet-inner {
                padding: 14px 16px;
            }
        }
    </style>
</head>
<body>

<div class="bill-toolbar">
    <div class="bill-toolbar-title">
        <span>Invoice / Bill: <?php echo html_escape($invoice_no); ?></span>
        <span class="bill-toolbar-badge"><?php echo $is_fully_paid ? 'PAID IN FULL' : 'PARTIAL / PENDING'; ?></span>
    </div>
    <div class="bill-toolbar-actions">
        <?php if (empty($is_public_bill)): ?>
            <a href="<?php echo base_url('admin/bookings'); ?>" class="tb-btn tb-btn-close">&larr; Back to Bookings</a>
        <?php endif; ?>
        <button type="button" class="tb-btn tb-btn-print" onclick="window.print()">Print / Save as PDF</button>
    </div>
</div>

<div class="bill-container">
    <!-- PAGE 1: INVOICE & PAYMENT RECEIPT -->
    <div class="bill-sheet">
        <div class="bill-accent-bar"></div>
        <div class="bill-sheet-inner">
            <div class="bill-header">
                <div class="brand-block">
                    <img src="<?php echo base_url('assets/home/logo.png'); ?>" alt="Surya Deep Car Rent" class="brand-logo">
                    <div>
                        <h1 class="brand-name"><?php echo html_escape($company_name); ?></h1>
                        <div class="brand-meta">
                            <?php if ($company_address !== ''): ?>
                                <div><?php echo html_escape($company_address); ?></div>
                            <?php endif; ?>
                            <?php if ($company_phone !== ''): ?>
                                <div>Phone: <strong><?php echo html_escape($company_phone); ?></strong></div>
                            <?php endif; ?>
                            <?php if ($company_email !== ''): ?>
                                <div>Email: <?php echo html_escape($company_email); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="invoice-meta-block">
                    <div class="invoice-tag">Car Rental Bill</div>
                    <div class="invoice-number"><?php echo html_escape($invoice_no); ?></div>
                    <div class="invoice-date">Bill Date: <strong><?php echo html_escape($bill_date_formatted); ?></strong></div>
                    <div class="paid-stamp <?php echo $is_fully_paid ? 'paid' : 'partial'; ?>">
                        <?php echo $is_fully_paid ? 'Paid in Full' : 'Balance Due: Rs ' . number_format($balance_amount, 2); ?>
                    </div>
                </div>
            </div>

            <div class="info-two-col">
                <div class="info-card">
                    <div class="info-card-title">Customer Details</div>
                    <div class="info-row"><span class="k">Name</span><span class="v"><?php echo html_escape($customer_name); ?></span></div>
                    <div class="info-row"><span class="k">Mobile</span><span class="v"><?php echo html_escape($customer_phone); ?></span></div>
                    <?php if ($customer_email !== ''): ?>
                        <div class="info-row"><span class="k">Email</span><span class="v"><?php echo html_escape($customer_email); ?></span></div>
                    <?php endif; ?>
                    <?php if ($customer_address !== ''): ?>
                        <div class="info-row"><span class="k">Address</span><span class="v"><?php echo html_escape($customer_address); ?></span></div>
                    <?php endif; ?>
                    <?php if ($customer_aadhaar !== ''): ?>
                        <div class="info-row"><span class="k">Aadhaar No</span><span class="v"><?php echo html_escape($customer_aadhaar); ?></span></div>
                    <?php endif; ?>
                    <?php if ($customer_dl !== ''): ?>
                        <div class="info-row"><span class="k">Driving License</span><span class="v"><?php echo html_escape($customer_dl); ?></span></div>
                    <?php endif; ?>
                </div>

                <div class="info-card">
                    <div class="info-card-title">Booking &amp; Trip Details</div>
                    <div class="info-row"><span class="k">Booking ID</span><span class="v"><?php echo html_escape($booking_code); ?></span></div>
                    <div class="info-row"><span class="k">Vehicle</span><span class="v"><?php echo html_escape($vehicle_name . ($vehicle_reg !== '' ? ' (' . $vehicle_reg . ')' : '')); ?></span></div>
                    <div class="info-row"><span class="k">Booking Type</span><span class="v"><?php echo html_escape($trip_mode_str); ?></span></div>
                    <div class="info-row"><span class="k">Pickup</span><span class="v"><?php echo html_escape($pickup_date_str . ($pickup_time_str !== '' ? ' ' . $pickup_time_str : '')); ?></span></div>
                    <div class="info-row"><span class="k">Return</span><span class="v"><?php echo html_escape($return_date_str . ($return_time_str !== '' ? ' ' . $return_time_str : '')); ?></span></div>
                    <div class="info-row"><span class="k">Route</span><span class="v"><?php echo html_escape(trim(($booking['pickup_location'] ?? '') . ' → ' . ($booking['drop_location'] ?? ''), ' →')); ?></span></div>
                    <?php if (!empty($booking['driver_number'])): ?>
                        <div class="info-row"><span class="k">Driver Phone</span><span class="v"><?php echo html_escape($booking['driver_number']); ?></span></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="section-heading">Fare &amp; Charges Summary</div>
            <div class="table-frame">
                <table class="bill-table">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Details</th>
                            <th class="right">Amount (INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Car Rental Trip Fare</strong></td>
                            <td><?php echo html_escape($vehicle_name . ' • ' . $trip_mode_str); ?></td>
                            <td class="right"><strong>₹<?php echo number_format($total_amount, 2); ?></strong></td>
                        </tr>
                        <?php if ($total_expenses > 0): ?>
                            <?php
                            $expense_items = array(
                                'Fuel Expense' => $fuel_expense,
                                'Toll Expense' => $toll_expense,
                                'Driver Expense' => $driver_expense,
                                'Parking Expense' => $parking_expense,
                                'Accident / Damage' => $accident_expense,
                                'Other Expenses' => $other_expenses,
                            );
                            foreach ($expense_items as $exp_label => $exp_val):
                                if ($exp_val <= 0) continue;
                            ?>
                                <tr>
                                    <td><?php echo html_escape($exp_label); ?></td>
                                    <td>Recorded trip expense</td>
                                    <td class="right">₹<?php echo number_format($exp_val, 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="section-heading">Payment Collection History</div>
            <div class="table-frame">
                <table class="bill-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Collection Date</th>
                            <th>Mode</th>
                            <th>Reference No</th>
                            <th>Remarks</th>
                            <th class="right">Amount (INR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($payments)): ?>
                            <?php foreach ($payments as $idx => $payment): ?>
                                <?php
                                $p_date_raw = !empty($payment['payment_date']) ? $payment['payment_date'] : (!empty($payment['created_at']) ? substr($payment['created_at'], 0, 10) : '');
                                $p_date_disp = $p_date_raw !== '' ? date('d M Y', strtotime($p_date_raw)) : 'N/A';
                                ?>
                                <tr>
                                    <td><?php echo $idx + 1; ?></td>
                                    <td><strong><?php echo html_escape($p_date_disp); ?></strong></td>
                                    <td><?php echo html_escape(!empty($payment['payment_mode']) ? $payment['payment_mode'] : 'Cash'); ?></td>
                                    <td><?php echo html_escape(!empty($payment['reference_no']) ? $payment['reference_no'] : '—'); ?></td>
                                    <td><?php echo html_escape(!empty($payment['notes']) ? $payment['notes'] : '—'); ?></td>
                                    <td class="right"><strong>₹<?php echo number_format((float) $payment['amount'], 2); ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center;color:#64748b;">No payment records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="totals-wrap">
                <div class="thankyou-note">
                    <strong>Thank you for choosing <?php echo html_escape($company_name); ?>!</strong>
                    Please review the attached Terms &amp; Conditions (નીતિ-નિયમો અને શરતો) on the next page.
                </div>

                <div class="totals-box">
                    <div class="total-line">
                        <span>Total Trip Bill</span>
                        <strong>₹<?php echo number_format($total_amount, 2); ?></strong>
                    </div>
                    <div class="total-line">
                        <span>Total Paid</span>
                        <strong>₹<?php echo number_format($paid_amount, 2); ?></strong>
                    </div>
                    <div class="total-line grand <?php echo $is_fully_paid ? 'balance-zero' : ''; ?>">
                        <span>Balance Due</span>
                        <span>₹<?php echo number_format($balance_amount, 2); ?></span>
                    </div>
                </div>
            </div>

            <div class="signature-row">
                <div class="sig-box">
                    <div class="sig-line">Customer Signature</div>
                    <div class="sig-sub"><?php echo html_escape($customer_name); ?></div>
                </div>
                <div class="sig-box">
                    <div class="sig-line">Authorized Signatory</div>
                    <div class="sig-sub"><?php echo html_escape($company_name); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- PAGE 2: GUJARATI TERMS & CONDITIONS -->
    <div class="bill-sheet tc-page">
        <div class="bill-accent-bar"></div>
        <div class="bill-sheet-inner">
            <div class="tc-header">
                <div>
                    <h2 class="tc-title">વાહન ભાડે આપવાના નીતિ-નિયમો અને શરતો</h2>
                    <div class="tc-subtitle">સૂર્ય દીપ કાર રેન્ટ, અમરેલી • બુકિંગ: <strong><?php echo html_escape($booking_code); ?></strong> • બિલ નં.: <strong><?php echo html_escape($invoice_no); ?></strong></div>
                </div>
                <img src="<?php echo base_url('assets/home/logo.png'); ?>" alt="Surya Deep Car Rent" class="tc-mini-logo">
            </div>

            <div class="tc-list">
                <div class="tc-item">
                    <span class="tc-num">૦૧</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> માત્ર લાયસન્સ ધરાવનાર વ્યક્તિને એ પણ જમા કરાવેલ ડોકયુમેન્ટવાળા વ્યક્તિને જ વાહન ચલાવવા મળશે.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૨</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> ના કોઈ પણ વાહન ચલાવતી વખતે અકસ્માતની જવાબદારી વાહન ભાડે લઈ જનાર તથા વાહન ચલાવનાર વ્યક્તિઓની રહેશે. આર્થિક નુકશાન ભાડે લઈ જનાર વ્યક્તિને ભોગવવાની રહેશે. વાહનના કોઈપણ જાતનું નુકશાનનું કામ માત્ર શો-રૂમમાં કરાવવામાં આવશે.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૩</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> નું વાહન માત્ર સગવડતાના ભાગરૂપે ઉપયોગમાં લેવાનું રહેશે, વાહન સાથે અથવા તે વાહનથી કોઈપણ ગેરકાયદેસરનું કૃત્ય કરવામાં આવશે અથવા કાયદાનો ભંગ કરશે તો કાયદેસરની કાર્યવાહી કરવામાં આવશે.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૪</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> ના વાહન ચલાવતી વખતે થયેલ જાનહાની, મૃત્યુ કે અન્ય કોઈપણ શારીરિક, આર્થિક, માનસિક નુકસાનમાં (વાહન માલિક) ની કોઈપણ જવાબદારી રહેશે નહિ.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૫</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> વાહન ચલાવતા પહેલા સંપૂર્ણ ચેક કરી લેવું. આપને લાગતી ખામીની અમો જાણ કરવાની રહેશે. વાહન પરત કરતી વખતે અમારા દ્વારા વાહન ચેક કરવામાં આવશે અને ખામી જણાય તો તેની કિંમત ભાડે લઈ જનારે ચુકવવાની રહેશે.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૬</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> નું વાહન ચલાવતી વખતે કાયદાનું સંપૂર્ણ પાલન કરવાની તકેદારી રાખવી. અમો કાયદાના ભંગ સામે આપને કયારેય સાથ આપીશું નહિ. જેની સંપૂર્ણ જવાબદારી વાહન ભાડે લેનારની રહેશે.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૭</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> વાહન ચલાવતી વખતે કોઈ પણ મુશ્કેલી જણાય કે અન્ય કોઈ મુશ્કેલી જણાય તો પ્રથમ અમોને જાણ કરવી.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૮</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> ના વાહનની બુકિંગ રકમ પરત કરવામાં આવશે નહિ અને તારીખમાં ફેરફાર કરવામાં આવશે નહિ.</div>
                </div>
                <div class="tc-item">
                    <span class="tc-num">૦૯</span>
                    <div><strong>સૂર્ય દીપ કાર રેન્ટ, અમરેલી.</strong> કાયદેસર રીતે બિઝનેસ વેપારધંધો કરતી પ્રાઈવેટ સંસ્થા છે. સંસ્થા/કંપનીનાં નામ કે પ્રતિષ્ઠાને હાનિ પહોંચાડવા યુક્ત કૃત્ય ગુનો છે. તેની સામે કાયદેસરની કાર્યવાહી કરવામાં આવશે.</div>
                </div>
                <div class="tc-item warn">
                    <span class="tc-num">૧૦</span>
                    <div>જો કોઈ કારણોસર વાહન પોલીસ દ્વારા અથવા કોઈપણ રીતે જપ્ત કરવામાં આવશે તો વાહન ભાડે રાખનારે <strong>રૂા.૧,૦૦,૦૦૦/- ડીપોઝીટ પેટે</strong> આપવાના રહેશે. જે તે સમયે વાહન છુટશે તે સમયે વાહનનું ભાડુ અને બીજા કોઈ ખર્ચ કાપીને વધેલી રકમ પરત કરવામાં આવશે. <em>(વાહન છોડાવવાની જવાબદારી વાહન ભાડે રાખનારની રહેશે.)</em></div>
                </div>
                <div class="tc-item agree">
                    <span class="tc-num">૧૧</span>
                    <div>અમો ઉપરના તમામ નીતિ-નિયમો શુદ્ધબુદ્ધિથી શાંતિથી સમજી, વિચારીને આ તમામમનું પાલન કરવાનું એ સહી કરીને લેખિત રૂપે બાંહેધરી આપીએ છીએ અને જાણતા ભુલ થાય તો અમારી જવાબદારી રહેશે. અમારી સામે કાયદેસરની કાર્યવાહી કરવાની (માલિક) ને લેખિતમાં છુટ આપીએ છીએ. તેમાં સહકાર આપીશું.</div>
                </div>
            </div>

            <div class="signature-row" style="margin-top: 18px;">
                <div class="sig-box">
                    <div class="sig-line">ગ્રાહકની સહી (Customer Signature)</div>
                    <div class="sig-sub"><?php echo html_escape($customer_name); ?></div>
                </div>
                <div class="sig-box">
                    <div class="sig-line">અધિકૃત સહી (Authorized Signatory)</div>
                    <div class="sig-sub"><?php echo html_escape($company_name); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($auto_print): ?>
<script>
    window.addEventListener('load', function() {
        var triggerPrint = function() {
            setTimeout(function() {
                window.print();
            }, 300);
        };
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(triggerPrint);
        } else {
            triggerPrint();
        }
    });
</script>
<?php endif; ?>

</body>
</html>
