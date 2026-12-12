<?php
$eyebrow  = get_field( 'eyebrow' );
$title    = get_field( 'title' );
$text     = get_field( 'text' );
$points   = get_field( 'points' );
$contacts = northline_option( 'contacts' ); ?>
<!-- Quote form -->
<section id="quote" aria-labelledby="quote-title" class="overflow-x-clip bg-navy-50 py-20 md:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-5 lg:gap-16 lg:px-8">
        <div data-reveal-x="-1" class="flex flex-col gap-5 lg:col-span-2">
            <?php if ( ! empty( $eyebrow ) ) : ?>
                <p class="text-sm font-semibold uppercase tracking-wider text-accent"><?php echo esc_html( $eyebrow ); ?></p>
            <?php endif; ?>
            <?php if ( ! empty( $title ) ) : ?>
                <h2 id="quote-title"
                    class="font-display text-3xl font-extrabold tracking-tight text-navy text-balance sm:text-4xl"><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>
            <?php if ( ! empty( $text ) ) : ?>
                <p class="text-muted text-pretty"><?php echo esc_html( $text ); ?></p>
            <?php endif; ?>
            <?php if ( ! empty( $points ) || ! empty( $contacts['phone'] ) ) : ?>
                <ul class="flex flex-col gap-3 pt-2 text-sm text-ink">
                    <?php foreach ( $points ?: [] as $point ) : ?>
                        <?php if ( empty( $point['text'] ) ) {
                            continue;
                        } ?>
                        <li class="flex items-start gap-3">
                            <?php get_template_part( 'template-parts/icons/check' ); ?>
                            <?php echo esc_html( $point['text'] ); ?>
                        </li>
                    <?php endforeach; ?>
                    <?php if ( ! empty( $contacts['phone'] ) ) : ?>
                        <li class="flex items-start gap-3">
                            <?php get_template_part( 'template-parts/icons/check' ); ?>
                            <span>Prefer to talk? Call <a
                                        href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]+/', '', $contacts['phone'] ) ); ?>"
                                        class="font-semibold text-navy underline underline-offset-2 hover:text-accent"><?php echo esc_html( $contacts['phone'] ); ?></a></span>
                        </li>
                    <?php endif; ?>
                </ul>
            <?php endif; ?>
        </div>

        <form data-reveal-x="1" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="flex flex-col gap-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10 lg:col-span-3"
              aria-describedby="form-note">
            <input type="hidden" name="action" value="northline_quote">
            <?php wp_nonce_field( 'northline_quote', 'nl_quote_nonce' ); ?>

            <!-- Honeypot: hidden from people, visible to bots -->
            <div class="absolute -left-[9999px]" aria-hidden="true">
                <label for="nl-website">Leave this field empty</label>
                <input id="nl-website" name="nl_website" type="text" tabindex="-1" autocomplete="off">
            </div>

            <p id="form-note" class="text-sm text-muted">Fields marked <span class="text-accent"
                                                                             aria-hidden="true">*</span><span
                        class="sr-only">with an asterisk</span> are required.</p>

            <?php $quote_status = sanitize_key( wp_unslash( $_GET['quote'] ?? '' ) ); ?>

            <?php if ( 'success' === $quote_status ) : ?>
                <p class="rounded-md bg-green-50 px-4 py-3 text-sm text-green-800" role="status">Thanks! We'll send your
                    quote within one business hour.</p>
            <?php elseif ( 'error' === $quote_status ) : ?>
                <p class="rounded-md bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">Something went wrong. Please
                    check the fields and try again, or give us a call.</p>
            <?php endif; ?>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label for="name" class="text-sm font-medium text-navy">Full name <span class="text-accent"
                                                                                            aria-hidden="true">*</span></label>
                    <input id="name" name="nl_name" type="text" autocomplete="name" required
                           class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                           placeholder="Jane Smith"/>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="email" class="text-sm font-medium text-navy">Email <span class="text-accent"
                                                                                         aria-hidden="true">*</span></label>
                    <input id="email" name="nl_email" type="email" autocomplete="email" required
                           class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                           placeholder="jane@company.com"/>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="phone" class="text-sm font-medium text-navy">Phone <span class="text-accent"
                                                                                         aria-hidden="true">*</span></label>
                    <input id="phone" name="nl_phone" type="tel" autocomplete="tel" required
                           class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                           placeholder="(555) 123-4567"/>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="pickup-zip" class="text-sm font-medium text-navy">Pickup ZIP <span
                                class="text-accent" aria-hidden="true">*</span></label>
                    <input id="pickup-zip" name="nl_pickup_zip" type="text" inputmode="numeric" pattern="[0-9]{5}"
                           maxlength="5" autocomplete="off" required aria-describedby="zip-hint"
                           class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                           placeholder="60601"/>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="delivery-zip" class="text-sm font-medium text-navy">Delivery ZIP <span
                                class="text-accent" aria-hidden="true">*</span></label>
                    <input id="delivery-zip" name="nl_delivery_zip" type="text" inputmode="numeric" pattern="[0-9]{5}"
                           maxlength="5" autocomplete="off" required aria-describedby="zip-hint"
                           class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                           placeholder="75201"/>
                </div>
                <p id="zip-hint" class="-mt-2 text-xs text-muted sm:col-span-2">Use a 5-digit US ZIP code.</p>
                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label for="freight-type" class="text-sm font-medium text-navy">Freight type <span
                                class="text-accent" aria-hidden="true">*</span></label>
                    <select id="freight-type" name="nl_freight_type" required
                            class="rounded-md border border-slate-300 bg-white px-4 py-3 text-base text-ink focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20">
                        <option value="" disabled selected>Select a service</option>
                        <?php foreach ( northline_freight_types() as $value => $label ) : ?>
                            <option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label for="message" class="text-sm font-medium text-navy">Shipment details</label>
                    <textarea id="message" name="nl_message" rows="4"
                              class="rounded-md border border-slate-300 px-4 py-3 text-base text-ink placeholder:text-slate-400 focus:border-navy focus:outline-none focus:ring-2 focus:ring-navy/20"
                              placeholder="Weight, pallet count, pickup date, special handling&hellip;"></textarea>
                </div>
            </div>

            <button type="submit"
                    class="mt-2 inline-flex items-center justify-center gap-2 rounded-md bg-accent px-6 py-3.5 text-base font-semibold text-white transition-colors hover:bg-accent-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2">
                Request My Quote
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                     aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6"/>
                </svg>
            </button>
        </form>
    </div>
</section>