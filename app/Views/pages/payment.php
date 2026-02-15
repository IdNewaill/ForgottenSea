<?= $this->extend('layout.php') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h2 class="text-start mb-4 text-dark">Validation de la Commande</h2>

    <div class="row">
        <div class="col-lg-8">

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white p-3">
                    <h5 class="m-0">Récapitulatif (<?= count($products ?? []) ?> articles)</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($products as $product): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><strong><?= esc($product->name) ?></strong> (x<?= esc($product->quantity) ?>)</span>
                                <span><?= number_format($product->price * $product->quantity, 2, ',', ' ') ?> €</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <form action="<?= base_url('payment/validate') ?>" method="post" id="form-validate">
                <?= csrf_field() ?>
                <input type="hidden" name="basket_id" value="<?= esc($basketId) ?>">
                <input type="hidden" name="shipping_method" value="<?= esc($method) ?>">

                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-dark text-white p-3">
                        <h5 class="mb-0">1. Adresse de Livraison</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Rue et numéro</label>
                                <input type="text" class="form-control" name="address" value="<?= esc($user->address ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ville</label>
                                <input type="text" class="form-control" name="city" value="<?= esc($user->city ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Code Postal</label>
                                <input type="text" class="form-control" name="zip" value="<?= esc($user->zip ?? '') ?>" required>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light p-3">
                    <h5 class="mb-0">2. Mode de Livraison</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('paiement') ?>" method="get">
                        <div class="form-check border rounded p-3 mb-2 <?= ($method === 'standard') ? 'border-primary bg-light' : '' ?>">
                            <input class="form-check-input ms-1" type="radio" name="method" id="standard" value="standard" 
                                   onchange="this.form.submit()" <?= ($method === 'standard') ? 'checked' : '' ?>>
                            <label class="form-check-label ms-2 w-100" for="standard">
                                <strong>Standard</strong> <span class="text-muted">- 3-5 jours</span>
                                <span class="float-end">5,00 €</span>
                            </label>
                        </div>
                        <div class="form-check border rounded p-3 <?= ($method === 'express') ? 'border-primary bg-light' : '' ?>">
                            <input class="form-check-input ms-1" type="radio" name="method" id="express" value="express" 
                                   onchange="this.form.submit()" <?= ($method === 'express') ? 'checked' : '' ?>>
                            <label class="form-check-label ms-2 w-100" for="express">
                                <strong>Express</strong> <span class="text-muted">- 24/48h</span>
                                <span class="float-end">15,00 €</span>
                            </label>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light p-3">
                    <h5 class="mb-0">3. Méthode de Paiement</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" value="card" form="form-validate" checked>
                        <label class="form-check-label">Carte Bancaire</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="paypal" form="form-validate">
                        <label class="form-check-label">PayPal</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Total de la Commande</h5>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Sous-total :</span>
                            <strong><?= number_format($subtotal, 2, ',', ' ') ?> €</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>Frais de port (<?= esc($method) ?>) :</span>
                            <strong><?= number_format($shippingCost, 2, ',', ' ') ?> €</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between fw-bold bg-light p-2 mt-2">
                            <span>Total :</span>
                            <span class="text-danger fs-4"><?= number_format($total, 2, ',', ' ') ?> €</span>
                        </li>
                    </ul>
                    <button type="submit" form="form-validate" class="btn btn-danger btn-lg w-100">
                        Payer <?= number_format($total, 2, ',', ' ') ?> €
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>