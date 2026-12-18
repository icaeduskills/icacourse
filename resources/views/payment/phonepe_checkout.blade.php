<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Payment - PhonePe</title>
    <script src="https://mercury.phonepe.com/web/bundle/checkout.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: #f4f6f9;
        }
        .loading-container {
            text-align: center;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            max-width: 400px;
            width: 90%;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #5f259f;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 20px;
        }
        p {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="loading-container">
        <div class="spinner"></div>
        <h3>Initiating PhonePe Payment</h3>
        <p>Please wait while we open the secure payment checkout...</p>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var redirectUrl = {!! json_encode($redirectUrl) !!};
            if (window.PhonePeCheckout && typeof window.PhonePeCheckout.transact === 'function') {
                try {
                    window.PhonePeCheckout.transact({
                        tokenUrl: redirectUrl,
                        callback: function(response) {
                            if(response === 'CONCLUDED' || response === 'SUCCESS') {
                                window.location.href = redirectUrl;
                            } else if (response === 'USER_CANCEL') {
                                window.location.href = "{!! route('payment-failed') !!}";
                            } else {
                                window.location.href = redirectUrl;
                            }
                        },
                        type: "IFRAME"
                    });
                } catch (e) {
                    console.error("PhonePe Checkout SDK Error: ", e);
                    window.location.href = redirectUrl;
                }
            } else {
                window.location.href = redirectUrl;
            }
        });
    </script>
</body>
</html>
