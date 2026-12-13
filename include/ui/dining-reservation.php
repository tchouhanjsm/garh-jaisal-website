  <section id="reserve" class="section restaurant-reserve">
    <div class="site-shell restaurant-reserve-grid">
      <div class="restaurant-enquiry-channels">
        <p class="eyebrow eyebrow-light">Table enquiry</p>
        <h2>Request a table.</h2>
        <p>Kitchen open <?= e($kitchenHoursLabel) ?> · Last order <?= e($lastOrderLabel) ?>.</p>
        <p>Choose email or WhatsApp. Your table is reserved once the hotel confirms your date and time.</p>
        <div class="restaurant-enquiry-whatsapp">
          <h3>Request by WhatsApp</h3>
          <p>Open a draft, add your date, time and party size, then send it to the hotel.</p>
          <a class="button button-light" href="<?= e($waLink) ?>" target="_blank" rel="noopener" data-cta-id="whatsapp-restaurant-reserve" data-cta-location="restaurant-reservation">Open WhatsApp draft <span aria-hidden="true">↗</span></a>
        </div>
        <p>For daytime or same-day enquiries, call <a href="tel:<?= e($hotelPhone) ?>"><?= e($hotelPhoneDisplay) ?></a> or message the hotel on WhatsApp.</p>
      </div>

      <div class="restaurant-form-card">
        <?php if ($sent): ?>
          <div class="restaurant-notice" role="status">
            <h3>Request recorded.</h3>
            <p>Your table enquiry reference is <strong><?= e($reservationReference) ?></strong>. This is not a confirmed booking; the hotel must confirm table availability.</p>
            <?php if ($reservationEmailNotified): ?>
              <p>Wait for an email from the hotel confirming your date and time. For urgent requests, call or use WhatsApp.</p>
            <?php else: ?>
              <p>Automated email notification could not be confirmed. Please <a href="mailto:<?= e($hotelEmail) ?>">email the hotel directly</a>, call or use WhatsApp. Include your enquiry reference.</p>
            <?php endif; ?>
          </div>
        <?php elseif (!$showReservationForm): ?>
          <div class="restaurant-notice restaurant-reservation-unavailable" aria-labelledby="reservation-unavailable-heading">
            <h3 id="reservation-unavailable-heading">Enquire about a table</h3>
            <p>Online table requests aren't available on this page right now. Please call or message the hotel to ask about table availability.</p>
            <div class="restaurant-reservation-actions">
              <a class="button button-primary" href="tel:<?= e($hotelPhone) ?>" data-cta-id="call-restaurant-reserve" data-cta-location="restaurant-reservation">Call the hotel</a>
              <a class="button button-secondary" href="<?= e($waLink) ?>" target="_blank" rel="noopener" data-cta-id="whatsapp-restaurant-follow-up" data-cta-location="restaurant-request-status">Ask on WhatsApp</a>
              <a class="button button-secondary" href="contact.php?topic=dining">Send a dining enquiry</a>
            </div>
          </div>
        <?php else: ?>
          <h3 class="restaurant-email-title">Request by email</h3>
          <p class="restaurant-email-note">Online requests are for dinner from <?= e($dinnerRequestsFromLabel) ?>. The hotel replies to the email you enter.</p>
          <?php if (isset($errors['form'])): ?>
            <p class="restaurant-error" role="alert"><?= e($errors['form']) ?></p>
          <?php endif; ?>

          <form class="restaurant-form" method="post" action="#reserve" novalidate>
            <input type="hidden" name="csrf" value="<?= e($_SESSION['gjk_csrf']) ?>">
            <input type="text" name="website" tabindex="-1" autocomplete="off" class="restaurant-hp" aria-hidden="true">

            <?php
            $fields = [
                ['name', 'Name *', 'text', 'required autocomplete="name"'],
                ['email', 'Email *', 'email', 'required maxlength="120" autocomplete="email"'],
                ['date', 'Date *', 'date', 'required min="' . (new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata')))->format('Y-m-d') . '" autocomplete="off"'],
                ['time', 'Preferred time *', 'select', 'required'],
                ['guests', 'Guests *', 'number', 'required min="1" max="20" inputmode="numeric" autocomplete="off"'],
            ];
            foreach ($fields as [$id, $label, $type, $attrs]):
                $hasFieldError = isset($errors[$id]);
                $fieldErrorId = 'restaurant-error-' . $id;
            ?>
              <div class="restaurant-field <?= $hasFieldError ? 'has-error' : '' ?>">
                <label for="<?= e($id) ?>"><?= e($label) ?></label>
                <?php if ($type === 'select'): ?>
                <select id="time" name="time" required <?= $hasFieldError ? 'aria-invalid="true" aria-describedby="' . e($fieldErrorId) . '"' : '' ?>>
                  <option value="">Select a preferred time</option>
                  <?php foreach ($dinnerSlots as $slot): ?>
                    <option value="<?= e($slot) ?>"<?= $old[$id] === $slot ? ' selected' : '' ?>><?= e($formatDinnerTime($slot)) ?></option>
                  <?php endforeach; ?>
                </select>
                <?php else: ?>
                <input
                  id="<?= e($id) ?>"
                  name="<?= e($id) ?>"
                  type="<?= e($type) ?>"
                  value="<?= e($old[$id]) ?>"
                  <?= $attrs ?>
                  <?= $hasFieldError ? 'aria-invalid="true" aria-describedby="' . e($fieldErrorId) . '"' : '' ?>
                >
                <?php endif; ?>
                <?php if ($hasFieldError): ?>
                  <small id="<?= e($fieldErrorId) ?>"><?= e($errors[$id]) ?></small>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

            <div class="restaurant-field <?= isset($errors['note']) ? 'has-error' : '' ?>">
              <label for="note">Dietary or other requests (optional)</label>
              <textarea id="note" name="note" maxlength="500" rows="3" <?= isset($errors['note']) ? 'aria-invalid="true" aria-describedby="restaurant-error-note"' : 'aria-describedby="restaurant-note-help"' ?>><?= e($old['note']) ?></textarea>
              <?php if (isset($errors['note'])): ?><small id="restaurant-error-note"><?= e($errors['note']) ?></small><?php else: ?><small id="restaurant-note-help">Up to 500 characters. Please do not include payment details.</small><?php endif; ?>
            </div>

            <div class="restaurant-field restaurant-consent <?= isset($errors['consent']) ? 'has-error' : '' ?>">
              <label for="consent">
                <input id="consent" name="consent" type="checkbox" value="1" required <?= $old['consent'] === '1' ? 'checked' : '' ?> <?= isset($errors['consent']) ? 'aria-invalid="true" aria-describedby="restaurant-error-consent"' : '' ?>>
                I agree that the hotel may use these details to respond to my table enquiry.
              </label>
              <?php if (isset($errors['consent'])): ?><small id="restaurant-error-consent"><?= e($errors['consent']) ?></small><?php endif; ?>
            </div>

            <p class="restaurant-policy">This is a table enquiry, not a confirmed booking. Please wait for the hotel to confirm your date and time.</p>
            <button class="button button-primary" type="submit">Send email enquiry</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </section>
