<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Klasifikasi Drama China</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* RESET & BASE */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Poppins', sans-serif;
            /* Gradient Background Modern */
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
            overflow: hidden;
        }

        /* CARD CONTAINER (GLASSMORPHISM) */
        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 3rem;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 480px;
            text-align: center;
            position: relative;
            z-index: 10;
            transition: transform 0.3s ease;
        }

        .container:hover {
            transform: translateY(-5px);
        }

        /* TYPOGRAPHY */
        h2 {
            font-size: 1.8rem;
            color: #1e3c72;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .subtitle {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 2rem;
            font-weight: 300;
            letter-spacing: 1px;
        }

        /* UPLOAD AREA */
        .upload-area {
            display: block;
            border: 2px dashed #cbd5e0;
            border-radius: 16px;
            padding: 2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8fafc;
            position: relative;
            overflow: hidden;
        }

        .upload-area:hover {
            border-color: #2a5298;
            background: #eef2ff;
        }

        .upload-icon {
            font-size: 3rem;
            color: #2a5298;
            margin-bottom: 1rem;
            transition: transform 0.3s;
        }

        .upload-area:hover .upload-icon {
            transform: scale(1.1);
        }

        .upload-text {
            font-weight: 600;
            color: #4a5568;
        }

        .upload-subtext {
            font-size: 0.8rem;
            color: #a0aec0;
            margin-top: 5px;
        }

        /* IMAGE PREVIEW */
        #preview-image {
            display: none;
            width: 100%;
            height: 200px;
            object-fit: contain; /* Agar gambar tidak gepeng */
            border-radius: 10px;
            margin-bottom: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .has-image .default-content { display: none; }
        .has-image #preview-image { display: block; }

        /* BUTTON */
        .btn-upload {
            margin-top: 1.5rem;
            background: linear-gradient(90deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            box-shadow: 0 10px 20px rgba(30, 60, 114, 0.2);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(30, 60, 114, 0.4);
        }

        .btn-upload:active {
            transform: translateY(0);
        }

        /* LOADER ANIMATION */
        .loader-overlay {
            display: none; /* Hidden by default */
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255,255,255,0.9);
            border-radius: 24px;
            z-index: 20;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #1e3c72;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loader-text {
            color: #1e3c72;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .loader-sub {
            color: #777;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        /* DECORATION CIRCLES (Background) */
        .circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.4;
            z-index: 1;
        }
        .c1 { width: 300px; height: 300px; background: #4facfe; top: -50px; left: -50px; filter: blur(80px); }
        .c2 { width: 300px; height: 300px; background: #00f2fe; bottom: -50px; right: -50px; filter: blur(80px); }

    </style>
</head>
<body>

    <div class="circle c1"></div>
    <div class="circle c2"></div>

    <div class="container">
        <h2><i class="fa-solid fa-robot"></i> AI Genre Classifier</h2>
        <p class="subtitle">Deep Learning CNN Implementation</p>

        <form action="logic.php" method="POST" enctype="multipart/form-data" id="mainForm">
            <label class="upload-area" id="drop-zone">
                <img id="preview-image" src="#" alt="Preview Poster">
                
                <div class="default-content">
                    <i class="fa-solid fa-cloud-arrow-up upload-icon"></i>
                    <div class="upload-text">Klik untuk Upload Poster</div>
                    <div class="upload-subtext">Format: JPG, PNG (Max 5MB)</div>
                </div>

                <input type="file" name="image" id="fileInput" accept="image/*" required style="display:none" onchange="handleFileSelect(event)">
            </label>

            <button type="button" class="btn-upload" onclick="startAnalysis()">
                <i class="fa-solid fa-magnifying-glass-chart"></i> ANALISIS SEKARANG
            </button>
        </form>

        <div class="loader-overlay" id="loader">
            <div class="spinner"></div>
            <div class="loader-text">Memuat Model CNN (TensorFlow)...</div>
            <div class="loader-sub">Sedang mengekstraksi fitur visual...</div>
        </div>
    </div>

    <script>
        // Fungsi untuk menampilkan Preview Gambar
        function handleFileSelect(event) {
            const file = event.target.files[0];
            const dropZone = document.getElementById('drop-zone');
            const preview = document.getElementById('preview-image');

            if (file) {
                // Buat URL objek dari file gambar
                preview.src = URL.createObjectURL(file);
                // Tambahkan class agar CSS menyembunyikan icon default dan menampilkan gambar
                dropZone.classList.add('has-image');
            }
        }

        // Fungsi saat tombol Analisis diklik
        function startAnalysis() {
            const fileInput = document.getElementById('fileInput');
            
            // Cek apakah user sudah pilih gambar
            if (fileInput.files.length === 0) {
                alert("⚠️ Harap pilih gambar poster terlebih dahulu!");
                return;
            }

            // Tampilkan Loader
            document.getElementById('loader').style.display = 'flex';

            // Delay sedikit biar animasinya kelihatan (0.5 detik), baru submit form
            setTimeout(() => {
                document.getElementById('mainForm').submit();
            }, 800);
        }
    </script>

</body>
</html>