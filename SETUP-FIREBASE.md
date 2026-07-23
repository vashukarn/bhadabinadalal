# Firebase setup — BhadaBinaDalal

This app is designed to run with Firebase for three things:

| Service | Used for | Required? |
|---|---|---|
| **Firebase Auth (Phone)** | SMS OTP verification of `+977…` numbers | Recommended (replaces local log-driver SMS) |
| **Firestore** | Real-time chat between renter and owner once a bid is accepted | Recommended |
| **Firebase Storage** | Property photo hosting | Optional — local disk works until you scale |

Each is **feature-flagged**. The app runs fine with `FIREBASE_ENABLED=false`; you can turn the integration on once these steps are done. Existing data is unaffected.

---

## 1. Create the Firebase project

1. Go to <https://console.firebase.google.com/> and click **Add project**.
2. Name it (e.g. `bhadabinadalal-prod`). Disable Google Analytics unless you want it.
3. Inside the project, click the **Web app** icon (`</>`) → register an app called `web`. You'll get a config snippet — copy the values into `.env` (see step 4).

## 2. Enable Phone Authentication

1. **Build → Authentication → Get started → Sign-in method**.
2. Enable **Phone**. Click Save.
3. Under **Settings → Authorized domains**, add your domain (e.g. `bhadabinadalal.com`) and `localhost` for dev.

Notes for Nepal:
- Firebase charges per SMS (~$0.04/SMS for Nepal). First 10/day are free in dev.
- Make sure phone numbers are in **E.164** format (`+9779812345678`). The signup form does this automatically.

## 3. Create a service account (server-side Admin SDK)

1. **Project settings → Service accounts → Generate new private key**. Save the JSON file outside the repo (e.g. `~/.secrets/bhadabinadalal-firebase.json`). Do **NOT** commit it.
2. Set the path in `.env`:
   ```
   FIREBASE_CREDENTIALS_PATH=/Users/vashukarn/.secrets/bhadabinadalal-firebase.json
   ```
   Alternatively, paste the JSON inline:
   ```
   FIREBASE_CREDENTIALS_JSON='{"type":"service_account",...}'
   ```

## 4. Fill in the `.env`

```dotenv
FIREBASE_ENABLED=true
FIREBASE_PROJECT_ID=bhadabinadalal-prod
FIREBASE_API_KEY=AIza...
FIREBASE_AUTH_DOMAIN=bhadabinadalal-prod.firebaseapp.com
FIREBASE_STORAGE_BUCKET=bhadabinadalal-prod.appspot.com
FIREBASE_MESSAGING_SENDER_ID=1234567890
FIREBASE_APP_ID=1:1234567890:web:abcdef
FIREBASE_CREDENTIALS_PATH=/path/to/service-account.json
```

Then `php artisan config:clear` and `npm run build`. The `/verify-phone` page will automatically switch to the Firebase flow.

## 5. Set up Firestore (for chat)

1. **Build → Firestore Database → Create database**. Pick **Production mode** and a region close to Nepal (e.g. `asia-south1` — Mumbai).
2. Add these security rules in **Rules** tab (paste over the defaults):

   ```javascript
   rules_version = '2';
   service cloud.firestore {
     match /databases/{database}/documents {
       // conversations/{propertyId}-{renterId}/messages/{messageId}
       match /conversations/{convId}/messages/{messageId} {
         allow read, write: if request.auth != null
           && (request.auth.uid in resource.data.participants
               || request.auth.uid in get(/databases/$(database)/documents/conversations/$(convId)).data.participants);
       }
       match /conversations/{convId} {
         allow read, write: if request.auth != null
           && request.auth.uid in resource.data.participants;
       }
     }
   }
   ```

3. The Laravel `conversations` table stores access-control metadata (owner_id, renter_id, property_id). Each conversation also has a `firestore_path` pointing to its Firestore collection. The chat UI subscribes to that path's `messages` subcollection.

> **Note (next-iteration work):** the actual chat UI panel that subscribes to Firestore listeners and sends messages is scaffolded but not wired yet. The conversations list already shows on the dashboard. When you flip `FIREBASE_ENABLED=true`, the next step is to add a chat-thread Livewire/Alpine component that uses `window.BhadaFirebase.db`.

## 6. Set up Firebase Storage (for photo hosting)

1. **Build → Storage → Get started**. Use the default bucket and pick a region near Nepal.
2. Security rules (default works for now — public read, auth-only write):

   ```javascript
   rules_version = '2';
   service firebase.storage {
     match /b/{bucket}/o {
       match /property-photos/{userId}/{fileName} {
         allow read: if true;
         allow write: if request.auth != null
           && request.auth.uid == userId
           && request.resource.size < 5 * 1024 * 1024
           && request.resource.contentType.matches('image/.*');
       }
     }
   }
   ```

3. The `property-form` photo uploader currently writes to local `storage/app/public/property-photos`. To switch to Firebase Storage, set:

   ```
   FILESYSTEM_DISK=firebase
   ```

   *(The disk driver implementation is queued for the next iteration — existing local-disk photos remain usable; new uploads will be migrated in batches.)*

## 7. Verify

Once configured:

- Re-register a new test account with a real phone.
- Hit `/verify-phone`. You should see Firebase reCAPTCHA (invisible) → real SMS → enter code → server marks `phone_verified_at`.
- Accept a bid as the owner. Visit `/dashboard/conversations` — the conversation row appears with a Firestore path.

If anything fails, set `FIREBASE_ENABLED=false` to instantly fall back to the dev OTP flow.
