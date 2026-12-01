<?php
/** Email order confirmation using Gmail SMTP, with a PDF invoice MIME attachment. */
function dreamBookSendOrderEmail(array $order): array {
    $privateConfig = __DIR__ . '/email_config.local.php';
    if (!is_file($privateConfig)) {
        return ['sent' => false, 'reason' => 'Email configuration not set up yet.'];
    }
    $config = require $privateConfig;
    if (!is_array($config) || empty($config['enabled'])) {
        return ['sent' => false, 'reason' => 'Email sending is disabled in private configuration.'];
    }
    $autoload = __DIR__ . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        return ['sent' => false, 'reason' => 'Dependencies are missing. Run composer install in the project folder.'];
    }
    require_once $autoload;
    if (empty($config['smtp_username']) || empty($config['smtp_password'])) {
        return ['sent' => false, 'reason' => 'SMTP username/password are missing in private config.'];
    }
    $customer = $order['customer'] ?? [];
    $email = trim((string)($customer['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['sent' => false, 'reason' => 'Customer email address is invalid.'];
    }
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $config['smtp_host'] ?? 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp_username'];
        $mail->Password = $config['smtp_password'];
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = (int)($config['smtp_port'] ?? 587);
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($config['from_email'] ?? $config['smtp_username'], $config['from_name'] ?? 'Dream Book Shop');
        $mail->addAddress($email, (string)($customer['name'] ?? 'Customer'));
        $mail->isHTML(true);
        $mail->Subject = 'Dream Book Shop - Order Confirmation ' . ($order['orderId'] ?? '');
        $safeName = htmlspecialchars((string)($customer['name'] ?? 'Customer'), ENT_QUOTES, 'UTF-8');
        $safeId = htmlspecialchars((string)($order['orderId'] ?? ''), ENT_QUOTES, 'UTF-8');
        $total = number_format((float)($order['total'] ?? 0), 2);
        $mail->Body = "<h2>Thank you for your order, {$safeName}!</h2><p>Your Dream Book Shop order has been confirmed.</p><p><b>Order ID:</b> {$safeId}</p><p><b>Total:</b> ৳{$total}</p><p>Your invoice PDF is attached to this email.</p><p>Thank you for shopping with Dream Book Shop.</p>";
        $mail->AltBody = "Thank you for your order. Order ID: {$order['orderId']}. Total: {$total} BDT. Your invoice PDF is attached.";

        // Generate and attach PDF invoice when Dompdf is available.
        if (class_exists('Dompdf\\Dompdf')) {
            $html = dreamBookInvoiceHtml($order);
            $pdf = new Dompdf\Dompdf();
            $pdf->loadHtml($html, 'UTF-8');
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            $mail->addStringAttachment($pdf->output(), 'invoice-' . preg_replace('/[^A-Za-z0-9_-]/', '', (string)$order['orderId']) . '.pdf', 'base64', 'application/pdf');
        }
        $mail->send();
        return ['sent' => true, 'reason' => ''];
    } catch (Throwable $e) {
        // Do not expose SMTP credentials or server errors to the customer.
        error_log('Dream Book Shop mail error: ' . $e->getMessage());
        return ['sent' => false, 'reason' => 'Email could not be sent. Check private SMTP configuration and Apache/PHP logs.'];
    }
}

function dreamBookInvoiceHtml(array $order): string {
    $customer = $order['customer'] ?? [];
    $e = function($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
    $rows = '';
    foreach (($order['items'] ?? []) as $item) {
        $amount = (float)$item['price'] * (int)$item['quantity'];
        $rows .= '<tr><td>' . $e($item['title']) . '</td><td>৳' . number_format((float)$item['price'], 2) . '</td><td>' . (int)$item['quantity'] . '</td><td>৳' . number_format($amount, 2) . '</td></tr>';
    }
    return '<!doctype html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;color:#222}h1{color:#3b275e}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{border:1px solid #ccc;padding:9px;text-align:left}th{background:#eee}.totals{text-align:right;margin-top:20px}</style></head><body><h1>DREAM BOOK SHOP</h1><p>Books that inspire. Stories that stay.</p><h2>INVOICE</h2><p><b>Order ID:</b> ' . $e($order['orderId'] ?? '') . '<br><b>Date:</b> ' . $e(substr((string)($order['createdAt'] ?? ''), 0, 10)) . '</p><h3>Customer</h3><p>' . $e($customer['name'] ?? '') . '<br>' . $e($customer['mobile'] ?? '') . '<br>' . $e($customer['email'] ?? '') . '<br>' . nl2br($e($customer['address'] ?? '')) . '</p><table><thead><tr><th>Book</th><th>Unit price</th><th>Qty</th><th>Amount</th></tr></thead><tbody>' . $rows . '</tbody></table><div class="totals"><p>Subtotal: ৳' . number_format((float)($order['subtotal'] ?? 0), 2) . '</p><p>Discount: −৳' . number_format((float)($order['discount'] ?? 0), 2) . '</p><h2>Total: ৳' . number_format((float)($order['total'] ?? 0), 2) . '</h2></div><p>Thank you for shopping with Dream Book Shop!</p></body></html>';
}
