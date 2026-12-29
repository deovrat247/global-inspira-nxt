(() => {
  const ask = document.getElementById('ask');

  // Keep the ad click details so each lead shows which ad it came from.
  const keys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid', 'gclid'];
  const query = new URLSearchParams(location.search);
  let from = {};
  try { from = JSON.parse(sessionStorage.getItem('from') || '{}'); } catch {}
  for (const k of keys) if (query.get(k)) from[k] = query.get(k).slice(0, 200);
  try { sessionStorage.setItem('from', JSON.stringify(from)); } catch {}

  const validPhone = v => {
    const s = v.replace(/[\s().-]/g, '');
    return /^(?:\+?91|0)?[6-9]\d{9}$/.test(s) || /^\+(?!91)[1-9]\d{7,14}$/.test(s);
  };

  for (const form of document.querySelectorAll('form.lead')) {
    for (const k in from) {
      const i = document.createElement('input');
      i.type = 'hidden'; i.name = k; i.value = from[k];
      form.append(i);
    }
    const phone = form.elements.phone, err = form.querySelector('.err'), button = form.querySelector('button');
    phone.addEventListener('input', () => { err.textContent = ''; phone.removeAttribute('aria-invalid'); });
    form.addEventListener('submit', ev => {
      if (!validPhone(phone.value)) {
        ev.preventDefault();
        err.textContent = 'Enter a 10-digit mobile number. Outside India, start with + and the country code.';
        phone.setAttribute('aria-invalid', 'true');
        phone.focus();
        return;
      }
      button.disabled = true;
      button.textContent = 'Sending…';
    });
  }
  // Coming back with the browser's Back button must not leave the button stuck.
  addEventListener('pageshow', e => { if (e.persisted) location.reload(); });

  if (ask && ask.showModal) {
    const title = ask.querySelector('h2');
    for (const a of document.querySelectorAll('[data-interest]')) a.addEventListener('click', ev => {
      ev.preventDefault();
      const want = a.dataset.interest;
      title.textContent = want === 'Site visit' ? 'Book a site visit' : want === 'Brochure' ? 'Get the brochure' : want === 'Price list' ? 'Get the price list' : `Get ${want} plans and prices`;
      ask.querySelector('h2 + p').textContent = want === 'Site visit' ? 'Leave your number and we will call to fix a time.' : 'Leave your number and we will send it on WhatsApp.';
      ask.querySelector('[name=interest]').value = want;
      ask.showModal();
    });
    ask.querySelector('.x').addEventListener('click', () => ask.close());
    ask.addEventListener('click', e => { if (e.target === ask) ask.close(); });
  }

  const emi = document.getElementById('emi');
  if (emi) {
    const $ = id => document.getElementById('emi-' + id);
    const inr = n => '₹' + Math.round(n).toLocaleString('en-IN');
    const short = n => n >= 1e7 ? `₹${(n / 1e7).toFixed(2).replace(".00", "")} crore` : `₹${+(n / 1e5).toFixed(2)} lakh`;
    const show = () => {
      const price = +$('home').value, down = price * $('down').value / 100, loan = price - down;
      const r = $('rate').value / 1200, n = $('years').value * 12;
      const pay = loan * r / (1 - (1 + r) ** -n), total = pay * n;
      $('down-out').textContent = `${$('down').value}%, ${short(down)}`;
      $('rate-out').textContent = `${(+$('rate').value).toFixed(2)}%`;
      $('years-out').textContent = `${$('years').value} years`;
      for (const k of ['down', 'rate', 'years']) $(k).setAttribute('aria-valuetext', $(k + '-out').textContent);
      $('sum').textContent = inr(pay);
      $('loan').textContent = short(loan);
      $('int').textContent = short(total - loan);
      $('total').textContent = short(total);
      $('part').style.width = loan / total * 100 + '%';
      const type = $('home').selectedOptions[0].dataset.type;
      $('ask').dataset.interest = type;
      $('ask').textContent = `Get ${type} plans and prices`;
    };
    emi.addEventListener('input', show);
    emi.addEventListener('submit', e => e.preventDefault());
    emi.addEventListener('change', () => { if (window.fbq) fbq('trackCustom', 'UseLoanCalculator'); }, { once: true });
    show();
  }

  const videos = [...document.querySelectorAll('video[data-video]')];
  for (const v of videos) {
    v.addEventListener('play', () => { for (const o of videos) if (o !== v) o.pause(); });
    v.addEventListener('play', () => { if (window.fbq) fbq('trackCustom', 'WatchSampleFlat', { flat: v.dataset.video }); }, { once: true });
  }

  for (const a of document.querySelectorAll('[data-track]')) a.addEventListener('click', () => { if (window.fbq) fbq('track', a.dataset.track); });
})();
