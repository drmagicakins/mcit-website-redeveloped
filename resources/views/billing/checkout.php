<?php /** @var array $plan */
$cycle = match ((string) $plan['billing_cycle']) {
    'one_time' => 'one-time payment',
    'monthly'  => 'billed monthly',
    'yearly'   => 'billed yearly',
    'quarterly' => 'billed quarterly',
    default    => (string) $plan['billing_cycle'],
};
?>
<div class="page-header">
  <div>
    <h1 class="page-header__title">Review your order</h1>
    <p class="page-header__desc">Confirm the plan below. We'll generate an invoice you can pay online.</p>
  </div>
</div>

<div class="grid-2" style="align-items:start">
  <section class="card">
    <div class="card__body">
      <div class="plan-card__cat"><?= e($plan['category_name']) ?></div>
      <div class="plan-card__name" style="font-size:var(--fs-lg)"><?= e($plan['name']) ?></div>
      <p class="plan-card__desc" style="margin:var(--sp-3) 0"><?= e($plan['description']) ?></p>

      <form method="post" action="<?= e(url('/checkout/' . (int) $plan['id'])) ?>" data-loading>
        <?= csrf_field() ?>
        <div class="info-box" style="margin-bottom:var(--sp-4)">
          <div class="info-box__title"><?= icon('lock') ?> Secure checkout</div>
          The price below is taken directly from MCIT's catalogue. Payment is confirmed securely on our servers.
        </div>
        <button type="submit" class="btn btn--primary btn--lg btn--block">Place order</button>
        <a href="<?= e(url('/services/catalogue')) ?>" class="btn btn--ghost btn--block" style="margin-top:8px">← Back to catalogue</a>
      </form>
    </div>
  </section>

  <aside class="card checkout-summary">
    <div class="card__header"><h2 class="card__title">Order summary</h2></div>
    <div class="card__body">
      <div class="checkout-line"><span><?= e($plan['name']) ?></span><span><?= e(money($plan['price'])) ?></span></div>
      <div class="checkout-line"><span>Billing</span><span><?= e($cycle) ?></span></div>
      <div class="checkout-line"><span>Tax</span><span>Included (if applicable)</span></div>
      <div class="checkout-line checkout-line--total"><span>Total</span><span><?= e(money($plan['price'])) ?></span></div>
      <p class="text-muted" style="font-size:var(--fs-xs);margin-top:var(--sp-3)">
        You'll receive an invoice immediately after placing the order. This price is fixed for this order even if catalogue prices change later.
      </p>
    </div>
  </aside>
</div>
