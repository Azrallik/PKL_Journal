
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account - BearSpace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>

<main class="register-page">


<!-- Floating Background Elements -->
    <div class="floating-background" aria-hidden="true">

        <!-- Floating Hearts -->
        <span class="floating-heart heart-one">♡</span>
        <span class="floating-heart heart-two">♥</span>
        <span class="floating-heart heart-three">♡</span>
        <span class="floating-heart heart-four">♥</span>
        <span class="floating-heart heart-five">♡</span>
        <span class="floating-heart heart-six">♥</span>
        <span class="floating-heart heart-seven">♡</span>

        <!-- Sparkles -->
        <span class="floating-sparkle sparkle-a">✦</span>
        <span class="floating-sparkle sparkle-b">✧</span>
        <span class="floating-sparkle sparkle-c">✦</span>
        <span class="floating-sparkle sparkle-d">✧</span>
        <span class="floating-sparkle sparkle-e">✦</span>

        <!-- Floating Bubbles -->
        <span class="floating-bubble bubble-one"></span>
        <span class="floating-bubble bubble-two"></span>
        <span class="floating-bubble bubble-three"></span>
        <span class="floating-bubble bubble-four"></span>

    </div>


    <!-- Decorative Background -->
    <div class="ambient ambient-one"></div>
    <div class="ambient ambient-two"></div>
    <div class="ambient ambient-three"></div>

    <!-- Navbar -->
    <header class="topbar">

        <a href="{{ url('/') }}" class="brand">
            <span class="brand-mark">B</span>

            <span>
                Bear<span class="brand-accent">Space.</span>
            </span>
        </a>

        <p class="topbar-note">
            A little space to be yourself.
        </p>

    </header>

    <section class="register-layout">

        <!-- LEFT PANEL -->
        <div class="intro-panel">

            <span class="eyebrow">
                <span class="eyebrow-dot"></span>
                YOUR SPACE STARTS HERE
            </span>

            <h1>
                Make room for
                <br>
                <em>something lovely.</em>
            </h1>

            <p class="intro-copy">
                Create your BearSpace account and bring
                your little corner of the internet to life.
            </p>

            <!-- Benefits -->
            <div class="benefit-list">

                <div class="benefit">
                    <span class="benefit-icon">✦</span>

                    <span>
                        <strong>Made for you</strong>
                        <small>
                            A personal space that feels like yours.
                        </small>
                    </span>
                </div>

                <div class="benefit">
                    <span class="benefit-icon">♡</span>

                    <span>
                        <strong>Simple and welcoming</strong>
                        <small>
                            Everything you need, without the clutter.
                        </small>
                    </span>
                </div>

                <div class="benefit">
                    <span class="benefit-icon">✧</span>

                    <span>
                        <strong>Always your space</strong>
                        <small>
                            Come back whenever you need a moment.
                        </small>
                    </span>
                </div>

            </div>

            <!-- Decorations -->
            <div class="decorative-orbit orbit-one"></div>
            <div class="decorative-orbit orbit-two"></div>

            <span class="sparkle sparkle-one">✦</span>
            <span class="sparkle sparkle-two">✧</span>
            <span class="sparkle sparkle-three">✦</span>

        </div>


        <!-- RIGHT PANEL -->
        <div class="form-panel">

            <div class="form-card">

                <!-- Mobile Brand -->
                <div class="mobile-brand">
                    <span class="brand-mark">B</span>

                    <span>
                        Bear<span class="brand-accent">Space.</span>
                    </span>
                </div>

                <!-- Heading -->
                <div class="form-heading">

                    <span class="form-kicker">
                        LET'S GET STARTED
                    </span>

                    <h2>Create your account</h2>

                    <p>
                        Join BearSpace. It only takes a moment.
                    </p>

                </div>


                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif


                <!-- Error Message -->
                @if($errors->any())
                    <div class="alert alert-error">

                        <strong>
                            Please check the details below.
                        </strong>

                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif


                <!-- Register Form -->
                <form
                    action="{{ route('register.store') }}"
                    method="POST"
                    id="registerForm"
                >

                    @csrf


                    <!-- Full Name -->
                    <div class="field">

                        <label for="name">
                            Full name
                        </label>

                        <div class="field-wrap">

                            <span class="field-icon">✧</span>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Your full name"
                                autocomplete="name"
                                maxlength="255"
                                required
                            >

                        </div>

                        @error('name')
                            <small class="field-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <!-- Email -->
                    <div class="field">

                        <label for="email">
                            Email address
                        </label>

                        <div class="field-wrap">

                            <span class="field-icon">＠</span>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                autocomplete="email"
                                required
                            >

                        </div>

                        @error('email')
                            <small class="field-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <!-- Password -->
                    <div class="field">

                        <label for="password">
                            Password
                        </label>

                        <div class="field-wrap">

                            <span class="field-icon">✧</span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Create a password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                data-toggle="password"
                            >
                                SHOW
                            </button>

                        </div>

                        <!-- Password Strength -->
                        <div class="strength">

                            <div class="strength-track">
                                <span id="strengthBar"></span>
                            </div>

                            <span id="strengthText">
                                Use at least 8 characters.
                            </span>

                        </div>

                        @error('password')
                            <small class="field-error">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <!-- Confirm Password -->
                    <div class="field">

                        <label for="password_confirmation">
                            Confirm password
                        </label>

                        <div class="field-wrap">

                            <span class="field-icon">✧</span>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Enter your password again"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                data-toggle="password_confirmation"
                            >
                                SHOW
                            </button>

                        </div>

                        <small
                            class="field-error"
                            id="confirmError"
                            hidden
                        >
                            Passwords do not match.
                        </small>

                    </div>


                    <!-- Terms -->
                    <label class="terms">

                        <input
                            type="checkbox"
                            name="terms"
                            value="1"
                            id="terms"
                            required
                        >

                        <span>
                            I agree to the Terms of Service
                            and Privacy Policy.
                        </span>

                    </label>


                    <!-- Submit -->
                    <button
                        type="submit"
                        class="submit-button"
                        href="{{ route('login') }}"
                    >

                        <span>Create account</span>

                        <span class="button-arrow">
                            ↗
                        </span>

                    </button>

                </form>


                <!-- Login Navigation -->
                <p class="login-prompt">

                    Already have an account?

                    <a href="{{ route('login') }}">
                        Sign in
                    </a>

                </p>

            </div>

            <p class="form-footer">
                © {{ date('Y') }} BearSpace. Made with care.
            </p>

        </div>

    </section>

</main>

<script src="{{ asset('js/register.js') }}" defer></script>

</body>
</html>