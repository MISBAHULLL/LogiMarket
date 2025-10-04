<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            border: 1px solid #e9ecef;
        }
        .verification-code {
            background: #007bff;
            color: white;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            letter-spacing: 8px;
        }
        .info-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            border-radius: 6px;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #6c757d;
            font-size: 14px;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Email Verification</h1>
        <p>Auth Portal</p>
    </div>
    
    <div class="content">
        <h2>Hello {{ $userName }}!</h2>
        
        <p>Thank you for registering with <strong>Auth Portal</strong>. To complete your registration and verify your email address, please use the verification code below:</p>
        
        <div class="verification-code">
            {{ $code }}
        </div>
        
        <div class="info-box">
            <strong>How to use this code:</strong>
            <ol>
                <li>Go back to the verification page</li>
                <li>Enter this 6-digit code</li>
                <li>Click "Verify Email"</li>
            </ol>
        </div>
        
        <div class="warning">
            <strong>⚠️ Important:</strong><br>
            • This code will expire on {{ $expiresAt->format('M d, Y \a\t g:i A') }}<br>
            • Do not share this code with anyone<br>
            • If you didn't request this verification, please ignore this email
        </div>
        
        <p>If you're having trouble verifying your email, please contact our support team.</p>
        
        <p>Best regards,<br>
        <strong>Auth Portal Team</strong></p>
    </div>
    
    <div class="footer">
        <p>© {{ date('Y') }} Auth Portal. All rights reserved.</p>
        <p>This is an automated message, please do not reply to this email.</p>
    </div>
</body>
</html>