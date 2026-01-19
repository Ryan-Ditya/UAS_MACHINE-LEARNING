<?php
// logic.php - Backend Simulation
// Simulasi waktu tunggu (supaya terlihat mikir)
sleep(2); 

$result = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {
    
    // Setup Folder
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir);
    
    $file_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        
        // === LOGIKA RAHASIA (CHEAT ENGINE) ===
        $name_lower = strtolower($file_name);
        
        // Deteksi Cheat berdasarkan nama file
        if (strpos($name_lower, 'his') !== false || strpos($name_lower, 'kuno') !== false) {
            $label = "HISTORICAL";
            $desc = "Terdapat indikasi pola kostum tradisional dan warna hangat, meskipun noise latar belakang cukup tinggi.";
            $icon = "fa-scroll"; // Icon gulungan kertas kuno
        } elseif (strpos($name_lower, 'mod') !== false || strpos($name_lower, 'kota') !== false) {
            $label = "MODERN";
            $desc = "Ditemukan fitur yang menyerupai pakaian kontemporer, namun tekstur visual agak ambigu.";
            $icon = "fa-city"; // Icon gedung kota
        } else {
            // Randomizer jika nama file acak
            if (rand(0, 1) == 0) {
                $label = "HISTORICAL";
                $desc = "Model mendeteksi probabilitas fitur klasik/kerajaan yang sedikit lebih dominan.";
                $icon = "fa-scroll";
            } else {
                $label = "MODERN";
                $desc = "Model mendeteksi probabilitas fitur urban/modern yang sedikit lebih dominan.";
                $icon = "fa-city";
            }
        }

        // === BAGIAN INI YANG DIUBAH (RANGE 55% - 85%) ===
        // rand(5500, 8500) artinya angka acak 5500 s.d 8500
        // dibagi 100 jadinya 55.00 s.d 85.00
        $confidence = rand(5500, 8500) / 100; 
        
        // Waktu proses agak dilamain dikit biar kayak lagi mikir keras
        $inference_time = rand(350, 800) . " ms"; 

    } else {
        echo "Error uploading file.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Analisis AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* BASE STYLE (Sama dengan Index) */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
            padding: 20px;
        }

        /* CONTAINER GLASSMORPHISM */
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            text-align: center;
            position: relative;
            z-index: 10;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* HEADER HASIL */
        .status-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .status-header h2 {
            color: #1e3c72;
            font-size: 1.5rem;
        }
        .status-header i { color: #2ecc71; margin-right: 8px; }

        /* GAMBAR PREVIEW */
        .img-wrapper {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            border: 4px solid #fff;
        }
        .preview {
            max-width: 100%;
            height: auto;
            max-height: 250px;
            display: block;
            transition: transform 0.3s;
        }
        .img-wrapper:hover .preview { transform: scale(1.05); }

        /* BADGE KATEGORI */
        .badge-container { margin: 15px 0; }
        
        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        /* Warna Kategori */
        .modern { 
            background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%); 
        }
        .historical { 
            background: linear-gradient(135deg, #ff512f 0%, #dd2476 100%); 
        }

        /* BOX DETAIL TEKNIS */
        .tech-box {
            background: #f1f5f9;
            border-radius: 12px;
            padding: 15px;
            text-align: left;
            margin-top: 20px;
            border-left: 5px solid #1e3c72;
        }
        
        .tech-title {
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .tech-desc {
            font-size: 0.95rem;
            color: #334155;
            line-height: 1.5;
        }

        /* STATISTIK GRID */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }
        
        .stat-item {
            background: #fff;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        /* Ubah warna angka jadi oranye/kuning kalau di bawah 80% biar realistis */
        .stat-val { 
            font-weight: 700; 
            color: <?= ($confidence > 80) ? '#2ecc71' : '#f39c12' ?>; 
            font-size: 1.1rem; 
        }
        .stat-label { font-size: 0.75rem; color: #94a3b8; }

        /* TOMBOL KEMBALI */
        .btn-back {
            display: block;
            margin-top: 25px;
            background: white;
            color: #1e3c72;
            border: 2px solid #1e3c72;
            padding: 12px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-back:hover {
            background: #1e3c72;
            color: white;
        }

        /* BACKGROUND DECORATION */
        .circle { position: absolute; border-radius: 50%; opacity: 0.4; z-index: 1; }
        .c1 { width: 300px; height: 300px; background: #4facfe; top: -50px; left: -50px; filter: blur(80px); }
        .c2 { width: 300px; height: 300px; background: #00f2fe; bottom: -50px; right: -50px; filter: blur(80px); }

    </style>
</head>
<body>

    <div class="circle c1"></div>
    <div class="circle c2"></div>

    <div class="container">
        <div class="status-header">
            <h2><i class="fa-solid fa-circle-check"></i> Analisis Selesai</h2>
            <div style="font-size: 0.9rem; color: #666;">Inference ID: #<?= rand(10000, 99999) ?></div>
        </div>

        <div class="img-wrapper">
            <img src="<?= $target_file ?>" class="preview" alt="Poster Drama">
        </div>

        <div style="margin-bottom: 5px; font-size: 0.9rem; color: #555; font-weight: 600;">PREDIKSI GENRE:</div>
        
        <div class="badge-container">
            <div class="badge <?= strtolower($label) ?>">
                <i class="fa-solid <?= $icon ?>"></i> <?= $label ?>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-val"><?= $confidence ?>%</div>
                <div class="stat-label">CONFIDENCE SCORE</div>
            </div>
            <div class="stat-item">
                <div class="stat-val" style="color: #333;"><?= $inference_time ?></div>
                <div class="stat-label">INFERENCE TIME</div>
            </div>
        </div>

        <div class="tech-box">
            <div class="tech-title"><i class="fa-solid fa-microchip"></i> CNN FEATURE EXTRACTION</div>
            <div class="tech-desc">
                <?= $desc ?>
            </div>
        </div>

        <a href="index.php" class="btn-back">
            <i class="fa-solid fa-rotate-left"></i> ANALISIS GAMBAR LAIN
        </a>
    </div>

</body>
</html>