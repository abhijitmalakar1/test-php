<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Generator - Form Input</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 600px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .icon {
            margin-right: 10px;
            color: #667eea;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                padding: 25px;
                margin: 10px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
        }

        .floating-elements {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .floating-elements div {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-elements div:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 20%;
            animation-delay: 0s;
        }

        .floating-elements div:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 20%;
            animation-delay: 2s;
        }

        .floating-elements div:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 10%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    </style>
</head>
<body>
    <div class="floating-elements">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="container">
        <div class="header">
            <h1><i class="fas fa-certificate"></i> Certificate Generator</h1>
            <p>Fill in the details to generate your provisional registration certificate</p>
        </div>

        <form action="generate.php" method="POST" id="certificateForm">
            <div class="form-group">
                <label for="establishment_name"><i class="fas fa-building icon"></i>Establishment Name</label>
                <input type="text" id="establishment_name" name="establishment_name" required>
            </div>

            <div class="form-group">
                <label for="location"><i class="fas fa-map-marker-alt icon"></i>Location</label>
                <input type="text" id="location" name="location" required>
            </div>

            <div class="form-group">
                <label for="owner_name"><i class="fas fa-user icon"></i>Owner Name</label>
                <input type="text" id="owner_name" name="owner_name" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="registration_number"><i class="fas fa-hashtag icon"></i>Registration Number</label>
                    <input type="text" id="registration_number" name="registration_number" required>
                </div>

                <div class="form-group">
                    <label for="service_type"><i class="fas fa-stethoscope icon"></i>Service Type</label>
                    <select id="service_type" name="service_type" required>
                        <option value="">Select Service Type</option>
                        <option value="Collection Center">Collection Center</option>
                        <option value="Diagnostic Center">Diagnostic Center</option>
                        <option value="Hospital">Hospital</option>
                        <option value="Clinic">Clinic</option>
                        <option value="Laboratory">Laboratory</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="medicine_system"><i class="fas fa-pills icon"></i>System of Medicine</label>
                    <select id="medicine_system" name="medicine_system" required>
                        <option value="">Select System</option>
                        <option value="Allopathy">Allopathy</option>
                        <option value="Ayurveda">Ayurveda</option>
                        <option value="Homeopathy">Homeopathy</option>
                        <option value="Unani">Unani</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="district"><i class="fas fa-map icon"></i>District</label>
                    <select id="district" name="district" required>
                        <option value="">Select District</option>
                        <option value="North District, Tripura">North District, Tripura</option>
                        <option value="South District, Tripura">South District, Tripura</option>
                        <option value="West District, Tripura">West District, Tripura</option>
                        <option value="Unakoti District, Tripura">Unakoti District, Tripura</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="issue_date"><i class="fas fa-calendar icon"></i>Issue Date</label>
                    <input type="date" id="issue_date" name="issue_date" required>
                </div>

                <div class="form-group">
                    <label for="valid_till"><i class="fas fa-calendar-check icon"></i>Valid Till</label>
                    <input type="date" id="valid_till" name="valid_till" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email"><i class="fas fa-envelope icon"></i>Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="phone"><i class="fas fa-phone icon"></i>Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <div class="form-group">
                <label for="authority_place"><i class="fas fa-landmark icon"></i>Authority Place</label>
                <input type="text" id="authority_place" name="authority_place" placeholder="e.g., Chief Medical Officer(N), Dharmanagar" required>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-certificate"></i> Generate Certificate
            </button>
        </form>
    </div>

    <script>
        // Auto-calculate valid till date (6 months from issue date)
        document.getElementById('issue_date').addEventListener('change', function() {
            const issueDate = new Date(this.value);
            const validTillDate = new Date(issueDate.setMonth(issueDate.getMonth() + 6));
            document.getElementById('valid_till').value = validTillDate.toISOString().split('T')[0];
        });

        // Form validation and submission
        document.getElementById('certificateForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#e74c3c';
                } else {
                    field.style.borderColor = '#27ae60';
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    </script>
</body>
</html>
