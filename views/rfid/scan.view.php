<!-- views/rfid/scan.view.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ISU Roxas | Automated Library Login System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --isu-primary: #2F5C3B;
            --isu-primary-dark: #234530;
            --isu-secondary: #FFCC29;
            --isu-secondary-dark: #d4a800;
            --isu-green: #40B553;
            --isu-red: #ED3237;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, var(--isu-primary) 0%, var(--isu-primary-dark) 50%, #1a3d24 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Outer Wrapper */
        .scan-wrapper {
            position: relative;
            width: 800px;
            height: 520px;
        }

        .scan-panel {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                        opacity 0.4s ease;
        }

        .info-panel {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                        opacity 0.4s ease,
                        visibility 0s linear 0.4s;
        }

        .scan-wrapper.show-info .info-panel {
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                        opacity 0.4s ease,
                        visibility 0s linear 0s;
        }

        /* Panel: Scanning Section */
        .scan-panel {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 2.5rem;
            text-align: center;
            color: #fff;
        }

        .scan-panel .header-logo {
            width: 80px;
            height: auto;
            margin-bottom: 1.25rem;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.2));
        }

        .scan-panel h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.25rem;
        }

        .scan-panel h2 {
            font-size: 1.125rem;
            font-weight: 500;
            opacity: 0.9;
        }

        .scan-panel .subtitle {
            margin: 1.25rem 0;
            font-size: 0.875rem;
            font-weight: 500;
            opacity: 0.75;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .form-group {
            margin: 1.75rem 0;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
            outline: none;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .form-control:focus {
            border-color: var(--isu-secondary);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 4px rgba(255, 204, 41, 0.2);
        }

        .btn-submit {
            margin-top: 0.75rem;
            width: 100%;
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 12px;
            background: var(--isu-secondary);
            color: var(--isu-primary-dark);
            font-size: 1rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .btn-submit:hover {
            background: var(--isu-secondary-dark);
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .alert {
            margin-top: 1.25rem;
            padding: 0.875rem 1rem;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .alert-success {
            background: rgba(64, 181, 83, 0.15);
            color: #6ee787;
            border: 1px solid rgba(64, 181, 83, 0.3);
        }

        .alert-danger {
            background: rgba(237, 50, 55, 0.15);
            color: #ff8589;
            border: 1px solid rgba(237, 50, 55, 0.3);
        }

        /* Panel: Student Info Section */
        .info-panel {
            position: absolute;
            top: 50%;
            right: 50px;
            transform: translate(120%, -50%);
            width: 380px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            padding: 2rem;
            text-align: center;
            color: #fff;
            opacity: 0;
            visibility: hidden;
        }

        .student-photo {
            max-height: 180px;
            max-width: 160px;
            border-radius: 12px;
            margin-bottom: 1.25rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            border: 3px solid rgba(255, 255, 255, 0.2);
        }

        .student-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.375rem;
        }

        .student-dept {
            margin-bottom: 1rem;
            font-size: 0.9375rem;
            opacity: 0.85;
        }

        .student-logtype {
            font-size: 1rem;
            margin-bottom: 0.75rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            display: inline-block;
        }

        .student-logtype.time-in {
            background: rgba(64, 181, 83, 0.2);
            color: #6ee787;
        }

        .student-logtype.time-out {
            background: rgba(96, 199, 206, 0.2);
            color: #8be4eb;
        }

        .student-time {
            font-size: 0.8125rem;
            opacity: 0.7;
        }

        /* Animation: Show info panel */
        .scan-wrapper.show-info .scan-panel {
            transform: translate(-150%, -50%);
        }

        .scan-wrapper.show-info .info-panel {
            transform: translate(0, -50%);
            opacity: 1;
            visibility: visible;
        }

        /* Developer Credits */
        .developer-credits {
            position: fixed;
            bottom: 24px;
            right: 24px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.6875rem;
            text-align: right;
            line-height: 1.4;
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }

        .developer-credits:hover {
            opacity: 1;
        }

        .developer-credits .dev-title {
            font-weight: 600;
            margin-bottom: 3px;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.625rem;
        }

        .developer-credits .dev-name {
            margin-bottom: 1px;
        }

        /* Responsive */
        @media (max-width: 860px) {
            .scan-wrapper {
                width: 100%;
                height: auto;
                padding: 1rem;
            }

            .scan-panel {
                position: relative;
                left: auto;
                top: auto;
                transform: none;
                width: 100%;
                max-width: 400px;
                margin: 0 auto;
            }

            .info-panel {
                position: fixed;
                top: 50%;
                left: 50%;
                right: auto;
                transform: translate(-50%, -50%) scale(0.9);
                width: calc(100% - 2rem);
                max-width: 380px;
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
            }

            .scan-wrapper.show-info .scan-panel {
                transform: none;
                opacity: 0.3;
            }

            .scan-wrapper.show-info .info-panel {
                transform: translate(-50%, -50%) scale(1);
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }
        }
    </style>
</head>
<body>

<div class="scan-wrapper" id="scanWrapper">
    <!-- Scanning Panel -->
    <div class="scan-panel" id="scanPanel">
        <img src="assets/img/school-logo.png" alt="ISU Logo" class="header-logo">
        <h1>Isabela State University</h1>
        <h2>Roxas Campus</h2>
        <div class="subtitle">Automated Library Login System</div>

        <form id="rfid-form">
            <div class="form-group">
                <input type="text" id="rfid" name="rfid" class="form-control"
                       placeholder="Tap or Enter Student ID" autofocus autocomplete="off" required>
            </div>
            <button type="submit" class="btn-submit">Submit</button>
        </form>

        <div id="feedback"></div>
    </div>

    <!-- Student Info Panel -->
    <div class="info-panel" id="studentInfo">
        <img id="studentImage" class="student-photo" alt="Student Photo">
        <div class="student-name" id="studentName"></div>
        <div class="student-dept" id="studentDepartment"></div>
        <div class="student-logtype" id="logType"></div>
        <div class="student-time" id="scanTime"></div>
    </div>
</div>

<!-- Developer Credits -->
<div class="developer-credits">
    <div class="dev-title">Developed by</div>
    <div class="dev-name">Jobert Aguilar</div>
    <div class="dev-name">Sheila Mae Gante</div>
    <div class="dev-name">Dahna Marie Sabado</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const rfidForm        = document.getElementById('rfid-form');
    const rfidInput       = document.getElementById('rfid');
    const feedbackDiv     = document.getElementById('feedback');
    const scanWrapper     = document.getElementById('scanWrapper');
    const studentInfo     = document.getElementById('studentInfo');
    const studentImage    = document.getElementById('studentImage');
    const studentName     = document.getElementById('studentName');
    const studentDept     = document.getElementById('studentDepartment');
    const logTypeEl       = document.getElementById('logType');
    const scanTime        = document.getElementById('scanTime');
    let hideTimer         = null;

    rfidForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const rfid = rfidInput.value.trim();
        if (!rfid) {
            displayFeedback('Student ID is required.', 'danger');
            return;
        }

        fetch('<?= BASE_PATH ?>/rfid', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `rfid=${encodeURIComponent(rfid)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                displayFeedback(data.message, 'success');
                if (data.student) {
                    const firstname = data.student.firstname ?? '';
                    const middlename = data.student.middlename ?? '';
                    const lastname = data.student.lastname ?? '';
                    studentName.textContent = [firstname, middlename, lastname].filter(Boolean).join(' ').replace(/ +/g, ' ').trim();

                    studentDept.textContent = data.student.department_name ?? data.student.department ?? '';

                    // Set log type with appropriate styling
                    if (data.log_type === 'in') {
                        logTypeEl.textContent = 'Successfully TIMED IN';
                        logTypeEl.className = 'student-logtype time-in';
                    } else {
                        logTypeEl.textContent = 'Successfully TIMED OUT';
                        logTypeEl.className = 'student-logtype time-out';
                    }

                    scanTime.textContent = data.date_time ? data.date_time : '';

                    if (data.student.image && data.student.image !== '' && data.student.image !== null) {
                        studentImage.src = data.student.image;
                        studentImage.alt = [firstname, lastname].filter(Boolean).join(' ');
                    } else {
                        studentImage.src = 'assets/img/default-avatar.png';
                        studentImage.alt = 'Student';
                    }

                    scanWrapper.classList.add('show-info');

                    if (hideTimer) clearTimeout(hideTimer);
                    hideTimer = setTimeout(() => {
                        hideInfoPanel();
                    }, 6000);
                }
            } else {
                displayFeedback(data.message, 'danger');
            }

            rfidInput.value = '';
            rfidInput.focus();
        })
        .catch(() => {
            displayFeedback('An error occurred. Please try again.', 'danger');
        });
    });

    function displayFeedback(message, type) {
        const alertClass = (type === 'success') ? 'alert-success' : 'alert-danger';
        feedbackDiv.innerHTML = `<div class="alert ${alertClass}">${escapeHtml(message)}</div>`;
    }

    function hideInfoPanel() {
        scanWrapper.classList.remove('show-info');
        // Wait for transition to complete before clearing content
        const onTransitionEnd = (e) => {
            if (e.propertyName === 'opacity') {
                studentImage.src = '';
                feedbackDiv.innerHTML = '';
                studentInfo.removeEventListener('transitionend', onTransitionEnd);
            }
        };
        studentInfo.addEventListener('transitionend', onTransitionEnd);
    }

    function escapeHtml(text) {
        return text.replace(/[&<>"']/g, function(m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[m];
        });
    }
});
</script>
</body>
</html>
