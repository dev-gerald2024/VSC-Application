<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Print Job</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<div class="container">
    <h2>🖨️ Send Print Job</h2>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert-success">
            ✅ Success! We received your PDFs.<br>
            <small style="font-weight: normal;">We will text you when it's ready.</small>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert-error">
            ⚠️ <strong>Upload Failed</strong><br>
            <small><?php echo htmlspecialchars($_GET['error']); ?></small>
        </div>
    <?php endif; ?>

    <form action="submit.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="name" placeholder="Juan dela Cruz" required>
        </div>

        <div class="form-group">
            <label>Mobile Number</label>
            <input type="text" name="phone" placeholder="0912 345 6789" required>
        </div>

        <div class="form-group">
            <label>Upload Files (PDF Only, Max 10MB)</label>
            <input type="file" name="files[]" multiple accept=".pdf" required>
            <small style="color:#666; font-size:12px;">You can select multiple PDF files.</small>
        </div>

        <div class="header-flex" style="gap: 10px; margin-bottom: 0;">
            <div class="form-group" style="flex: 1;">
                <label>Size</label>
                <select name="size">
                    <option value="A4">A4</option>
                    <option value="Long">Long</option>
                    <option value="Short">Short</option>
                </select>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Color</label>
                <select name="color">
                    <option value="B&W">B&W</option>
                    <option value="Colored">Colored</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Quantity</label>
            <input type="number" name="qty" value="1" min="1" required>
        </div>

        <div class="form-group">
            <label>Notes / Instructions</label>
            <textarea name="notes" rows="3" placeholder="Any specific instructions?"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit Order</button>
        
        <div style="text-align:center; margin-top:15px;">
            <a href="login.php" class="btn-link" style="font-size:12px;">Admin Login</a>
        </div>
    </form>
</div>

</body>
</html>