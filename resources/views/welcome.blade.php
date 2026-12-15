<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arduino Store - Flight Calculator Style</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            background-color: #dbeafe;
            color: #000;
        }

        /* Banner Header */
        .header {
            background-color: #ffffff;
            border-bottom: 2px solid #0055a5;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #003366;
            letter-spacing: 1px;
        }

        .nav-links a {
            background-color: #0077cc;
            color: #ffffff;
            text-decoration: none;
            padding: 6px 12px;
            font-weight: bold;
            border: 1px solid #004488;
            margin-left: 2px;
        }

        .nav-links a:hover {
            background-color: #0055aa;
        }

        /* Container Form Tengah */
        .container {
            width: 750px;
            margin: 30px auto;
            background: #ffffff;
            border: 1px solid #99bce8;
            padding: 20px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.2);
        }

        .title-section {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            color: #e67e22;
            margin-bottom: 20px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 8px;
        }

        .form-grid {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        /* Kotak Panel Bergaya Biru Gradasi */
        .box-panel {
            flex: 1;
            border: 1px solid #0055a5;
            background: #f4f8fc;
        }

        .box-header {
            background: linear-gradient(to bottom, #0066cc, #003366);
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            padding: 6px;
            font-size: 13px;
            letter-spacing: 1px;
        }

        .box-content {
            padding: 12px;
        }

        .form-row {
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-row label {
            font-weight: bold;
            color: #333;
        }

        select, input[type="date"], input[type="text"], input[type="number"] {
            border: 1px solid #7f9db9;
            padding: 2px 4px;
            font-size: 11px;
            background-color: #fff;
        }

        /* Panel Bar Bawah */
        .panel-bar {
            background: linear-gradient(to bottom, #004080, #001a33);
            color: white;
            text-align: center;
            padding: 5px;
            font-weight: bold;
        }

        .action-area {
            text-align: center;
            margin-top: 15px;
        }

        /* Tombol Bevel Jadul */
        .btn-retro {
            background-color: #e0e0e0;
            border-top: 2px solid #ffffff;
            border-left: 2px solid #ffffff;
            border-right: 2px solid #707070;
            border-bottom: 2px solid #707070;
            padding: 3px 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 12px;
        }

        .btn-retro:active {
            border-top: 2px solid #707070;
            border-left: 2px solid #707070;
            border-right: 2px solid #ffffff;
            border-bottom: 2px solid #ffffff;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            background: #0077cc;
            color: white;
            padding: 6px 15px;
            font-size: 11px;
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>ARDUINO STORE SYSTEM</h1>
        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#">Components</a>
            <a href="#">Order Check</a>
        </div>
    </div>

    <div class="container">
        <div class="title-section">
            Pemesanan Komponen Mikrokontroler
        </div>

        <form action="/" method="GET">
            <div class="form-grid">
                <!-- Panel Kiri: Komponen -->
                <div class="box-panel">
                    <div class="box-header">PILIH PRODUK</div>
                    <div class="box-content">
                        <div class="form-row">
                            <label>Kategori:</label>
                            <select>
                                <option>Mikrokontroler Board</option>
                                <option>Sensor Modul</option>
                                <option>Actuator & Servo</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <label>Model Board:</label>
                            <select>
                                <option>Arduino Uno R3</option>
                                <option>Arduino Nano</option>
                                <option>Arduino Mega 2560</option>
                                <option>ESP32 Dev Module</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <label>Jumlah Unit:</label>
                            <input type="number" value="1" min="1" style="width: 60px;">
                        </div>
                    </div>
                </div>

                <!-- Panel Kanan: Pengiriman -->
                <div class="box-panel">
                    <div class="box-header">ALAMAT TUJUAN</div>
                    <div class="box-content">
                        <div class="form-row">
                            <label>Kota Tujuan:</label>
                            <select>
                                <option>Jakarta</option>
                                <option>Bandung</option>
                                <option>Surabaya</option>
                                <option>Yogyakarta</option>
                            </select>
                        </div>
                        <div class="form-row">
                            <label>Tanggal Kirim:</label>
                            <input type="date" value="2026-10-23">
                        </div>
                        <div class="form-row">
                            <label>Kurir:</label>
                            <select>
                                <option>Reguler (2-3 Hari)</option>
                                <option>Express (1 Hari)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel-bar">
                Metode Pembayaran:
                <select style="font-size: 11px;">
                    <option>Transfer Bank Otomatis</option>
                    <option>Cash On Delivery (COD)</option>
                </select>
            </div>

            <div class="action-area">
                <span style="font-size: 11px;">Hitung estimasi total & biaya kirim: </span>
                <button type="button" class="btn-retro">Calculate</button>
            </div>
        </form>
    </div>

    <div class="footer">
        <div>Version : 1.0.0 </div>
        <div>Laravel 13 • PHP 8.3 • Database Connected</div>
    </div>

</body>
</html>