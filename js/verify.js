(function() {
    // 1. Check if user is already verified
    if (localStorage.getItem('39chan_verified_18')) return;

    // 2. Create the CSS and inject it into the <head>
    const style = document.createElement('style');
    style.textContent = `
        /* Overlay container */
        #age-gate-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 10, 10, 0.95);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999999;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        /* Modal box */
        .age-gate-modal {
            background: #181818;
            border: 1px solid #ff009c;
            padding: 40px;
            max-width: 500px;
            width: 90%;
            text-align: center;
            box-shadow: 0 0 30px rgba(255, 0, 156, 0.2);
        }

        .age-gate-modal h1 {
            color: #ff009c;
            font-size: 24px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .age-gate-modal p {
            color: #ddd;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        /* Buttons */
        .age-gate-btns {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .age-btn {
            padding: 12px 30px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
            transition: 0.2s;
        }

        .age-confirm {
            background: #ff009c;
            color: #fff;
        }

        .age-confirm:hover {
            background: #cc007d;
            box-shadow: 0 0 10px rgba(255, 0, 156, 0.5);
        }

        .age-exit {
            background: #333;
            color: #ccc;
        }

        .age-exit:hover {
            background: #444;
        }

        /* The Blur effect for the site */
        .age-gate-blur {
            filter: blur(20px) !important;
            pointer-events: none !important;
            user-select: none !important;
        }
    `;
    document.head.appendChild(style);

    // 3. Create the HTML Structure
    const overlay = document.createElement('div');
    overlay.id = 'age-gate-overlay';
    overlay.innerHTML = `
        <div class="age-gate-modal">
            <h1>Age Verification</h1>
            <p>
                This website contains unfiltered content and discussion of potentially sensitive topics. 
                You must be <strong>18 years of age or older</strong> to enter.
            </p>
            <div class="age-gate-btns">
                <button class="age-btn age-confirm" id="age-gate-yes">Enter</button>
                <button class="age-btn age-exit" id="age-gate-no">Leave</button>
            </div>
        </div>
    `;

    // 4. Run logic once the DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        const wrapper = document.querySelector('.site-wrapper');
        
        // Apply blur to the site background
        if (wrapper) wrapper.classList.add('age-gate-blur');
        
        // Add the overlay to the body
        document.body.appendChild(overlay);

        // Click "Enter"
        document.getElementById('age-gate-yes').addEventListener('click', function() {
            localStorage.setItem('39chan_verified_18', 'true');
            overlay.remove();
            if (wrapper) wrapper.classList.remove('age-gate-blur');
        });

        // Click "Leave"
        document.getElementById('age-gate-no').addEventListener('click', function() {
            window.location.href = "https://www.google.com";
        });
    });
})();