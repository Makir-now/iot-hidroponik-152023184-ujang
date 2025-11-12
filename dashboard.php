<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Hidroponik IoT</title>
  <style>
    body { font-family: Arial; background: #f4f4f4; text-align: center; }
    h1 { margin-top: 30px; color: #2c3e50; }
    .card {
      width: 300px; margin: 40px auto; padding: 20px;
      background: #fff; border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .label { font-size: 18px; margin: 10px 0; }
    .value { font-size: 28px; font-weight: bold; }
  </style>
</head>
<body>
  <h1>🌿 Dashboard Monitoring Hidroponik</h1>
  <div class="card">
    <div class="label">Suhu:</div>
    <div class="value" id="suhu">-- °C</div>
    <div class="label">Kelembapan:</div>
    <div class="value" id="kelembapan">-- %</div>
  </div>

  <script>
    async function ambilData() {
      try {
        const res = await fetch("getdata.php");
        const data = await res.json();
        if (data.suhu !== undefined) {
          document.getElementById("suhu").textContent = data.suhu.toFixed(2) + " °C";
          document.getElementById("kelembapan").textContent = data.kelembapan.toFixed(2) + " %";
        } else {
          document.getElementById("suhu").textContent = "--";
          document.getElementById("kelembapan").textContent = "--";
        }
      } catch (err) {
        console.error("Gagal ambil data:", err);
      }
    }

    // ambil data setiap 5 detik
    ambilData();
    setInterval(ambilData, 5000);
  </script>
</body>
</html>
