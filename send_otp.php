<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP</title>
    <link rel="stylesheet" href="send_otp.css" />
</head>
<body>
    <div class="container">
        <h2>OTP verification</h2>
        <p>Please type verification code sent to 
            <span id="mobile" >(000) 000-0000</span>
        </p>
        <p>The OTP will expire in <span id="expire">10</span></p>

        <div class="row">
            <input type="number" />
            <input type="number" disabled />
            <input type="number" disabled />
            <input type="number" disabled />
        </div>
        <button type="button">Verify OTP</button>
        <p>
            Resend OTP?
            <a href="javascript:void(0)" id="request" onclick="generateOTps()">Request Again</a>
        </p><br>
        <p>
            Go Back 
            <a href="index_buyer.php" >Click Here</a>
</p>
    </div>
    <script src="send_otp.js"></script>

</body>
</html>