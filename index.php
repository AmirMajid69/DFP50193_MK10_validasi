<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Permohonan Pinjaman Laptop</title>
</head>
<body>
    <div class="form-container">
        <h2 class="form-header">Borang Skim Pinjaman Komputer Riba</h2>
        <form action="process.php" method="POST">
            
            <label>Nama Penuh:</label>
            <input type="text" name="nama" class="input-field">

            <label>Umur:</label>
            <input type="number" name="umur" class="input-field">

            <label>Tarikh Permohonan:</label>
            <input type="date" name="tarikh" class="input-field">

            <label>Program Pengajian:</label>
            <select name="program" class="input-field">
                <option value="">--Sila Pilih--</option>
                <option value="DDT">DDT</option>
                <option value="DLS">DLS</option>
            </select>

            <p>Spesifikasi Peranti:</p>
            <input type="checkbox" name="specs[]" value="HighRAM" class="check-item"> RAM 16GB
            <input type="checkbox" name="specs[]" value="SSD" class="check-item"> SSD 512GB

            <p>Jantina:</p>
            <input type="radio" name="jantina" value="Lelaki" class="radio-item"> Lelaki
            <input type="radio" name="jantina" value="Perempuan" class="radio-item"> Perempuan

            <label>Alasan Sokongan (Min 25 aksara):</label>
            <textarea name="alasan" class="input-field" rows="4"></textarea>

            <div style="margin-top: 20px;">
                <button type="submit" class="btn-submit">Hantar Permohonan</button>
                <button type="reset" class="btn-reset">Tetap Semula</button>
            </div>
        </form>
    </div>
</body>
</html>