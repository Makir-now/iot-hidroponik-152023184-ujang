<?php
require __DIR__ . '/vendor/autoload.php';
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

header('Content-Type: application/json');

// konfigurasi broker MQTT
$server   = 'broker.hivemq.com';
$port     = 1883;
$clientId = 'PHP_Dashboard_' . rand(1000, 9999);
$topic    = 'hidroponik/data';

// konfigurasi koneksi
$connectionSettings = (new ConnectionSettings)->setKeepAliveInterval(30);
$mqtt = new MqttClient($server, $port, $clientId);

try {
  $mqtt->connect($connectionSettings, true);

  $dataTerakhir = null;
  $timeout = time() + 5; // tunggu maksimal 5 detik

  $mqtt->subscribe($topic, function ($topic, $message) use (&$dataTerakhir, $mqtt) {
      $dataTerakhir = $message;
      $mqtt->interrupt();
  }, 0);

  while (is_null($dataTerakhir) && time() < $timeout) {
      $mqtt->loop(true);
  }

  $mqtt->disconnect();

  if ($dataTerakhir) {
      echo $dataTerakhir;
  } else {
      echo json_encode(["error" => "Tidak ada data terbaru dari broker."]);
  }
} catch (Exception $e) {
  echo json_encode(["error" => $e->getMessage()]);
}
?>
