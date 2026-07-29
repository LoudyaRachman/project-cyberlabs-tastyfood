# Deployment Checklist - TastyFood Laravel

## ✅ Tahap 1: Merapikan Folder & File (Local)

- [x] Hapus `vendor/`
- [x] Hapus `node_modules/`
- [x] Cek `.gitignore` (sudah lengkap)
- [x] Cek aset di `public/` (sudah benar)

## ✅ Tahap 2: Git & GitHub

- [x] `git init` (sudah)
- [x] Remote origin sudah terhubung
- [x] Branch `main` sudah ada

## ✅ Tahap 3: Persiapan Deployment Railway

- [x] Buat `railway.json` untuk konfigurasi build/deploy
- [x] Generate & catat APP_KEY: `base64:KRTzYT+8MqwLB6L/2iDu7xOuRDsYXSLDc9M/dXedjUw=`
- [x] Catat variabel environment Railway yang diperlukan
- [x] Perbaiki closure route → pakai controller (agar route:cache kompatibel)

## ⬜ Tahap 4: Konfigurasi Fitur Khusus

- [x] Pastikan migrasi otomatis via start command di `railway.json`
- [x] Konfigurasi storage:link di start command
- [ ] Konfigurasi Mailtrap untuk email (setting manual di Dashboard Railway)

## ✅ Tahap 5: Final Push & Deploy

- [x] Commit & push ke GitHub
- [ ] Deploy di Railway (tunggu user login ke Railway)
- [ ] Generate Domain
- [ ] Tes fitur
