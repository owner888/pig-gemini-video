<?php

declare(strict_types=1);

/*
 * The tests run against a pig checkout: its Composer autoloader brings PHPUnit and pig's own
 * classes (its test helpers too). Where pig is: $PIG_DIR, else a `pig` directory next to this
 * package.
 *
 *     PIG_DIR=~/Development/owner/pig ~/Development/owner/pig/vendor/bin/phpunit -c phpunit.xml
 *
 * HOME is pointed at a throwaway directory for the run, as pig's own suite does, so nothing a
 * test starts can write under the developer's real ~/.pig.
 */

$pig = getenv('PIG_DIR') ?: dirname(__DIR__, 2) . '/pig';
$autoload = rtrim($pig, '/') . '/vendor/autoload.php';

if (!is_file($autoload)) {
    fwrite(STDERR, "pig-gemini-video tests need a pig checkout with vendor/ installed; set PIG_DIR (tried {$pig}).\n");
    exit(1);
}

require $autoload;

// The Antigravity route is the pig-antigravity package's sign-in and client, so its tests need
// that package too: $PIG_ANTIGRAVITY_DIR, else a `pig-antigravity` directory next to this one.
// Without it they are skipped and the Gemini API key's tests still run.
$antigravity = rtrim(getenv('PIG_ANTIGRAVITY_DIR') ?: dirname(__DIR__, 2) . '/pig-antigravity', '/') . '/src/';

spl_autoload_register(static function (string $class) use ($antigravity): void {
    foreach (['PigGeminiVideo\\Test\\' => __DIR__ . '/', 'PigGeminiVideo\\' => dirname(__DIR__) . '/src/', 'PigAntigravity\\' => $antigravity] as $prefix => $directory) {
        if (str_starts_with($class, $prefix)) {
            $file = $directory . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

            if (is_file($file)) {
                require_once $file;
            }

            return;
        }
    }
});

$home = sys_get_temp_dir() . '/pig-gemini-video-test-home-' . getmypid() . '-' . bin2hex(random_bytes(3));
mkdir($home, 0o700, true);
putenv("HOME={$home}");
$_ENV['HOME'] = $_SERVER['HOME'] = $home;

register_shutdown_function(static function () use ($home): void {
    exec('rm -rf ' . escapeshellarg($home));
});
