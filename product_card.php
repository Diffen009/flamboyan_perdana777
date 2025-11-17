<div class="product-card">
    <?php if (!empty($product['image'])): ?>
        <div class="product-image">
            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
    <?php endif; ?>
    
    <div class="product-info">
        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
    </div>
    
    <?php if (isAdminLoggedIn()): ?>
    <div class="product-actions">
        <button onclick="showEditForm(<?php echo $id; ?>)" class="btn btn-edit">Edit</button>
        
        <form method="POST" action="index.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" class="btn btn-delete">Hapus</button>
        </form>
    </div>
    
    <div id="edit-form-<?php echo $id; ?>" class="edit-form" style="display:none;">
        <form method="POST" action="index.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <div class="form-group">
                <label>Nama Produk:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="description" rows="2" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Harga (Rp):</label>
                <input type="number" name="price" value="<?php echo $product['price']; ?>" min="0" step="1000" required>
            </div>
            
            <div class="form-group">
                <label>Gambar Baru (opsional):</label>
                <?php if (!empty($product['image'])): ?>
                    <div style="margin-bottom: 10px;">
                        <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" style="max-width: 150px; border-radius: 5px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*">
                <small style="color: #666; display: block; margin-top: 5px;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="button" onclick="hideEditForm(<?php echo $id; ?>)" class="btn btn-secondary">Batal</button>
        </form>
    </div>
    <?php endif; ?>
</div>

<script>
function showEditForm(id) {
    document.getElementById('edit-form-' + id).style.display = 'block';
}

function hideEditForm(id) {
    document.getElementById('edit-form-' + id).style.display = 'none';
}
</script>