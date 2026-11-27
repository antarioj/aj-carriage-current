<div class="ajc-footer"> <span class="ajc-footer-name">AJ Carriage &amp; Livery</span> <span class="ajc-footer-areas">Charlotte · Atlanta · Raleigh · Pinehurst</span> <nav class="ajc-footer-legal" aria-label="Legal"> <a href="/privacy-policy/">Privacy policy</a><a href="/terms/">Terms &amp; booking conditions</a><a href="/no-refund-policy1/">No refund policy</a><a href="/accessibility/">Accessibility</a> <a href="/blog/">Journal</a> </nav> </div> </section>          </main> <div class="ajc-rail" aria-label="Quick actions"> <a href="#book" title="Book a date" aria-label="Book a date">▦</a><a href="#occasions" title="Offers" aria-label="Offers">★</a><a href="tel:19809801211" title="Call us" aria-label="Call us">☎</a><a href="/cdn-cgi/l/email-protection#5c35323a331c3d363f3d2e2e353d3b39723f3331" title="Email us" aria-label="Email us">✉</a> </div> <a href="#book" class="ajc-floating-contact">Contact</a>  <div class="ajc-consent" id="ajc-consent" hidden role="dialog" aria-live="polite" aria-label="Cookie consent"> <p>We use cookies to understand how the site is used and to improve it. Analytics only runs if you accept. <a href="/privacy-policy/">Privacy policy</a></p> <div class="ajc-consent-actions"> <button type="button" class="ajc-chip ajc-chip--dark" data-consent="decline">Decline</button> <button type="button" class="ajc-submit ajc-consent-accept" data-consent="accept">Accept</button> </div> </div> <script data-cfasync="false" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/js/email-decode.min.js"></script><script>(function(){const id = "GTM-T8VFMRS";

      (function () {
        var KEY = 'ajc-consent';
        var box = document.getElementById('ajc-consent');
        var choice = null;
        try { choice = localStorage.getItem(KEY); } catch (e) {}
        function load() {
          if (window.__ajcGtm) return;
          window.__ajcGtm = true;
          window.dataLayer = window.dataLayer || [];
          window.gtag = function () { window.dataLayer.push(arguments); };
          window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
          var s = document.createElement('script');
          s.async = true;
          s.src = 'https://www.googletagmanager.com/gtm.js?id=' + id;
          document.head.appendChild(s);
        }
        function decide(v) {
          try { localStorage.setItem(KEY, v); } catch (e) {}
          if (box) box.hidden = true;
          if (v === 'accept') load();
        }
        if (choice === 'accept') load();
        else if (choice !== 'decline' && box) box.hidden = false;
        if (box) box.querySelectorAll('[data-consent]').forEach(function (b) {
          b.addEventListener('click', function () { decide(b.getAttribute('data-consent')); });
        });
      })();
    })();</script>         <script type="speculationrules">
{"prefetch":[{"source":"document","where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/aj-carriage-current/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>


<script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/vce701823e78c4301a35b7e07294d87301792088814092" integrity="sha512-UKNk8GbxkABxKcXYuLkO16EleLGUkcvJWtpSNmExE0Too3ZaFAxTscNWEc1OdAv5/BikHawapSCaiD2XCmp+Bw==" data-cf-beacon='{"version":"2024.11.0","token":"81722e9274bf4edd8ff00f2ee5a92d8e","r":1,"spa":2}' crossorigin="anonymous"></script>
<?php wp_footer(); ?>
</body></html>