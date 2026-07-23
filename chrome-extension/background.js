// background.js — receives capture events from content.js, reads config from
// chrome.storage, and POSTs to the configured BhadaBinaDalal API endpoint.

const ENDPOINT_PATH = '/api/admin/intake/capture';
const DEFAULT_BASE = 'http://127.0.0.1:8000';

async function getConfig() {
  return new Promise((resolve) => {
    chrome.storage.local.get(['baseUrl', 'token', 'capturedByEmail'], (cfg) => {
      resolve({
        baseUrl: (cfg.baseUrl || DEFAULT_BASE).replace(/\/+$/, ''),
        token: cfg.token || '',
        capturedByEmail: cfg.capturedByEmail || '',
      });
    });
  });
}

async function sendCapture({ text, sourceUrl, sourceKind }) {
  const { baseUrl, token, capturedByEmail } = await getConfig();
  if (!token) {
    return { ok: false, error: 'Not configured. Open extension popup and set Base URL + Token.' };
  }

  try {
    const res = await fetch(baseUrl + ENDPOINT_PATH, {
      method: 'POST',
      mode: 'cors',
      credentials: 'omit',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': 'Bearer ' + token,
      },
      body: JSON.stringify({
        text,
        source_url: sourceUrl,
        source_kind: sourceKind,
        captured_by_email: capturedByEmail || null,
      }),
    });
    const body = await res.json().catch(() => ({}));
    if (!res.ok) {
      return { ok: false, error: body.error || (res.status + ' ' + res.statusText) };
    }
    return { ok: true, id: body.id };
  } catch (err) {
    return { ok: false, error: err.message || String(err) };
  }
}

chrome.runtime.onMessage.addListener((msg, _sender, sendResponse) => {
  if (msg?.type === 'capture') {
    sendCapture(msg).then(sendResponse);
    return true; // keep channel open for async sendResponse
  }
  if (msg?.type === 'ping') {
    sendResponse({ ok: true });
    return false;
  }
});
