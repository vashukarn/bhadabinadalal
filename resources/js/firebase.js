// Firebase client-side bootstrap. Reads config from a global `window.FirebaseConfig`
// (rendered server-side by config-script tag in the layout). Exposes a small
// surface on `window.BhadaFirebase` for use from Livewire / Alpine.

import { initializeApp } from 'firebase/app';
import {
    getAuth,
    RecaptchaVerifier,
    signInWithPhoneNumber,
} from 'firebase/auth';
import { getFirestore } from 'firebase/firestore';
import { getStorage } from 'firebase/storage';

function init() {
    const cfg = window.FirebaseConfig;
    if (!cfg || !cfg.apiKey) {
        console.info('[Firebase] Disabled — no config in window.FirebaseConfig');
        return null;
    }

    const app = initializeApp(cfg);
    const auth = getAuth(app);
    const db = getFirestore(app);
    const storage = getStorage(app);

    return { app, auth, db, storage };
}

const fb = init();

let confirmationResult = null;
let recaptcha = null;

async function startPhoneVerification(e164Phone, recaptchaContainerId) {
    if (!fb) throw new Error('Firebase is not configured.');

    if (!recaptcha) {
        recaptcha = new RecaptchaVerifier(fb.auth, recaptchaContainerId, { size: 'invisible' });
    }

    confirmationResult = await signInWithPhoneNumber(fb.auth, e164Phone, recaptcha);
    return true;
}

async function confirmCode(code) {
    if (!confirmationResult) throw new Error('No verification in progress.');
    const cred = await confirmationResult.confirm(code);
    return cred.user.getIdToken();
}

async function verifyOnServer(idToken) {
    const csrf = document.querySelector('meta[name=csrf-token]')?.content;
    const res = await fetch('/api/firebase/verify-phone', {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ id_token: idToken }),
    });
    return res.json();
}

window.BhadaFirebase = {
    enabled: !!fb,
    auth: fb?.auth ?? null,
    db: fb?.db ?? null,
    storage: fb?.storage ?? null,
    startPhoneVerification,
    confirmCode,
    verifyOnServer,
};
