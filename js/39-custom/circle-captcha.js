/**
 * Circle Captcha System
 * 
 * This script creates a captcha system with circles, one of which has an open border.
 * The user must select the circle with the open border to proceed.
 */

class CircleCaptcha {
    constructor(containerId, options = {}) {
        // Cache DOM elements
        this.container = document.getElementById(containerId);
        this.countdownId = `${containerId}-countdown`;
        
        // Default options with destructuring
        const {
            width = 224,
            height = 70.5,
            minCircles = 3,
            maxCircles = 8,
            circleRadius = 15,
            borderWidth = 3,
            borderColors = ['#FF5733', '#33FF57', '#3357FF', '#F3FF33', '#FF33F3', '#33FFF3'],
            gapAngle = 45,
            countdownTime = 20,
            instructionText = 'Select the incomplete circle.',
            timeoutMessage = 'Time\'s up, select another circle.',
            errorMessage = 'Wrong circle, try again.',
            countdownMessage = 'Time remaining: {seconds} seconds',
            onSuccess = () => {},
            onFailure = () => {},
            onTimeout = () => {}
        } = options;

        this.options = {
            width, height, minCircles, maxCircles, circleRadius, borderWidth,
            borderColors, gapAngle, countdownTime, instructionText, timeoutMessage,
            errorMessage, countdownMessage, onSuccess, onFailure, onTimeout
        };
        
        // Initialize state
        this.canvas = null;
        this.ctx = null;
        this.circles = [];
        this.correctCircleIndex = -1;
        this.countdownInterval = null;
        this.cooldownInterval = null;
        this.timeLeft = countdownTime;
        this.isCaptchaSolved = false;
        this.isProcessingClick = false;
        this.isInCooldown = false;
        this.cooldownStartTime = null;
        this.cooldownEndTime = null;
        this.canvasLocked = false;
        
        // Bind methods to preserve 'this' context
        this.handleClick = this.handleClick.bind(this);
        this.updateCountdownDisplay = this.updateCountdownDisplay.bind(this);
        this.handleTimeout = this.handleTimeout.bind(this);
        
        this.init();
    }
    
    init() {
        // Create and configure canvas
        this.canvas = document.createElement('canvas');
        Object.assign(this.canvas, {
            width: this.options.width,
            height: this.options.height
        });
        
        Object.assign(this.canvas.style, {
            border: '1px solid #ccc',
            backgroundColor: 'white',
            cursor: 'pointer'
        });
        
        // Create and configure countdown display
        const countdown = document.createElement('div');
        Object.assign(countdown, {
            id: this.countdownId,
            className: 'circle-captcha-countdown',
            textContent: this.options.instructionText
        });
        
        Object.assign(countdown.style, {
            marginTop: '5px',
            fontSize: '14px',
            display: 'block',
            color: '#333',
            padding: '10px',
            margin: '10px 0',
            borderRadius: '4px',
            width: '90%',
            textAlign: 'center',
            border: '1px solid #ccc',
            backgroundColor: '#f8f8f8',
            boxSizing: 'border-box'
        });
        
        // Add elements to container
        this.container.appendChild(this.canvas);
        this.container.appendChild(countdown);
        
        // Get context and add event listener
        this.ctx = this.canvas.getContext('2d');
        this.canvas.addEventListener('click', this.handleClick);
        
        // Generate initial captcha
        this.generateCaptcha();
    }
    
    handleClick(event) {
        if (this.isCaptchaSolved || this.isProcessingClick || this.isInCooldown || this.canvasLocked) return;
        
        const rect = this.canvas.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;
        
        // Find clicked circle using Array.findIndex
        const clickedCircleIndex = this.circles.findIndex(circle => {
            const distance = Math.sqrt(Math.pow(x - circle.x, 2) + Math.pow(y - circle.y, 2));
            return distance <= circle.radius;
        });
        
        if (clickedCircleIndex !== -1) {
            this.isProcessingClick = true;
            
            if (clickedCircleIndex === this.correctCircleIndex) {
                if (this.isCaptchaSolved) return;
                this.isCaptchaSolved = true;
                
                const countdownElement = document.getElementById(this.countdownId);
                Object.assign(countdownElement.style, {
                    color: '#3c763d',
                    backgroundColor: '#dff0d8',
                    borderColor: '#d6e9c6'
                });
                countdownElement.textContent = 'Correct!';
                
                setTimeout(() => {
                    this.startCountdown();
                    this.options.onSuccess();
                    this.isProcessingClick = false;
                }, 1500);
            } else {
                this.startCooldown();
            }
        }
    }
    
    startCountdown() {
        const countdownElement = document.getElementById(this.countdownId);
        
        // Reset styles for countdown
        Object.assign(countdownElement.style, {
            color: '#333',
            backgroundColor: '#f8f8f8',
            borderColor: '#ccc',
            width: '90%',
            boxSizing: 'border-box'
        });
        
        // Initialize countdown
        this.timeLeft = this.options.countdownTime;
        this.updateCountdownDisplay();
        
        // Clear existing interval and start new one
        if (this.countdownInterval) clearInterval(this.countdownInterval);
        
        this.countdownInterval = setInterval(() => {
            this.timeLeft--;
            this.updateCountdownDisplay();
            
            if (this.timeLeft <= 0) {
                this.handleTimeout();
            }
        }, 1000);
    }
    
    updateCountdownDisplay() {
        const countdownElement = document.getElementById(this.countdownId);
        if (countdownElement) {
            countdownElement.textContent = this.options.countdownMessage.replace('{seconds}', this.timeLeft);
            Object.assign(countdownElement.style, {
                width: '90%',
                boxSizing: 'border-box'
            });
        }
    }
    
    handleTimeout() {
        if (this.isInCooldown || this.canvasLocked) return;

        if (this.countdownInterval) {
            clearInterval(this.countdownInterval);
            this.countdownInterval = null;
        }
        
        const countdownElement = document.getElementById(this.countdownId);
        if (countdownElement) {
            Object.assign(countdownElement.style, {
                color: '#d9534f',
                backgroundColor: '#f2dede',
                borderColor: '#ebccd1',
                width: '90%',
                boxSizing: 'border-box'
            });
            countdownElement.textContent = this.options.timeoutMessage;
            
            if (!this.isInCooldown && !this.canvasLocked) {
                setTimeout(() => {
                    Object.assign(countdownElement.style, {
                        color: '#333',
                        backgroundColor: '#f8f8f8',
                        borderColor: '#ccc',
                        width: '90%',
                        boxSizing: 'border-box'
                    });
                    countdownElement.textContent = this.options.instructionText;
                    this.generateCaptcha();
                }, 2000);
            }
        }
        
        this.options.onTimeout();
    }
    
    reset() {
        if (this.countdownInterval) clearInterval(this.countdownInterval);
        if (this.cooldownInterval) clearInterval(this.cooldownInterval);
        
        this.isCaptchaSolved = false;
        this.isProcessingClick = false;
        this.isInCooldown = false;
        this.timeLeft = this.options.countdownTime;
        
        const countdownElement = document.getElementById(this.countdownId);
        Object.assign(countdownElement.style, {
            color: '#333',
            backgroundColor: '#f8f8f8',
            borderColor: '#ccc'
        });
        countdownElement.textContent = this.options.instructionText;
        
        if (!this.isInCooldown && !this.canvasLocked) {
            this.generateCaptcha();
        }
    }
    
    drawCircles() {
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        
        this.circles.forEach(circle => {
            this.ctx.beginPath();
            this.ctx.lineWidth = this.options.borderWidth;
            this.ctx.strokeStyle = circle.color;
            
            if (circle.hasGap) {
                const gapStartAngle = circle.gapAngle;
                const gapEndAngle = gapStartAngle + (this.options.gapAngle * Math.PI) / 180;
                this.ctx.arc(circle.x, circle.y, circle.radius, gapEndAngle, gapStartAngle);
            } else {
                this.ctx.arc(circle.x, circle.y, circle.radius, 0, 2 * Math.PI);
            }
            
            this.ctx.stroke();
        });
    }
    
    isSolved() {
        return this.isCaptchaSolved;
    }

    startCooldown() {
        this.canvasLocked = true;
        this.isInCooldown = true;
        this.isProcessingClick = false;
        this.cooldownStartTime = Date.now();
        this.cooldownEndTime = this.cooldownStartTime + 10000;
        
        const countdownElement = document.getElementById(this.countdownId);
        
        const updateCooldown = () => {
            const now = Date.now();
            const remaining = Math.ceil((this.cooldownEndTime - now) / 1000);
            
            if (remaining > 0) {
                Object.assign(countdownElement.style, {
                    color: '#d9534f',
                    backgroundColor: '#f2dede',
                    borderColor: '#ebccd1',
                    width: '90%'
                });
                countdownElement.textContent = `Wrong circle. Wait ${remaining} seconds.`;
                setTimeout(updateCooldown, 1000);
            } else {
                this.canvasLocked = false;
                this.isInCooldown = false;
                Object.assign(countdownElement.style, {
                    color: '#333',
                    backgroundColor: '#f8f8f8',
                    borderColor: '#ccc',
                    width: '90%'
                });
                countdownElement.textContent = this.options.instructionText;
                this.generateCaptcha();
            }
        };
        
        this.options.onFailure();
        updateCooldown();
    }

    generateCaptcha() {
        if (this.isInCooldown || this.canvasLocked) return;
        
        this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
        this.circles = [];
        this.correctCircleIndex = -1;
        this.isCaptchaSolved = false;
        
        const numCircles = Math.floor(Math.random() * (this.options.maxCircles - this.options.minCircles + 1)) + this.options.minCircles;
        
        // Generate circles using Array.from
        this.circles = Array.from({ length: numCircles }, () => {
            const radius = this.options.circleRadius;
            return {
                x: Math.random() * (this.canvas.width - 2 * radius) + radius,
                y: Math.random() * (this.canvas.height - 2 * radius) + radius,
                radius,
                color: this.options.borderColors[Math.floor(Math.random() * this.options.borderColors.length)],
                hasGap: false,
                gapAngle: Math.random() * 2 * Math.PI
            };
        });
        
        this.correctCircleIndex = Math.floor(Math.random() * this.circles.length);
        this.circles[this.correctCircleIndex].hasGap = true;
        
        this.drawCircles();
    }
}
document.addEventListener("DOMContentLoaded", function() {
    const captchaContainer = document.getElementById("circle-captcha-container");
    if (captchaContainer) {
        const captcha = new CircleCaptcha("circle-captcha-container", {
            onSuccess: function() {
                document.getElementById("circle_captcha_input").value = "1";
                console.log("Captcha solved successfully");
            },
            onFailure: function() {
                document.getElementById("circle_captcha_input").value = "";
                console.log("Wrong circle selected");
                // Don't reset, let the cooldown handle it
            },
            onTimeout: function() {
                document.getElementById("circle_captcha_input").value = "";
                console.log("Captcha timed out");
                // Don't reset, let the cooldown handle it
            }
        });
    }
});
