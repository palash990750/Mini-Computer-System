<section class="receipt panel">

    <!-- Watermark -->
    <div class="watermark">PM COMPUTER</div>

    <!-- Receipt Content -->
    <div class="receipt-content">

        <div style="text-align:center;margin-bottom:20px;">
            <h1 style="margin:0;">PM Computer Center</h1>
            <p style="margin:5px 0;">
                Digital Seva | Cyber Cafe | Online Services
            </p>
            <hr>
        </div>

        <table width="100%" cellpadding="5">
            <tr>
                <td>
                    <strong>Receipt No :</strong>
                    <?= e(receipt_no((int)$payment['id'])) ?>
                </td>

                <td align="right">
                    <strong>Date :</strong>
                    <?= date('d-m-Y h:i A', strtotime($payment['payment_date'])) ?>
                </td>
            </tr>
        </table>

        <hr>

        <table width="100%" cellpadding="6">

            <tr>
                <td width="35%"><strong>Customer</strong></td>
                <td><?= e($payment['name']) ?></td>
            </tr>

            <tr>
                <td><strong>Customer Code</strong></td>
                <td><?= e($payment['customer_code']) ?></td>
            </tr>

            <tr>
                <td><strong>Mobile</strong></td>
                <td><?= e($payment['mobile']) ?></td>
            </tr>

            <tr>
                <td><strong>Work Code</strong></td>
                <td><?= e($payment['work_code']) ?></td>
            </tr>

            <tr>
                <td><strong>Work Type</strong></td>
                <td><?= e($payment['work_type']) ?></td>
            </tr>

            <tr>
                <td><strong>Amount Paid</strong></td>
                <td>
                    <strong style="font-size:18px;color:#198754;">
                        ₹ <?= number_format($payment['amount'],2) ?>
                    </strong>
                </td>
            </tr>

            <tr>
                <td><strong>Payment Mode</strong></td>
                <td><?= e($payment['payment_mode']) ?></td>
            </tr>

            <?php if (!empty($payment['transaction_id'])): ?>
            <tr>
                <td><strong>Transaction ID</strong></td>
                <td><?= e($payment['transaction_id']) ?></td>
            </tr>
            <?php endif; ?>

            <?php if (!empty($payment['remarks'])): ?>
            <tr>
                <td><strong>Remarks</strong></td>
                <td><?= e($payment['remarks']) ?></td>
            </tr>
            <?php endif; ?>

        </table>

        <br>

        <table width="100%">
            <tr>
                <td>
                    <strong>Status :</strong>
                    <span style="color:#198754;font-weight:bold;">
                        Payment Received
                    </span>
                </td>

                <td align="right">
                    _______________________<br>
                    Authorized Signature
                </td>
            </tr>
        </table>

        <hr>
        <hr style="border:1px dashed #555;margin:15px 0;">

        <div class="receipt-disclaimer">

            <div class="receipt-title">
                ⚠️ গুরুত্বপূর্ণ বিজ্ঞপ্তি
            </div>

            <div class="receipt-text">
                কাজ করার সময় সকল তথ্য ভালোভাবে যাচাই করে নেবেন।<br>
                পরবর্তীতে কোনো ভুল বা ত্রুটির জন্য
                <strong>PM COMPUTER</strong> কর্তৃপক্ষ দায়ী থাকবে না।
            </div>

        </div>

        <div style="text-align:center;margin-top:20px;">

            <p>
                Thank you for choosing <strong>PM Computer Center</strong>.
            </p>

            <button class="btn primary no-print" onclick="window.print();">
                🖨 Print Receipt
            </button>

        </div>

    </div>

</section>