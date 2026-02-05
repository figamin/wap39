// Vocaloid CAPTCHA Integration Class with Tor fallback support
class TouhouCaptchaIntegration {

    constructor(serverUrl = apiUrl) {
        this.serverUrl = `${window.location.origin}/api`;
        this.currentChallenge = null;
        this.selectedIndices = new Set();
        this.isVerified = false;
        this.captchaToken = null;
        this.onceUsed = true;
        this.cookieValid = false;
        this.isTor = this.detectTor();
        this.torToken = null;
        this.initEventListeners();
        this.updateFormState();
        this.preventTampering();
    }

    // 🔍 Detect if running under a .onion hostname or if explicitly forced via query
    detectTor() {
        const host = window.location.hostname;
        return host.endsWith('.onion') || window.location.search.includes('force_tor=1');
    }

    preventTampering() {
        let _isVerified = false;
        Object.defineProperty(this, 'isVerified', {
            get: function() { return _isVerified; },
            set: function(value) {
                if (value === true && !this.captchaToken) {
                    this.updateFormState();
                    return;
                }
                _isVerified = value;
                this.updateFormState();
            }
        });
    }

    initEventListeners() {
        document.querySelectorAll('.loadTouhouCaptcha').forEach(el => {
            el.addEventListener('click', () => this.loadCaptcha());
        });

        // Auto-open CAPTCHA when focusing inputs
        const formInputs = document.querySelectorAll('#topPostForm input[type="text"], #topPostForm textarea, #topPostForm input[type="email"]');
        formInputs.forEach(input => {
            if (input.id !== 'touhou_captcha_token') {
                input.addEventListener('focus', () => {
                    if (!this.isVerified) {
                        document.getElementById('touhouCaptchaSection').open = true;
                    }
                });
            }
        });
    }

    async checkCookieValidity() {
        try {
            const res = await fetch(`${this.serverUrl}/api/verify-cookie`, {
                method: 'GET',
                credentials: 'include'
            });

            if (!res.ok) return false;
            const data = await res.json();
            if (data.valid === true) {
                this.isVerified = true;
                this.captchaToken = 'COOKIE_VALID';
                this.showStatus('success', '✅ Pass is still valid. Posting enabled.');
                return true;
            }
            return false;
        } catch {
            return false;
        }
    }

    async updateFormState() {
        const submitBtns = document.querySelectorAll('input[type="submit"][name="post"]');
        const captchaBtns = document.getElementsByClassName('loadTouhouCaptcha');

        if (this.onceUsed) {
            this.cookieValid = await this.checkCookieValidity();
            this.onceUsed = false;
        }

        if ((this.isVerified && this.captchaToken) || this.cookieValid) {
            for (const btn of captchaBtns) {
                if (this.cookieValid) btn.innerText = "Already Verified";
            }
            submitBtns.forEach(btn => btn.disabled = false);
        } else {
            submitBtns.forEach(btn => btn.disabled = true);
        }
    }

async loadCaptcha() {
    const contentDivs = document.querySelectorAll('.touhouCaptchaContent');
    contentDivs.forEach(div => div.innerHTML = '<div class="loading">Loading challenge...</div>');

    try {
        const isOnion = location.hostname.endsWith('.onion');
        let headers = { 'Content-Type': 'application/json' };
        let body = {};

        if (isOnion) {
            // Get Tor token first
            const torRes = await fetch(`${this.serverUrl}/api/tor-token`, {
                method: 'POST',
                headers
            });
            if (!torRes.ok) throw new Error(`Tor token request failed (${torRes.status})`);
            const torData = await torRes.json();
            if (!torData.success || !torData.token) throw new Error('Tor token missing from response');

            this.torToken = torData.token;
            console.log(`[Tor] Received one-time token: ${torData.token}`);

            // Include token in CAPTCHA request
            body.torToken = this.torToken;
        }

        // Request the CAPTCHA challenge
        const res = await fetch(`${this.serverUrl}/api/captcha`, {
            method: 'POST',
            headers,
            body: JSON.stringify(body)
        });

        if (!res.ok) throw new Error(`CAPTCHA request failed (${res.status})`);
        const data = await res.json();

        this.currentChallenge = {
            id: data.captchaId,
            image: data.image,
            instructions: data.instructions
        };

        this.renderChallenge();

    } catch (err) {
        console.error('Challenge loading failed:', err);
        contentDivs.forEach(div => div.innerHTML = `
            <div class="captcha-status error">
                ❌ Failed to load challenge: ${err.message}
            </div>
            <button type="button" class="captcha-btn" onclick="touhouCaptcha.loadCaptcha()">Retry</button>
        `);
    }
}


    async obtainTorToken() {
        try {
            const res = await fetch(`${this.serverUrl}/api/tor-token`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' }
            });
            if (!res.ok) throw new Error(`Tor token request failed (${res.status})`);
            const data = await res.json();
            if (data.success && data.token) {
                this.torToken = data.token;
                console.log(`[Tor] Received one-time token: ${data.token}`);
            } else {
                throw new Error('Tor token missing from response');
            }
        } catch (err) {
            console.error('Error obtaining Tor token:', err);
            this.showStatus('error', '❌ Could not get Tor access token.');
        }
    }

    renderChallenge() {
        if (!this.currentChallenge) return;
        const { image, instructions } = this.currentChallenge;

        let html = `
            <div class="captcha-status pending"><strong>${instructions}</strong></div>
            <div class="captcha-image" style="text-align: center;">
                <img src="${image}" alt="Character challenge" style="max-width:300px; max-height:300px;">
            </div>
            <div class="captcha-controls" style="margin-top: 0; gap: 5px;">
                <input type="text" id="captchaAnswer" placeholder="Type character name here">
                <button type="button" class="captcha-btn" id="submitCaptcha">Verify</button>
                <button type="button" class="captcha-btn secondary" id="newCaptcha">New Challenge</button>
            </div>
        `;

        document.querySelectorAll('.touhouCaptchaContent').forEach(div => div.innerHTML = html);

        document.getElementById('submitCaptcha').addEventListener('click', () => this.submitCaptcha());
        document.getElementById('newCaptcha').addEventListener('click', () => this.loadCaptcha());
    }

    async submitCaptcha() {
    const answerInput = document.getElementById('captchaAnswer');

    const submitBtn = document.getElementById('submitCaptcha');
    const originalText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) submitBtn.disabled = true;
    if (submitBtn) submitBtn.textContent = 'Verifying...';

    try {
        const isOnion = location.hostname.endsWith('.onion');

        let response, bodyData;

        if (isOnion) {
            // Submit Tor token instead of CAPTCHA answer
            bodyData = { token: this.torToken };
            response = await fetch(`${this.serverUrl}/api/tor-verify`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(bodyData)
            });
        } else {
            // Normal CAPTCHA verification
            if (!answerInput || !answerInput.value.trim()) throw new Error('Please type the character name!');
            bodyData = {
                captchaId: this.currentChallenge.id.captchaId,
                answer: answerInput.value.trim()
            };
            response = await fetch(`${this.serverUrl}/api/verify-token`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(bodyData)
            });
        }

        if (!response.ok) throw new Error(`Verification failed (${response.status})`);

        const isTor = window.location.hostname.endsWith('.onion');

const result = await response.json();

if (result.success) {
    // For Tor, the token is the torToken we already have
    const tokenToUse = isTor ? this.torToken : result.token;

    document.getElementById('touhou_captcha_token').value = tokenToUse;
    this.handleValidationResult(true, tokenToUse);
} else {
    const reason = result.reason || 'Unknown error';
    console.warn('CAPTCHA/Tor validation failed:', reason);
    this.handleValidationResult(false, null);
}


    } catch (err) {
        console.error('Validation error:', err);
        this.showStatus('error', `❌ Validation Error: ${err.message}`);
        if (submitBtn) submitBtn.textContent = originalText;
        if (submitBtn) submitBtn.disabled = false;
    }
}

    handleValidationResult(isCorrect, verificationToken) {
        if (isCorrect && verificationToken) {
            this.captchaToken = verificationToken;
            this.isVerified = true;
            this.showStatus('success', this.isTor ? 'Tor CAPTCHA verified (single-use).' : '✅ CAPTCHA verified.');
            const submitBtn = document.getElementById('submitCaptcha');
            if (submitBtn) submitBtn.textContent = 'Success!';
        } else {
            this.showStatus('error', '❌ Incorrect answer. Please try again.');
            setTimeout(() => this.loadCaptcha(), 2000);
        }

        const submitBtn = document.getElementById('submitCaptcha');
        if (submitBtn) submitBtn.disabled = true;
    }

    showStatus(type, message) {
        const statusDiv = document.querySelector('.captcha-status');
        if (statusDiv) {
            statusDiv.className = `captcha-status ${type}`;
            statusDiv.innerHTML = message;
        }
    }
}

// Initialize the CAPTCHA integration
let touhouCaptcha;
document.addEventListener('DOMContentLoaded', () => {
    touhouCaptcha = new TouhouCaptchaIntegration(`${window.location.origin}/api`);
    touhouCaptcha.updateFormState();
});
