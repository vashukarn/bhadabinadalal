const baseUrlEl = document.getElementById('baseUrl');
const tokenEl = document.getElementById('token');
const emailEl = document.getElementById('email');
const saveBtn = document.getElementById('save');
const statusEl = document.getElementById('status');

chrome.storage.local.get(['baseUrl', 'token', 'capturedByEmail'], (cfg) => {
  if (cfg.baseUrl) baseUrlEl.value = cfg.baseUrl;
  if (cfg.token) tokenEl.value = cfg.token;
  if (cfg.capturedByEmail) emailEl.value = cfg.capturedByEmail;
});

saveBtn.addEventListener('click', async () => {
  const baseUrl = (baseUrlEl.value || '').trim().replace(/\/+$/, '');
  const token = (tokenEl.value || '').trim();
  const capturedByEmail = (emailEl.value || '').trim();

  if (!baseUrl || !token) {
    statusEl.className = 'status err';
    statusEl.textContent = 'Base URL and Token are required.';
    return;
  }

  chrome.storage.local.set({ baseUrl, token, capturedByEmail });
  statusEl.className = 'status';
  statusEl.textContent = 'Saved. Testing…';

  try {
    const res = await fetch(baseUrl + '/api/admin/intake/capture', {
      method: 'POST',
      mode: 'cors',
      credentials: 'omit',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': 'Bearer ' + token,
      },
      body: JSON.stringify({ text: 'EXTENSION_CONNECTION_TEST — please delete. ' + 'x'.repeat(30) }),
    });
    if (res.status === 201) {
      statusEl.className = 'status ok';
      statusEl.textContent = '✓ Connected. Capture endpoint working.';
    } else if (res.status === 401) {
      statusEl.className = 'status err';
      statusEl.textContent = 'Token rejected (401). Check INTAKE_API_TOKEN.';
    } else if (res.status === 503) {
      statusEl.className = 'status err';
      statusEl.textContent = 'Server has no INTAKE_API_TOKEN configured (503).';
    } else if (res.status === 422) {
      // Our connection-test payload is intentionally short; 422 means we hit
      // validation but auth worked.
      statusEl.className = 'status ok';
      statusEl.textContent = '✓ Auth OK. Endpoint reachable.';
    } else {
      statusEl.className = 'status err';
      statusEl.textContent = 'Server returned ' + res.status + '.';
    }
  } catch (err) {
    statusEl.className = 'status err';
    statusEl.textContent = 'Network error: ' + (err.message || err);
  }
});
