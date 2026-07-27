<?php
require_once '../includes/db.php';
require_once '../auth/auth_check.php';
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/alerts.php';

// Generate next PB ID
$stmt = $pdo->query("SELECT bird_id FROM birds WHERE bird_id LIKE 'PB%' ORDER BY bird_id DESC LIMIT 1");
$lastId = $stmt->fetchColumn();
$nextId = 'PB001';
if ($lastId) {
    $num = (int)substr($lastId, 2) + 1;
    $nextId = 'PB' . str_pad($num, 3, '0', STR_PAD_LEFT);
}


// Fetch species for dropdown
$species = $pdo->query("SELECT DISTINCT species_name FROM bird_reference ORDER BY species_name ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Purchased Bird - ASLB</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Primary Brand Colors */
            --primary-accent: #4f46e5;
            --primary-accent-hover: #3730a3;
            --primary-accent-light: rgba(79, 70, 229, 0.1);
            
            /* Light Mode */
            --bg-primary: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --bg-secondary: rgba(255, 255, 255, 0.95);
            --bg-tertiary: #f1f5f9;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            
            /* Interactive Elements */
            --border-primary: rgba(148, 163, 184, 0.2);
            --border-secondary: rgba(148, 163, 184, 0.1);
            --shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-large: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            
            /* Status Colors */
            --success: #10b981;
            --success-light: rgba(16, 185, 129, 0.1);
            --warning: #f59e0b;
            --warning-light: rgba(245, 158, 11, 0.1);
            --danger: #ef4444;
            --danger-light: rgba(239, 68, 68, 0.1);
            --info: #06b6d4;
            --info-light: rgba(6, 182, 212, 0.1);
            
            /* Design System */
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --transition-fast: all 0.15s ease-out;
        }

        [data-theme="dark"] {
            /* Dark Mode */
            --bg-primary: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            --bg-secondary: rgba(30, 41, 59, 0.95);
            --bg-tertiary: #334155;
            --text-primary: #f1f5f9;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --text-light: #64748b;
            
            --border-primary: rgba(148, 163, 184, 0.2);
            --border-secondary: rgba(148, 163, 184, 0.1);
            --shadow-soft: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
            --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -2px rgba(0, 0, 0, 0.3);
            --shadow-large: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.4);
            
            --success-light: rgba(16, 185, 129, 0.15);
            --warning-light: rgba(245, 158, 11, 0.15);
            --danger-light: rgba(239, 68, 68, 0.15);
            --info-light: rgba(6, 182, 212, 0.15);
            --primary-accent-light: rgba(79, 70, 229, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

    background:
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url("../assets/img/system.jpg");

    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;

    color: var(--text-primary);
    line-height: 1.6;
    min-height: 100vh;
    transition: var(--transition);
    font-feature-settings: 'cv11', 'ss01';
    -webkit-font-smoothing: antialiased;
}

        /* Container */
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin: 3rem 0 4rem;
            position: relative;
        }

        .page-title {
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 1rem;
            position: relative;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .page-title .title-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--success), #059669);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-medium);
            position: relative;
            transform: perspective(1000px) rotateX(15deg);
        }

        .page-title .title-icon::before {
            content: '';
            position: absolute;
            inset: 2px;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);
            border-radius: var(--radius-md);
        }

        .page-title .title-icon i {
            color: white;
            font-size: 1.5rem;
            z-index: 1;
        }

        .page-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--success), var(--info));
            border-radius: 2px;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        /* Form Container */
        .form-container {
            background: var(--bg-secondary);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
            border-radius: var(--radius-lg);
            padding: 3rem;
            box-shadow: var(--shadow-medium);
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--success), var(--info));
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 2rem;
            position: relative;
        }

        .form-group:last-of-type {
            margin-bottom: 3rem;
        }

        /* Labels */
        .form-group label {
            display: block;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            letter-spacing: -0.01em;
        }

        /* Form Controls */
        .form-control {
            width: 100%;
            padding: 1rem 1.25rem;
            font-size: 1rem;
            font-family: inherit;
            background: var(--bg-tertiary);
            border: 2px solid var(--border-secondary);
            border-radius: var(--radius-md);
            color: var(--text-primary);
            transition: var(--transition);
            font-weight: 500;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-accent);
            background: var(--bg-secondary);
            box-shadow: 0 0 0 4px var(--primary-accent-light);
            transform: translateY(-1px);
        }

        .form-control:hover:not(:focus) {
            border-color: var(--border-primary);
            background: var(--bg-secondary);
        }

        .form-control[readonly] {
            background: var(--primary-accent-light);
            border-color: var(--primary-accent);
            color: var(--primary-accent);
            font-weight: 700;
            cursor: not-allowed;
        }

        .form-control:disabled {
            background: var(--bg-tertiary);
            color: var(--text-muted);
            border-color: var(--border-secondary);
            cursor: not-allowed;
            opacity: 0.7;
        }

        /* Select Styling */
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
            padding-right: 3rem;
        }

        /* Textarea Styling */
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        /* Error Messages */
        .text-danger {
            color: var(--danger) !important;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .text-danger::before {
            /* content: '⚠️'; */
            font-size: 0.75rem;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            font-family: inherit;
            border: 2px solid transparent;
            border-radius: var(--radius-md);
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            letter-spacing: -0.01em;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: var(--transition);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
            box-shadow: var(--shadow-medium);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-large);
            background: linear-gradient(135deg, #059669, #047857);
        }

        .btn-success:active {
            transform: translateY(0);
        }

        .btn-success:disabled {
            background: var(--text-muted);
            cursor: not-allowed;
            transform: none;
            box-shadow: var(--shadow-soft);
        }

        .btn-secondary {
            background: var(--bg-tertiary);
            color: var(--text-secondary);
            border-color: var(--border-primary);
        }

        .btn-secondary:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
            transform: translateY(-1px);
            box-shadow: var(--shadow-medium);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-start;
            align-items: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-secondary);
        }

        /* Grid Layout for Form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* Loading Animation */
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-container {
            animation: slideInUp 0.6s ease-out forwards;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 0 16px;
            }
            
            .page-header {
                margin: 2rem 0 3rem;
            }
            
            .page-title {
                font-size: 2rem;
                flex-direction: column;
                gap: 1rem;
            }
            
            .form-container {
                padding: 2rem;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 1rem;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 1.5rem;
            }
            
            .page-title {
                font-size: 1.8rem;
            }
        }

        /* Focus States for Accessibility */
        .btn:focus {
            outline: 2px solid var(--primary-accent);
            outline-offset: 4px;
        }

        /* Special Styling for Auto-generated ID */
        .form-control.auto-generated {
            background: linear-gradient(135deg, var(--primary-accent-light), rgba(79, 70, 229, 0.05));
            border-color: var(--primary-accent);
            color: var(--primary-accent);
            font-weight: 700;
            position: relative;
        }

        .form-control.auto-generated::after {
            content: '🆔';
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        /* Enhanced Form Field Icons */
        .form-group.with-icon {
            position: relative;
        }

        .form-group.with-icon::before {
            content: attr(data-icon);
            position: absolute;
            right: 1rem;
            top: 3.5rem;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            font-size: 1.1rem;
            z-index: 10;
        }

        .form-group.with-icon .form-control {
            padding-right: 3rem;
        }
    </style>
</head>
<body>
    <link rel="stylesheet" href="../assets/css/global.css">

<div class="container">
    <div class="card animate-fade">

        <h2 class="page-title">
            🛒 Register Purchased Bird
        </h2>

        <form method="POST"
              action="process_bird_purchase.php"
              id="purchaseForm"
              enctype="multipart/form-data">

            <!-- Bird ID -->
            <div class="form-group">
                <label>Purchase Bird ID</label>
                <input type="text"
                       name="bird_id"
                       class="form-control"
                       value="<?= $nextId ?>"
                       readonly>
            </div>

            <!-- Species -->
            <div class="form-group">
                <label>Species Name</label>
                <select name="species_name"
                        id="species_name"
                        class="form-control"
                        required>
                    <option value="">-- Select Species --</option>
                    <?php foreach ($species as $sp): ?>
                        <option value="<?= htmlspecialchars($sp['species_name']) ?>">
                            <?= htmlspecialchars($sp['species_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            
            <div class="form-group">
                <label>Bird Type (auto-load)</label>
                <select name="bird_type"
                        id="bird_type"
                        class="form-control"
                        disabled>
                    <option value="">-- Select Species First --</option>
                </select>
            </div>

            <!-- Gender -->
            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">-- Select Gender --</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>

            <!-- Purchase Date -->
            <div class="form-group">
                <label>Purchase Date</label>
                <input type="date"
                       name="purchase_date"
                       class="form-control"
                       required>
            </div>

            <!-- Age -->
            <div class="form-group">
                <label>Age at Purchase (months)</label>
                <input type="number"
                       name="age_at_purchase"
                       class="form-control"
                       required>
            </div>

            <!-- Ring Number -->
            <div class="form-group">
                <label>Ring Number</label>
                <input type="text"
                       name="ring_number"
                       class="form-control"
                       required>
                <div id="ring_number_error" class="text-danger small mt-1"></div>
            </div>

            <!-- Ring Colour -->
            <div class="form-group">
                <label>Ring Colour</label>
                <input type="text"
                       name="ring_colour"
                       class="form-control">
            </div>

            <!-- DNA -->
            <!-- <div class="form-group">
                <label>DNA Card Number</label>
                <input type="text"
                       name="dna_card_number"
                       class="form-control">
                <div id="dna_card_number_error" class="text-danger small mt-1"></div>
            </div> -->

            <!-- Cost -->
            <div class="form-group">
                <label>Cost (₹)</label>
                <input type="number"
                       
                       name="cost"
                       class="form-control"
                       required>
            </div>

            <!-- Source -->
            <div class="form-group">
                <label>Source (Breeder / Farm)</label>
                <input type="text"
                       name="source"
                       class="form-control"
                       required>
            </div>

            <!-- Image -->
            <div class="form-group">
                <label>Bird Image</label>
                <input type="file"
                       name="bird_image"
                       class="form-control"
                       accept="image/*"
                       required>
            </div>

            <!-- Notes -->
            <div class="form-group">
                <label>Notes (optional)</label>
                <textarea name="notes"
                          class="form-control"
                          rows="3"
                          placeholder="Additional notes about the purchased bird..."></textarea>
            </div>

            <!-- Hidden -->
            <input type="hidden" name="origin" value="Purchased">
            <input type="hidden" name="status" value="Alive">

            <!-- Actions -->
            <div class="form-group">
                <button type="submit" class="btn btn-success">
                    💾 Save Purchased Bird
                </button>
                <a href="../index2.php" class="btn btn-secondary">
                    ⬅ Cancel
                </a>
            </div>

        </form>

    </div>
</div>

    <?php require_once '../includes/footer.php'; ?>

 <!-- AJAX + jQuery for dynamic dropdown and live validation -->
    <script src="../assets/js/jquery.min.js"></script>
    <script>
    $(document).ready(function () {
        // Load bird type when species selected
        $('#species_name').change(function () {
            const species = $(this).val();
            if (species) {
                $.post('../ajax/get_bird_types.php', { species_name: species }, function (data) {
                    $('#bird_type').html(data).prop('disabled', false);
                });
            } else {
                $('#bird_type').html('<option value="">-- Select Species First --</option>').prop('disabled', true);
            }
        });

        // Reusable error handlers
        function showError(field, msg) {
            $('#' + field + '_error').text(msg);
        }

        function clearError(field) {
            $('#' + field + '_error').text('');
        }

        function validateUniqueFields() {
            const ring = $('input[name="ring_number"]').val().trim();
            const dna = $('input[name="dna_card_number"]').val().trim();

            if (!ring && !dna) return;

            $.post('../ajax/check_duplicates.php', { ring, dna }, function (data) {
                const res = JSON.parse(data);
                let isValid = true;

                if (res.ring_exists) {
                    showError('ring_number', '❌ Ring Number already exists.');
                    isValid = false;
                } else {
                    clearError('ring_number');
                }

                if (res.dna_exists) {
                    showError('dna_card_number', '❌ DNA Card Number already exists.');
                    isValid = false;
                } else {
                    clearError('dna_card_number');
                }

                $('#submitBtn').prop('disabled', !isValid);
            });
        }

        $('input[name="ring_number"]').blur(validateUniqueFields);
        $('input[name="dna_card_number"]').blur(validateUniqueFields);

        // Optionally check on form submit too
        $('#purchaseForm').submit(function (e) {
            const ringErr = $('#ring_number_error').text();
            const dnaErr = $('#dna_card_number_error').text();

            if (ringErr || dnaErr) {
                alert('Please correct the duplicate errors before submitting.');
                e.preventDefault();
            }
        });

        // Enhanced interactions
        $('.form-control').on('focus', function() {
            $(this).closest('.form-group').addClass('focused');
        });

        $('.form-control').on('blur', function() {
            $(this).closest('.form-group').removeClass('focused');
        });

        // Auto-focus first field
        setTimeout(() => {
            $('#species_name').focus();
        }, 500);
    });
    </script>    });
    // IMAGE UPLOAD
$imageName = NULL;

if (!empty($_FILES['bird_image']['name'])) {

    $ext = pathinfo($_FILES['bird_image']['name'], PATHINFO_EXTENSION);
    $imageName = time() . '_' . rand(100,999) . '.' . $ext;

    $uploadPath = '../assets/images/birds/' . $imageName;

    move_uploaded_file($_FILES['bird_image']['tmp_name'], $uploadPath);
}

    </script>

</body>
</html>