<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hasil Pemesanan Barang</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px auto;
      max-width: 800px;
      background-color: #f8f8f8;
    }
    h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .container {
      display: flex;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .left {
      width: 40%;
      text-align: center;
      border-right: 1px solid #ccc;
      padding-right: 20px;
    }
    .left img {
      width: 100%;
      max-width: 200px;
      border: 1px solid #aaa;
      margin-bottom: 10px;
    }
    .right {
      width: 60%;
      padding-left: 20px;
    }
    .item {
      margin-bottom: 10px;
    }
    .label {
      font-weight: bold;
    }
    button {
      background: #2e7d32;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: #1b5e20;
    }
  </style>
</head>
<body>

  <h2>Hasil Form Pemesanan Barang</h2>
  <div class="container">
    <div class="left">
      <img src="assets\img\gambarkaos.jpg" alt="Product Image">
    </div>

    <div class="right">
      <div class="item"><span class="label">Title:</span> <?= htmlspecialchars($_POST['title']) ?></div>
      <div class="item"><span class="label">Description:</span> <?= htmlspecialchars($_POST['description']) ?></div>
      <div class="item"><span class="label">Account Number:</span> <?= htmlspecialchars($_POST['account_number']) ?></div>
      <div class="item"><span class="label">Account Holder:</span> <?= htmlspecialchars($_POST['account_holder']) ?></div>
      <div class="item"><span class="label">Transaction:</span> <?= htmlspecialchars($_POST['transaction']) ?></div>

      <?php if (isset($_POST['send_mobile'])): ?>
        <div class="item"><span class="label">Mobile:</span> <?= htmlspecialchars($_POST['mobile']) ?></div>
      <?php endif; ?>

      <?php if (isset($_POST['send_email'])): ?>
        <div class="item"><span class="label">Email:</span> <?= htmlspecialchars($_POST['email']) ?></div>
      <?php endif; ?>

      <button>Pay using QuickLink</button>
    </div>
  </div>

</body>
</html>
