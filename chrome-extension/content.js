// content.js — runs on every Facebook + Hamrobazar page.
// Walks visible posts, drops a "+ Send to BhadaBinaDalal" button on each one.
// When clicked, ships the post text + page URL to background.js which POSTs
// to /api/admin/intake/capture.
//
// FB markup changes constantly; the selectors below are best-effort. If
// captures stop appearing, update POST_SELECTORS to match current DOM.

const POST_SELECTORS = [
  '[role="article"]',                          // FB feed post wrapper
  'div[data-pagelet^="GroupFeed"] [role="article"]',
  'article.timeline-list-item',                // Hamrobazar listing
  'article',                                   // generic fallback
];

const BUTTON_CLASS = 'bbd-capture-btn';
const BUTTON_LABEL = '+ Send to BhadaBinaDalal';
const SENT_LABEL = '✓ Sent';
const ERROR_LABEL = '⚠ Retry';

function extractPostText(el) {
  // Grab all visible inner text but de-duplicate and strip nav noise.
  const raw = (el.innerText || el.textContent || '').trim();
  return raw.replace(/\s+\n/g, '\n').replace(/\n{3,}/g, '\n\n');
}

function makeButton() {
  const btn = document.createElement('button');
  btn.className = BUTTON_CLASS;
  btn.type = 'button';
  btn.textContent = BUTTON_LABEL;
  return btn;
}

function attachButton(post) {
  if (post.querySelector('.' + BUTTON_CLASS)) return;
  const text = extractPostText(post);
  if (!text || text.length < 50) return;            // ignore stubs / navigation chips

  const btn = makeButton();
  btn.addEventListener('click', async (e) => {
    e.preventDefault();
    e.stopPropagation();
    btn.disabled = true;
    btn.textContent = 'Sending…';
    try {
      const result = await chrome.runtime.sendMessage({
        type: 'capture',
        text,
        sourceUrl: location.href,
        sourceKind: location.hostname.includes('facebook') ? 'facebook_group' : 'hamrobazar',
      });
      if (result?.ok) {
        btn.textContent = SENT_LABEL;
        btn.classList.add('bbd-capture-sent');
      } else {
        btn.textContent = ERROR_LABEL;
        btn.title = result?.error || 'Unknown error';
        btn.disabled = false;
        btn.classList.add('bbd-capture-error');
      }
    } catch (err) {
      btn.textContent = ERROR_LABEL;
      btn.title = err.message || 'Send failed';
      btn.disabled = false;
      btn.classList.add('bbd-capture-error');
    }
  });

  // Drop the button inside the post so it scrolls with it.
  post.style.position = post.style.position || 'relative';
  post.appendChild(btn);
}

function sweep() {
  const seen = new Set();
  for (const sel of POST_SELECTORS) {
    document.querySelectorAll(sel).forEach((el) => {
      if (seen.has(el)) return;
      seen.add(el);
      attachButton(el);
    });
  }
}

// Initial sweep + observe for FB's infinite scroll.
sweep();
const observer = new MutationObserver(() => {
  // Throttle: only sweep at most every 800ms.
  if (observer._scheduled) return;
  observer._scheduled = setTimeout(() => {
    observer._scheduled = null;
    sweep();
  }, 800);
});
observer.observe(document.body, { childList: true, subtree: true });
