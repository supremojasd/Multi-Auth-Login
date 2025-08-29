<?php
// Simple mail test that boots Laravel and sends a raw email using configured mailer.
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$to = env('MAIL_FROM_ADDRESS', 'test@example.com');
$subject = 'Laravel SMTP live test (' . date('c') . ')';
$body = "This is a SMTP test sent by Laravel at " . date('c') . "\n";

try {
    \Mail::raw($body, function ($m) use ($to, $subject) {
        $m->to($to)->subject($subject);
    });
    echo "MAIL_ATTEMPT: sent to {$to}\n";
} catch (Throwable $e) {
    echo "MAIL_ERROR: " . $e->getMessage() . "\n";
}

?>
