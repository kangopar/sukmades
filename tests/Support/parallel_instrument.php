<?php

declare(strict_types=1);

use App\Domain\Instrument\InstrumentWorkflow;
use App\Models\InstrumentQuestion;
use App\Models\InstrumentVersion;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Validation\ValidationException;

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

$actor = User::query()->find((int) $options['user_id']);

if (! $actor instanceof User) {
    fwrite(STDERR, "pengguna tidak terlihat\n");
    exit(3);
}

$workflow = $app->make(InstrumentWorkflow::class);

try {
    if ($options['action'] === 'activate') {
        $version = InstrumentVersion::query()->find((int) $options['version_id']);

        if (! $version instanceof InstrumentVersion) {
            fwrite(STDERR, "versi tidak terlihat\n");
            exit(3);
        }

        $workflow->activate($actor, $version);
    } elseif ($options['action'] === 'save') {
        $question = InstrumentQuestion::query()->find((int) $options['question_id']);

        if (! $question instanceof InstrumentQuestion) {
            fwrite(STDERR, "pertanyaan tidak terlihat\n");
            exit(3);
        }

        $workflow->saveQuestion($actor, $question, [
            'prompt' => (string) $options['prompt'],
            'direction' => 'higher_is_better',
            'options' => [
                ['label' => 'Tidak baik', 'icon_key' => 'ri-emotion-unhappy-line', 'normalized_score' => 1, 'is_not_applicable' => false],
                ['label' => 'Baik', 'icon_key' => 'ri-emotion-happy-line', 'normalized_score' => 4, 'is_not_applicable' => false],
            ],
        ]);
    } else {
        fwrite(STDERR, "aksi tidak sah\n");
        exit(2);
    }
} catch (ValidationException $exception) {
    echo 'rejected';
    exit(0);
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class.' '.$exception->getMessage()."\n");
    exit(1);
}

echo 'ok';
