<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Email Verification - Auth Portal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-purple-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-20 w-20 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-envelope-open-text text-white text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Verify Your Email
                </h1>
                <p class="mt-2 text-gray-600">Enter the 6-digit code sent to your email</p>
                @if($email)
                    <p class="mt-1 text-sm text-gray-500">{{ $email }}</p>
                @endif
            </div>

            <!-- Verification Form -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
                <form id="verificationForm" class="space-y-6">
                    @csrf
                    <input type="hidden" id="email" name="email" value="{{ $email }}">
                    
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-3">
                            Verification Code
                        </label>
                        <input type="text" 
                               id="code" 
                               name="code" 
                               maxlength="6" 
                               placeholder="000000"
                               class="w-full text-center text-2xl font-mono tracking-widest px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                               required>
                    </div>

                    <button type="submit" 
                            id="verifyBtn"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold py-3 px-4 rounded-xl hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all duration-200">
                        <span id="verifyBtnText">Verify Email</span>
                        <i id="verifyBtnLoader" class="fas fa-spinner fa-spin hidden ml-2"></i>
                    </button>
                </form>

                <!-- Resend Code -->
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-600 mb-3">Didn't receive the code?</p>
                    <button id="resendBtn" 
                            class="text-blue-600 hover:text-purple-600 font-medium transition-colors duration-200">
                        <span id="resendBtnText">Resend Code</span>
                        <i id="resendBtnLoader" class="fas fa-spinner fa-spin hidden ml-1"></i>
                    </button>
                    <div id="resendTimer" class="text-sm text-gray-500 mt-2 hidden">
                        Resend available in <span id="countdown">60</span> seconds
                    </div>
                </div>

                <!-- Back to Login -->
                <div class="mt-6 text-center">
                    <a href="/login" class="text-gray-600 hover:text-blue-600 text-sm transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Back to Login
                    </a>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <div id="messageContainer" class="hidden">
                <div id="successMessage" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg hidden">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span id="successText"></span>
                    </div>
                </div>
                <div id="errorMessage" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg hidden">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <span id="errorText"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const verificationForm = document.getElementById('verificationForm');
        const verifyBtn = document.getElementById('verifyBtn');
        const verifyBtnText = document.getElementById('verifyBtnText');
        const verifyBtnLoader = document.getElementById('verifyBtnLoader');
        const resendBtn = document.getElementById('resendBtn');
        const resendBtnText = document.getElementById('resendBtnText');
        const resendBtnLoader = document.getElementById('resendBtnLoader');
        const resendTimer = document.getElementById('resendTimer');
        const countdown = document.getElementById('countdown');
        const codeInput = document.getElementById('code');
        const emailInput = document.getElementById('email');
        const messageContainer = document.getElementById('messageContainer');
        const successMessage = document.getElementById('successMessage');
        const errorMessage = document.getElementById('errorMessage');
        const successText = document.getElementById('successText');
        const errorText = document.getElementById('errorText');

        let resendCountdown = 0;
        let countdownInterval;

        // Auto-focus pada input kode
        codeInput.focus();

        // Format input kode (hanya angka)
        codeInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Submit form verifikasi
        verificationForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const code = codeInput.value.trim();
            const email = emailInput.value;

            if (code.length !== 6) {
                showError('Please enter a valid 6-digit code');
                return;
            }

            setLoading(verifyBtn, verifyBtnText, verifyBtnLoader, true);

            try {
                const response = await fetch('/api/email/verify-code', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ email, code })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess('Email verified successfully! Redirecting to login...');
                    setTimeout(() => {
                        // After verification, send user to the login page so they can sign in
                        window.location.href = '/login';
                    }, 1500);
                } else {
                    showError(data.message || 'Verification failed');
                }
            } catch (error) {
                showError('Network error. Please try again.');
            } finally {
                setLoading(verifyBtn, verifyBtnText, verifyBtnLoader, false);
            }
        });

        // Resend code
        resendBtn.addEventListener('click', async function() {
            if (resendCountdown > 0) return;

            const email = emailInput.value;
            setLoading(resendBtn, resendBtnText, resendBtnLoader, true);

            try {
                const response = await fetch('/api/email/send-code', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ email })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess('Verification code sent successfully!');
                    startResendCountdown();
                } else {
                    showError(data.message || 'Failed to send code');
                }
            } catch (error) {
                showError('Network error. Please try again.');
            } finally {
                setLoading(resendBtn, resendBtnText, resendBtnLoader, false);
            }
        });

        function setLoading(btn, textEl, loaderEl, loading) {
            if (loading) {
                btn.disabled = true;
                btn.classList.add('opacity-70');
                textEl.classList.add('hidden');
                loaderEl.classList.remove('hidden');
            } else {
                btn.disabled = false;
                btn.classList.remove('opacity-70');
                textEl.classList.remove('hidden');
                loaderEl.classList.add('hidden');
            }
        }

        function showSuccess(message) {
            messageContainer.classList.remove('hidden');
            successMessage.classList.remove('hidden');
            errorMessage.classList.add('hidden');
            successText.textContent = message;
            setTimeout(() => {
                messageContainer.classList.add('hidden');
            }, 5000);
        }

        function showError(message) {
            messageContainer.classList.remove('hidden');
            errorMessage.classList.remove('hidden');
            successMessage.classList.add('hidden');
            errorText.textContent = message;
            setTimeout(() => {
                messageContainer.classList.add('hidden');
            }, 5000);
        }

        function startResendCountdown() {
            resendCountdown = 60;
            resendBtn.disabled = true;
            resendBtn.classList.add('opacity-50');
            resendTimer.classList.remove('hidden');

            countdownInterval = setInterval(() => {
                resendCountdown--;
                countdown.textContent = resendCountdown;

                if (resendCountdown <= 0) {
                    clearInterval(countdownInterval);
                    resendBtn.disabled = false;
                    resendBtn.classList.remove('opacity-50');
                    resendTimer.classList.add('hidden');
                }
            }, 1000);
        }

        // Start countdown on page load jika ada parameter
        @if(request()->has('sent'))
            startResendCountdown();
        @endif
    </script>
</body>
</html>