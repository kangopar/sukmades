<?php

declare(strict_types=1);

use App\Domain\Survey\SubmissionWriter;
use App\Models\SurveyConfiguration;
use Illuminate\Contracts\Console\Kernel;

$options = json_decode($argv[1] ?? '', true);

if (! is_array($options)) {
    fwrite(STDERR, "perintah tidak lengkap\n");
    exit(2);
}

foreach ($options['env'] as $key => $value) {
    putenv($key.'='.$value);
    $_ENV[$key] = (string) $value;
    $_SERVER[$key] = (string) $value;
}

if (($_ENV['DB_DATABASE'] ?? '') !== 'sukmades_testing') {
    fwrite(STDERR, "basis operasional ditolak\n");
    exit(2);
}

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (config('database.connections.mysql.database') !== 'sukmades_testing') {
    fwrite(STDERR, "basis operasional ditolak\n");
    exit(2);
}
config([
    'session.driver' => 'file',
    'queue.default' => 'sync',
    'identity.nik_cipher_key' => $options['cipher_key'],
    'identity.lookup_hmac_key' => $options['hmac_key'],
]);
session()->setId($options['session_id']);
session()->start();

$configuration = SurveyConfiguration::query()->where('public_token', $options['token'])->first();

if ($configuration === null) {
    fwrite(STDERR, "konfigurasi tidak terlihat\n");
    exit(3);
}

try {
    echo $app->make(SubmissionWriter::class)->submit($configuration, $options['payload']);
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class.' '.$exception->getMessage()."\n");
    exit(1);
}
