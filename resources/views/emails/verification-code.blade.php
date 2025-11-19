<!-- filepath: c:\Users\Yanal\Downloads\My-MasterPice\My-MasterPice\resources\views\emails\verification-code.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #f8f9fa; border-radius: 5px; padding: 20px; margin-bottom: 20px;">
        <h2 style="color: #3490dc; margin-top: 0;">Email Verification</h2>
        <p>Thank you for registering! Please use the verification code below to verify your email address.</p>
        
        <div style="background-color: #ffffff; border-left: 4px solid #3490dc; padding: 15px; margin: 25px 0; font-size: 24px; font-weight: bold; letter-spacing: 2px; text-align: center;">
            {{ $code }}
        </div>
        
        <p>This code will expire in 60 minutes. If you did not request this verification, please ignore this email.</p>
    </div>
    
    <div style="font-size: 12px; color: #6c757d; text-align: center; margin-top: 30px;">
        <p>© {{ date('Y') }} Your Company. All rights reserved.</p>
    </div>
</body>
</html>
