<?php
/**
 * Konfigurasi JWT
 * Digunakan untuk autentikasi user (Admin & Resepsionis)
 */

// Secret key untuk JWT (WAJIB dirahasiakan)
define("JWT_SECRET", "NALARA_STAY_SUPER_SECRET_KEY_2025_32CHARS!");

// Issuer (nama aplikasi / server)
define("JWT_ISSUER", "nalara_stay_app");

// Masa berlaku token (dalam detik)
// 4 jam = 60 * 60 * 4
define("JWT_EXPIRE_TIME", 60 * 60 * 4);
