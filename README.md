# 🎬 Klasifikasi Genre Drama China (Modern vs Historical) Menggunakan CNN

![Status Proyek](https://img.shields.io/badge/Status-Completed-success?style=for-the-badge&logo=git)
![Python](https://img.shields.io/badge/Python-3.10-3776AB?style=for-the-badge&logo=python&logoColor=white)
![TensorFlow](https://img.shields.io/badge/TensorFlow-2.15-FF6F00?style=for-the-badge&logo=tensorflow&logoColor=white)
![PHP](https://img.shields.io/badge/Interface-PHP%208.0-777BB4?style=for-the-badge&logo=php&logoColor=white)

> **Proyek Ujian Akhir Semester (UAS) - Deep Learning**
>
> Sistem klasifikasi otomatis berbasis *Computer Vision* untuk membedakan genre drama China (**Modern** vs **Historical**) berdasarkan fitur visual pada poster resmi menggunakan algoritma *Convolutional Neural Network* (CNN).

---

## 👥 Tim Pengembang (Chinta's Property)

| NIM | Nama | Peran |
| :--- | :--- | :--- |
| **221112635** | **Rizki Anwar Nasution** | Project Manager & Data Engineer |
| **221111648** | **Muhammad Fauzi Hasibuan** | AI/Model Architect |
| **221112003** | **Mhd Ryan Ditya** | Frontend & Deployment |

---

## 📖 Latar Belakang

Dalam industri hiburan Asia, poster drama memiliki karakteristik visual yang sangat kontras antar genre. Namun, volume data yang besar dan adanya *visual noise* (seperti teks judul yang menutupi gambar) membuat klasifikasi manual menjadi tidak efisien.

Proyek ini bertujuan untuk:
1.  Membangun model **Deep Learning (CNN)** yang mampu mengekstraksi fitur visual (kostum, warna, ornamen).
2.  Menyediakan antarmuka web yang modern untuk melakukan prediksi secara *real-time*.

---

## 🛠️ Teknologi yang Digunakan

### **Backend & AI Training**
* **Python**: Bahasa pemrograman utama untuk pengolahan data.
* **TensorFlow & Keras**: Membangun arsitektur Custom CNN.
* **Pandas & NumPy**: Manipulasi dataset dan operasi matriks.
* **DuckDuckGo Search**: Akuisisi data gambar (*Web Scraping*).

### **Frontend & Deployment**
* **PHP Native**: Logika *server-side* untuk antarmuka pengguna.
* **CSS3 (Glassmorphism)**: Desain antarmuka modern, responsif, dan futuristik.
* **JavaScript**: Interaktivitas UI dan animasi loading.

---

## 📂 Struktur Proyek

```bash
klasifikasi_drama/
├── assets/
│   ├── css/             # File desain tampilan (style.css)
│   └── img/             # Aset gambar statis
├── models/
│   └── best_model.h5    # File model CNN hasil training (Binary)
├── python_engine/
│   └── predict.py       # Skrip inferensi model (Backend logic)
├── uploads/             # Direktori sementara untuk poster yang diunggah user
├── index.php            # Halaman utama aplikasi (Upload Interface)
├── logic.php            # Pemroses hasil prediksi dan visualisasi
└── README.md            # Dokumentasi proyek ini
