<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Application Approved - WBS Research Solutions Professionals</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8fafc;
        }
        .container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 30px;
        }
        .congratulations {
            background: #e0f2fe;
            border-left: 4px solid #2563eb;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .congratulations h2 {
            color: #1e3a8a;
            margin: 0 0 10px 0;
            font-size: 20px;
        }
        .details {
            background: #f8fafc;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .details h3 {
            color: #1e3a8a;
            margin: 0 0 15px 0;
            font-size: 18px;
        }
        .details-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        .details-row:last-child {
            border-bottom: none;
        }
        .details-label {
            font-weight: 600;
            color: #64748b;
        }
        .details-value {
            color: #1e293b;
            font-weight: 500;
        }
        .next-steps {
            background: #fef3c7;
            border-left: 4px solid #e8a020;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .next-steps h3 {
            color: #92400e;
            margin: 0 0 10px 0;
            font-size: 18px;
        }
        .next-steps ul {
            margin: 0;
            padding-left: 20px;
        }
        .next-steps li {
            margin: 8px 0;
            color: #78350f;
        }
        .footer {
            background: #1e293b;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .footer p {
            margin: 5px 0;
            font-size: 14px;
        }
        .footer a {
            color: #2563eb;
            text-decoration: none;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .logo {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .header, .content, .footer {
                padding: 20px;
            }
            .details-row {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">WBS Research Solutions Professionals</div>
            <h1>Internship Application Approved!</h1>
            <p>Congratulations on your successful application</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Congratulations Message -->
            <div class="congratulations">
                <h2>Dear {{ $applicantName }},</h2>
                <p>We are delighted to inform you that your internship application has been <strong>approved</strong> by our selection committee at WBS Research Solutions Professionals.</p>
                <p>Your application stood out among many qualified candidates, and we believe you will be a valuable addition to our team.</p>
            </div>

            <!-- Application Details -->
            <div class="details">
                <h3>Application Details</h3>
                <div class="details-row">
                    <span class="details-label">Full Name:</span>
                    <span class="details-value">{{ $applicantName }}</span>
                </div>
                <div class="details-row">
                    <span class="details-label">University:</span>
                    <span class="details-value">{{ $university }}</span>
                </div>
                <div class="details-row">
                    <span class="details-label">Course of Study:</span>
                    <span class="details-value">{{ $course }}</span>
                </div>
                <div class="details-row">
                    <span class="details-label">Year of Study:</span>
                    <span class="details-value">{{ $year }}</span>
                </div>
                <div class="details-row">
                    <span class="details-label">Application Date:</span>
                    <span class="details-value">{{ $applicationDate }}</span>
                </div>
                <div class="details-row">
                    <span class="details-label">Application ID:</span>
                    <span class="details-value">#{{ str_pad($application->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="next-steps">
                <h3>Next Steps</h3>
                <p>Please keep an eye on your email for the following:</p>
                <ul>
                    <li>Internship schedule and start date information</li>
                    <li>Onboarding and orientation details</li>
                    <li>Required documentation and paperwork</li>
                    <li>Contact information for your internship supervisor</li>
                    <li>Training and development opportunities</li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div style="text-align: center; margin: 30px 0;">
                <p><strong>Need to contact us?</strong></p>
                <p>Email: <a href="mailto:info@wbsresearch.com">info@wbsresearch.com</a></p>
                <p>Phone: +255 123 456 789</p>
                <p>Website: <a href="https://wbsresearch.com">www.wbsresearch.com</a></p>
            </div>

            <!-- Welcome Message -->
            <div style="background: #dcfce7; border-left: 4px solid #16a34a; padding: 20px; margin: 20px 0; border-radius: 8px;">
                <h3 style="color: #14532d; margin: 0 0 10px 0;">Welcome to WBS Research!</h3>
                <p style="color: #166534; margin: 0;">We are excited to have you join our team and look forward to working with you. This internship will provide you with valuable research experience and professional development opportunities.</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>WBS Research Solutions Professionals</strong></p>
            <p>Tanzania's Premier Applied Research and Consulting Firm</p>
            <p>© {{ date('Y') }} WBS Research Solutions Professionals. All rights reserved.</p>
            <p style="font-size: 12px; opacity: 0.8;">This email was sent to {{ $application->email }} regarding your internship application (ID: #{{ str_pad($application->id, 6, '0', STR_PAD_LEFT) }})</p>
        </div>
    </div>
</body>
</html>
