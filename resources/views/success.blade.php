<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #4caf50;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .card {
            background: transparent;
            border: none;
            text-align: center;
            color: white;
        }
        .card .card-body {
            padding: 0;
        }
        .checkmark {
            font-size: 5rem;
        }
        .amount {
            font-size: 2rem;
            margin: 20px 0;
        }
        .cashback {
            background-color: #ffa500;
            color: white;
            border-radius: 10px;
            padding: 5px 10px;
            font-size: 1rem;
            display: inline-block;
            margin-bottom: 20px;
        }
        .feedback-buttons img {
            width: 50px;
            margin: 0 15px;
        }
        .container {
            max-width: 400px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="checkmark">✔</div>
                <h2>Payment Successful!</h2>
                <p>Hooray! You have completed your payment.</p>
                <div class="amount">Rs. {{ number_format($payment->amount, 0, ',', '.') ?? 'N/A' }}</div>
                <p>Transaction ID: <strong>{{ $payment->transaction_id ?? 'N/A' }}</p>
                <a href="activit://success" class="btn btn-secondary mt-3">Return Back</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
