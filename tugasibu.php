<?php
session_start();

if (!isset($_SESSION['biodata'])) {
    $_SESSION['biodata'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $panggilan = $_POST['panggilan'];
    $nama      = $_POST['nama'];
    $usia      = $_POST['usia'];

    $_SESSION['biodata'][] = [
        'panggilan' => $panggilan,
        'nama'      => $nama,
        'usia'      => $usia
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $index = $_POST['index'];
    unset($_SESSION['biodata'][$index]);
    $_SESSION['biodata'] = array_values($_SESSION['biodata']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transbinsite</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }
        .container {
            background: #fff;
            max-width: 650px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
        }
        h1 {
            text-align: center;
        }
        form {
            margin-bottom: 20px;
        }
        input, button {
            display: block;
            width: 100%;
            margin: 8px 0;
            padding: 10px;
            box-sizing: border-box;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #eee;
        }
        .hapus-btn {
            background: #e74c3c;
            color: #fff;
            border: none;
            padding: 6px 10px;
            cursor: pointer;
        }
        .hapus-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Form Adrian Barbershop 67 Mustard</h1>
    <form method="POST">
        <input type="text" name="panggilan" placeholder="Nama Panggilan" required>
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="number" name="usia" placeholder="Usia" required>
        <button type="submit" name="tambah">Tambahkan Effoc</button>
    </form>

    <?php if (!empty($_SESSION['biodata'])): ?>
        <table>
            <thead>
                <tr>
                    <th>TOTR</th>
                    <th>Nama Adrian</th>
                    <th>Nama Mactha Labubu</th>
                    <th>67</th>
                    <th>W speed</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['biodata'] as $index => $data): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($data['panggilan']) ?></td>
                        <td><?= htmlspecialchars($data['nama']) ?></td>
                        <td><?= htmlspecialchars($data['usia']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="index" value="<?= $index ?>">
                                <button type="submit" name="hapus" class="hapus-btn">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>