<?php
session_start();

// Store form data in session
if ($_POST) {
    $_SESSION['certificate_data'] = $_POST;
}

// Get data from session
$data = $_SESSION['certificate_data'] ?? [];

// Format dates
$issue_date = isset($data['issue_date']) ? date('d/m/Y', strtotime($data['issue_date'])) : '';
$valid_till = isset($data['valid_till']) ? date('d/m/Y', strtotime($data['valid_till'])) : '';

// Generate simplified QR Code with specific format
$qr_data = ($data['establishment_name'] ?? 'XYZ') . "\n" .
           "Reg. No: " . ($data['registration_number'] ?? 'CMO628HUK') . "\n" .
           "Owned by: " . ($data['owner_name'] ?? 'James Smith') . "\n" .
           "Issue Date: " . $issue_date . "\n" .
           "Valid till: " . $valid_till . "\n" .
           "Generated: " . date('Y-m-d H:i:s') . "\n" .
           "Hash: " . md5(($data['registration_number'] ?? 'CMO628HUK') . $issue_date . 'TRIPURA_2025');

// Create QR code directory if it doesn't exist
if (!file_exists('qrcodes')) {
    mkdir('qrcodes', 0777, true);
}

// Alternative QR code generation using qr-server.com API (more reliable)
$qr_filename = 'qrcodes/cert_' . md5($qr_data) . '.png';

// Try multiple QR code services for reliability
$qr_services = [
    'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qr_data),
    'https://chart.googleapis.com/chart?chs=250x250&cht=qr&chl=' . urlencode($qr_data) . '&choe=UTF-8',
];

$qr_generated = false;

// Try each service until one works
foreach ($qr_services as $qr_url) {
    if (!file_exists($qr_filename)) {
        $context = stream_context_create([
            'http' => [
                'timeout' => 10,
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ]
        ]);
        
        $qr_content = @file_get_contents($qr_url, false, $context);
        if ($qr_content && strlen($qr_content) > 100) {
            file_put_contents($qr_filename, $qr_content);
            $qr_generated = true;
            break;
        }
    } else {
        $qr_generated = true;
        break;
    }
}

// Fallback: Create a simple QR code placeholder if all services fail
if (!$qr_generated && !file_exists($qr_filename)) {
    $svg_qr = '<?xml version="1.0" encoding="UTF-8"?>
    <svg width="300" height="300" xmlns="http://www.w3.org/2000/svg">
        <rect width="300" height="300" fill="white"/>
        <rect x="10" y="10" width="30" height="30" fill="black"/>
        <rect x="50" y="10" width="10" height="10" fill="black"/>
        <rect x="70" y="10" width="10" height="10" fill="black"/>
        <rect x="90" y="10" width="30" height="30" fill="black"/>
        <text x="150" y="160" text-anchor="middle" font-family="Arial" font-size="12" fill="black">QR CODE</text>
        <text x="150" y="180" text-anchor="middle" font-family="Arial" font-size="10" fill="black">VERIFICATION</text>
        <text x="150" y="200" text-anchor="middle" font-family="Arial" font-size="8" fill="black">' . htmlspecialchars($data['registration_number'] ?? 'CMO628HUK') . '</text>
    </svg>';
    
    file_put_contents(str_replace('.png', '.svg', $qr_filename), $svg_qr);
    $qr_filename = str_replace('.png', '.svg', $qr_filename);
}

// Generate clean microscopic security text with proper single spacing
$cert_no = strtoupper(str_replace(' ', '', $data['registration_number'] ?? 'CMO628HUK'));
$establishment = strtoupper(str_replace(' ', '', $data['establishment_name'] ?? 'XYZ'));
$security_pattern = $cert_no . ' ' . $establishment . ' '; // Single space only
$horizontal_underline_text = str_repeat($security_pattern, 100);

// Professional security line text (like reference image)
$security_line_text = "AUTHENTIC • VERIFIED • SECURE • ORIGINAL • GOVERNMENT • TRIPURA";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generating Certificate...</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            line-height: 1.5;
            min-height: 100vh;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }

        .loading-container {
            text-align: center;
            color: white;
        }

        .spinner {
            width: 80px;
            height: 80px;
            border: 8px solid rgba(255, 255, 255, 0.3);
            border-top: 8px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 30px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .loading-subtext {
            font-size: 1rem;
            opacity: 0.8;
            margin-bottom: 20px;
        }

        .progress-bar {
            width: 300px;
            height: 6px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
            margin: 0 auto;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: white;
            width: 0%;
            border-radius: 3px;
            animation: progress 30s linear forwards;
        }

        @keyframes progress {
            0% { width: 0%; }
            100% { width: 100%; }
        }

        .percentage {
            margin-top: 15px;
            font-size: 1.2rem;
            font-weight: 600;
        }

        /* Certificate Styles */
        .main-content {
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .main-content.show {
            opacity: 1;
        }

        .certificate-container {
            width: 210mm;
            height: 297mm;
            margin: 0 auto;
            background: white;
            padding: 15mm;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            box-sizing: border-box;
            position: relative;
            overflow: hidden;
        }

        .certificate-content {
            width: 100%;
            height: 100%;
            border: 4px double #000;
            padding: 20mm;
            color: #000;
            position: relative;
            box-sizing: border-box;
            background: white;
            overflow: hidden;
        }

        /* Professional Background Pattern */
        .background-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle, rgba(0, 0, 0, 0.015) 1px, transparent 2px),
                radial-gradient(circle, rgba(0, 0, 0, 0.008) 1px, transparent 3px);
            background-position: 0 0, 20px 20px;
            background-repeat: repeat;
            background-size: 40px 40px, 60px 60px;
            z-index: 0;
            pointer-events: none;
        }

        /* Professional Central Watermark */
        .watermark-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 120px;
            font-weight: 900;
            color: rgba(0, 0, 0, 0.03);
            user-select: none;
            pointer-events: none;
            z-index: 1;
            white-space: nowrap;
            font-family: 'Times New Roman', serif;
            letter-spacing: 5px;
        }

        /* Professional Security Line (like reference image) */
        .security-line {
            position: absolute;
            top: 42mm;
            left: 10mm;
            right: 10mm;
            height: 1px;
            background: #000;
            z-index: 2;
        }

        .security-line::after {
            content: "<?php echo $security_line_text; ?>";
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 0 10px;
            font-size: 8px;
            color: rgba(0, 0, 0, 0.6);
            white-space: nowrap;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Professional Corner Watermarks */
        .watermark-bottom-left {
            position: absolute;
            bottom: 12mm;
            left: 12mm;
            font-size: 12px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.2);
            font-style: italic;
            z-index: 2;
        }

        .watermark-bottom-right {
            position: absolute;
            bottom: 12mm;
            right: 12mm;
            font-size: 12px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.2);
            font-style: italic;
            z-index: 2;
        }

        .watermark-bottom-center {
            position: absolute;
            bottom: 6mm;
            left: 50%;
            transform: translateX(-50%);
            font-size: 12px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.25);
            font-style: italic;
            z-index: 2;
        }

        /* QR Code Positioning - No Border */
        .qr-code {
            position: absolute;
            top: 15mm;
            right: 15mm;
            width: 25mm;
            height: 25mm;
            background: transparent;
            z-index: 10;
        }

        .qr-code img,
        .qr-code svg {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .qr-label {
            position: absolute;
            bottom: -6mm;
            left: 50%;
            transform: translateX(-50%);
            font-size: 7px;
            font-weight: bold;
            color: #000;
            text-align: center;
            width: 25mm;
            background: rgba(255, 255, 255, 0.8);
            padding: 1px;
            border-radius: 2px;
        }

        .annexure-header {
            position: absolute;
            top: -2px;
            left: 8px;
            background: white;
            padding: 0 8px;
            font-weight: bold;
            font-size: 12px;
            text-decoration: underline;
            z-index: 5;
        }

        /* Round Seal - Top Center, Professional */
        .round-seal {
            position: absolute;
            top: 30px;
            left: 50%;
            transform: translateX(-50%);
            width: 18mm;
            height: 18mm;
            border: 2px solid rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            color: rgba(0, 0, 0, 0.7);
            text-align: center;
            line-height: 1;
            z-index: 5;
            background: 
                radial-gradient(circle at center, transparent 60%, rgba(0,0,0,0.05) 61%, rgba(0,0,0,0.05) 63%, transparent 64%),
                conic-gradient(from 0deg, rgba(0,0,0,0.1) 0deg, transparent 2deg, rgba(0,0,0,0.1) 4deg, transparent 6deg);
            font-weight: 600;
        }

        .form-header {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
            margin-top: 50px;
            position: relative;
            z-index: 5;
        }

        .rule-reference {
            text-align: center;
            font-style: italic;
            font-size: 14px;
            margin-bottom: 15px;
            z-index: 5;
            position: relative;
        }

        .registration-number {
            text-align: center;
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: 600;
            z-index: 5;
            position: relative;
        }

        .government-header {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
            z-index: 5;
            position: relative;
        }

        .authority-details {
            text-align: center;
            font-style: italic;
            font-size: 14px;
            margin-bottom: 3px;
            z-index: 5;
            position: relative;
        }

        .district-info {
            text-align: center;
            font-size: 12px;
            margin-bottom: 15px;
            z-index: 5;
            position: relative;
        }

        .separator-line {
            border-bottom: 2px solid #000;
            margin: 15px 0;
            z-index: 5;
            position: relative;
        }

        /* Certificate Title with Fixed Microscopic Security Underline */
        .certificate-title {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            letter-spacing: 2px;
            z-index: 5;
            position: relative;
            margin-bottom: 20px;
            padding-bottom: 5px;
        }

        /* Fixed Microscopic Security Text - Increased Font Size and Fixed Cutting */
        .certificate-title::after {
            content: "<?php echo $horizontal_underline_text; ?>";
            position: absolute;
            bottom: 0px;
            left: 0;
            width: 100%;
            height: 4px;
            font-family: monospace;
            font-size: 3px;
            line-height: 4px;
            color: #000;
            white-space: nowrap;
            overflow: hidden;
            letter-spacing: 0;
            user-select: none;
            z-index: -1;
            padding-top: 1px;
        }

        .certificate-body {
            text-align: justify;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 30px;
            z-index: 5;
            position: relative;
        }

        .underlined {
            text-decoration: underline;
            font-weight: bold;
        }

        .date-place-section {
            margin-top: 40px;
            margin-bottom: 30px;
            z-index: 5;
            position: relative;
        }

        .date-issue {
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .place-authority-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .place-left {
            font-size: 14px;
            font-weight: 500;
        }

        .authority-right {
            text-align: right;
            font-size: 14px;
            font-weight: 600;
        }

        .signature-section {
            font-style: italic;
            margin-top: 8px;
            font-size: 12px;
        }

        .bottom-separator {
            border-bottom: 2px solid #000;
            margin: 25px 0 15px 0;
            z-index: 5;
            position: relative;
        }

        .validity-note {
            text-align: center;
            font-style: italic;
            font-size: 12px;
            position: absolute;
            bottom: 25px;
            left: 20mm;
            right: 20mm;
            z-index: 5;
            font-weight: 500;
        }

        .controls {
            text-align: center;
            margin: 20px 0;
            gap: 10px;
        }

        .btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 15px 30px;
            margin: 0 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #2196F3, #1976D2);
        }

        .btn-back {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        }

        /* Anti-copy protection */
        .certificate-content {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
        }

        @media print {
            body {
                background: white !important;
                padding: 0;
                font-family: 'Times New Roman', serif;
            }
            
            .certificate-container {
                box-shadow: none;
                border-radius: 0;
                padding: 0;
                margin: 0;
                width: 21cm;
                height: 29.7cm;
                display: block;
            }

            .certificate-content {
                margin-top: 1.5cm;
                margin-bottom: 1cm;
                margin-left: 1.5cm;
                margin-right: 1.5cm;
                width: calc(21cm - 3cm);
                height: calc(29.7cm - 2.5cm);
            }
            
            .controls {
                display: none;
            }

            .loading-overlay {
                display: none;
            }

            .qr-code {
                top: 1cm;
                right: 1cm;
                width: 2cm;
                height: 2cm;
            }

            .round-seal {
                top: 0.8cm;
                width: 1.5cm;
                height: 1.5cm;
                font-size: 6px !important;
            }

            /* Ensure enhanced microscopic security text prints perfectly */
            .certificate-title::after {
                font-size: 2.5px !important;
                line-height: 3px !important;
                height: 3px !important;
                color: #000 !important;
            }

            .watermark-center {
                font-size: 100px !important;
                color: rgba(0, 0, 0, 0.025) !important;
            }

            .security-line::after {
                font-size: 6px !important;
                color: rgba(0, 0, 0, 0.5) !important;
            }

            .watermark-bottom-left,
            .watermark-bottom-right,
            .watermark-bottom-center {
                color: rgba(0, 0, 0, 0.15) !important;
            }
        }

        @page {
            size: A4;
            margin: 1.5cm 1.5cm 1cm 1.5cm;
        }
    </style>
</head>
<body oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;">
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-container">
            <div class="spinner"></div>
            <div class="loading-text">Generating Professional Certificate</div>
            <div class="loading-subtext">Creating ultra high-quality certificate with enhanced security features...</div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
            <div class="percentage" id="percentage">0%</div>
        </div>
    </div>

    <!-- Main Certificate Content -->
    <div class="main-content" id="mainContent">
        <div class="controls">
            <a href="index.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Back to Form
            </a>
            <button class="btn" onclick="printCertificate()">
                <i class="fas fa-print"></i> Print Certificate
            </button>
            <button class="btn btn-secondary" onclick="downloadPDF()">
                <i class="fas fa-download"></i> Download Ultra HD PDF
            </button>
        </div>

        <div class="certificate-container" id="certificate">
            <div class="certificate-content">
                <!-- Professional Background Pattern -->
                <div class="background-pattern"></div>

                <!-- Professional Central Watermark -->
                <div class="watermark-center">GOVERNMENT OF TRIPURA</div>

                <!-- Professional Security Line (like reference image) -->
                <div class="security-line"></div>

                <!-- Professional Corner Watermarks -->
                <div class="watermark-bottom-left">Authentic</div>
                <div class="watermark-bottom-right">Prepared by CMO(N)</div>
                <div class="watermark-bottom-center">Original</div>

                <!-- QR Code with No Border -->
                <?php if (file_exists($qr_filename)): ?>
                <div class="qr-code">
                    <?php if (strpos($qr_filename, '.svg') !== false): ?>
                        <?php echo file_get_contents($qr_filename); ?>
                    <?php else: ?>
                        <img src="<?php echo $qr_filename; ?>" alt="Certificate QR Code">
                    <?php endif; ?>
                    <div class="qr-label">SCAN TO VERIFY</div>
                </div>
                <?php endif; ?>

                <div class="annexure-header">ANNEXURE - I</div>
                
                <!-- Round Seal - Top Center, Professional -->
                <div class="round-seal">
                    ROUND<br>SEAL
                </div>
                
                <div class="form-header">FORM-C</div>
                <div class="rule-reference">[See Rule 4(b)]</div>
                
                <div class="registration-number">
                    Provisional Registration No.: <?php echo htmlspecialchars($data['registration_number'] ?? 'CMO628HUK'); ?>
                </div>
                
                <div class="government-header">GOVERNMENT OF TRIPURA</div>
                <div class="authority-details">District Registering Authority</div>
                <div class="district-info">
                    <?php echo htmlspecialchars($data['district'] ?? 'North District, Tripura'); ?><br>
                    Email: <?php echo htmlspecialchars($data['email'] ?? 'cmo.north-tr@gov.in'); ?> | Phone: <?php echo htmlspecialchars($data['phone'] ?? '03824-234312'); ?>
                </div>
                
                <div class="separator-line"></div>
                
                <!-- Certificate Title with Fixed Microscopic Security Underline -->
                <div class="certificate-title">CERTIFICATE OF PROVISIONAL REGISTRATION</div>
                
                <div class="certificate-body">
                    This is to Certify that <span class="underlined"><?php echo htmlspecialchars($data['establishment_name'] ?? 'XYZ'); ?></span> located at <span class="underlined"><?php echo htmlspecialchars($data['location'] ?? 'New York'); ?></span> Owned by <span class="underlined"><?php echo htmlspecialchars($data['owner_name'] ?? 'James Smith'); ?></span>, has been granted Certificate of Registration as a Clinical Establishment under <strong>Section 12</strong> of The Clinical Establishment (<em>Registration and Regulation</em>) Act, 2018 on this the <?php echo $issue_date; ?>. The Certificate will remain valid till <span class="underlined"><?php echo $valid_till; ?></span>.
                    <br><br>
                    The Clinical Establishment is registered for providing medical services as a <strong><?php echo htmlspecialchars($data['service_type'] ?? 'Collection Center'); ?></strong> under the <strong><?php echo htmlspecialchars($data['medicine_system'] ?? 'Allopathy'); ?></strong> system of medicine.
                </div>
                
                <div class="date-place-section">
                    <div class="date-issue">
                        Date of Issue: <?php echo $issue_date; ?>
                    </div>
                    <div class="place-authority-container">
                        <div class="place-left">
                            Place: <?php echo htmlspecialchars($data['authority_place'] ?? 'Chief Medical Officer(N), Dharmanagar'); ?>
                        </div>
                        <div class="authority-right">
                            Registering Authority<br>
                            <div class="signature-section">(Signature & Seal)</div>
                        </div>
                    </div>
                </div>
                
                <div class="bottom-separator"></div>
                
                <div class="validity-note">
                    This provisional certificate remains valid for six months from the date of issuance.
                </div>
            </div>
        </div>
    </div>

    <script>
        // Loading animation and progress
        let progress = 0;
        const loadingOverlay = document.getElementById('loadingOverlay');
        const mainContent = document.getElementById('mainContent');
        const percentageElement = document.getElementById('percentage');

        const progressInterval = setInterval(() => {
            progress += 100 / 30;
            if (progress >= 100) {
                progress = 100;
                clearInterval(progressInterval);
                
                setTimeout(() => {
                    loadingOverlay.style.opacity = '0';
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                        mainContent.classList.add('show');
                    }, 500);
                }, 500);
            }
            percentageElement.textContent = Math.round(progress) + '%';
        }, 1000);

        function printCertificate() {
            window.print();
        }

        // Ultra High-Quality PDF Generation - 1200 DPI
        function downloadPDF() {
            const element = document.getElementById('certificate');
            const filename = `professional_certificate_${<?php echo json_encode($data['registration_number'] ?? 'CMO628HUK'); ?>}.pdf`;
            
            const opt = {
                margin: 0,
                filename: filename,
                image: { type: 'jpeg', quality: 1.0 },
                html2canvas: { 
                    scale: 10,  // ~1200 DPI (10x scale from 96 DPI baseline)
                    useCORS: true,
                    letterRendering: true,
                    allowTaint: true,
                    backgroundColor: '#ffffff',
                    logging: false,
                    width: 2480,  // A4 width at 300 DPI * 4 for ultra quality
                    height: 3508, // A4 height at 300 DPI * 4 for ultra quality
                    scrollX: 0,
                    scrollY: 0
                },
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a4', 
                    orientation: 'portrait',
                    compress: false  // No compression for maximum quality
                }
            };

            html2pdf().set(opt).from(element).save();
        }

        // Enhanced security features
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey && (e.keyCode === 65 || e.keyCode === 67 || e.keyCode === 86 || e.keyCode === 83 || e.keyCode === 80)) || e.keyCode === 123) {
                e.preventDefault();
                return false;
            }
        });

        document.addEventListener('keyup', function(e) {
            if (e.keyCode === 44) {
                document.querySelector('.certificate-container').style.display = 'none';
                setTimeout(function() {
                    document.querySelector('.certificate-container').style.display = 'block';
                }, 100);
            }
        });

        window.addEventListener('beforeunload', function(e) {
            if (loadingOverlay.style.display !== 'none') {
                e.preventDefault();
                e.returnValue = 'Certificate is being generated. Are you sure you want to leave?';
            }
        });

        setInterval(() => {
            if (navigator.clipboard) {
                navigator.clipboard.writeText('');
            }
        }, 3000);
    </script>
</body>
</html>
