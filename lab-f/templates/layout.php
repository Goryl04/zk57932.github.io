<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kacper Zimecki (57932) - PTW LAB F</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .container { display: flex; gap: 20px; margin-bottom: 20px; }
        .box { flex: 1; display: flex; flex-direction: column; gap: 10px; }
        textarea, pre { width: 100%; height: 400px; box-sizing: border-box; }
        pre { background: #f8f9fa; border: 1px solid #ccc; padding: 10px; overflow: auto; margin: 0; }
        select, button { padding: 8px; }
        button { width: 100%; padding: 10px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<form method="POST">
    <div class="container">
        <div class="box">
            <select name="inFormat">
                <option value="csv" <?= $inFormat == 'csv' ? 'selected' : '' ?>>CSV</option>
                <option value="ssv" <?= $inFormat == 'ssv' ? 'selected' : '' ?>>SSV</option>
                <option value="tsv" <?= $inFormat == 'tsv' ? 'selected' : '' ?>>TSV</option>
                <option value="json" <?= $inFormat == 'json' ? 'selected' : '' ?>>JSON</option>
                <option value="yml" <?= $inFormat == 'yml' ? 'selected' : '' ?>>YAML</option>
            </select>
            <textarea name="inputData"><?= htmlspecialchars($inputData) ?></textarea>
        </div>

        <div class="box">
            <select name="outFormat">
                <option value="csv" <?= $outFormat == 'csv' ? 'selected' : '' ?>>CSV</option>
                <option value="ssv" <?= $outFormat == 'ssv' ? 'selected' : '' ?>>SSV</option>
                <option value="tsv" <?= $outFormat == 'tsv' ? 'selected' : '' ?>>TSV</option>
                <option value="json" <?= $outFormat == 'json' ? 'selected' : '' ?>>JSON</option>
                <option value="yml" <?= $outFormat == 'yml' ? 'selected' : '' ?>>YAML</option>
            </select>
            <pre><?= htmlspecialchars($outputData) ?></pre>
        </div>
    </div>
    <button type="submit">Convert</button>
</form>

</body>
</html>
