@php
    // Get form notification email from page sections
    $sections = $pageContent && isset($pageContent->sections) ? $pageContent->sections : [];
    $notificationEmail = $sections['form_notification_email'] ?? null;

    // Get website subdomain for form action
    $websiteSubdomain = $website->subdomain ?? '';
@endphp

<div class="registration-form-container" x-data="registrationForm()">
    <style>
        @keyframes drawCheck {
            to {
                stroke-dashoffset: 0;
            }
        }
    </style>
    <!-- Error Message -->
    <div x-show="error" x-cloak class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
        <p x-text="error"></p>
    </div>

    <!-- Success Message -->
    <div x-show="success" x-cloak class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"
                        class="checkmark-path"
                        style="stroke-dasharray: 22; stroke-dashoffset: 22; animation: drawCheck 0.6s ease-in-out forwards;">
                    </path>
                </svg>
            </div>
            <p class="font-semibold flex-1">Thanks! Your winning bonus will be credited into your checking account
                within 48 hours.</p>
        </div>
    </div>

    <!-- Step 1 Form -->
    <form x-show="currentStep === 1 && !success" @submit.prevent="submitStep1" style="display: block;">
        <div class="space-y-4">
            <div class="grid grid-cols-1 gap-4">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Full Name</label>
                    <input type="text" id="name" name="name" required
                        class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                        style="focus-ring-offset-color: {{ $heroBackgroundColor }};" placeholder="Enter your full name">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Email Address</label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                        style="focus-ring-offset-color: {{ $heroBackgroundColor }};"
                        placeholder="{{ $emailPlaceholder }}">
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required
                        class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                        style="focus-ring-offset-color: {{ $heroBackgroundColor }};"
                        placeholder="Enter your phone number">
                </div>

                <!-- SSN Last 4 -->
                <div>
                    <label for="ssn_last_4" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">SSN Last 4 Digits</label>
                    <input type="text" id="ssn_last_4" name="ssn_last_4" required maxlength="4" pattern="[0-9]{4}"
                        class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                        style="focus-ring-offset-color: {{ $heroBackgroundColor }};" placeholder="1234">
                </div>

                <!-- Debit Card Last 4 -->
                <div>
                    <label for="debit_card_last_4" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Debit Card Last 4 Digits</label>
                    <input type="text" id="debit_card_last_4" name="debit_card_last_4" required maxlength="4"
                        pattern="[0-9]{4}"
                        class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                        style="focus-ring-offset-color: {{ $heroBackgroundColor }};" placeholder="1234">
                </div>

                <!-- Date of Birth -->
                <div>
                    <label for="dob" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Date of Birth (MM/DD/YYYY)</label>
                    <input type="text" id="dob" name="dob" required
                        pattern="(0[1-9]|1[0-2])\/(0[1-9]|[12][0-9]|3[01])\/\d{4}"
                        class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                        style="focus-ring-offset-color: {{ $heroBackgroundColor }};" placeholder="MM/DD/YYYY">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Password</label>
                    <input type="password" id="password" name="password" required minlength="8"
                        class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                        style="focus-ring-offset-color: {{ $heroBackgroundColor }};" placeholder="Enter password">
                </div>
            </div>

            <!-- File uploads - full width -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Card Front Image -->
                <div>
                    <label for="card_front_image" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Front of Virtual Card</label>
                    <div class="relative">
                        <input type="file" id="card_front_image" name="card_front_image" accept="image/*" required
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            @change="frontFileName = $event.target.files[0]?.name || 'No file chosen'">
                        <div class="border-2 border-dashed rounded-lg p-6 text-center transition-all duration-200 hover:border-opacity-70"
                            style="border-color: {{ $heroTextColor }}; opacity: 0.6;"
                            :style="{ opacity: frontFileName ? '1' : '0.6', borderStyle: frontFileName ? 'solid' : 'dashed' }">
                            <svg class="mx-auto h-12 w-12 mb-2" style="color: {{ $heroTextColor }};" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <p class="text-sm font-medium mb-1" style="color: {{ $heroTextColor }};"
                                x-text="frontFileName || 'Click to upload or drag and drop'"></p>
                            <p class="text-xs" style="color: {{ $heroTextColor }}; opacity: 0.7;">PNG, JPG, GIF up to
                                10MB</p>
                        </div>
                    </div>
                </div>

                <!-- Card Back Image -->
                <div>
                    <label for="card_back_image" class="block text-sm font-medium mb-1"
                        style="color: {{ $heroTextColor }};">Back of Virtual Card</label>
                    <div class="relative">
                        <input type="file" id="card_back_image" name="card_back_image" accept="image/*" required
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            @change="backFileName = $event.target.files[0]?.name || 'No file chosen'">
                        <div class="border-2 border-dashed rounded-lg p-6 text-center transition-all duration-200 hover:border-opacity-70"
                            style="border-color: {{ $heroTextColor }}; opacity: 0.6;"
                            :style="{ opacity: backFileName ? '1' : '0.6', borderStyle: backFileName ? 'solid' : 'dashed' }">
                            <svg class="mx-auto h-12 w-12 mb-2" style="color: {{ $heroTextColor }};" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <p class="text-sm font-medium mb-1" style="color: {{ $heroTextColor }};"
                                x-text="backFileName || 'Click to upload or drag and drop'"></p>
                            <p class="text-xs" style="color: {{ $heroTextColor }}; opacity: 0.7;">PNG, JPG, GIF up to
                                10MB</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" :disabled="loading"
                class="w-full px-8 py-2 rounded-lg font-semibold text-white hover:opacity-90 transition-opacity disabled:opacity-50 disabled:cursor-not-allowed"
                style="background-color: {{ $getStartedButtonColor }};">
                <span x-show="!loading">Proceed</span>
                <span x-show="loading">Processing...</span>
            </button>
        </div>
    </form>

    <!-- Step 2 Form -->
    <form x-show="currentStep === 2 && !success" @submit.prevent="submitStep2" style="display: none;">
        <div class="space-y-4">
            <div class="mb-4">
                <p class="text-sm" style="color: {{ $heroTextColor }}; opacity: 0.9;">
                    Step 1 completed successfully. Please continue with Step 2.
                </p>
            </div>

            <!-- 2FA Authenticator -->
            <div>
                <label for="2fa_authenticator" class="block text-sm font-medium mb-1"
                    style="color: {{ $heroTextColor }};">2FA Authenticator Code</label>
                <input type="text" id="2fa_authenticator" name="2fa_authenticator" required
                    class="w-full px-4 py-2 rounded-lg text-base font-medium text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2"
                    style="focus-ring-offset-color: {{ $heroBackgroundColor }};"
                    placeholder="Enter 2FA authenticator code">
            </div>

            <!-- Submit Button -->
            <button type="submit" :disabled="loading"
                class="w-full px-8 py-2 rounded-lg font-semibold text-white hover:opacity-90 transition-opacity disabled:opacity-50 disabled:cursor-not-allowed"
                style="background-color: {{ $getStartedButtonColor }};">
                <span x-show="!loading">Complete Registration</span>
                <span x-show="loading">Processing...</span>
            </button>
        </div>
    </form>
</div>

<script>
    function registrationForm() {
        return {
            currentStep: 1,
            submissionReference: null,
            loading: false,
            error: null,
            success: false,
            frontFileName: '',
            backFileName: '',

            async submitStep1(event) {
                event.preventDefault();
                this.error = null;

                // Validate all required fields including images
                const form = event.target;
                const formData = new FormData(form);

                // Check if all required fields are filled
                const name = formData.get('name');
                const email = formData.get('email');
                const phone = formData.get('phone');
                const ssnLast4 = formData.get('ssn_last_4');
                const debitCardLast4 = formData.get('debit_card_last_4');
                const dob = formData.get('dob');
                const password = formData.get('password');
                const cardFrontImage = formData.get('card_front_image');
                const cardBackImage = formData.get('card_back_image');

                if (!name || !email || !phone || !ssnLast4 || !debitCardLast4 || !dob || !password) {
                    this.error = 'Please fill in all required fields.';
                    this.loading = false;
                    return;
                }

                if (!cardFrontImage || cardFrontImage.size === 0) {
                    this.error = 'Please upload the front of your virtual card.';
                    this.loading = false;
                    return;
                }

                if (!cardBackImage || cardBackImage.size === 0) {
                    this.error = 'Please upload the back of your virtual card.';
                    this.loading = false;
                    return;
                }

                this.loading = true;

                try {
                    const response = await fetch('/registration/step1', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        this.submissionReference = data.submission_reference;
                        this.currentStep = 2;
                        // Scroll to top of form
                        event.target.closest('.registration-form-container').scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    } else {
                        // Handle Laravel validation errors
                        if (data.errors && Array.isArray(data.errors)) {
                            this.error = data.errors[0] || data.error || data.message ||
                                'Please fill in all required fields.';
                        } else if (data.error) {
                            this.error = data.error;
                        } else if (data.message) {
                            this.error = data.message;
                        } else {
                            this.error = 'Please fill in all required fields.';
                        }
                    }
                } catch (error) {
                    this.error = 'Network error. Please check your connection and try again.';
                } finally {
                    this.loading = false;
                }
            },

            async submitStep2(event) {
                event.preventDefault();
                this.loading = true;
                this.error = null;

                const formData = new FormData(event.target);
                if (this.submissionReference) {
                    formData.append('submission_reference', this.submissionReference);
                }

                try {
                    const response = await fetch('/registration/step2', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        this.success = true;
                        // Scroll to top
                        event.target.closest('.registration-form-container').scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    } else {
                        // Handle Laravel validation errors
                        if (data.errors && Array.isArray(data.errors)) {
                            this.error = data.errors[0] || data.error || data.message ||
                                'Please fill in all required fields.';
                        } else if (data.error) {
                            this.error = data.error;
                        } else if (data.message) {
                            this.error = data.message;
                        } else {
                            this.error = 'Please fill in all required fields.';
                        }
                    }
                } catch (error) {
                    this.error = 'Network error. Please check your connection and try again.';
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script>
