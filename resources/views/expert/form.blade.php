<!DOCTYPE html>
<html>
<head>
    <title>Input Rekening Koran</title>
</head>
<body>

<h2>Input Data Rekening Koran</h2>

<form method="POST" action="/kelayakan">
    @csrf

    <label>Rata-rata Saldo (Rp)</label><br>
    <input type="number" name="avg_balance" min="0" step="1000" required>
    <br><br>

    <label>Jumlah Saldo Negatif</label><br>
    <input type="number" name="negative_balance_count" min="0" required>
    <br><br>

    <label>Total Debit (Rp)</label><br>
    <input type="number" name="total_debit" min="0" step="1000" required>
    <br><br>

    <label>Total Kredit (Rp)</label><br>
    <input type="number" name="total_credit" min="0" step="1000" required>
    <br><br>

    <label>Jumlah Transaksi</label><br>
    <input type="number" name="transaction_count" min="0" required>
    <br><br>

    <label>Lama Rekening Aktif (bulan)</label><br>
    <input type="number" name="active_months" min="0" required>
    <br><br>

    <button type="submit">Proses Kelayakan</button>
</form>

</body>
</html>
