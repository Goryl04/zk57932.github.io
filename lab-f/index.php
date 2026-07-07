<?php
require_once 'autoload.php';

use App\Serializer;
use App\Encoder\CsvEncoder;
use App\Encoder\JsonEncoder;
use App\Encoder\YamlEncoder;

$serializer = new Serializer();
$serializer->addEncoder(new CsvEncoder());
$serializer->addEncoder(new JsonEncoder());
$serializer->addEncoder(new YamlEncoder());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputData = $_POST['inputData'] ?? '';
    $inFormat = $_POST['inFormat'] ?? 'csv';
    $outFormat = $_POST['outFormat'] ?? 'json';

    setcookie('inputData', $inputData, time() + (86400 * 30), "/");
    setcookie('inFormat', $inFormat, time() + (86400 * 30), "/");
    setcookie('outFormat', $outFormat, time() + (86400 * 30), "/");

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$inputData = $_COOKIE['inputData'] ?? '';
$inFormat = $_COOKIE['inFormat'] ?? 'csv';
$outFormat = $_COOKIE['outFormat'] ?? 'json';
$outputData = '';

if (!empty(trim($inputData))) {
    try {
        $arrayData = $serializer->deserialize($inputData, $inFormat);
        $outputData = $serializer->serialize($arrayData, $outFormat);
    } catch (\Exception $e) {
        $outputData = $e->getMessage();
    }
}

require 'templates/layout.php';