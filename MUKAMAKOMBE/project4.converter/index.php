<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project 4 - Currency Converter</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .converter-card {
            background: white;
            border-radius: 16px;
            padding: 40px 35px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .converter-card h1 {
            text-align: center;
            font-size: 26px;
            color: #1a1a2e;
            margin-bottom: 6px;
        }

        .converter-card .subtitle {
            text-align: center;
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
            color: #34495e;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            color: #333;
            transition: border-color 0.2s;
            background: #fafafa;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #e8b74a;
            background: #fff;
        }

        .rate-row {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .rate-row .form-group {
            flex: 1;
        }

        .btn-convert {
            width: 100%;
            background: #1a1a2e;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            margin-top: 5px;
        }

        .btn-convert:hover {
            background: #e8b74a;
            color: #1a1a2e;
        }

        .btn-convert:active {
            transform: scale(0.98);
        }

        .result-box {
            margin-top: 25px;
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            color: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            display: none;
        }

        .result-box .result-label {
            font-size: 13px;
            opacity: 0.7;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .result-box .result-amount {
            font-size: 36px;
            font-weight: bold;
            color: #e8b74a;
            margin-bottom: 5px;
        }

        .result-box .result-formula {
            font-size: 13px;
            opacity: 0.7;
        }

        .btn-reset {
            width: 100%;
            background: transparent;
            color: #888;
            border: 2px solid #e0e0e0;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            margin-top: 12px;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            border-color: #e74c3c;
            color: #e74c3c;
        }

        .error-msg {
            background: #fdecea;
            color: #c0392b;
            padding: 10px 15px;
            border-radius: 7px;
            font-size: 14px;
            margin-top: 15px;
            display: none;
            text-align: center;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            color: #ccc;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }
    </style>
</head>

<body>

    <div class="converter-card">
        <h1>&#128176; Currency Converter</h1>
        <p class="subtitle">Convert between currencies instantly</p>

        <!-- Amount Input -->
        <div class="form-group">
            <label for="amount">&#128176; Amount to Convert</label>
            <input type="number" id="amount" placeholder="Enter amount e.g. 1000" min="0" step="any">
        </div>

        <!-- Currency Type (From) -->
        <div class="form-group">
            <label for="from_currency">&#127758; Convert From</label>
            <select id="from_currency" onchange="updateRate()">
                <option value="FRW">FRW - Rwandan Franc</option>
                <option value="USD">USD - US Dollar</option>
                <option value="EUR">EUR - Euro</option>
                <option value="GBP">GBP - British Pound</option>
                <option value="KES">KES - Kenyan Shilling</option>
                <option value="UGX">UGX - Ugandan Shilling</option>
                <option value="TZS">TZS - Tanzanian Shilling</option>
                <option value="ZAR">ZAR - South African Rand</option>
                <option value="CNY">CNY - Chinese Yuan</option>
                <option value="JPY">JPY - Japanese Yen</option>
            </select>
        </div>

        <!-- Currency Type (To) -->
        <div class="form-group">
            <label for="to_currency">&#127758; Convert To</label>
            <select id="to_currency" onchange="updateRate()">
                <option value="USD">USD - US Dollar</option>
                <option value="FRW">FRW - Rwandan Franc</option>
                <option value="EUR">EUR - Euro</option>
                <option value="GBP">GBP - British Pound</option>
                <option value="KES">KES - Kenyan Shilling</option>
                <option value="UGX">UGX - Ugandan Shilling</option>
                <option value="TZS">TZS - Tanzanian Shilling</option>
                <option value="ZAR">ZAR - South African Rand</option>
                <option value="CNY">CNY - Chinese Yuan</option>
                <option value="JPY">JPY - Japanese Yen</option>
            </select>
        </div>

        <div class="divider">exchange rate</div>

        <!-- Exchange Rate Input -->
        <div class="form-group">
            <label for="rate" id="rate_label">&#128200; Exchange Rate (1 FRW = ? USD)</label>
            <input type="number" id="rate" placeholder="Enter rate e.g. 0.00075" min="0" step="any">
        </div>

        <!-- Convert Button -->
        <button class="btn-convert" onclick="convertCurrency()">&#8651; Convert Now</button>

        <!-- Error -->
        <div class="error-msg" id="error_msg"></div>

        <!-- Result Box -->
        <div class="result-box" id="result_box">
            <div class="result-label">Converted Amount</div>
            <div class="result-amount" id="result_amount">0.00</div>
            <div class="result-formula" id="result_formula"></div>
        </div>

        <!-- Reset Button -->
        <button class="btn-reset" onclick="resetForm()">&#8635; Reset</button>
    </div>

    <script>
        // Update the rate label dynamically when currency changes
        function updateRate() {
            const from = document.getElementById('from_currency').value;
            const to = document.getElementById('to_currency').value;
            document.getElementById('rate_label').textContent =
                `\u{1F4C8} Exchange Rate (1 ${from} = ? ${to})`;
            // Clear old result when currency changes
            document.getElementById('result_box').style.display = 'none';
            document.getElementById('error_msg').style.display = 'none';
            document.getElementById('rate').value = '';
        }

        function convertCurrency() {
            const amountInput = document.getElementById('amount').value.trim();
            const rateInput = document.getElementById('rate').value.trim();
            const from = document.getElementById('from_currency').value;
            const to = document.getElementById('to_currency').value;

            const errorBox = document.getElementById('error_msg');
            const resultBox = document.getElementById('result_box');

            // Reset display
            errorBox.style.display = 'none';
            resultBox.style.display = 'none';

            // Validation
            if (amountInput === '' || isNaN(amountInput) || Number(amountInput) < 0) {
                showError('Please enter a valid amount to convert.');
                return;
            }

            if (rateInput === '' || isNaN(rateInput) || Number(rateInput) <= 0) {
                showError('Please enter a valid exchange rate (must be greater than 0).');
                return;
            }

            if (from === to) {
                showError('Please select two different currencies.');
                return;
            }

            const amount = parseFloat(amountInput);
            const rate = parseFloat(rateInput);
            const result = amount * rate;

            // Format with commas
            const formattedAmount = amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const formattedResult = result.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            // Display result
            document.getElementById('result_amount').textContent = `${formattedResult} ${to}`;
            document.getElementById('result_formula').textContent =
                `${formattedAmount} ${from} × ${rate} = ${formattedResult} ${to}`;
            resultBox.style.display = 'block';
        }

        function showError(msg) {
            const errorBox = document.getElementById('error_msg');
            errorBox.textContent = '⚠ ' + msg;
            errorBox.style.display = 'block';
        }

        function resetForm() {
            document.getElementById('amount').value = '';
            document.getElementById('rate').value = '';
            document.getElementById('from_currency').value = 'FRW';
            document.getElementById('to_currency').value = 'USD';
            document.getElementById('result_box').style.display = 'none';
            document.getElementById('error_msg').style.display = 'none';
            updateRate();
        }

        // Initialize label on load
        updateRate();
    </script>

</body>

</html>