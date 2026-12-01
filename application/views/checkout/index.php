<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Pastikan variabel yang dibutuhkan view selalu memiliki nilai.
 */
$me = isset($me) && is_object($me) ? $me : NULL;

$cart = isset($cart) && is_array($cart)
    ? $cart
    : array(
        'items' => array(),
        'total' => 0
    );

$cart_items = isset($cart['items']) && is_array($cart['items'])
    ? $cart['items']
    : array();

$payments = isset($payments) && is_array($payments)
    ? $payments
    : array();

/*
 * Pastikan metode pembayaran QRIS dan kasir tersedia.
 * Nilai key harus sesuai dengan Checkout.php.
 */
if (!isset($payments['kasir'])) {
    $payments['kasir'] = 'Bayar di Kasir';
}

if (!isset($payments['qris'])) {
    $payments['qris'] = 'QRIS';
}

/*
 * Jenis pesanan harus menggunakan value yang sama
 * dengan validasi di Checkout.php:
 *
 * instore
 * pickup
 * delivery
 */
$order_type_options = array(
    'instore'  => 'Beli di Toko (Kasir)',
    'pickup'   => 'Ambil di Toko',
    'delivery' => 'Dikirim'
);

$pre_name  = $me ? $me->name : '';
$pre_phone = $me ? $me->phone : '';
$pre_addr  = $me ? $me->address : '';

$cart_total = isset($cart['total'])
    ? (int) $cart['total']
    : 0;

$discount = isset($discount)
    ? (int) $discount
    : 0;

$base_fee = (int) site('base_fee');
$delivery_fee = (int) site('delivery_fee');

$base = max(
    0,
    $cart_total + $base_fee - $discount
);

/*
 * Lokasi gambar QRIS.
 * Sesuaikan nama file dengan gambar yang ada di assets/img/.
 */
$qris_image = base_url('assets/img/qris.png');
?>

<div class="container">

    <h3 class="section-title mb-4">Checkout</h3>

    <?php if (!$me && (int) site('first_discount') > 0): ?>
        <div class="alert alert-warning small">
            <i class="bi bi-gem"></i>
            Punya akun?
            <a href="<?= site_url('login') ?>">Masuk</a> atau
            <a href="<?= site_url('daftar') ?>">daftar</a> dulu untuk diskon
            <?= (int) site('first_discount') ?>% pesanan pertama dan poin rewards.
            Atau lanjut sebagai tamu.
        </div>
    <?php endif; ?>

    <?= validation_errors(
        '<div class="alert alert-danger py-2">',
        '</div>'
    ) ?>

    <form
        id="checkout-form"
        action="<?= site_url('checkout/proses') ?>"
        method="post"
        accept-charset="utf-8"
    >

        <input
            type="hidden"
            name="<?= html_escape($this->security->get_csrf_token_name()) ?>"
            value="<?= html_escape($this->security->get_csrf_hash()) ?>"
        >

        <div class="row g-4">

            <!-- Data pemesan -->
            <div class="col-lg-7">

                <div class="panel p-4">

                    <h5 class="brand-font mb-3">
                        Data Pemesan
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label
                                for="customer-name"
                                class="form-label"
                            >
                                Nama
                            </label>

                            <input
                                id="customer-name"
                                type="text"
                                name="customer_name"
                                class="form-control"
                                value="<?= html_escape(
                                    set_value(
                                        'customer_name',
                                        $pre_name
                                    )
                                ) ?>"
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label
                                for="customer-phone"
                                class="form-label"
                            >
                                No. WhatsApp
                            </label>

                            <input
                                id="customer-phone"
                                type="tel"
                                name="phone"
                                class="form-control"
                                value="<?= html_escape(
                                    set_value(
                                        'phone',
                                        $pre_phone
                                    )
                                ) ?>"
                                placeholder="08xxxxxxxxxx"
                                required
                            >

                        </div>

                    </div>

                    <!-- Jenis pesanan -->
                    <h5 class="brand-font mt-4 mb-3">
                        Pesanan
                    </h5>

                    <label class="form-label">
                        Jenis Pesanan
                    </label>

                    <div class="mb-3">

                        <?php foreach (
                            $order_type_options
                            as $k => $v
                        ): ?>

                            <div class="form-check form-check-inline">

                                <input
                                    class="form-check-input order-type"
                                    type="radio"
                                    name="order_type"
                                    id="ot_<?= html_escape($k) ?>"
                                    value="<?= html_escape($k) ?>"
                                    <?= set_radio(
                                        'order_type',
                                        $k,
                                        $k === 'instore'
                                    ) ?>
                                    required
                                >

                                <label
                                    class="form-check-label"
                                    for="ot_<?= html_escape($k) ?>"
                                >
                                    <?= html_escape($v) ?>
                                </label>

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <!-- Alamat pengantaran -->
                    <div
                        class="mb-3"
                        id="box-address"
                    >

                        <label
                            for="customer-address"
                            class="form-label"
                        >
                            Alamat Pengantaran
                        </label>

                        <textarea
                            id="customer-address"
                            name="address"
                            rows="2"
                            class="form-control"
                        ><?= html_escape(
                            set_value(
                                'address',
                                $pre_addr
                            )
                        ) ?></textarea>

                        <div class="form-text">
                            Ongkir flat <?= rupiah($delivery_fee) ?>.
                        </div>

                    </div>

                    <!-- Catatan -->
                    <div class="mb-3">

                        <label
                            for="order-notes"
                            class="form-label"
                        >
                            Catatan (opsional)
                        </label>

                        <textarea
                            id="order-notes"
                            name="notes"
                            rows="2"
                            class="form-control"
                            placeholder="Contoh: tolong dibungkus rapi, ambil jam 5 sore"
                        ><?= html_escape(
                            set_value('notes')
                        ) ?></textarea>

                    </div>

                    <!-- Metode pembayaran -->
                    <label class="form-label">
                        Metode Pembayaran
                    </label>

                    <?php foreach ($payments as $k => $v): ?>

                        <?php
                        if (!in_array(
                            $k,
                            array('kasir', 'qris'),
                            TRUE
                        )) {
                            continue;
                        }
                        ?>

                        <div class="form-check">

                            <input
                                class="form-check-input payment-method"
                                type="radio"
                                name="payment_method"
                                id="pay_<?= html_escape($k) ?>"
                                value="<?= html_escape($k) ?>"
                                <?= set_radio(
                                    'payment_method',
                                    $k,
                                    $k === 'kasir'
                                ) ?>
                                required
                            >

                            <label
                                class="form-check-label"
                                for="pay_<?= html_escape($k) ?>"
                            >
                                <?= html_escape($v) ?>
                            </label>

                        </div>

                    <?php endforeach; ?>

                    <!-- Tampilan QRIS -->
                    <div
                        id="qris-payment-box"
                        class="mt-3 p-3 border rounded text-center"
                        style="display:none;"
                    >

                        <h6 class="mb-2">
                            Pembayaran QRIS
                        </h6>

                        <p class="small text-muted">
                            Scan kode QR di bawah menggunakan aplikasi pembayaran
                            yang mendukung QRIS.
                        </p>

                        <img
                            src="<?= html_escape($qris_image) ?>"
                            alt="Kode QRIS Nana Crunch"
                            class="img-fluid rounded"
                            style="width:100%; max-width:300px; height:auto;"
                            onerror="this.style.display='none'; document.getElementById('qris-image-error').style.display='block';"
                        >

                        <div
                            id="qris-image-error"
                            class="alert alert-warning small mt-2"
                            style="display:none;"
                        >
                            Gambar QRIS belum ditemukan.
                            Periksa kembali nama file dan lokasi gambar di folder assets/img/.
                        </div>

                        <p class="small text-muted mt-2 mb-0">
                            Simpan bukti pembayaran dan tunggu konfirmasi dari kasir.
                        </p>

                    </div>

                </div>

            </div>

            <!-- Ringkasan pesanan -->
            <div class="col-lg-5">

                <div class="panel p-4">

                    <h5 class="brand-font mb-3">
                        Ringkasan Pesanan
                    </h5>

                    <?php if (!empty($cart_items)): ?>

                        <?php foreach ($cart_items as $it): ?>

                            <?php
                            $product = (
                                isset($it->product) &&
                                is_object($it->product)
                            )
                                ? $it->product
                                : NULL;

                            if (!$product) {
                                continue;
                            }

                            $item_name = isset($product->name)
                                ? $product->name
                                : 'Produk';

                            if (!empty($it->size)) {
                                $item_name .= ' (Kemasan ' . strtolower($it->size) . ')';
                            }

                            $item_qty = isset($it->qty)
                                ? (int) $it->qty
                                : 0;

                            $item_subtotal = isset($it->subtotal)
                                ? (int) $it->subtotal
                                : 0;
                            ?>

                            <div class="d-flex justify-content-between small mb-2">

                                <span>

                                    <?= html_escape($item_name) ?>

                                    <span class="text-muted">
                                        &times; <?= $item_qty ?>
                                    </span>

                                </span>

                                <span>
                                    <?= rupiah($item_subtotal) ?>
                                </span>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="alert alert-warning small">
                            Keranjang tidak memiliki produk.
                        </div>

                    <?php endif; ?>

                    <hr>

                    <div class="d-flex justify-content-between small">

                        <span>
                            Subtotal produk
                        </span>

                        <span>
                            <?= rupiah($cart_total) ?>
                        </span>

                    </div>

                    <div class="d-flex justify-content-between small">

                        <span>
                            Biaya layanan
                        </span>

                        <span>
                            <?= rupiah($base_fee) ?>
                        </span>

                    </div>

                    <?php if ($discount > 0): ?>

                        <div class="d-flex justify-content-between small text-success">

                            <span>
                                Diskon pesanan pertama
                            </span>

                            <span>
                                - <?= rupiah($discount) ?>
                            </span>

                        </div>

                    <?php endif; ?>

                    <div
                        class="d-flex justify-content-between small"
                        id="row-delivery"
                    >

                        <span>
                            Ongkir
                        </span>

                        <span>
                            <?= rupiah($delivery_fee) ?>
                        </span>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <span class="fw-bold">
                            Total
                        </span>

                        <span
                            class="price fs-4"
                            id="grand-total"
                        >
                            <?= rupiah($base) ?>
                        </span>

                    </div>

                    <button
                        id="checkout-submit"
                        type="submit"
                        class="btn btn-brand btn-lg w-100 mt-3"
                    >

                        <i class="bi bi-bag-check"></i>

                        <span id="checkout-submit-text">
                            Buat Pesanan
                        </span>

                    </button>

                    <div
                        id="checkout-status"
                        class="small text-muted text-center mt-2"
                        role="status"
                        aria-live="polite"
                    ></div>

                    <a
                        href="<?= site_url('keranjang') ?>"
                        class="btn btn-link w-100 mt-1"
                    >
                        Kembali ke pesanan
                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
(function () {
    'use strict';

    var base = <?= (int) $base ?>;
    var fee = <?= (int) $delivery_fee ?>;

    var form = document.getElementById('checkout-form');
    var submitButton = document.getElementById('checkout-submit');
    var submitText = document.getElementById('checkout-submit-text');
    var status = document.getElementById('checkout-status');

    function rp(n) {
        n = Number(n) || 0;

        return 'Rp ' + n.toLocaleString('id-ID');
    }

    function syncOrderType() {

        var selected = document.querySelector(
            'input.order-type:checked'
        );

        var type = selected
            ? selected.value
            : 'instore';

        var addressBox = document.getElementById('box-address');
        var deliveryRow = document.getElementById('row-delivery');
        var totalElement = document.getElementById('grand-total');

        var addressInput = document.getElementById('customer-address');

        if (
            !addressBox ||
            !deliveryRow ||
            !totalElement
        ) {
            return;
        }

        addressBox.style.display =
            type === 'delivery' ? '' : 'none';

        deliveryRow.classList.toggle('d-none', type !== 'delivery');

        if (addressInput) {

            addressInput.disabled =
                type !== 'delivery';

            addressInput.required =
                type === 'delivery';
        }

        totalElement.textContent = rp(
            base + (
                type === 'delivery'
                    ? fee
                    : 0
            )
        );
    }

    function syncPaymentMethod() {

        var selected = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        var qrisBox = document.getElementById(
            'qris-payment-box'
        );

        if (!qrisBox) {
            return;
        }

        qrisBox.style.display =
            selected &&
            selected.value === 'qris'
                ? 'block'
                : 'none';
    }

    document.querySelectorAll(
        'input.order-type'
    ).forEach(function (radio) {

        radio.addEventListener(
            'change',
            syncOrderType
        );

    });

    document.querySelectorAll(
        'input[name="payment_method"]'
    ).forEach(function (radio) {

        radio.addEventListener(
            'change',
            syncPaymentMethod
        );

    });

    syncOrderType();
    syncPaymentMethod();

    /*
     * Cegah pengiriman form berulang kali.
     * Pengiriman pertama tetap berjalan secara normal.
     */
    if (form && submitButton) {

        form.addEventListener(
            'submit',
            function (event) {

                if (
                    form.dataset.submitting === 'true'
                ) {

                    event.preventDefault();

                    return;
                }

                form.dataset.submitting = 'true';

                if (submitText) {

                    submitText.textContent =
                        'Mengirim Pesanan...';
                }

                if (status) {

                    status.textContent =
                        'Mohon tunggu sebentar.';
                }

                /*
                 * Jangan memanggil preventDefault()
                 * pada pengiriman pertama.
                 * Form akan dikirim ke
                 * checkout/proses.
                 */
            }
        );

    }

})();
</script>