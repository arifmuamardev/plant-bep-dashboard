/**
 * ============================================================
 *  CHAMBER MONITORING SYSTEM
 *  Target   : ESP32
 *  Versi    : 2.3.0
 * ============================================================
 *
 *  Library yang dibutuhkan (install via Library Manager):
 *  - WiFiManager           by tzapu              >= 2.0.17
 *  - LiquidCrystal_PCF8574 by Matthias Hertel  == 2.3.0 (BSD-3-Clause)
 *  - RTClib                by Adafruit            >= 2.1.0
 *  - BH1750                by Christopher Laws
 *  - DHT sensor library    by Adafruit            >= 1.4.0
 *  - Adafruit Unified Sensor (dependensi DHT)
 *  - ArduinoJson           by Benoit Blanchon      >= 7.x
 *
 * ============================================================
 *
 *  Changelog v2.3.0:
 *  - Tambah sinkronisasi waktu otomatis via NTP saat WiFi tersedia
 *  - RTC di-update dari NTP setiap kali berhasil tersambung WiFi
 *  - Hapus offset manual UTC+7 — digantikan oleh configTime()
 *  - Tambah indikator "NTP SYNC" di Serial Monitor
 *
 * ============================================================
 */

#include <Wire.h>
#include <SPI.h>
#include <SD.h>
#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <HTTPClient.h>
#include <WiFiManager.h>
#include <ArduinoJson.h>
#include <LiquidCrystal_PCF8574.h>
#include <RTClib.h>
#include <BH1750.h>
#include <DHT.h>
#include <time.h>   // Untuk configTime() dan struct tm — sudah built-in di ESP32

// ============================================================
//  KONFIGURASI — Sesuaikan bagian ini
// ============================================================

// --- Pin ---
#define PIN_PIR     34
#define PIN_DHT     4
#define DHTTYPE     DHT22
#define SD_CS       5

// --- Timezone ---
// configTime() menggunakan offset dalam satuan DETIK
// WIB  = UTC+7 = 7 * 3600 = 25200
// WITA = UTC+8 = 8 * 3600 = 28800
// WIT  = UTC+9 = 9 * 3600 = 32400
#define TZ_OFFSET_SECONDS  25200   // WIB (UTC+7)
#define TZ_DST_SECONDS     0       // Indonesia tidak pakai Daylight Saving Time

// --- NTP Server ---
// Menggunakan 3 server sebagai fallback jika server pertama tidak merespons
#define NTP_SERVER_1  "pool.ntp.org"
#define NTP_SERVER_2  "time.google.com"
#define NTP_SERVER_3  "time.cloudflare.com"

// --- WiFiManager ---
#define WIFI_AP_NAME     "ChamberMonitor-Setup"
#include "device_config.h"

// --- Supabase ---
#define SUPABASE_ENDPOINT SUPABASE_URL "/rest/v1/sensor_logs"

// --- Interval (milidetik) ---
#define INTERVAL_LCD      1000       // Refresh LCD tiap 1 detik
#define INTERVAL_LOG      5000       // Logging CSV + kirim HTTP tiap 5 detik
#define INTERVAL_NTP_SYNC 3600000   // Sinkronisasi NTP ulang tiap 1 jam

// ============================================================
//  OBJEK GLOBAL
// ============================================================

LiquidCrystal_PCF8574 lcd(0x27);
RTC_DS3231        rtc;
BH1750            lightMeter;
DHT               dht(PIN_DHT, DHTTYPE);
WiFiManager       wifiManager;

// --- State sistem ---
struct SensorData {
  float    temp;
  float    hum;
  float    lux;
  bool     pirActive;
  bool     dhtValid;
  DateTime timestamp;
};

SensorData    latestData;
bool          sdOk        = false;
bool          httpLastOk  = false;
bool          ntpSynced   = false;  // Apakah RTC sudah pernah disinkron NTP

// --- Timer millis() ---
unsigned long lastLcdUpdate  = 0;
unsigned long lastLogUpdate  = 0;
unsigned long lastNtpSync    = 0;

// ============================================================
//  DEKLARASI FUNGSI
// ============================================================
void   setupLcd();
void   setupSD();
void   setupRTC();
void   setupSensors();
void   setupWiFi();
bool   syncNTP();
void   readSensors();
void   updateLCD();
void   logToSD();
bool   sendToSupabase();
String buildCSVFilename(DateTime &dt);
void   printDateTime(DateTime &dt, char *dateBuf, char *timeBuf);

// ============================================================
//  SETUP
// ============================================================
void setup() {
  Serial.begin(115200);
  Wire.begin(21, 22);

  setupLcd();
  delay(500);

  lcd.setCursor(0, 0);
  lcd.print("CHAMBER MONITOR v2.3");
  lcd.setCursor(0, 1);
  lcd.print("Stabilisasi daya... ");
  delay(3000);

  setupSD();
  setupRTC();
  setupSensors();
  setupWiFi();

  // Sinkronisasi NTP segera setelah WiFi tersambung
  if (WiFi.status() == WL_CONNECTED) {
    ntpSynced    = syncNTP();
    lastNtpSync  = millis();
  }

  lcd.clear();
  Serial.println("[SYSTEM] Boot selesai.");
}

// ============================================================
//  LOOP UTAMA
// ============================================================
void loop() {
  unsigned long now = millis();

  // Sinkronisasi NTP ulang setiap INTERVAL_NTP_SYNC (1 jam)
  // Ini menjaga RTC tetap akurat untuk jangka panjang
  if (WiFi.status() == WL_CONNECTED) {
    if (now - lastNtpSync >= INTERVAL_NTP_SYNC) {
      lastNtpSync = now;
      syncNTP();
    }
  }

  // [1 detik] Baca sensor & update LCD
  if (now - lastLcdUpdate >= INTERVAL_LCD) {
    lastLcdUpdate = now;
    readSensors();
    updateLCD();
  }

  // [5 detik] Logging CSV + kirim HTTP ke Supabase
  if (now - lastLogUpdate >= INTERVAL_LOG) {
    lastLogUpdate = now;
    logToSD();

    if (WiFi.status() == WL_CONNECTED) {
      httpLastOk = sendToSupabase();
    } else {
      httpLastOk = false;
      Serial.println("[HTTP] Skip — WiFi tidak tersedia.");
    }
  }
}

// ============================================================
//  INISIALISASI
// ============================================================

void setupLcd() {
  lcd.begin(20, 4, Wire);
  lcd.setBacklight(255);
  lcd.clear();
}

void setupSD() {
  lcd.setCursor(0, 2);
  if (!SD.begin(SD_CS, SPI, 1000000)) {
    Serial.println("[SD] GAGAL inisialisasi!");
    lcd.print("SD Card : GAGAL     ");
    sdOk = false;
  } else {
    Serial.println("[SD] OK");
    lcd.print("SD Card : OK        ");
    sdOk = true;
  }
  delay(800);
}

void setupRTC() {
  lcd.setCursor(0, 2);
  if (!rtc.begin()) {
    Serial.println("[RTC] GAGAL inisialisasi!");
    lcd.print("RTC     : GAGAL     ");
  } else {
    // Jangan adjust RTC dari waktu kompilasi di sini
    // Waktu akan diset dari NTP setelah WiFi tersambung
    // Hanya handle kondisi RTC benar-benar kehilangan daya (baterai habis)
    if (rtc.lostPower()) {
      Serial.println("[RTC] Power loss — set sementara ke waktu kompilasi");
      Serial.println("[RTC] Akan dikoreksi oleh NTP setelah WiFi tersambung");
      rtc.adjust(DateTime(F(__DATE__), F(__TIME__)));
    }
    Serial.println("[RTC] OK");
    lcd.print("RTC     : OK        ");
  }
  delay(800);
}

void setupSensors() {
  dht.begin();
  lightMeter.begin(BH1750::CONTINUOUS_HIGH_RES_MODE);
  pinMode(PIN_PIR, INPUT);
  Serial.println("[SENSOR] DHT22, BH1750, PIR OK.");
  lcd.setCursor(0, 2);
  lcd.print("Sensors : OK        ");
  delay(800);
}

void setupWiFi() {
  lcd.setCursor(0, 2);
  lcd.print("WiFi    : Connecting");

  wifiManager.setTitle("Chamber Monitor");
  wifiManager.setConfigPortalTimeout(180);
  wifiManager.setConnectTimeout(20);

  WiFiManagerParameter customText(
    "<p style='color:#888'>Chamber Monitoring System</p>"
  );
  wifiManager.addParameter(&customText);

  bool connected = wifiManager.autoConnect(WIFI_AP_NAME, WIFI_AP_PASSWORD);

  lcd.setCursor(0, 2);
  if (!connected) {
    Serial.println("[WiFi] Tidak terhubung. Jalan tanpa internet.");
    lcd.print("WiFi    : OFFLINE   ");
  } else {
    Serial.print("[WiFi] Terhubung! IP: ");
    Serial.println(WiFi.localIP());
    lcd.print("WiFi    : OK        ");
  }
  delay(800);
}

// ============================================================
//  SINKRONISASI NTP → RTC
//
//  Alur:
//  1. configTime() mengarahkan ESP32 ke server NTP
//  2. ESP32 request waktu UTC dari server NTP
//  3. ESP32 mengkonversi UTC ke WIB menggunakan TZ_OFFSET_SECONDS
//  4. Waktu WIB yang sudah benar ditulis ke RTC DS3231
//  5. Selanjutnya ESP32 baca waktu dari RTC (bukan dari NTP langsung)
//     sehingga tetap akurat meski WiFi terputus
//
//  Return: true jika sinkronisasi berhasil, false jika gagal
// ============================================================
bool syncNTP() {
  Serial.println("[NTP] Memulai sinkronisasi...");

  lcd.setCursor(0, 2);
  lcd.print("NTP     : Syncing...");

  // Konfigurasi NTP dengan timezone WIB
  configTime(TZ_OFFSET_SECONDS, TZ_DST_SECONDS,
             NTP_SERVER_1, NTP_SERVER_2, NTP_SERVER_3);

  // Tunggu hingga waktu valid diterima dari NTP
  // Waktu dianggap valid jika tahun > 2020
  struct tm timeInfo;
  int retryCount = 0;
  const int maxRetry = 20; // Maksimal tunggu 10 detik (20 x 500ms)

  while (retryCount < maxRetry) {
    if (getLocalTime(&timeInfo) && (timeInfo.tm_year + 1900) > 2020) {
      break;
    }
    delay(500);
    retryCount++;
    Serial.print(".");
  }
  Serial.println();

  if (retryCount >= maxRetry) {
    Serial.println("[NTP] GAGAL — server tidak merespons dalam 10 detik.");
    lcd.setCursor(0, 2);
    lcd.print("NTP     : GAGAL     ");
    delay(800);
    return false;
  }

  // Konversi struct tm ke DateTime RTClib lalu tulis ke RTC
  // tm_year dihitung dari 1900, tm_mon dari 0
  DateTime ntpTime(
    timeInfo.tm_year + 1900,
    timeInfo.tm_mon  + 1,
    timeInfo.tm_mday,
    timeInfo.tm_hour,
    timeInfo.tm_min,
    timeInfo.tm_sec
  );

  rtc.adjust(ntpTime);

  Serial.printf("[NTP] Sinkronisasi berhasil → %02d/%02d/%04d %02d:%02d:%02d WIB\n",
    ntpTime.day(), ntpTime.month(), ntpTime.year(),
    ntpTime.hour(), ntpTime.minute(), ntpTime.second()
  );

  lcd.setCursor(0, 2);
  lcd.print("NTP     : SYNC OK   ");
  delay(800);

  ntpSynced = true;
  return true;
}

// ============================================================
//  BACA SENSOR
// ============================================================
void readSensors() {
  // Baca langsung dari RTC — waktu sudah dalam WIB karena NTP sync
  // Tidak perlu offset manual lagi
  latestData.timestamp = rtc.now();

  latestData.lux       = lightMeter.readLightLevel();
  latestData.pirActive = (digitalRead(PIN_PIR) == HIGH);

  float h = dht.readHumidity();
  float t = dht.readTemperature();

  if (isnan(h) || isnan(t)) {
    latestData.dhtValid = false;
    Serial.println("[DHT] Gagal membaca sensor!");
  } else {
    latestData.dhtValid = true;
    latestData.temp     = t;
    latestData.hum      = h;
  }
}

// ============================================================
//  UPDATE LCD
// ============================================================
void updateLCD() {
  char dateBuf[11], timeBuf[9];
  printDateTime(latestData.timestamp, dateBuf, timeBuf);

  // Baris 0: Waktu & Tanggal
  lcd.setCursor(0, 0);
  lcd.print(timeBuf);
  lcd.print("  ");
  lcd.print(dateBuf);

  // Baris 1: Suhu & Kelembapan
  lcd.setCursor(0, 1);
  if (latestData.dhtValid) {
    lcd.print("T:");
    lcd.print(latestData.temp, 1);
    lcd.print((char)223);
    lcd.print("C ");
    lcd.print("H:");
    lcd.print(latestData.hum, 0);
    lcd.print("%    ");
  } else {
    lcd.print("T:ERR   H:ERR       ");
  }

  // Baris 2: Cahaya & Gerak
  lcd.setCursor(0, 2);
  lcd.print("L:");
  lcd.print((int)latestData.lux);
  lcd.print("-Lx ");
  lcd.print("P:");
  lcd.print(latestData.pirActive ? "ADA GERAK " : "AMAN      ");

  // Baris 3: Status SD / WiFi / Cloud
  // Tambahan indikator NTP: bintang (*) setelah DB:OK jika sudah pernah sync
  lcd.setCursor(0, 3);
  String statusLine = "";
  statusLine += sdOk                            ? "SD:OK " : "SD:ERR ";
  statusLine += (WiFi.status() == WL_CONNECTED) ? "W:OK "  : "W:OFF ";
  statusLine += httpLastOk                      ? "DB:OK"   : "DB:ERR";
  statusLine += ntpSynced                       ? "*"       : " ";
  while (statusLine.length() < 20) statusLine += " ";
  lcd.print(statusLine.substring(0, 20));
}

// ============================================================
//  LOGGING KE SD CARD
// ============================================================
void logToSD() {
  if (!sdOk) {
    Serial.println("[SD] Skip — SD tidak tersedia.");
    return;
  }

  char dateBuf[11], timeBuf[9];
  printDateTime(latestData.timestamp, dateBuf, timeBuf);

  String filename = buildCSVFilename(latestData.timestamp);

  if (!SD.exists(filename.c_str())) {
    File newFile = SD.open(filename.c_str(), FILE_WRITE);
    if (newFile) {
      newFile.println("Tanggal,Waktu,Suhu(C),Lembap(%),Cahaya(lx),Gerakan,DHT_Valid");
      newFile.close();
      Serial.println("[SD] File baru: " + filename);
    }
  }

  File dataFile = SD.open(filename.c_str(), FILE_APPEND);
  if (dataFile) {
    dataFile.print(dateBuf);                                      dataFile.print(",");
    dataFile.print(timeBuf);                                      dataFile.print(",");

    if (latestData.dhtValid) {
      dataFile.print(latestData.temp, 2);                         dataFile.print(",");
      dataFile.print(latestData.hum, 2);                          dataFile.print(",");
    } else {
      dataFile.print("ERROR,ERROR,");
    }

    dataFile.print(latestData.lux, 2);                            dataFile.print(",");
    dataFile.print(latestData.pirActive ? "ADA" : "TIDAK");       dataFile.print(",");
    dataFile.println(latestData.dhtValid ? "1" : "0");

    dataFile.close();
    Serial.println("[SD] Tersimpan → " + filename);
  } else {
    Serial.println("[SD] Gagal membuka file!");
  }
}

// ============================================================
//  KIRIM DATA KE SUPABASE VIA HTTP POST
//
//  TLS certificate verification is required. Configure the trusted CA locally.
//
//  Return: true jika HTTP 201 (Created), false jika gagal
// ============================================================
bool sendToSupabase() {
  JsonDocument doc;

  char isoTimestamp[20];
  snprintf(isoTimestamp, sizeof(isoTimestamp), "%04d-%02d-%02dT%02d:%02d:%02d",
    latestData.timestamp.year(),
    latestData.timestamp.month(),
    latestData.timestamp.day(),
    latestData.timestamp.hour(),
    latestData.timestamp.minute(),
    latestData.timestamp.second()
  );

  doc["logged_at"]  = isoTimestamp;
  doc["pir_status"] = latestData.pirActive;
  doc["light_lux"]  = round(latestData.lux * 100.0) / 100.0;

  if (latestData.dhtValid) {
    doc["temperature"] = round(latestData.temp * 100.0) / 100.0;
    doc["humidity"]    = round(latestData.hum  * 100.0) / 100.0;
  } else {
    doc["temperature"] = nullptr;
    doc["humidity"]    = nullptr;
  }

  char payload[256];
  serializeJson(doc, payload);

  WiFiClientSecure client;
  client.setCACert(SUPABASE_ROOT_CA);

  HTTPClient http;
  http.begin(client, SUPABASE_ENDPOINT);
  http.addHeader("Content-Type",  "application/json");
  http.addHeader("apikey",        SUPABASE_ANON_KEY);
  http.addHeader("Authorization", String("Bearer ") + SUPABASE_ANON_KEY);
  http.addHeader("Prefer",        "return=minimal");
  http.setTimeout(10000);

  int  httpCode = http.POST(payload);
  bool success  = false;

  if (httpCode == 201) {
    Serial.println("[HTTP] Supabase OK (201)");
    success = true;
  } else if (httpCode > 0) {
    Serial.print("[HTTP] Supabase error. Code: ");
    Serial.println(httpCode);
    Serial.println("[HTTP] Response: " + http.getString());
  } else {
    Serial.print("[HTTP] Koneksi gagal. Error: ");
    Serial.println(http.errorToString(httpCode));
  }

  http.end();
  return success;
}

// ============================================================
//  HELPER
// ============================================================

String buildCSVFilename(DateTime &dt) {
  char buf[20];
  snprintf(buf, sizeof(buf), "/LOG_%02d%02d%04d.csv",
    dt.day(), dt.month(), dt.year());
  return String(buf);
}

void printDateTime(DateTime &dt, char *dateBuf, char *timeBuf) {
  sprintf(dateBuf, "%02d/%02d/%04d", dt.day(), dt.month(), dt.year());
  sprintf(timeBuf, "%02d:%02d:%02d", dt.hour(), dt.minute(), dt.second());
}
