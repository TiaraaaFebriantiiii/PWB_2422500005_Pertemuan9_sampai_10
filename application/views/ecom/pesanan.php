<style>
.product-img {
    width: 60px;
    height: auto;
}
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Pesanan #<?= $order['id_pesanan'] ?></h5>
                    <small class="text-muted">Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?></small>
                </div>
                <span class="badge bg-primary"><?= count($order['produk']) ?> jenis produk</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Produk</th>
                                <th scope="col">Harga</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order['produk'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?= $item['gambar'] ?>" alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img">
                                            <div>
                                                <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp <?= number_format($item['harga'] ?? 0) ?></td>
                                    <td><?= $item['jumlah'] ?></td>
                                    <td>Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted d-block">Total Pesanan</small>
                    <h5 class="text-primary mb-0">Rp <?= number_format($order['total_pesanan']) ?></h5>
                </div>
                <button class="btn btn-secondary btn-sm" disabled><i class="fas fa-check-circle"></i> Sudah Bayar</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>