<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 0px; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0px;
            padding: 0px;
            color: #2c3e50;
        }
        .wrapper {
            width: 100%;
            height: 100%;
            position: relative;
            background: #fff;
            border: 20px solid #f1f4f8; /* حافة خارجية فاتحة جداً */
            box-sizing: border-box;
        }
        .content {
            text-align: center;
            padding: 60px;
        }
        .top-line {
            width: 80px;
            height: 4px;
            background: #1a237e;
            margin: 0 auto 20px;
        }
        .org-name {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #7f8c8d;
            margin-bottom: 40px;
        }
        h1 {
            font-size: 48px;
            margin: 0;
            color: #1a237e;
            font-weight: 400;
        }
        .subtitle {
            font-size: 16px;
            color: #95a5a6;
            margin-top: 10px;
        }
        .presented-to {
            margin-top: 50px;
            font-size: 18px;
            color: #7f8c8d;
        }
        .student-name {
            font-size: 42px;
            font-weight: bold;
            color: #2c3e50;
            margin: 15px 0;
            text-decoration: none;
        }
        .course-description {
            font-size: 18px;
            width: 70%;
            margin: 20px auto;
            line-height: 1.6;
        }
        .course-name {
            font-size: 24px;
            color: #1a237e;
            font-weight: bold;
        }
        .footer {
            position: absolute;
            bottom: 80px;
            width: 100%;
            display: table;
            padding: 0 100px;
            box-sizing: border-box;
        }
        .footer-col {
            display: table-cell;
            width: 33%;
            text-align: center;
        }
        .signature-box {
            border-top: 1px solid #bdc3c7;
            padding-top: 10px;
            margin: 0 20px;
        }
        .label {
            font-size: 12px;
            color: #95a5a6;
            text-transform: uppercase;
        }
        .signature-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .badge {
            width: 80px;
            height: 80px;
            background: #f1c40f;
            border-radius: 50%;
            display: inline-block;
            line-height: 80px;
            color: #fff;
            font-weight: bold;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="content">
            <div class="top-line"></div>
            <div class="org-name">Courses Management System</div>
            
            <h1>CERTIFICATE OF COMPLETION</h1>
            <div class="subtitle">Awarded for Academic Excellence</div>

            <p class="presented-to">This is to certify that</p>
            <div class="student-name">{{ $student_name }}</div>
            
            <p class="course-description">
                has successfully completed the professional development course in 
                <span class="course-name">{{ $course_name }}</span>
                demonstrating mastery of the core competencies and skills required.
            </p>

            <div class="footer">
                <div class="footer-col">
                    <div class="signature-box">
                        <div class="signature-name">{{ date('M d, Y', strtotime($date)) }}</div>
                        <div class="label">Date of Issue</div>
                    </div>
                </div>
                <div class="footer-col">
                    <div class="badge">VERIFIED</div>
                </div>
                <div class="footer-col">
                    <div class="signature-box">
                        <div class="signature-name">Shaimaa Khaled</div>
                        <div class="label">Program Director</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>