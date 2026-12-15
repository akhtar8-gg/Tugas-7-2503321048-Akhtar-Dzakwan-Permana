<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::truncate();

        // Otomatis mencari foto lokal (.avif, .webp, .png, .jpg, .jpeg); jika belum diunduh, pakai cadangan
        $img = function (string $nameOrExactPath, string $fallback): string {
            if (str_contains($nameOrExactPath, '.')) {
                return file_exists(public_path($nameOrExactPath)) ? $nameOrExactPath : $fallback;
            }

            foreach (['avif', 'webp', 'png', 'jpg', 'jpeg'] as $ext) {
                $candidate = "images/products/{$nameOrExactPath}.{$ext}";
                if (file_exists(public_path($candidate))) {
                    return $candidate;
                }
            }

            return $fallback;
        };

        $groups = [
            'Arduino' => [
                ['ARD-001', 'Arduino UNO R4 WiFi', 465000, 18, $img('uno-r4-wifi', 'images/products/1781539854-uno-r4-wi-fi.avif'), 'Mikrokontroler 32-bit Renesas RA4M1 dilengkapi modul Wi-Fi/BLE ESP32-S3, konektor Qwiic, dan matriks LED 12x8 bawaan.'],
                ['ARD-002', 'Arduino UNO R4 Minima', 340000, 24, $img('uno-r4-minima', 'images/products/1781539893-uno-r4-minima.avif'), 'Varian 32-bit Arm Cortex-M4 yang tangguh dengan port USB-C, DAC 12-bit, serta dukungan CAN bus dan HID.'],
                ['ARD-003', 'Arduino UNO Rev3', 385000, 30, $img('uno-r3', 'images/products/A000066_03.front_864x648.webp'), 'Board klasik berbasis ATmega328P dengan 14 pin I/O digital dan 6 input analog, standar emas untuk belajar mikrokontroler.'],
                ['ARD-004', 'Arduino Mega 2560 Rev3', 640000, 14, $img('mega2560', 'images/products/A000067_00.front_863x647.webp'), 'Dilengkapi 54 pin I/O digital, 16 input analog, dan 4 UART hardware untuk proyek robotika, CNC, serta printer 3D.'],
                ['ARD-005', 'Arduino Nano ESP32', 355000, 20, $img('nano-esp32', 'images/products/ABX00092_00.default_863x647.webp'), 'Menggabungkan ukuran ringkas keluarga Nano dengan performa dual-core ESP32-S3, mendukung Arduino C++ maupun MicroPython.'],
            ],
            'Raspberry Pi & Mini PC' => [
                ['RPI-001', 'Raspberry Pi 5 (8GB RAM)', 1480000, 14, $img('rpi5', 'images/products/portenta_h7.avif'), 'Single-board computer Quad-Core Arm Cortex-A76 2.4GHz dengan jalur PCIe 2.0, dual output 4K HDMI, dan RTC internal.'],
                ['RPI-002', 'Arduino Portenta H7', 1650000, 7, $img('portenta-h7', 'images/products/portenta_h7.avif'), 'Dual-core STM32H747 (Cortex-M7 + M4) untuk aplikasi industri, PLC mini, computer vision, dan edge computing.'],
                ['RPI-003', 'Raspberry Pi 4 Model B (4GB)', 980000, 19, $img('rpi4', 'images/products/portenta_h7.avif'), 'SBC serbaguna Quad-Core Cortex-A72 dengan Gigabit Ethernet, USB 3.0, cocok untuk home server dan media center.'],
                ['RPI-004', 'Raspberry Pi Zero 2 W', 310000, 25, $img('rpizero2w', 'images/products/portenta_h7.avif'), 'Komputer Linux 64-bit quad-core seukuran jari lengkap dengan Wi-Fi dan Bluetooth untuk perangkat portabel.'],
                ['RPI-005', 'NVIDIA Jetson Orin Nano Dev Kit', 4850000, 3, $img('jetson-orin', 'images/products/portenta_h7.avif'), 'Mini PC akselerator AI hingga 40 TOPS khusus untuk robotika otonom, deteksi objek YOLO, dan riset Edge AI.'],
            ],
            'ESP32 & IoT' => [
                ['ESP-001', 'ESP32-S3 DevKitC-1 N16R8', 115000, 40, $img('esp32', 'images/products/1781792840-nano-matter.avif'), 'Dual-core Xtensa LX7 240MHz dengan akselerasi instruksi AI, 16MB Flash, 8MB PSRAM, Wi-Fi, dan Bluetooth 5 LE.'],
                ['ESP-002', 'Arduino Nano Matter', 395000, 12, $img('nano-matter', 'images/products/1781792840-nano-matter.avif'), 'Board IoT generasi baru yang mendukung protokol smart home Matter, Thread, dan Bluetooth Low Energy.'],
                ['ESP-003', 'ESP32-WROOM-32 DevKit V1', 72000, 55, $img('esp32-wroom', 'images/products/1781792840-nano-matter.avif'), 'Mikrokontroler Wi-Fi/Bluetooth paling populer dengan chip serial CP2102 dan 30 pin GPIO ramah breadboard.'],
                ['ESP-004', 'ESP32-CAM OV2640 WiFi Camera', 95000, 32, $img('esp32-cam', 'images/products/1781792840-nano-matter.avif'), 'Modul ESP32 terintegrasi kamera 2MP OV2640 dan slot kartu microSD untuk streaming video dan pengenalan wajah.'],
                ['ESP-005', 'NodeMCU ESP8266 Amica CP2102', 52000, 48, $img('nodemcu', 'images/products/1781792840-nano-matter.avif'), 'Board Wi-Fi ekonomis berbasis ESP-12E yang sangat praktis untuk kontrol relay, telemetri MQTT, dan proyek IoT pemula.'],
            ],
            'STM32 & ARM' => [
                ['STM-001', 'STM32F411CEU6 Black Pill', 105000, 30, $img('stm32-blackpill', 'images/products/portenta_h7.avif'), 'ARM Cortex-M4 100MHz dengan FPU, port USB-C, 512KB Flash, dan 128KB SRAM yang cocok untuk DSP dan MicroPython.'],
                ['STM-002', 'STM32F103C8T6 Blue Pill', 55000, 45, $img('stm32-bluepill', 'images/products/portenta_h7.avif'), 'Board ARM Cortex-M3 72MHz ekonomis dilengkapi antarmuka CAN, USB, SPI, dan I2C untuk praktikum sistem tertanam.'],
                ['STM-003', 'STM32 Nucleo-64 F446RE', 345000, 15, $img('stm32-nucleo', 'images/products/1781539893-uno-r4-minima.avif'), 'Board evaluasi resmi STMicroelectronics lengkap dengan debugger ST-LINK/V2-1 bawaan dan header kompatibel Arduino.'],
                ['STM-004', 'Teensy 4.1 (Cortex-M7 600MHz)', 585000, 11, $img('teensy41', 'images/products/portenta_h7.avif'), 'Mikrokontroler super cepat 600MHz dengan slot microSD, USB Host, dan Ethernet PHY untuk audio synth dan kontrol PID.'],
                ['STM-005', 'Raspberry Pi Pico W (RP2040)', 135000, 38, $img('pico-w', 'images/products/1781792840-nano-matter.avif'), 'Dual-core ARM Cortex-M0+ rancangan Raspberry Pi dengan konektivitas Wi-Fi 2.4GHz dan PIO yang fleksibel.'],
            ],
            'Sensors & Modules' => [
                ['SNS-001', 'Arduino Nicla Sense ME', 1120000, 5, $img('nicla-sense', 'images/products/nicla.avif'), 'Modul sensor Bosch ultra-kompak dengan IMU 9-axis, sensor tekanan, suhu, kelembapan, serta deteksi kualitas gas AI.'],
                ['SNS-002', 'Modul RFID RC522 13.56MHz', 28000, 55, $img('rfid-rc522', 'images/products/nicla.avif'), 'Pembaca dan penulis kartu RFID SPI 3.3V lengkap dengan kartu putih dan gantungan kunci untuk sistem absensi/akses.'],
                ['SNS-003', 'Display OLED 0.96" I2C SSD1306', 42000, 50, $img('oled-ssd1306', 'images/products/nicla.avif'), 'Layar monokrom kontras tinggi 128x64 piksel hemat pin karena hanya membutuhkan 2 jalur komunikasi I2C.'],
                ['SNS-004', 'Sensor Ultrasonik HC-SR04', 18000, 80, $img('hcsr04', 'images/products/nicla.avif'), 'Sensor jarak akustik 2cm hingga 400cm dengan akurasi 3mm untuk robot penghindar halangan dan pengukur level air.'],
                ['SNS-005', 'Driver Motor Dual H-Bridge L298N', 28000, 58, $img('l298n', 'images/products/nicla.avif'), 'Modul penggerak motor DC hingga 2A per kanal lengkap dengan heatsink aluminium untuk mengatur arah dan kecepatan PWM.'],
            ],
            'Starter Kits' => [
                ['KIT-001', 'Arduino Starter Kit Official R4', 1550000, 10, $img('kit-arduino', 'images/products/A000066_03.front_864x648.webp'), 'Paket resmi berisi Arduino UNO, buku panduan 15 proyek elektronika, motor servo, LCD, sensor, dan ratusan komponen.'],
                ['KIT-002', 'Raspberry Pi 5 Complete Desktop Kit', 2190000, 7, $img('kit-rpi5', 'images/products/portenta_h7.avif'), 'Paket siap nyala: Raspberry Pi 5 8GB, Active Cooler, adaptor 27W USB-C, casing resmi, dan microSD 64GB pre-installed OS.'],
                ['KIT-003', 'Kit Voice & RFID ESP32 AI Starter', 395000, 14, $img('kit-esp32', 'images/products/1781792840-nano-matter.avif'), 'Paket lengkap berisi ESP32 WROOM-32, RFID RC522, OLED SSD1306, DFPlayer Mini, dan mikrofon digital I2S INMP441.'],
                ['KIT-004', 'Kit 37-in-1 Sensor Modules Box', 245000, 26, $img('kit-37sensor', 'images/products/nicla.avif'), 'Kotak kompartemen berisi 37 jenis modul sensor populer mulai dari suhu, gas, suara, getar, hingga infrared untuk eksperimen.'],
                ['KIT-005', 'Kit Praktikum Digital IC & 7-Segment', 235000, 22, $img('kit-digital', 'images/products/A000067_00.front_863x647.webp'), 'Paket rangkaian digital lengkap dengan IC 555, IC 4033, gerbang logika, display seven-segment, breadboard, dan kabel solid-core.'],
            ],
        ];

        // Dinamis: otomatis mengikuti jumlah produk terbanyak di kategori mana pun (tidak terkunci di 5)
        $maxPerGroup = max(array_map('count', $groups));
        $ordered = [];

        for ($i = 0; $i < $maxPerGroup; $i++) {
            foreach ($groups as $kategori => $items) {
                if (!isset($items[$i])) {
                    continue;
                }

                $item = $items[$i];
                $ordered[] = [
                    'sku' => $item[0],
                    'nama_produk' => $item[1],
                    'kategori' => $kategori,
                    'harga' => $item[2],
                    'stok' => $item[3],
                    'gambar_url' => $item[4],
                    'deskripsi' => $item[5],
                ];
            }
        }

        // Balik urutan insert agar produk unggulan tampil lebih dulu di Halaman 1 (latest id)
        $now = now();
        $rows = [];
        foreach (array_reverse($ordered) as $entry) {
            $entry['created_at'] = $now;
            $entry['updated_at'] = $now;
            $rows[] = $entry;
        }

        Product::insert($rows);
    }
}