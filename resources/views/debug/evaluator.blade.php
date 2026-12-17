<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Evaluator Debug</title>
</head>

<body>

    @php
        function formatPhpArray(array $data, int $indent = 0): string
        {
            $spaces = str_repeat('    ', $indent);
            $nextSpaces = str_repeat('    ', $indent + 1);

            $lines = ['['];

            foreach ($data as $key => $value) {
                $formattedKey = is_int($key) ? '' : var_export($key, true) . ' => ';

                if (is_array($value)) {
                    $formattedValue = formatPhpArray($value, $indent + 1);
                } else {
                    $formattedValue = var_export($value, true);
                }

                $lines[] = $nextSpaces . $formattedKey . $formattedValue . ',';
            }

            $lines[] = $spaces . ']';

            return implode("\n", $lines);
        }

        $arrayText = formatPhpArray(array_values($penugasan->toArray()));
    @endphp

    <h3>Data Evaluator</h3>

    <pre>{{ $arrayText }}</pre>
</body>

</html>
