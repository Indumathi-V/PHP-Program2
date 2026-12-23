<?php
// Automated HTTP tests for the Future Value Calculator.
// The GitHub Actions workflow starts PHP's built-in web server before this file runs.

$baseUrl = getenv('APP_URL') ?: 'http://127.0.0.1:8080';
$passed = 0;
$failed = 0;

function postForm($baseUrl, $investment, $rate, $years) {
    $data = http_build_query([
        'investment' => $investment,
        'interest_rate' => $rate,
        'years' => $years
    ]);
    $options = [
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => $data,
            'ignore_errors' => true,
            'timeout' => 10
        ]
    ];
    return file_get_contents($baseUrl . '/display_results.php', false, stream_context_create($options));
}

function check($name, $condition, $details = '') {
    global $passed, $failed;
    if ($condition) {
        echo "PASS: $name\n";
        $passed++;
    } else {
        echo "FAIL: $name" . ($details !== '' ? " - $details" : '') . "\n";
        $failed++;
    }
}

$html = postForm($baseUrl, '100', '5', '10');
check('Valid calculation returns expected future value', strpos($html, '$162.89') !== false,
      'Expected formatted future value $162.89');

check('Results page displays current date', preg_match('/This calculation was done on \d{2}\/\d{2}\/\d{4}\./', strip_tags($html)) === 1,
      'Expected a dynamically generated date in dd/mm/yyyy format');

$html = postForm($baseUrl, '0', '5', '10');
check('Zero investment is rejected', strpos($html, 'Investment must be greater than zero.') !== false);

$html = postForm($baseUrl, 'abc', '5', '10');
check('Non-numeric investment is rejected', strpos($html, 'Investment must be a valid number.') !== false);

$html = postForm($baseUrl, '100', '0', '10');
check('Zero interest rate is rejected', strpos($html, 'Rate must be greater than zero and less than or equal to 15.') !== false);

$html = postForm($baseUrl, '100', '15.1', '10');
check('Interest rate above 15 is rejected', strpos($html, 'Rate must be greater than zero and less than or equal to 15.') !== false);

$html = postForm($baseUrl, '100', '5', '0');
check('Zero years is rejected', strpos($html, 'Years must be greater than zero and less than or equal to 50.') !== false);

$html = postForm($baseUrl, '100', '5', '51');
check('Years above 50 is rejected', strpos($html, 'Years must be greater than zero and less than or equal to 50.') !== false);

$html = postForm($baseUrl, '100', '15', '50');
check('Maximum allowed rate and years are accepted', strpos($html, 'Future Value:') !== false && strpos($html, '$') !== false);

echo "\nSummary: $passed passed, $failed failed.\n";
exit($failed === 0 ? 0 : 1);
